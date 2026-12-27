@extends('layouts.app')

@section('title', __('ui.home_title'))

@push('head')
<link rel="stylesheet" href="{{ asset('css/showcase.css') }}?v={{ filemtime(public_path('css/showcase.css')) }}">
<link rel="stylesheet" href="{{ asset('css/home-faq.css') }}?v={{ filemtime(public_path('css/home-faq.css')) }}">
<link rel="stylesheet" href="{{ asset('css/home-video.css') }}?v={{ filemtime(public_path('css/home-video.css')) }}">
@endpush
@section('content')
@php($firstSlide = $slides->first())
@php($ar = app()->isLocale('ar'))
<div class="ink" aria-hidden="true" dir="ltr"><svg viewBox="0 0 560 220"><path pathLength="1" d="M70 150L92 42C150 25 165 90 90 98C115 105 125 135 140 150C153 158 170 140 185 125C200 112 215 100 205 92C192 84 172 105 175 128C178 155 210 155 235 132C260 108 290 60 282 40C272 22 250 60 250 110C248 150 265 160 290 140C300 125 312 95 335 93C308 90 292 125 305 143C320 162 352 140 350 115C349 100 342 93 335 93C345 108 360 105 372 100C355 105 345 135 358 146C375 162 402 140 400 115C399 100 390 93 382 95C392 108 405 105 415 100L395 198L410 122C430 85 470 88 465 118C460 150 420 160 405 138C430 160 480 150 510 125"/></svg></div>
<section class="nova" data-nova>
  <div class="nova-photos" aria-hidden="true">@foreach(['phone','laptop','headphones','camera'] as $d)<img src="{{ asset("images/devices/$d.jpg") }}" alt="">@endforeach</div>
  <canvas aria-hidden="true"></canvas>
  <div class="nova-copy">
    <h1 data-home-hero-title aria-live="off"><span data-home-hero-line="first">{{ __('ui.old_tech') }}</span><span data-home-hero-line="second">{{ __('ui.new_value') }}</span></h1>
    <script type="application/json" data-home-hero-phrases>@json(config('home.hero_phrases.'.app()->getLocale()))</script>
    <p>{{ __('ui.home_intro') }}</p>
    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? __('ui.check_device') : __('ui.start_recycling') }}</a>
  </div>
</section>
<div class="kinetic" aria-hidden="true"><p>@for($i=0;$i<3;$i++) {{ $ar ? 'بيعه ✦ صلّحه ✦ دوّره ✦' : 'Sell it ✦ Fix it ✦ Recycle it ✦' }} @endfor</p></div>
<x-device-story />

