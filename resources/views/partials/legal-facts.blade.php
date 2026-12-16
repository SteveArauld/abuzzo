<dl class="mb-0">
    <div class="mb-3">
        <dt class="fw-medium">Firma</dt>
        <dd class="cl-text-7 mb-0">{{ config('shop.company.legal_name') }}</dd>
    </div>
    <div class="mb-3">
        <dt class="fw-medium">Sitz</dt>
        <dd class="cl-text-7 mb-0">{{ config('shop.company.country') }}</dd>
    </div>
    <div class="mb-3">
        <dt class="fw-medium">Markt</dt>
        <dd class="cl-text-7 mb-0">{{ config('shop.company.market') }}</dd>
    </div>
    @foreach (['phone' => 'Telefon', 'email' => 'E-Mail', 'street' => 'Straße', 'postal_code' => 'Postleitzahl', 'city' => 'Ort', 'vat_id' => 'USt-IdNr.', 'registration' => 'Handelsregister'] as $field => $label)
        @if (filled(config('shop.company.'.$field)))
            <div class="mb-3">
                <dt class="fw-medium">{{ $label }}</dt>
                <dd class="cl-text-7 mb-0">{{ config('shop.company.'.$field) }}</dd>
            </div>
        @endif
    @endforeach
</dl>
@if (\App\Support\ShopInfo::missingLegalFields() !== [])
    <p class="mt-4 mb-2">{{ __('ui.form.missing') }}</p>
    <ul class="tf-list vertical gap-6 mb-0">
        @foreach (\App\Support\ShopInfo::missingLegalFields() as $missing)
            <li>{{ $missing }}</li>
        @endforeach
    </ul>
@endif
