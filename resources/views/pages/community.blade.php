@extends('layouts.app')
@section('title', __('ui.community'))
@push('head')
<link rel="stylesheet" href="{{ asset('css/showcase.css') }}?v={{ filemtime(public_path('css/showcase.css')) }}">
<link rel="stylesheet" href="{{ asset('css/community-hero.css') }}?v={{ filemtime(public_path('css/community-hero.css')) }}">
@endpush
@section('content')
@php($canInteract = auth()->check() && auth()->user()->role === 'user')
<main class="reviews-community mx-auto max-w-7xl px-4 py-8 lg:px-6 lg:py-12">
    <header class="reviews-community-hero">
        <div class="reviews-community-heading">
            <span class="reviews-community-eyebrow"><span class="material-symbols-outlined" aria-hidden="true">forum</span> RELOOP / {{ __('ui.community') }}</span>
            <h1>{{ __('ui.community_ratings_title') }}</h1>
            <p>{{ __('ui.community_ratings_intro') }}</p>
        </div>
        <a class="reviews-inbox-link" href="{{ $canInteract ? route('user.conversations') : route('login') }}"><span class="material-symbols-outlined" aria-hidden="true">chat</span>{{ __('ui.messages') }}@if($canInteract)<span>{{ $conversations->count() }}</span>@endif</a>
        <div class="reviews-hero-count"><strong><x-count-up :value="$posts->total()" /></strong><span>{{ __('ui.service_reviews') }}</span></div>
    </header>

    @if(session('status'))<div role="status" class="reviews-flash">{{ session('status') }}</div>@endif
    @if($errors->any())<div role="alert" class="reviews-flash is-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

    @if($canInteract)
        <details class="reviews-compose">
            <summary><span class="material-symbols-outlined" aria-hidden="true">rate_review</span>{{ __('ui.publish_service_review') }}<span class="material-symbols-outlined reviews-compose-arrow" aria-hidden="true">expand_more</span></summary>
            <form method="POST" action="{{ route('user.community.posts.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="reviews-compose-fields">
                    <input type="hidden" name="service" value="marketplace">
                    <input type="hidden" name="rating" value="5">
                    <label>{{ __('ui.device_name') }}
                        <select name="product_id">
                            <option value="">{{ $reviewProducts->isNotEmpty() ? __('ui.choose_device') : __('ui.no_devices_to_select') }}</option>
                            @foreach($reviewProducts as $reviewProduct)
                                <option value="{{ $reviewProduct->id }}" title="{{ $reviewProduct->localized_name }}" @selected((int) old('product_id') === $reviewProduct->id)>{{ $reviewProduct->localized_name }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label class="reviews-compose-text"><span class="sr-only">{{ __('ui.share_service_review') }}</span><textarea name="body" rows="3" maxlength="2000" required placeholder="{{ __('ui.share_service_review') }}">{{ old('body') }}</textarea></label>
                <label class="reviews-compose-photo">
                    <span class="material-symbols-outlined" aria-hidden="true">add_photo_alternate</span>
                    <span>{{ __('ui.add_review_photo') }}</span>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-review-photo-input>
                </label>
                <p class="reviews-compose-photo-help" data-review-photo-feedback>{{ __('ui.review_photo_help') }}</p>
                <div class="reviews-compose-photo-preview" data-review-photo-preview hidden></div>
                <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">send</span>{{ __('ui.publish_service_review') }}</button>
            </form>
        </details>
    @endif

    <section class="reviews-wall" aria-labelledby="reviews-wall-title">
        <div class="reviews-wall-heading"><div><span>{{ __('ui.community_feed') }}</span><h2 id="reviews-wall-title">{{ __('ui.service_reviews') }}</h2></div><span>{{ $posts->firstItem() ?? 0 }}–{{ $posts->lastItem() ?? 0 }} / {{ $posts->total() }}</span></div>
        <div class="reviews-card-grid" data-lazy-list="community-reviews" aria-busy="false">
            @forelse($posts as $post)
                @php($friendship = $friendshipStatuses->get($post->user_id))
                @php($hasListing = (bool) $post->product)
                <article class="review-tile" id="post-{{ $post->id }}" role="link" tabindex="0" data-member-url="{{ route('community.member',$post->user) }}" aria-label="{{ __('ui.member') }}: {{ $post->user->display_name }}">
                    <div class="review-tile-product" aria-hidden="true">
                        @if($post->image_path)<img src="{{ filter_var($post->image_path, FILTER_VALIDATE_URL) ? $post->image_path : (str_starts_with($post->image_path, 'images/') ? asset($post->image_path) : asset('storage/'.$post->image_path)) }}" alt="{{ $post->localized_body }}" decoding="async" onerror="this.remove();this.closest('.review-tile-product')?.classList.add('is-image-missing')">@elseif($post->product?->primaryImage)<img src="{{ $post->product->primaryImage->url }}" alt="{{ $post->product->localized_name }}" decoding="async" onerror="this.remove();this.closest('.review-tile-product')?.classList.add('is-image-missing')">@else<div class="review-product-placeholder"><span class="material-symbols-outlined" aria-hidden="true">devices</span></div>@endif
                        <span class="review-product-label"><small>{{ $post->product?->category?->localized_name ?? __('ui.marketplace') }}</small><strong>{{ $post->product?->localized_name ?? __('ui.community') }}</strong></span>
                        <span class="review-product-arrow material-symbols-outlined" aria-hidden="true">arrow_outward</span>
                    </div>
                    <div class="review-tile-body">
                        <div class="review-author-row">
                            <x-user-avatar :user="$post->user" size="h-11 w-11" />
                            <div class="review-author-copy"><a href="{{ route('community.member',$post->user) }}">{{ $post->user->display_name }}</a><time datetime="{{ $post->created_at->toIso8601String() }}"><span class="material-symbols-outlined" aria-hidden="true">schedule</span>{{ $post->created_at->format('d/m/Y') }} &middot; {{ $post->created_at->format('H:i') }}</time></div>
                            <span class="review-service-tag">{{ $hasListing ? __('ui.marketplace') : __('ui.service_reviews') }}</span>
                        </div>
                        <div class="review-post-comment-label"><span class="material-symbols-outlined" aria-hidden="true">chat_bubble</span>{{ __('ui.community_post_comment') }}</div>
                        <p class="review-tile-quote">{{ $post->localized_body }}</p>
                        @if($post->comments_count > 0 || $canInteract)
                            <details class="review-comments"><summary><span class="material-symbols-outlined" aria-hidden="true">chat_bubble</span><span data-comment-count>{{ __('ui.comments', ['count' => $post->comments_count]) }}</span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                                @foreach($post->comments as $comment)<div class="review-comment-row"><x-user-avatar :user="$comment->user" size="h-8 w-8" text-size="text-xs" /><div><a href="{{ route('community.member',$comment->user) }}">{{ $comment->user->display_name }}</a><p>{{ $comment->body }}</p></div>@if(auth()->id() === $comment->user_id)<form method="POST" action="{{ route('user.community.comments.destroy',$comment) }}" class="review-delete-form" data-confirm-message="{{ __('ui.confirm_delete_comment') }}">@csrf @method('DELETE')<button type="submit" class="review-delete" aria-label="{{ __('ui.delete_own') }}" title="{{ __('ui.delete_own') }}"><span class="material-symbols-outlined" aria-hidden="true">delete</span></button></form>@endif</div>@endforeach
                                @if($canInteract)<form method="POST" action="{{ route('user.community.comments.store',$post) }}" class="review-comment-form" data-community-comment-form data-confirm-delete="{{ __('ui.confirm_delete_comment') }}">@csrf<input name="body" maxlength="1000" required placeholder="{{ __('ui.comment_placeholder') }}"><button type="submit" aria-label="{{ __('ui.send') }}"><span class="material-symbols-outlined" aria-hidden="true">send</span></button><span class="hidden basis-full text-xs text-red-700" data-comment-feedback role="status" aria-live="polite"></span></form>@endif
                            </details>
                        @endif
                        <footer class="review-tile-actions">
                            <a href="{{ route('community.member',$post->user) }}" class="review-profile-link">{{ __('ui.member') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_outward</span></a>
                            @if($canInteract && auth()->id() !== $post->user_id)
                                @if($friendship?->status === 'accepted')<a class="review-friend-action is-friend" href="{{ route('user.community.contact',$post->user) }}"><span class="material-symbols-outlined" aria-hidden="true">chat</span>{{ __('ui.start_chat') }}</a>
                                @elseif($friendship?->status === 'pending')<a class="review-friend-action is-friend" href="{{ route('user.community.contact',$post->user) }}"><span class="material-symbols-outlined" aria-hidden="true">chat</span>{{ __('ui.start_chat') }}</a><span class="review-friend-state {{ $friendship->requester_id === auth()->id() ? 'is-sent' : 'is-pending' }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $friendship->requester_id === auth()->id() ? 'schedule' : 'mark_email_unread' }}</span>{{ $friendship->requester_id === auth()->id() ? __('ui.friend_request_sent') : __('ui.friend_request_pending') }}</span>
                                @else<form method="POST" action="{{ route('user.friends.store') }}" data-friend-request-form>@csrf<input type="hidden" name="recipient_id" value="{{ $post->user_id }}"><button class="review-friend-action" type="submit" data-friend-request-submit><span class="material-symbols-outlined" aria-hidden="true">person_add</span>{{ __('ui.add_friend') }}</button><span class="review-friend-feedback" role="status" aria-live="polite" hidden></span></form>@endif
                            @endif
                            @if(auth()->id() === $post->user_id)<form method="POST" action="{{ route('user.community.posts.destroy',$post) }}" class="review-delete-form" data-confirm-message="{{ __('ui.confirm_delete_post') }}">@csrf @method('DELETE')<button type="submit" class="review-delete"><span class="material-symbols-outlined" aria-hidden="true">delete</span>{{ __('ui.delete_own') }}</button></form>@endif
                        </footer>
                    </div>
                </article>
            @empty
                <div class="reviews-empty"><span class="material-symbols-outlined" aria-hidden="true">forum</span><h3>{{ __('ui.no_service_reviews') }}</h3><p>{{ __('ui.first_service_review') }}</p></div>
            @endforelse
        </div>
        @if($posts->hasPages())<div class="reviews-pagination" data-lazy-pagination="community-reviews">{{ $posts->links() }}</div>@endif
    </section>
</main>
@include('components.community-delete-confirmation')
@endsection
@push('scripts')
<script>
(() => {
    document.querySelectorAll('.reviews-community .review-tile[data-member-url]').forEach((card) => {
        card.addEventListener('click', (event) => {
            if (event.target.closest('a, button, input, textarea, select, summary, form, details')) return;
            window.location.assign(card.dataset.memberUrl);
        });
        card.addEventListener('keydown', (event) => {
            if (event.target !== card || !['Enter', ' '].includes(event.key)) return;
            event.preventDefault();
            window.location.assign(card.dataset.memberUrl);
        });
    });

    const input = document.querySelector('[data-review-photo-input]');
    const feedback = document.querySelector('[data-review-photo-feedback]');
    const preview = document.querySelector('[data-review-photo-preview]');
    if (!input || !feedback || !preview) return;

    let previewUrl = null;
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        preview.replaceChildren();
        preview.hidden = true;
        feedback.textContent = @json(__('ui.review_photo_help'));
        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
            feedback.textContent = @json(__('ui.review_photo_invalid'));
            input.value = '';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        const image = document.createElement('img');
        image.src = previewUrl;
        image.alt = '';
        const name = document.createElement('span');
        name.textContent = file.name;
        preview.append(image, name);
        preview.hidden = false;
        feedback.textContent = '';
    });
})();
</script>
@endpush