<section id="device-categories" class="reloop-device-section">
    <div class="device-section-top max-w-7xl mx-auto px-4 lg:px-6">
        <div class="device-heading-row"><span class="device-recycle-mark" aria-hidden="true"><span class="material-symbols-outlined">autorenew</span></span><div><span class="section-kicker">{{ __('ui.better_second_life') }}</span><h2 class="font-display text-3xl lg:text-4xl font-bold tracking-tight">{{ __('ui.choose_reloop') }}</h2></div></div>
    </div>
    <div class="device-marquee" aria-label="{{ __('ui.explore_categories') }}">
        <div class="device-track" style="--ticker-duration:{{ max(24, $slides->count() * 3) }}s" data-device-track>
            @foreach ([0, 1] as $copy)
                <div class="device-marquee-group" @if ($copy === 1) aria-hidden="true" inert @endif>
                    @foreach ($slides as $slide)
                        <a class="device-ticker-card" href="{{ auth()->check() ? route('dashboard') : route('register') }}" @if ($copy === 1) tabindex="-1" @endif>
                            <span class="device-ticker-photo"><img decoding="async" src="{{ $slide['image'] }}" data-device-slug="{{ $slide['slug'] }}" alt="{{ $slide['name'] }}"><span class="material-symbols-outlined">{{ $slide['icon'] }}</span></span>
                            <span class="device-ticker-info"><span class="device-ticker-title">{{ $slide['name'] }}</span><span class="device-ticker-detail">{{ __('ui.estimated_base_reward') }}</span><span class="device-ticker-points">{{ number_format($slide['points']) }} <small>PTS</small></span></span>
                            <span class="device-ticker-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="journey-section" data-reveal>
    <div class="max-w-7xl mx-auto px-4 lg:px-6">
        <div class="journey-heading"><div><span class="section-kicker">{{ __('ui.journey_kicker') }}</span><h2>{{ __('ui.journey_title') }}</h2></div></div>
        <div class="journey-grid">
            <article class="journey-card"><span class="journey-number">01</span><span class="journey-icon"><span class="material-symbols-outlined">devices</span></span><h3>{{ __('ui.journey_choose_title') }}</h3><p>{{ __('ui.journey_choose_text') }}</p></article>
            <article class="journey-card"><span class="journey-number">02</span><span class="journey-icon"><span class="material-symbols-outlined">document_scanner</span></span><h3>{{ __('ui.journey_inspect_title') }}</h3><p>{{ __('ui.journey_inspect_text') }}</p></article>
            <article class="journey-card"><span class="journey-number">03</span><span class="journey-icon"><span class="material-symbols-outlined">location_on</span></span><h3>{{ __('ui.journey_hub_title') }}</h3><p>{{ __('ui.journey_hub_text') }}</p></article>
            <article class="journey-card"><span class="journey-number">04</span><span class="journey-icon"><span class="material-symbols-outlined">redeem</span></span><h3>{{ __('ui.journey_rewards_title') }}</h3><p>{{ __('ui.journey_rewards_text') }}</p></article>
        </div>
        <a class="journey-link" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ __('ui.start_with_device') }} <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="recycling-video-section" aria-labelledby="home-video-title" data-reveal>
    <div class="home-video-feature">
        <div class="home-video-copy">
            <h2 id="home-video-title"><span class="home-video-title-highlight">{{ __('ui.device_next_title') }}</span></h2>
            <p>{{ __('ui.device_next_text') }}</p>
        </div>
        <div class="home-video-visual">
            <span class="home-video-orbit" aria-hidden="true"></span>
            <div class="home-video-frame"><video class="recycling-loop-video" autoplay muted loop playsinline preload="metadata" aria-label="{{ __('ui.video_aria') }}">
                <source src="https://erp-recycling.org/ie/wp-content/uploads/sites/19/2022/10/MyWaste-Electronics-Final-Animation-1920x1080-Revised.mp4" type="video/mp4">
                {{ __('ui.video_unavailable') }}
            </video><span class="home-video-frame-caption"><span class="material-symbols-outlined" aria-hidden="true">eco</span>{{ __('ui.home_better_in_circulation') }}</span></div>
        </div>
    </div>
</section>

<section class="home-impact-section" data-reveal aria-labelledby="home-impact-title">
    <div class="mx-auto max-w-7xl px-4 py-16 lg:px-6"><div class="home-impact-card"><div class="home-impact-copy"><span class="section-kicker">{{ __('ui.better_second_life') }}</span><h2 id="home-impact-title">{{ __('ui.home_impact_title') }}</h2><p>{{ __('ui.home_impact_description') }}</p></div><div class="home-impact-metrics"><div><strong>{{ $slides->count() }}</strong><span>{{ __('ui.home_device_categories') }}</span></div><div><strong>{{ $hubCount }}</strong><span>{{ __('ui.home_active_centers') }}</span></div><span class="home-impact-stamp"><span class="material-symbols-outlined">eco</span> {{ __('ui.home_better_in_circulation') }}</span></div></div></div>
</section>

<section class="home-faq" aria-labelledby="home-faq-title" data-reveal>
    <div class="home-faq-inner">
        <div class="home-faq-heading">
            <div><span class="home-faq-kicker"><span class="material-symbols-outlined" aria-hidden="true">help</span>{{ __('ui.faq_kicker') }}</span><h2 id="home-faq-title">{{ __('ui.faq_title') }}</h2><p>{{ __('ui.faq_intro') }}</p></div>
        </div>
        <div class="home-faq-stack" aria-label="{{ __('ui.faq_title') }}">
                @foreach(range(1, 4) as $faqNumber)
                    <article class="home-faq-stack-card" tabindex="0">
                        <div class="home-faq-card-top"><span class="home-faq-card-brand"><img src="{{ asset('reloop-mark.svg?v=4') }}" alt="" width="26" height="26"> RELOOP</span><span class="home-faq-card-mark material-symbols-outlined" aria-hidden="true">{{ $faqNumber % 2 ? 'help' : 'devices' }}</span></div>
                        <div class="home-faq-stack-content"><h3>{{ __('ui.faq_q_'.$faqNumber) }}</h3><p>{{ __('ui.faq_a_'.$faqNumber) }}</p></div>
                        <div class="home-faq-card-foot"><span class="material-symbols-outlined" aria-hidden="true">recycling</span>{{ __('ui.faq_package_stamp') }}<span class="home-faq-card-orbit" aria-hidden="true"></span></div>
                    </article>
                @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')

    <script src="{{ asset('js/home.js') }}" defer></script>
@endpush
