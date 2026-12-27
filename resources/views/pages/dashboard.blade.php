@extends('layouts.app')
@section('title', __('ui.member_dashboard'))

@push('head')
<link rel="stylesheet" href="{{ asset('css/member-dashboard.css') }}?v={{ filemtime(public_path('css/member-dashboard.css')) }}">
@endpush

@section('content')
@php
    $latestSubmission = $submissions->first();
    $latestOrder = $orders->first();
    $pointsBalance = (int) ($profile?->points_balance ?? 0);
@endphp

<section class="member-dashboard" aria-labelledby="member-dashboard-title">
    <div class="member-dashboard-shell">
        <header class="member-dashboard-hero">
            <div class="member-dashboard-hero-copy">
                <span class="member-dashboard-eyebrow">
                    <span class="material-symbols-outlined" aria-hidden="true">energy_savings_leaf</span>
                    {{ __('ui.dashboard_hero_eyebrow') }}
                </span>
                <h1 id="member-dashboard-title">{{ __('ui.welcome_user', ['name' => auth()->user()->name]) }}</h1>
                <p>{{ __('ui.dashboard_intro') }}</p>
                <div class="member-dashboard-hero-actions">
                    <a class="member-dashboard-button member-dashboard-button-primary" href="{{ route('inspect') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">document_scanner</span>
                        {{ __('ui.inspect_device') }}
                        <span class="material-symbols-outlined member-dashboard-button-arrow" aria-hidden="true">arrow_outward</span>
                    </a>
                    <a class="member-dashboard-button member-dashboard-button-quiet" href="{{ route('marketplace') }}">
                        {{ __('ui.dashboard_marketplace_cta') }}
                    </a>
                </div>
            </div>

            <div class="member-dashboard-hero-art" aria-hidden="true">
                <img class="member-dashboard-illustration" src="{{ asset('images/illustrations/reloop-dashboard-loop.svg') }}" alt="" decoding="async">
                <div class="member-dashboard-loop-note">
                    <span class="material-symbols-outlined">autorenew</span>
                    <span>{{ __('ui.dashboard_hero_note') }}</span>
                </div>
            </div>
        </header>

        <section class="member-dashboard-stats" aria-label="{{ __('ui.member_dashboard') }}">
            <a class="member-dashboard-stat member-dashboard-stat-wallet" href="{{ route('user.wallet') }}">
                <span class="member-dashboard-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">account_balance_wallet</span></span>
                <span class="member-dashboard-stat-copy">
                    <span class="member-dashboard-stat-label">{{ __('ui.dashboard_wallet') }}</span>
                    <strong><x-count-up :value="$pointsBalance" /> <small>{{ __('ui.points_short') }}</small></strong>
                    <span class="member-dashboard-stat-hint">{{ __('ui.dashboard_wallet_note') }}</span>
                </span>
                <span class="material-symbols-outlined member-dashboard-stat-arrow" aria-hidden="true">arrow_outward</span>
            </a>

            <a class="member-dashboard-stat" href="{{ route('user.inspections') }}">
                <span class="member-dashboard-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">fact_check</span></span>
                <span class="member-dashboard-stat-copy">
                    <span class="member-dashboard-stat-label">{{ __('ui.dashboard_inspections') }}</span>
                    <strong><x-count-up :value="$inspectionCount" /></strong>
                    <span class="member-dashboard-stat-hint">{{ __('ui.dashboard_inspections_note') }}</span>
                </span>
                <span class="material-symbols-outlined member-dashboard-stat-arrow" aria-hidden="true">arrow_outward</span>
            </a>

            <a class="member-dashboard-stat" href="{{ route('user.orders') }}">
                <span class="member-dashboard-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span></span>
                <span class="member-dashboard-stat-copy">
                    <span class="member-dashboard-stat-label">{{ __('ui.dashboard_orders') }}</span>
                    <strong><x-count-up :value="$orderCount" /></strong>
                    <span class="member-dashboard-stat-hint">{{ __('ui.dashboard_orders_note') }}</span>
                </span>
                <span class="material-symbols-outlined member-dashboard-stat-arrow" aria-hidden="true">arrow_outward</span>
            </a>
        </section>

        <div class="member-dashboard-lower">
            <section class="member-dashboard-panel member-dashboard-activity" aria-labelledby="member-dashboard-activity-title">
                <div class="member-dashboard-panel-heading">
                    <div>
                        <span class="member-dashboard-panel-kicker">{{ __('ui.dashboard_activity_kicker') }}</span>
                        <h2 id="member-dashboard-activity-title">{{ __('ui.dashboard_activity_title') }}</h2>
                    </div>
                    <span class="material-symbols-outlined member-dashboard-heading-icon" aria-hidden="true">history</span>
                </div>

                @if($latestSubmission || $latestOrder)
                    <div class="member-dashboard-activity-list">
                        @if($latestSubmission)
                            <a class="member-dashboard-activity-item" href="{{ route('user.inspections.show', $latestSubmission) }}">
                                <span class="member-dashboard-activity-icon"><span class="material-symbols-outlined" aria-hidden="true">document_scanner</span></span>
                                <span class="member-dashboard-activity-copy">
                                    <strong>{{ $latestSubmission->title }}</strong>
                                    <span>{{ __('ui.dashboard_latest_inspection') }} · {{ $latestSubmission->created_at->locale(app()->getLocale())->translatedFormat('j M Y') }}</span>
                                </span>
                                <span class="member-dashboard-status">{{ __('ui.inspection_status_'.$latestSubmission->status) }}</span>
                                <span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span>
                            </a>
                        @endif

                        @if($latestOrder)
                            <a class="member-dashboard-activity-item" href="{{ route('user.orders.show', $latestOrder) }}">
                                <span class="member-dashboard-activity-icon"><span class="material-symbols-outlined" aria-hidden="true">local_mall</span></span>
                                <span class="member-dashboard-activity-copy">
                                    <strong>{{ $latestOrder->product?->localized_name ?? __('ui.dashboard_orders') }}</strong>
                                    <span>{{ __('ui.dashboard_latest_order') }} · {{ $latestOrder->created_at->locale(app()->getLocale())->translatedFormat('j M Y') }}</span>
                                </span>
                                <span class="member-dashboard-status">{{ $latestOrder->status === 'pending' && $latestOrder->approved_at ? __('ui.status_approved') : __('ui.status_'.$latestOrder->status) }}</span>
                                <span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span>
                            </a>
                        @endif
                    </div>
                    <p class="member-dashboard-activity-footnote">{{ __('ui.dashboard_activity_intro') }}</p>
                @else
                    <div class="member-dashboard-empty">
                        <span class="member-dashboard-empty-icon"><span class="material-symbols-outlined" aria-hidden="true">cycle</span></span>
                        <div>
                            <h3>{{ __('ui.dashboard_no_activity_title') }}</h3>
                            <p>{{ __('ui.dashboard_no_activity_body') }}</p>
                        </div>
                        <a href="{{ route('inspect') }}" aria-label="{{ __('ui.inspect_device') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_outward</span></a>
                    </div>
                @endif
            </section>

            <nav class="member-dashboard-panel member-dashboard-shortcuts" aria-labelledby="member-dashboard-shortcuts-title">
                <div class="member-dashboard-panel-heading">
                    <div>
                        <span class="member-dashboard-panel-kicker">{{ __('ui.dashboard_shortcuts_kicker') }}</span>
                        <h2 id="member-dashboard-shortcuts-title">{{ __('ui.dashboard_shortcuts') }}</h2>
                    </div>
                    <span class="material-symbols-outlined member-dashboard-heading-icon" aria-hidden="true">grid_view</span>
                </div>
                <div class="member-dashboard-shortcut-grid">
                    <a href="{{ route('community') }}"><span class="material-symbols-outlined" aria-hidden="true">forum</span><strong>{{ __('ui.community') }}</strong><span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span></a>
                    <a href="{{ route('user.conversations') }}"><span class="material-symbols-outlined" aria-hidden="true">chat_bubble</span><strong>{{ __('ui.messages') }}</strong><span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span></a>
                    <a href="{{ route('user.notifications') }}"><span class="material-symbols-outlined" aria-hidden="true">notifications</span><strong>{{ __('ui.notifications') }}</strong><span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span></a>
                    <a href="{{ route('user.profile.edit') }}"><span class="material-symbols-outlined" aria-hidden="true">manage_accounts</span><strong>{{ __('ui.edit_profile') }}</strong><span class="material-symbols-outlined member-dashboard-item-arrow" aria-hidden="true">arrow_outward</span></a>
                </div>
            </nav>
        </div>
    </div>
</section>
@endsection
