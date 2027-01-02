<div class="mb-3">
    <label class="form-label" for="onepayBase">01Pay address</label>
    <input type="url" class="form-control @error('base-url') is-invalid @enderror" id="onepayBase" name="base-url" value="{{ old('base-url', $gateway->data['base-url'] ?? '') }}" placeholder="https://app.01pay.io" required>
    @error('base-url')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="onepayKey">API key</label>
    <input type="password" class="form-control @error('api-key') is-invalid @enderror" id="onepayKey" name="api-key" value="{{ old('api-key', $gateway->data['api-key'] ?? '') }}" placeholder="01p_live_…" autocomplete="off" required>
    @error('api-key')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="onepaySecret">Webhook secret</label>
    <input type="password" class="form-control @error('webhook-secret') is-invalid @enderror" id="onepaySecret" name="webhook-secret" value="{{ old('webhook-secret', $gateway->data['webhook-secret'] ?? '') }}" autocomplete="off" required>
    @error('webhook-secret')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
</div>
<div class="alert alert-info mb-0">
    In the 01Pay dashboard: create an API key with "Create invoices" and "Read invoices", and copy the webhook signing secret. Prices in any common currency: 01Pay converts them itself at the current rate. A purchase is delivered only after 01Pay confirms the payment on chain.
</div>
