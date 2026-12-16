@extends('layouts.shop', [
    'title' => __('ui.form.'.$type).' | '.config('shop.company.legal_name'),
    'description' => __('ui.home.contact_text'),
    'canonical' => $product ? route('quote', ['product' => $product->id, 'intent' => $type === 'order' ? 'order' : 'quote']) : ($type === 'contact' ? route('contact') : route('quote')),
])

@section('content')
    <section class="am-page-intro">
        <h1>{{ __('ui.form.'.$type) }}</h1>
        <p>{{ __('ui.home.contact_text') }}</p>
        @include('partials.legal-facts')
    </section>
    <section class="am-section am-narrow">
        @include('partials.inquiry-form')
    </section>
@endsection
