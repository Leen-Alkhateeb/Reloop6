@extends('layouts.app')
@section('title', __('admin.drop_off_hubs'))
@section('content')
<section class="admin-workspace-page admin-resource-page admin-hub-page admin-page mx-auto max-w-7xl px-4 py-8 sm:py-12" data-admin-module="hubs">
    <div class="admin-resource-heading"><div><span class="section-kicker">{{ __('admin.control') }}</span><h1>{{ __('admin.drop_off_hubs') }}</h1></div><button type="button" class="admin-resource-create" data-admin-create><span class="material-symbols-outlined" aria-hidden="true">add_location_alt</span>{{ __('admin.add_hub') }}</button></div>
    <div class="admin-resource-toolbar mt-6 grid gap-3 rounded-2xl border border-zinc-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_12rem_12rem_auto]">
        <input type="search" name="q" placeholder="{{ __('admin.search') }}" aria-label="{{ __('admin.search') }}" data-admin-search>
        <select name="active" aria-label="{{ __('admin.status') }}" data-admin-filter="active"><option value="all">{{ __('admin.all_statuses') }}</option><option value="1">{{ __('admin.active') }}</option><option value="0">{{ __('admin.inactive') }}</option></select>
        <select name="verified" aria-label="{{ __('admin.verified_hub') }}" data-admin-filter="verified"><option value="all">{{ __('admin.all') }}</option><option value="1">{{ __('admin.verified_hub') }}</option><option value="0">{{ __('admin.unverified') }}</option></select>
        <button type="button" class="rounded-xl border border-zinc-300 px-4 py-2 font-semibold" data-admin-search-button>{{ __('admin.filter') }}</button>
    </div>
    <div class="mt-3" data-admin-message role="status" aria-live="polite"></div>
    <div class="admin-resource-grid" data-admin-results aria-busy="true"></div>
    <nav class="mt-5 flex items-center justify-between gap-3" data-admin-pagination aria-label="{{ __('admin.pagination') }}"></nav>
    <dialog class="w-[calc(100%-2rem)] max-w-2xl rounded-2xl border border-zinc-200 p-0 shadow-2xl backdrop:bg-black/50" data-admin-dialog>
        <form class="space-y-4 p-5 sm:p-7" data-admin-editor>
            <div class="flex items-center justify-between gap-3"><h2 class="text-2xl font-bold" data-admin-dialog-title></h2><button type="button" class="rounded-lg border px-3 py-1.5" data-admin-cancel>{{ __('admin.cancel') }}</button></div>
            <div class="grid gap-4 sm:grid-cols-2" data-admin-form-fields></div>
            <div data-admin-form-errors class="text-sm text-red-700" role="alert"></div>
            <button type="submit" class="w-full rounded-xl bg-gray-900 px-4 py-3 font-semibold text-white" data-admin-submit>{{ __('admin.save_hub') }}</button>
        </form>
    </dialog>
</section>
@include('admin.partials.api-config')
@endsection
