<?php

namespace Azuriom\Plugin\OnePay\Payment;

use Azuriom\Plugin\Shop\Cart\Cart;
use Azuriom\Plugin\Shop\Models\Payment;
use Azuriom\Plugin\Shop\Payment\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * 01Pay for the Azuriom shop. The buyer picks a coin on the 01Pay page and pays.
 * The signed webhook is only a nudge: the checkout is read back from the API and
 * the purchase is delivered once 01Pay says it is paid and the amount matches.
 */
class OnePayMethod extends PaymentMethod
{
    private const PREFIX = 'azuriom-';
    private const PAID = ['paid', 'overpaid'];

    protected $id = 'onepay';

    protected $name = '01Pay (crypto)';

    public function startPayment(Cart $cart, float $amount, string $currency)
    {
        $currency = strtoupper($currency);
        $sum = number_format($amount, 2, '.', '');
        $payment = $this->createPayment($cart, $amount, $currency);
        $res = $this->api('post', '/v1/checkouts', [
            'order_id' => $this->orderId($payment),
            // Any currency but USD: 01Pay converts the price itself at the current rate.
            ...($currency === 'USD' ? ['amount_usd' => $sum] : ['price_amount' => $sum, 'price_currency' => $currency]),
            'description' => mb_substr(site_name().' · order '.$payment->id, 0, 200),
            'success_url' => route('shop.payments.success', $this->id),
            'cancel_url' => route('shop.cart.index'),
            'callback_url' => route('shop.payments.notification', [$this->id, $payment->id]),
        ]);
        if ($res === null || ! $res->successful() || ! $res->json('pay_url')) {
            rescue(fn () => logger()->warning('[Shop] 01Pay could not start the payment: '.($res?->json('message') ?? 'unreachable')), null, false);

            return $this->errorResponse();
        }
        $payment->update(['transaction_id' => $res->json('id')]);

        return redirect()->away($res->json('pay_url'));
    }

    public function notification(Request $request, ?string $paymentId)
    {
        $raw = $request->getContent();
        $ts = (string) $request->header('X-01Pay-Timestamp');
        $sig = (string) $request->header('X-01Pay-Signature');
        $secret = (string) ($this->gateway->data['webhook-secret'] ?? '');
        if (strlen($raw) > 65536 || $secret === '' || ! preg_match('/^\d{9,12}$/', $ts) || abs(time() - (int) $ts) > 300
            || ! hash_equals('v1='.hash_hmac('sha256', $ts.'.'.$raw, $secret), $sig)) {
            return response()->json(['status' => false, 'message' => 'bad signature'], 401);
        }
        $ev = json_decode($raw, true);
        if (! is_array($ev) || ($ev['id'] ?? null) !== $request->header('X-01Pay-Event-Id') || $paymentId === null) {
            return response()->json(['status' => false, 'message' => 'bad event'], 400);
        }

        $payment = Payment::find($paymentId);
        if ($payment === null || ! preg_match('/^chk_[A-Za-z0-9]{20}$/', (string) $payment->transaction_id)) {
            return response()->json(['status' => false, 'message' => 'unknown payment'], 404);
        }
        // Ask the API about the checkout WE opened for this payment, not the one the body names.
        $res = $this->api('get', '/v1/checkouts/'.$payment->transaction_id);
        if ($res === null || ! $res->successful()) {
            return response()->json(['status' => false, 'message' => 'retry'], 502);
        }
        if (! in_array($res->json('status'), self::PAID, true)) {
            if ($res->json('status') === 'late') {
                rescue(fn () => logger()->warning('[Shop] 01Pay: payment '.$payment->id.' ('.$payment->transaction_id.') came after the time to pay ran out. It stays unpaid; the money is in your 01Pay account.'), null, false);
            }

            return response()->json(['status' => false, 'message' => 'not paid']);
        }
        if (! in_array((string) $res->json('order_id'), [$this->orderId($payment), self::PREFIX.$payment->id], true) 
            || ($res->json('price_currency') ?? 'USD') !== strtoupper($payment->currency)
            || (float) ($res->json('price_amount') ?? $res->json('amount_usd')) + 0.009 < (float) $payment->price) {
            return $this->invalidPayment($payment, $payment->transaction_id, 'Order id or amount mismatch');
        }

        // processPayment() delivers once; a repeated webhook returns "ok".
        return $this->processPayment($payment, $payment->transaction_id);
    }

    public function success(Request $request)
    {
        return to_route('shop.home')->with('success', trans('shop::messages.payment.success'));
    }

    public function view(): string
    {
        return 'onepay::admin.method';
    }

    public function rules(): array
    {
        return [
            'base-url' => ['required', 'string', 'url', 'starts_with:https://,http://localhost'],
            'api-key' => ['required', 'string', 'regex:/^(?:01p|cg)_(live|test)_[A-Za-z0-9_-]{40}$/'],
            'webhook-secret' => ['required', 'string', 'min:16'],
        ];
    }

    public function image(): string
    {
        return plugin_asset('onepay', 'img/crypto.svg');
    }

    /**
     * The payment's number and a mark of the moment it was created: numbers start again on a reinstalled site, and two
     * sites may share an account. Checkouts opened before the marks came carry the bare number.
     */
    private function orderId(Payment $payment): string
    {
        return self::PREFIX.$payment->id.'x'.substr(hash('sha256', 'onepay:'.$payment->created_at->getTimestamp()), 0, 10);
    }

    private function api(string $method, string $path, array $data = [])
    {
        $u = parse_url(trim((string) ($this->gateway->data['base-url'] ?? '')));
        if (empty($u['host']) || ! in_array($u['scheme'] ?? '', ['https', 'http'], true)) return null;
        $base = $u['scheme'].'://'.$u['host'].(isset($u['port']) ? ':'.$u['port'] : '');

        try {
            return Http::withToken(trim((string) ($this->gateway->data['api-key'] ?? '')))
                ->acceptJson()->timeout(20)->withOptions(['allow_redirects' => false])
                ->withUserAgent('01pay-azuriom/1.0')->$method($base.$path, $data);
        } catch (\Throwable $e) {
            rescue(fn () => logger()->warning('[Shop] 01Pay is unreachable: '.$e->getMessage()), null, false);

            return null;
        }
    }
}
