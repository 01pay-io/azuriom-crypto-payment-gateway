[![Azuriom crypto payment gateway by 01Pay](.github/banner.png)](https://01pay.io/integrations/azuriom/)

# Azuriom crypto payment gateway

A payment plugin for the Azuriom shop. Players of your Minecraft or other game server pay for ranks and donations in crypto, and Azuriom delivers the items after the payment is confirmed.

**[Download 01pay-azuriom.zip](https://github.com/01pay-io/azuriom-crypto-payment-gateway/releases/latest/download/01pay-azuriom.zip)** · [Setup guide](https://01pay.io/integrations/azuriom/) · [Create an account](https://app.01pay.io/?lang=en#register) · [API reference](https://app.01pay.io/docs)

| | |
|---|---|
| Works with | Azuriom with the Shop plugin |
| Version | 1.1.0 |
| Coins | USDT, USDC, BTC, ETH, SOL, BNB, TRX, LTC, DOGE and others on 24 networks |
| Fee | 0.4% of each credited payment, no monthly cost |
| Chargebacks | None: a confirmed crypto transfer cannot be reversed |
| License | MIT |

## How it works

1. The player chooses 01Pay in Azuriom and gets to the payment page.
2. They pick a coin and a network and pay from any wallet by address or QR code. The amount holds for 60 minutes.
3. 01Pay confirms the transfer in the network and notifies the plugin. Azuriom marks the purchase as paid.

The money goes to your 01Pay balance in dollars. On EVM networks and Solana you can also have it sent [straight to your own wallet](https://01pay.io/non-custodial-crypto-payment-gateway/).

## Install

1. Install the Shop plugin in Azuriom if you do not have it yet.
2. Download `01pay-azuriom.zip` and unpack it into the `plugins` folder.
3. Turn the plugin on in the admin under **Plugins**.
4. Open **Shop → Payment methods** and add 01Pay.
5. Paste the gateway address, API key and webhook secret, then make a test purchase.

You need three things from the [01Pay dashboard](https://app.01pay.io):

| Setting | Where to get it |
|---|---|
| Gateway address | `https://app.01pay.io` |
| API key | **API keys**, with two permissions: create and read invoices. Withdrawal rights are not needed |
| Webhook secret | **Webhooks**, the signing secret |

## Store currency

Prices may be in euros, zlotys, liras and more than 130 other currencies. 01Pay converts the amount at the current rate, with nothing to set up. If your currency is not in the [list](https://01pay.io/docs/#currencies), the payment does not open.

## Good to know

- Azuriom still delivers the items: commands are sent to the server as usual.
- Works for Minecraft and the other games Azuriom supports.
- Small purchases are fine: from $1 on Polygon and over Bitcoin Lightning.

## Minimum amounts

| Coin | Network | Invoices from |
|---|---|---|
| USDT, USDC | Polygon | $1 |
| USDT, USDC, BNB | BNB Smart Chain | $2 |
| USDT, USDC, SOL | Solana | $2 |
| USDC, ETH | Base | $1 / $2 |
| USDT | TRON (TRC-20) | $10 |
| BTC | Bitcoin Lightning | $1 |
| BTC | Bitcoin | $20 |
| LTC, DOGE, BCH, DASH | own networks | $5 |
| ETH | Ethereum | $20 |

The [full list of coins and networks](https://01pay.io/accept/) is on the site.

## When the purchase counts as paid

A player coming back to the site proves nothing, so the plugin does not rely on it:

- The webhook is signed with HMAC-SHA256. The plugin checks the signature and refuses a request older than five minutes.
- It then ignores the body and reads the payment from the API itself.
- The purchase closes only if the payment is confirmed, the number matches and the amount is not lower than required.
- A repeated webhook does not pay twice. Money that arrives after the time ran out is credited to your balance, and what to do with the purchase is up to you.

## If something does not work

| What happens | What to check |
|---|---|
| The payment button shows an error | The gateway address, the API key and its two permissions |
| The payment went through but the purchase did not close | Your site opens from the internet over https; the signing secret was copied in full |
| A coin is missing | The amount is at least the coin's minimum |

## FAQ

### Can a donation be reversed?

Not through a bank: crypto has no chargebacks. Money is returned only if you decide to.

### Which coins can players use?

USDT, USDC, Bitcoin, Litecoin, Solana, Dogecoin and others. They choose on the payment page.

### My shop has no Azuriom. What can I use?

The [Java SDK](https://github.com/01pay-io/crypto-payment-gateway-java) works inside a Bukkit or Paper plugin.

### Do I need to be a developer?

No. You upload the plugin, paste a key and a secret, and make a test payment.

### How much does it cost?

The plugin is free. 01Pay takes 0.4% of each credited payment. See [pricing](https://01pay.io/pricing/).

## Help

Bugs and ideas: open an issue, without API keys and customer data. Your account or a payment: [support@01pay.io](mailto:support@01pay.io). Vulnerabilities: see [SECURITY.md](SECURITY.md).

## More from 01Pay

- Shops: [WooCommerce](https://github.com/01pay-io/woocommerce-crypto-payment-gateway) · [PrestaShop](https://github.com/01pay-io/prestashop-crypto-payment-gateway) · [Magento 2](https://github.com/01pay-io/magento-2-crypto-payment-gateway) · [OpenCart](https://github.com/01pay-io/opencart-crypto-payment-gateway) · [Easy Digital Downloads](https://github.com/01pay-io/easy-digital-downloads-crypto-payment-gateway) · [Paid Memberships Pro](https://github.com/01pay-io/paid-memberships-pro-crypto-payment-gateway)
- Hosting billing: [WHMCS](https://github.com/01pay-io/whmcs-crypto-payment-gateway) · [Blesta](https://github.com/01pay-io/blesta-crypto-payment-gateway) · [WISECP](https://github.com/01pay-io/wisecp-crypto-payment-gateway) · [FOSSBilling](https://github.com/01pay-io/fossbilling-crypto-payment-gateway) · [Paymenter](https://github.com/01pay-io/paymenter-crypto-payment-gateway)
- Forums and game servers: [XenForo](https://github.com/01pay-io/xenforo-crypto-payment-gateway) · [Invision Community](https://github.com/01pay-io/invision-community-crypto-payment-gateway)
- SDKs: [Node.js and TypeScript](https://github.com/01pay-io/crypto-payment-gateway-nodejs) · [Python](https://github.com/01pay-io/crypto-payment-gateway-python) · [PHP](https://github.com/01pay-io/crypto-payment-gateway-php) · [Laravel](https://github.com/01pay-io/crypto-payment-gateway-laravel) · [Go](https://github.com/01pay-io/crypto-payment-gateway-go) · [C# and .NET](https://github.com/01pay-io/crypto-payment-gateway-dotnet) · [Java and Kotlin](https://github.com/01pay-io/crypto-payment-gateway-java) · [Ruby](https://github.com/01pay-io/crypto-payment-gateway-ruby)
- Telegram bots: [Python](https://github.com/01pay-io/telegram-crypto-payments-python) · [Node.js](https://github.com/01pay-io/telegram-crypto-payments-nodejs)
- [MCP server for AI agents](https://github.com/01pay-io/crypto-payments-mcp-server) · [Postman collection](https://github.com/01pay-io/crypto-payment-api-postman)

## License

[MIT](LICENSE). Made by [01Pay](https://01pay.io). Azuriom is a trademark of its owner, who is not affiliated with this plugin.
