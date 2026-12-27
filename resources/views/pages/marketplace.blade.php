@extends('layouts.app')
@section('title', __('ui.marketplace'))
@push('head')
<link rel="stylesheet" href="{{ asset('css/showcase.css') }}?v={{ filemtime(public_path('css/showcase.css')) }}">
<link rel="stylesheet" href="{{ asset('css/marketplace-cards.css') }}?v={{ filemtime(public_path('css/marketplace-cards.css')) }}">
@endpush
@section('content')
@php($marketplaceEmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1&to='.rawurlencode(config('app.support_email')).'&su='.rawurlencode(app()->isLocale('ar') ? 'استفسار عن بيع جهاز' : 'Device sale inquiry'))
@php($canAddToCart = auth()->check() && auth()->user()->role === 'user')
<section class="marketplace-page mx-auto max-w-7xl px-4 py-8 lg:px-6 lg:py-12">
    <x-page-hero class="marketplace-hero">
        <x-orbit-rings />
        <div class="marketplace-hero-copy">
            <h1>{{ __('ui.marketplace') }}</h1>
            <p class="marketplace-hero-intro">{{ __('ui.marketplace_intro') }}</p>
            <div class="marketplace-hero-actions">
                <div class="marketplace-hero-meta"><span class="marketplace-live-dot" aria-hidden="true"></span><strong class="marketplace-count-number">{{ number_format($products?->total() ?? 0) }}</strong><span class="marketplace-count-label">{{ __('ui.available_devices_label') }}</span></div>
                <a href="#marketplace-listings" class="marketplace-browse-link"><span>{{ __('ui.browse_devices') }}</span><span class="material-symbols-outlined" aria-hidden="true">arrow_downward</span></a>
            </div>
        </div>
        <div class="marketplace-hero-art" aria-hidden="true">
            <div class="marketplace-art-orbit orbit-one"></div>
            <div class="marketplace-art-orbit orbit-two"></div>
            <x-floating-card icon="smartphone" class="art-device art-phone" />
            <x-floating-card icon="laptop_mac" class="art-device art-laptop" />
            <x-floating-card icon="recycling" class="art-cycle" />
            <span class="marketplace-art-dot dot-one"></span><span class="marketplace-art-dot dot-two"></span>
        </div>
    </x-page-hero>

    <div class="marketplace-toolbar" id="marketplace-listings">
        <aside class="flex w-full flex-col gap-3 rounded-2xl border border-lime-200 bg-lime-50 p-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <div class="min-w-0">
                <h2 class="font-bold text-gray-900">{{ __('ui.marketplace_sell_title') }}</h2>
                <p class="mt-1 text-sm leading-6 text-zinc-700">{{ __('ui.marketplace_sell_intro') }}</p>
                <p class="mt-1 text-xs leading-5 text-zinc-600">{{ __('ui.marketplace_sell_condition') }}</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ $marketplaceEmailUrl }}" target="_blank" rel="noopener noreferrer" class="marketplace-sell-email inline-flex min-h-10 items-center gap-2 rounded-xl border px-3 py-2 text-sm font-semibold transition-colors">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">mail</span>{{ __('ui.marketplace_contact_email',['email'=>config('app.support_email')]) }}
                </a>
                <a href="{{ route('inspect') }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">auto_awesome</span>{{ __('ui.marketplace_use_ai_studio') }}
                </a>
            </div>
        </aside>
    </div>

    <form id="marketplace-filter" class="marketplace-filter" method="GET" action="{{ route('marketplace') }}">
        <label class="marketplace-search-field"><span class="material-symbols-outlined" aria-hidden="true">search</span><input name="search" value="{{ request('search') }}" placeholder="{{ __('ui.search_devices') }}" aria-label="{{ __('ui.search_devices') }}"></label>
        <select name="category" aria-label="{{ __('ui.category') }}">
            <option value="">{{ __('ui.all_types') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->localized_name }}</option>
            @endforeach
        </select>
        <select name="condition" aria-label="{{ __('ui.condition') }}">
            <option value="">{{ __('ui.all_conditions') }}</option>
            @foreach(['new', 'excellent', 'good', 'fair', 'poor'] as $condition)
                <option value="{{ $condition }}" @selected(request('condition') == $condition)>{{ __('ui.condition_'.$condition) }}</option>
            @endforeach
        </select>
        <div class="marketplace-price-fields">
            <input type="number" name="min_price" min="0" value="{{ request('min_price') }}" placeholder="{{ __('ui.min') }}" aria-label="{{ __('ui.min') }}">
            <span aria-hidden="true">—</span>
            <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="{{ __('ui.max') }}" aria-label="{{ __('ui.max') }}">
        </div>
        <button class="marketplace-filter-submit" type="submit"><span class="material-symbols-outlined" aria-hidden="true">tune</span>{{ __('ui.apply_filters') }}</button>
    </form>

    @if($loadError ?? false)
        <div class="marketplace-load-error mt-7 rounded-2xl border border-red-200 bg-red-50 p-6 sm:p-8" role="alert">
            <span class="material-symbols-outlined text-3xl text-red-700" aria-hidden="true">cloud_off</span>
            <h2 class="mt-3 text-xl font-bold text-red-950">{{ __('ui.marketplace_load_error_title') }}</h2>
            <p class="mt-2 text-sm text-red-900">{{ __('ui.marketplace_load_error_text') }}</p>
            <a href="{{ request()->fullUrl() }}" class="mt-5 inline-flex rounded-xl bg-gray-900 px-4 py-2.5 font-semibold text-white">{{ __('ui.retry') }}</a>
        </div>
    @elseif($products->isNotEmpty())
        @php($marketplaceCardCopy = app()->isLocale('ar') ? [
            'Portable Power Bank' => 'بطارية متنقلة مفحوصة بسعة موثوقة، مناسبة لشحن الهاتف أثناء التنقل.',
            'Compact Travel Battery' => 'باور بانك صغير بمنفذ USB-C لشحن الهاتف أو الجهاز اللوحي أثناء السفر.',
            'Renewed Smartphone' => 'هاتف مُجدّد مفحوص بالكامل، بشاشة واضحة وبطارية بحالة ممتازة وجاهز للاستخدام اليومي.',
            'Refurbished Laptop' => 'حاسوب محمول مُجدّد ومختبر، مناسب للدراسة والعمل اليومي مع أداء موثوق.',
            'Second-Life Tablet' => 'جهاز لوحي خفيف ونظيف، مناسب للقراءة والتصفح ومتابعة الدراسة.',
            'Wireless Headphones' => 'سماعات لاسلكية نظيفة ومختبرة، مناسبة للموسيقى والمكالمات اليومية.',
        ] : [
            'Portable Power Bank' => 'Reliable portable power, tested and ready to keep your phone charged through busy days and travel.',
            'Compact Travel Battery' => 'A compact USB-C power bank for topping up your phone or tablet while you are on the move.',
            'Renewed Smartphone' => 'Carefully checked with a clear display and excellent battery health, ready for everyday calls, photos and apps.',
            'Refurbished Laptop' => 'A dependable renewed laptop for classes, home projects and everyday work, inspected before listing.',
            'Second-Life Tablet' => 'A clean, lightweight tablet for reading, browsing and keeping notes in one easy-to-carry device.',
            'Wireless Headphones' => 'Tested wireless headphones for music, calls and focused listening throughout the day.',
        ])
        <div class="rl-shelf" data-lazy-list="marketplace" aria-busy="false">
            @foreach($products as $product)
                @php($productOutOfStock = $product->status === 'sold_out' || $product->stock < 1)
                <x-reveal-on-scroll as="article" class="marketplace-product-card" style="animation-delay: {{ min($loop->index, 8) * 45 }}ms">
                    <div class="marketplace-image-shell" data-marketplace-image data-error-label="{{ __('ui.image_unavailable') }}">
                        @if($product->primaryImage)
                            <a class="marketplace-image-link" href="{{ route('marketplace.product', $product) }}" aria-label="{{ $product->localized_name }}">
                                <span class="marketplace-image-skeleton" aria-hidden="true"></span>
                                <img src="{{ $product->primaryImage->url }}" data-original-src="{{ $product->primaryImage->url }}" alt="{{ $product->localized_name }}" class="marketplace-product-photo" decoding="async">
                                <span class="marketplace-image-error" hidden><span class="material-symbols-outlined" aria-hidden="true">broken_image</span><span>{{ __('ui.image_unavailable') }}</span></span>
                            </a>
                            <button type="button" class="marketplace-image-retry" data-image-retry hidden>{{ __('ui.retry_image') }}</button>
                        @else
                            <a class="marketplace-image-link marketplace-image-empty" href="{{ route('marketplace.product', $product) }}" aria-label="{{ $product->localized_name }}"><span class="material-symbols-outlined" aria-hidden="true">devices</span></a>
                        @endif
                        <span class="marketplace-condition">{{ __('ui.condition_'.$product->condition) }}</span>
                        @if($productOutOfStock)<span class="marketplace-out-of-stock"><span class="material-symbols-outlined" aria-hidden="true">remove_shopping_cart</span>{{ __('ui.listing_out_of_stock') }}</span>@endif
                    </div>
                    <div class="marketplace-product-info">
                        <p class="marketplace-product-category"><span class="material-symbols-outlined" aria-hidden="true">devices</span>{{ $product->category?->localized_name ?? __('ui.marketplace') }}</p>
                        <h3><a href="{{ route('marketplace.product', $product) }}">{{ $product->localized_name }}</a></h3>
                        <p class="marketplace-card-description">{{ $marketplaceCardCopy[$product->name_en] ?? $product->localized_description }}</p>
                        <p class="marketplace-seller"><span class="marketplace-seller-icon material-symbols-outlined" aria-hidden="true">storefront</span><span>{{ __('ui.listed_by_reloop') }}</span></p>
                        <div class="marketplace-product-bottom">
                            <div class="marketplace-price-block"><span>{{ __('ui.price') }}</span><strong>{{ number_format($product->price, 2) }} <small>{{ __('ui.jod') }}</small></strong></div>
                            <div class="marketplace-card-actions">
                                <a class="marketplace-card-arrow" href="{{ route('marketplace.product', $product) }}"><span>{{ __('ui.view_device') }}</span><span class="material-symbols-outlined" aria-hidden="true">arrow_outward</span></a>
                                @if($canAddToCart && $product->seller_id !== auth()->id() && $product->status === 'available' && $product->stock > 0)
                                    <form method="POST" action="{{ route('user.cart.store',$product) }}">@csrf<input type="hidden" name="quantity" value="1"><button class="marketplace-add-cart" type="submit"><span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>{{ __('ui.add_to_cart') }}</button></form>
                                @elseif(!auth()->check())
                                    <a class="marketplace-add-cart" href="{{ route('login') }}"><span class="material-symbols-outlined" aria-hidden="true">login</span>{{ __('ui.login_purchase') }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-reveal-on-scroll>
            @endforeach
        </div>
        <div class="mt-7" data-lazy-pagination="marketplace">{{ $products->links() }}</div>
    @else
        <div class="marketplace-empty-state"><span class="material-symbols-outlined" aria-hidden="true">devices</span><p>{{ request()->hasAny(['search', 'category', 'condition', 'min_price', 'max_price']) ? __('ui.no_matching_devices') : __('ui.marketplace_empty') }}</p></div>
    @endif
</section>
@push('scripts')
<script>
document.querySelectorAll('#marketplace-filter input, #marketplace-filter select').forEach(function (control) {
    control.addEventListener('change', function () {
        this.closest('form').classList.add('is-filtering');
    });
});
</script>
@endpush
@endsection
