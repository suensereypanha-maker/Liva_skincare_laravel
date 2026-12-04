@extends('frontend::layouts.app')

@section('title', 'About LIVA — The Daily Edit')

@section('content')
    <div id="app">
        <section class="about-page">
            <div class="about-intro container">
                <span class="eyebrow">THE LIVA POINT OF VIEW</span>
                <h1>Care Every Family</h1>
                <p>A place for hair care, body care,<br>and a little space for yourself.</p>
            </div>

            <div class="about-body container">
                <div class="about-body-media">
                    <span class="eyebrow">THE DAILY EDIT</span>
                    <img src="{{ asset('img/liva-routine.jpg') }}" alt="LIVA skincare routine" loading="lazy">
                </div>
                <div>
                    <h2 data-i18n="companyVisionTitle">{{ __('storefront.companyVisionTitle') ?? 'Company vision' }}</h2>
                    <p data-i18n="companyVisionText">
                        {{ __('storefront.companyVisionText') ?? "To become one of Cambodia's most trusted and leading consumer products companies, providing high-quality, innovative, and affordable products that improve everyday life for families and communities." }}
                    </p>
                </div>
            </div>

            <div class="about-body about-body--reverse container">

                <div>
                    <h2 data-i18n="companyMissionTitle">{{ __('storefront.companyMissionTitle') ?? 'Company mission' }}</h2>
                    <p data-i18n="companyMissionText1">
                        {{ __('storefront.companyMissionText1') ?? 'Our mission is to deliver safe, reliable, and high-quality consumer products at affordable prices.' }}
                    </p>
                    <p data-i18n="companyMissionText2">
                        {{ __('storefront.companyMissionText2') ?? 'We are committed to understanding customer needs, continuously improving our products, building trusted brands, and creating long-term value for our customers, business partners, employees, and communities.' }}
                    </p>
                </div>
                <div class="about-body-media">
                    <span class="eyebrow">THE DAILY EDIT</span>
                    <img src="{{ asset('img/liva-mission.jpg') }}" alt="LIVA skincare products" loading="lazy">
                </div>
            </div>


        </section>
    </div>
@endsection
