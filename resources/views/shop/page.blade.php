@extends('layouts.storefront')

@section('title', $title.' — Abruzzo Macchine SRL')
@section('description', $key === 'about' ? __('ui.legal.about') : __('ui.pages.'.$key))

@section('content')
    <div class="tf-page-title-2 flat-spacing-2">
        <div class="container">
            <div class="content">
                <ul class="breadcrumb h5 fs-15">
                    <li><a href="{{ route('home') }}" class="link-underline">HOME</a></li>
                    <li>/</li>
                    <li>{{ $title }}</li>
                </ul>
                <h3 class="text-center lh_100">{{ $title }}</h3>
            </div>
        </div>
    </div>

    <div class="flat-spacing pt-0">
        <div class="container">
            <div class="mx-auto" style="max-width: 820px;">
                @if ($key === 'about')
                    <p class="text-body-s cl-text-7 mb-16">{{ __('ui.legal.about') }}</p>
                    <p class="text-body-s cl-text-7 mb-24">{{ __('ui.home.company_text') }}</p>
                @elseif (view()->exists('partials.legal.'.$key))
                    @include('partials.legal.'.$key)
                @else
                    <p class="text-body-s cl-text-7 mb-16">{{ __('ui.pages.'.$key) }}</p>
                    <p class="text-body-s cl-text-7 mb-24">{{ __('ui.legal.pending') }}</p>
                @endif
                @include('partials.legal-facts')
            </div>
        </div>
    </div>
@endsection
