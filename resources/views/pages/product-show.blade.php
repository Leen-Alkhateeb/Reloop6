@extends('layouts.app')
@section('title', $product->localized_name)
@section('content')
@php
  $canInteract = auth()->check() && auth()->user()->role === 'user';
  $gallery = $product->images;
  $mainPhoto = $gallery->first();
  $conditionLabel = __('ui.condition_'.$product->condition);
  $isArabic = app()->isLocale('ar');
  $isOutOfStock = $product->status === 'sold_out' || $product->stock < 1;
@endphp

<main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
  <a href="{{ route('marketplace') }}" class="mb-5 inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 transition hover:border-lime-400 hover:text-[#1b3326]">
    <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $isArabic ? 'arrow_forward' : 'arrow_back' }}</span>{{ __('ui.marketplace') }}
  </a>

  <div class="product-detail-layout grid items-start gap-7 lg:gap-10">
    <section class="min-w-0" aria-label="{{ $isArabic ? 'صور المنتج' : 'Product photos' }}">
      <div class="overflow-hidden rounded-[1.75rem] border border-zinc-200 bg-white shadow-sm">
        @if($mainPhoto)
          <div class="product-gallery-stage relative overflow-hidden bg-[#f3f5f1]">
            <img data-product-main-image src="{{ $mainPhoto->url }}" alt="{{ $product->localized_name }}" fetchpriority="high" decoding="async" class="h-full w-full object-cover">
            <span class="absolute start-4 top-4 rounded-full border border-white/70 bg-white/90 px-3 py-1.5 text-xs font-bold text-[#34523a] shadow-sm backdrop-blur">{{ $conditionLabel }}</span>
          </div>
          @if($gallery->count() > 1)
            <div class="product-gallery-thumbnails grid gap-3 p-3 sm:p-4" aria-label="{{ $isArabic ? 'صور إضافية' : 'More product photos' }}">
              @foreach($gallery as $index => $image)
                <button type="button" data-product-thumbnail data-image-url="{{ $image->url }}" data-image-alt="{{ $product->localized_name }} — {{ $index + 1 }}" aria-label="{{ $isArabic ? 'عرض الصورة' : 'Show photo' }} {{ $index + 1 }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}" class="group aspect-square overflow-hidden rounded-xl border-2 {{ $index === 0 ? 'border-lime-500 ring-2 ring-lime-100' : 'border-transparent hover:border-lime-300' }} bg-zinc-100 transition">
                  <img src="{{ $image->url }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </button>
              @endforeach
            </div>
          @endif
        @else
          <div class="product-gallery-stage grid place-items-center bg-gradient-to-br from-lime-50 to-zinc-100 text-[#6b8b55]">
            <span class="material-symbols-outlined text-8xl" aria-hidden="true">devices</span>
          </div>
        @endif
      </div>
      <div class="product-trust-grid mt-4 grid gap-3 text-center text-xs font-semibold text-zinc-600 sm:text-sm">
        <div class="rounded-2xl border border-zinc-200 bg-white px-2 py-3"><span class="material-symbols-outlined mb-1 block text-xl text-[#6b8b55]" aria-hidden="true">verified_user</span>{{ $isArabic ? 'تم فحصه' : 'Inspected' }}</div>
        <div class="rounded-2xl border border-zinc-200 bg-white px-2 py-3"><span class="material-symbols-outlined mb-1 block text-xl text-[#6b8b55]" aria-hidden="true">recycling</span>{{ $isArabic ? 'استخدام مسؤول' : 'Reused with care' }}</div>
        <div class="rounded-2xl border border-zinc-200 bg-white px-2 py-3"><span class="material-symbols-outlined mb-1 block text-xl text-[#6b8b55]" aria-hidden="true">support_agent</span>{{ $isArabic ? 'دعم RELOOP' : 'RELOOP support' }}</div>
      </div>
    </section>

    <section class="min-w-0 rounded-[1.75rem] border border-zinc-200 bg-white p-5 shadow-sm sm:p-7 lg:sticky lg:top-24">
      <div class="flex flex-wrap items-center gap-2 text-xs font-bold tracking-wide text-[#66843f] sm:text-sm">
        <span class="rounded-full bg-lime-50 px-3 py-1.5">{{ $conditionLabel }}</span>
        @if($product->category)<span class="rounded-full bg-zinc-100 px-3 py-1.5 text-zinc-600">{{ $product->category->localized_name }}</span>@endif
        @if($isOutOfStock)<span class="product-out-stock-pill"><span class="material-symbols-outlined" aria-hidden="true">remove_shopping_cart</span>{{ __('ui.listing_out_of_stock') }}</span>@endif
      </div>
      <h1 class="mt-4 text-3xl font-extrabold leading-tight text-[#18251f] sm:text-4xl">{{ $product->localized_name }}</h1>
      <p class="mt-4 text-xs font-extrabold uppercase tracking-[.16em] text-[#6c8a40]">{{ $isArabic ? 'الوصف وملاحظات الحالة' : 'Description and condition notes' }}</p>
      <p class="mt-2 text-base leading-7 text-zinc-600 sm:text-lg">{{ $product->localized_description }}</p>

      <div class="mt-5 flex flex-wrap items-end justify-between gap-3 border-b border-zinc-100 pb-5">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">{{ $isArabic ? 'السعر' : 'Price' }}</p>
          <strong class="mt-1 block text-3xl font-extrabold tracking-tight text-[#18251f] sm:text-4xl">{{ number_format($product->price, 2) }} <span class="text-xl">{{ __('ui.jod') }}</span></strong>
        </div>
        <p class="text-sm font-semibold text-zinc-600">{{ __('ui.listed_by_reloop') }}</p>
      </div>

      <div class="mt-5 rounded-2xl bg-[#f6f9f0] p-4 sm:p-5">
        <h2 class="font-bold text-[#1b3326]">{{ $isArabic ? 'تفاصيل الحالة' : 'Condition details' }}</h2>
        <div class="mt-3">
          <p class="font-semibold text-zinc-800">{{ $conditionLabel }} · {{ $isArabic ? 'الدرجة' : 'Grade' }} {{ $product->grade }}</p>
          <p class="mt-1 text-sm leading-6 text-zinc-600">{{ $isArabic ? 'راجع الوصف أعلاه لملاحظات الاستخدام وأي عيوب موضحة.' : 'See the description above for wear and any listed defects.' }}</p>
        </div>
      </div>

      <div class="mt-5 rounded-2xl border border-zinc-200 p-4 sm:p-5">
        <h2 class="font-bold text-[#1b3326]">{{ __('ui.purchase_process') }}</h2>
        <ol class="product-purchase-steps mt-3 grid gap-3 text-sm">
          @foreach([['add_shopping_cart','ui.purchase_step_cart'],['receipt_long','ui.purchase_step_review'],['support_agent','ui.purchase_step_admin']] as $index => [$icon,$step])
            <li class="flex items-center gap-2.5 text-zinc-600"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-lime-100 text-[#1b3326]"><span class="material-symbols-outlined text-base" aria-hidden="true">{{ $icon }}</span></span><span><b class="me-1 text-zinc-900">{{ $index + 1 }}.</b>{{ __($step) }}</span></li>
          @endforeach
        </ol>
      </div>

      @if($canInteract)
        @if($product->seller_id !== auth()->id())
          @if(!$isOutOfStock && $product->status === 'available')
            <form method="POST" action="{{ route('user.cart.store', $product) }}" class="mt-5">
              @csrf
              <label class="mb-3 flex items-center justify-between gap-3 rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-semibold"><span>{{ __('ui.cart_quantity') }} <span class="font-normal text-zinc-500">({{ $product->stock }} {{ $isArabic ? 'متوفر' : 'available' }})</span></span><input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="w-20 rounded-xl border-zinc-300 bg-white text-center text-base font-bold"></label>
              <button type="submit" class="inline-flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-[#17231e] px-5 py-3 text-base font-bold text-white shadow-sm transition hover:bg-[#2b4435] focus:outline-none focus:ring-4 focus:ring-lime-200"><span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>{{ __('ui.add_to_cart') }}</button>
            </form>
          @else
            <div class="product-out-stock-panel mt-5" role="status"><span class="material-symbols-outlined" aria-hidden="true">inventory_2</span><div><strong>{{ __('ui.listing_out_of_stock') }}</strong><p>{{ __('ui.listing_out_of_stock_note') }}</p></div></div>
          @endif
        @else
          <p class="mt-5 rounded-2xl bg-lime-50 p-4 text-sm font-semibold text-[#1b3326]">{{ __('ui.your_listing') }}</p>
        @endif
      @elseif($isOutOfStock)
        <div class="product-out-stock-panel mt-5" role="status"><span class="material-symbols-outlined" aria-hidden="true">inventory_2</span><div><strong>{{ __('ui.listing_out_of_stock') }}</strong><p>{{ __('ui.listing_out_of_stock_note') }}</p></div></div>
      @elseif(!auth()->check())
        <a href="{{ route('login') }}" class="mt-5 inline-flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-[#17231e] px-5 py-3 font-bold text-white hover:bg-[#2b4435]"><span class="material-symbols-outlined" aria-hidden="true">login</span>{{ __('ui.login_purchase') }}</a>
      @endif
    </section>
  </div>

  @if($lowerPricedProducts->isNotEmpty())
    <section class="mt-12 sm:mt-16" aria-labelledby="lower-priced-heading">
      <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-zinc-200 pb-4">
        <div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#6c8a40]">{{ $isArabic ? 'خيارات أوفر' : 'Good finds, lower prices' }}</p><h2 id="lower-priced-heading" class="mt-1 text-2xl font-extrabold text-[#18251f] sm:text-3xl">{{ $isArabic ? 'أجهزة مشابهة بسعر أقل' : 'Similar devices for less' }}</h2></div>
        <a href="{{ route('marketplace') }}" class="inline-flex items-center gap-1 text-sm font-bold text-[#365738] hover:underline">{{ $isArabic ? 'كل الأجهزة' : 'Browse all devices' }}<span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $isArabic ? 'arrow_back' : 'arrow_forward' }}</span></a>
      </div>
      <div class="product-alt-grid grid gap-4">
        @foreach($lowerPricedProducts as $alternative)
          <a href="{{ route('marketplace.product', $alternative) }}" class="product-alt-card group overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-lime-400 hover:shadow-lg">
            <div class="product-alt-stage relative overflow-hidden bg-zinc-100">
              @if($alternative->primaryImage)<img src="{{ $alternative->primaryImage->url }}" alt="{{ $alternative->localized_name }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@else<div class="grid h-full place-items-center text-[#78905f]"><span class="material-symbols-outlined text-6xl" aria-hidden="true">devices</span></div>@endif
              <span class="absolute start-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-[#315238] shadow-sm">{{ __('ui.condition_'.$alternative->condition) }}</span>
            </div>
            <div class="product-alt-info p-4"><p class="text-xs font-semibold text-zinc-500">{{ $alternative->category?->localized_name }}</p><h3 class="product-alt-title mt-1 min-h-12 font-bold leading-6 text-[#1b2b22]">{{ $alternative->localized_name }}</h3><p class="product-alt-description mt-2 min-h-10 text-sm leading-5 text-zinc-600">{{ $alternative->localized_description }}</p><div class="product-alt-footer mt-4 flex items-center justify-between gap-2 border-t border-zinc-100 pt-3"><strong class="text-lg font-extrabold text-[#1b3326]">{{ number_format($alternative->price, 2) }} <span class="text-xs">{{ __('ui.jod') }}</span></strong><span class="inline-flex items-center gap-1 text-xs font-bold text-[#547340]">{{ $isArabic ? 'شاهد الجهاز' : 'View device' }}<span class="material-symbols-outlined text-base" aria-hidden="true">{{ $isArabic ? 'chevron_left' : 'chevron_right' }}</span></span></div></div>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  <section id="listing-comments" class="mt-12 rounded-[1.75rem] border border-zinc-200 bg-white p-5 shadow-sm sm:mt-16 sm:p-7">
    <h2 class="text-xl font-extrabold text-[#18251f] sm:text-2xl">{{ __('ui.listing_discussion') }} <span class="text-base font-semibold text-zinc-500">({{ $product->comments->count() }})</span></h2>
    @forelse($product->comments as $comment)
      <div class="mt-4 rounded-2xl bg-zinc-50 p-4"><div class="flex items-start gap-3"><x-user-avatar :user="$comment->user" size="h-9 w-9" text-size="text-xs" /><div class="min-w-0"><a class="text-sm font-bold underline" href="{{ route('community.member', $comment->user) }}">{{ $comment->user->name }}</a><time class="ms-2 text-xs text-zinc-500">{{ $comment->created_at->diffForHumans() }}</time><p class="mt-1 text-sm leading-6">{{ $comment->body }}</p></div></div>
        @foreach($comment->replies as $reply)<div class="ms-5 mt-3 flex items-start gap-2 border-s-2 border-lime-300 ps-3 text-sm"><x-user-avatar :user="$reply->user" size="h-7 w-7" text-size="text-xs" /><p><a class="font-bold underline" href="{{ route('community.member', $reply->user) }}">{{ $reply->user->name }}</a>: {{ $reply->body }}</p></div>@endforeach
        @if($canInteract)<form method="POST" action="{{ route('user.products.comments.store', $product) }}" class="mt-3 flex gap-2">@csrf<input type="hidden" name="parent_comment_id" value="{{ $comment->id }}"><input name="body" required maxlength="1000" placeholder="{{ __('ui.reply_placeholder') }}" class="min-w-0 flex-1 rounded-xl border-zinc-300 text-sm"><button class="rounded-xl px-3 text-sm font-bold text-[#365738] hover:bg-lime-50">{{ __('ui.reply') }}</button></form>@endif
      </div>
    @empty
      <p class="mt-4 rounded-2xl bg-zinc-50 p-4 text-sm text-zinc-500">{{ $isArabic ? 'ما في تعليقات لحد الآن. ابدأ النقاش بسؤال عن الجهاز.' : 'No comments yet. Start the conversation with a question about this device.' }}</p>
    @endforelse
    @if($errors->has('body'))<p role="alert" class="mt-4 rounded-xl border border-red-300 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first('body') }}</p>@endif
    @if($canInteract)<form method="POST" action="{{ route('user.products.comments.store', $product) }}" class="mt-4 flex flex-col gap-2 sm:flex-row">@csrf<input name="body" required maxlength="1000" placeholder="{{ __('ui.ask_comment') }}" class="min-w-0 flex-1 rounded-xl border-zinc-300"><button class="rounded-xl bg-[#17231e] px-5 py-3 font-bold text-white hover:bg-[#2b4435]">{{ __('ui.send') }}</button></form>
      <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-zinc-600 underline">{{ __('ui.report_listing') }}</summary><form method="POST" action="{{ route('user.products.reports', $product) }}" class="mt-2 flex flex-col gap-2 sm:flex-row">@csrf<input name="reason" required maxlength="500" placeholder="{{ __('ui.report_reason') }}" class="min-w-0 flex-1 rounded-xl border px-3 py-2"><button class="rounded-xl border px-4 py-2 text-sm font-semibold">{{ __('ui.send') }}</button></form></details>
    @elseif(!auth()->check())<p class="mt-4 text-sm text-zinc-600"><a href="{{ route('login') }}" class="font-bold underline">{{ __('ui.login') }}</a> · {{ __('ui.login_to_listing') }}</p>@endif
  </section>
</main>

@if($gallery->count() > 1)
<script>
  document.querySelectorAll('[data-product-thumbnail]').forEach((button) => {
    button.addEventListener('click', () => {
      const main = document.querySelector('[data-product-main-image]');
      if (!main) return;
      main.src = button.dataset.imageUrl;
      main.alt = button.dataset.imageAlt || main.alt;
      document.querySelectorAll('[data-product-thumbnail]').forEach((thumbnail) => {
        const selected = thumbnail === button;
        thumbnail.setAttribute('aria-pressed', selected ? 'true' : 'false');
        thumbnail.classList.toggle('border-lime-500', selected);
        thumbnail.classList.toggle('ring-2', selected);
        thumbnail.classList.toggle('ring-lime-100', selected);
        thumbnail.classList.toggle('border-transparent', !selected);
      });
    });
  });
</script>
@endif
@endsection
