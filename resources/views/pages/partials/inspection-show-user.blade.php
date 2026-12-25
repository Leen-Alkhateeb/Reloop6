@php
    $detailDate = $submission->created_at->locale(app()->getLocale())->translatedFormat('j M Y');
    $detailTime = $submission->inspection_time?->locale(app()->getLocale())->translatedFormat('j M Y · H:i');
    $deviceName = $analysis?->detected_item ?: ($submission->device_type ?: __('ui.pending_review'));
    $deviceCondition = $analysis
        ? __('ui.inspection_condition_'.$analysis->detected_condition)
        : ($submission->condition !== 'unknown' ? __('ui.inspection_condition_'.$submission->condition) : __('ui.pending_review'));
@endphp

<main class="inspection-detail-page">
    <a href="{{ route('inspect') }}" class="inspection-back-link"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>{{ __('ui.ai_studio') }}</a>

    <header class="inspection-detail-hero">
        <div class="inspection-detail-heading">
            <span class="inspection-status-pill"><i aria-hidden="true"></i>{{ __('ui.inspection_status_'.$submission->status) }}</span>
            <h1>{{ $submission->title }}</h1>
            <div class="inspection-detail-meta">
                <span><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>{{ $detailDate }}</span>
                <span><span class="material-symbols-outlined" aria-hidden="true">tag</span>#{{ $submission->id }}</span>
                @if($detailTime)<span><span class="material-symbols-outlined" aria-hidden="true">schedule</span>{{ $detailTime }}</span>@endif
            </div>
        </div>
        <div class="inspection-detail-tools">
            @if(!$isAdmin && $submission->user_id === auth()->id() && $submission->canBeDeletedByOwner())
                <button type="button" data-inspection-delete-open data-action="{{ route('user.inspections.destroy', $submission) }}" class="inspection-delete-button"><span class="material-symbols-outlined" aria-hidden="true">delete</span>{{ __('ui.inspection_delete') }}</button>
            @endif
            <div class="inspection-timestamp"><span class="material-symbols-outlined" aria-hidden="true">history</span><div><small>{{ __('ui.inspection_time') }}</small><strong>{{ $submission->inspection_time?->locale(app()->getLocale())->translatedFormat('j M Y · H:i') ?? $detailDate }}</strong></div></div>
        </div>
    </header>

    @if(session('status'))<div class="inspection-flash" role="status"><span class="material-symbols-outlined" aria-hidden="true">check_circle</span>{{ session('status') }}</div>@endif

    <section class="inspection-value-card" aria-label="{{ __('ui.estimated_value') }}">
        <div>
            <span class="inspection-card-kicker"><span class="material-symbols-outlined" aria-hidden="true">monitoring</span>{{ __('ui.ai_estimate') }}</span>
            <h2>{{ __('ui.estimated_value') }}</h2>
            @if($submission->estimated_value !== null && $submission->status !== 'rejected')
                <p class="inspection-value-amount"><span aria-hidden="true">≈</span>{{ number_format((float) $submission->estimated_value, 0) }} <small>{{ __('ui.jod') }}</small></p>
                @if($analysis && $submission->status === 'pending_admin')<p class="inspection-value-note">{{ __('ui.ai_estimated_value_note') }}</p>@endif
            @else
                <p class="inspection-value-pending">{{ __('ui.pending_review') }}</p>
            @endif
        </div>
        <div class="inspection-value-mark" aria-hidden="true"><span class="material-symbols-outlined">recycling</span></div>
    </section>

    @if($submission->status === 'approved' && $submission->reviewed_at)
        <section class="inspection-next-step inspection-approved" aria-labelledby="inspection-approved-title">
            <div class="inspection-next-step-heading"><span class="material-symbols-outlined" aria-hidden="true">verified</span><div><span class="inspection-card-kicker">{{ __('ui.inspection_status_approved') }}</span><h2 id="inspection-approved-title">{{ __('ui.inspection_approved_title') }}</h2><p>{{ __('ui.inspection_approved_message', ['deadline' => $submission->dropoff_deadline?->locale(app()->getLocale())->translatedFormat('j M Y · H:i') ?? '—']) }}</p></div></div>
            <dl class="inspection-approval-facts">
                <div><dt>{{ __('ui.inspection_request_id') }}</dt><dd>#{{ $submission->id }}</dd></div>
                <div><dt>{{ __('ui.inspection_reviewed_at') }}</dt><dd>{{ $submission->reviewed_at->locale(app()->getLocale())->translatedFormat('j M Y · H:i') }}</dd></div>
                <div><dt>{{ __('ui.inspection_dropoff_deadline') }}</dt><dd>{{ $submission->dropoff_deadline?->locale(app()->getLocale())->translatedFormat('j M Y · H:i') ?? '—' }}</dd></div>
            </dl>
            @if($submission->collectionPoint)<p class="inspection-selected-hub"><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span><strong>{{ __('ui.inspection_selected_hub') }}</strong>{{ $submission->collectionPoint->name }} · {{ $submission->collectionPoint->city }} · {{ $submission->collectionPoint->address }}</span></p>@else<p class="inspection-selected-hub"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ __('ui.inspection_choose_nearest_hub') }}</p>@endif
            @if($dropoffExpired)<p class="inspection-deadline-alert" role="status">{{ __('ui.inspection_dropoff_deadline_expired') }}</p>@endif
            <div class="inspection-next-actions">
                @unless($dropoffExpired)<a class="inspection-primary-action" href="{{ route('locations', $submission->collection_point_id ? ['hub' => $submission->collection_point_id] : []) }}"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ __('ui.inspection_find_hub') }}</a>@endunless
                <a class="inspection-secondary-action" href="{{ route('instant-repair') }}"><span class="material-symbols-outlined" aria-hidden="true">home_repair_service</span>{{ __('ui.inspection_request_repair') }}</a>
            </div>
            <div class="inspection-service-note"><p>{{ __('ui.inspection_services_pitch') }}</p><div><a href="{{ route('marketplace') }}">{{ __('ui.marketplace') }} <span aria-hidden="true">↗</span></a><a href="{{ route('instant-repair') }}">{{ __('ui.inspection_request_repair') }} <span aria-hidden="true">↗</span></a></div></div>
        </section>
    @elseif($submission->status === 'completed' && $submission->points_awarded >= 100)
        <section class="inspection-next-step inspection-approved" aria-labelledby="inspection-visit-completed-title">
            <div class="inspection-next-step-heading"><span class="material-symbols-outlined" aria-hidden="true">verified</span><div><span class="inspection-card-kicker">{{ __('ui.inspection_status_completed') }}</span><h2 id="inspection-visit-completed-title">{{ __('ui.inspection_visit_completed_title') }}</h2><p>{{ __('ui.inspection_visit_completed_message') }}</p></div></div>
            <a class="inspection-primary-action" href="{{ route('rewards') }}"><span class="material-symbols-outlined" aria-hidden="true">eco</span>+100 {{ __('ui.points') }} · {{ __('ui.eco_wallet') }}</a>
        </section>
    @endif

    @if($submission->ai_error)
        <section class="inspection-error-card" role="alert">
            <span class="material-symbols-outlined" aria-hidden="true">warning</span><div>
                @php($aiErrorKey = 'ui.ai_scan_error_'.$submission->ai_error)
                @unless(config('services.ai.enabled'))<p>{{ __('ui.ai_temporarily_disabled') }}</p>@endunless
                @if(config('services.ai.enabled'))<p>{{ trans()->has($aiErrorKey) ? __($aiErrorKey, ['model' => config('services.ai.provider') === 'gemini' ? config('services.gemini.model') : config('services.huggingface.model')]) : __('ui.ai_scan_failed') }}</p>@endif
                @if(config('services.ai.enabled') && auth()->user()->role === 'user' && $submission->user_id === auth()->id())<form method="POST" action="{{ route('user.inspections.retry', $submission) }}">@csrf<button type="submit"><span class="material-symbols-outlined" aria-hidden="true">refresh</span>{{ __('ui.retry_ai') }}</button></form>@endif
            </div>
        </section>
    @endif

    <div class="inspection-detail-columns">
        <section class="inspection-report-card" aria-labelledby="inspection-report-title">
            <header class="inspection-section-heading"><div><span class="inspection-card-kicker">{{ __('ui.ai_estimate') }}</span><h2 id="inspection-report-title">{{ __('ui.inspection_details') }}</h2></div><span class="inspection-heading-icon material-symbols-outlined" aria-hidden="true">query_stats</span></header>
            <dl class="inspection-facts-grid">
                <div><dt>{{ __('ui.device_type') }}</dt><dd>{{ $deviceName }}</dd></div>
                <div><dt>{{ __('ui.brand_model') }}</dt><dd>{{ trim(($submission->brand ?: '').' '.($submission->model ?: '')) ?: '—' }}</dd></div>
                <div><dt>{{ __('ui.condition') }}</dt><dd>{{ $deviceCondition }}</dd></div>
                <div><dt>{{ __('ui.estimated_value') }}</dt><dd>{{ $submission->estimated_value !== null ? number_format($submission->estimated_value, 2).' '.__('ui.jod') : __('ui.pending_review') }}</dd>@if($analysis && $submission->estimated_value !== null)<small>{{ __('ui.ai_estimated_value_note') }}</small>@endif</div>
                @if($analysis)
                    <div><dt>{{ __('ui.ai_result_confidence') }}</dt><dd>{{ $analysis->confidence !== null ? number_format($analysis->confidence, 0).'%' : __('ui.ai_confidence_not_available') }}</dd></div>
                    <div><dt>{{ __('ui.ai_result_review_status') }}</dt><dd>{{ __('ui.inspection_status_'.$submission->status) }}</dd></div>
                    <div><dt>{{ __('ui.ai_suggested_points') }}</dt><dd>{{ $analysis->suggested_points }}</dd></div>
                    <div><dt>{{ __('ui.ai_recommendation') }}</dt><dd>{{ __('ui.ai_recommendation_'.$analysis->recommendation) }}</dd></div>
                @endif
            </dl>

            @if($specifications)
                <section class="inspection-specs"><h3>{{ __('ui.ai_result_specs') }}</h3>@if(is_array($specifications))<dl>@foreach($specifications as $key => $value)<div><dt>{{ is_string($key) ? str_replace('_', ' ', ucfirst($key)) : __('ui.ai_result_specs') }}</dt><dd>{{ is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}</dd></div>@endforeach</dl>@else<p>{{ $specifications }}</p>@endif</section>
            @endif
            @if($analysis)<div class="inspection-ai-summary"><span class="material-symbols-outlined" aria-hidden="true">auto_awesome</span><div><h3>{{ __('ui.ai_recommendation') }}</h3><p>{{ $analysis->summary ?: __('ui.no_summary_available') }}</p><small>{{ __('ui.ai_model_caveat') }}</small></div></div>@endif
        </section>

        <aside class="inspection-evidence-card" aria-labelledby="inspection-evidence-title">
            <header class="inspection-section-heading"><div><span class="inspection-card-kicker">{{ __('ui.ai_private_images_note') }}</span><h2 id="inspection-evidence-title">{{ __('admin.inspection_photos') }}</h2></div><span class="inspection-photo-count">{{ $submission->images->count() }}</span></header>
            @if($submission->images->isNotEmpty())
                <div class="inspection-photo-grid">
                    @foreach($submission->images as $image)
                        <a href="{{ route('user.inspection-images.show', $image) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('ui.submitted_device_photo') }}">
                            <img src="{{ route('user.inspection-images.show', $image) }}" alt="{{ __('ui.submitted_device_photo') }}" loading="lazy" decoding="async">
                            <span class="material-symbols-outlined" aria-hidden="true">open_in_full</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="inspection-no-photos"><span class="material-symbols-outlined" aria-hidden="true">image_not_supported</span><p>{{ __('ui.submitted_device_photo') }}</p></div>
            @endif
            <div class="inspection-evidence-note"><span class="material-symbols-outlined" aria-hidden="true">lock</span><p>{{ __('ui.ai_private_images_note') }}</p></div>
        </aside>
    </div>
</main>
