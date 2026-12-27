@extends('layouts.app')
@section('title', __('admin.categories'))
@section('content')
<section class="admin-workspace-page admin-category-page admin-page mx-auto max-w-7xl px-4 py-8 sm:py-12" data-admin-module="categories">
    <div class="admin-category-heading">
        <div class="admin-category-heading-copy"><span class="section-kicker">{{ __('admin.control') }}</span><h1>{{ __('admin.categories') }}</h1></div>
        <button type="button" class="admin-category-create" data-admin-create><span class="material-symbols-outlined" aria-hidden="true">add</span>{{ __('admin.add_category') }}</button>
    </div>
    <div class="admin-category-toolbar">
        <label class="admin-category-search"><span class="material-symbols-outlined" aria-hidden="true">search</span><input type="search" name="q" placeholder="{{ __('admin.search') }}" aria-label="{{ __('admin.search') }}" data-admin-search></label>
        <label class="admin-category-filter"><span>{{ __('admin.status') }}</span><select name="active" aria-label="{{ __('admin.status') }}" data-admin-filter="active">
            <option value="all">{{ __('admin.all_statuses') }}</option><option value="1">{{ __('admin.active') }}</option><option value="0">{{ __('admin.inactive') }}</option>
        </select></label>
        <button type="button" class="admin-category-filter-button" data-admin-search-button><span class="material-symbols-outlined" aria-hidden="true">tune</span>{{ __('admin.filter') }}</button>
    </div>
    <div class="mt-3" data-admin-message role="status" aria-live="polite"></div>
    <div class="admin-category-grid" data-admin-results aria-busy="true"></div>
    <nav class="mt-5 flex items-center justify-between gap-3" data-admin-pagination aria-label="{{ __('admin.pagination') }}"></nav>
    <dialog class="w-[calc(100%-2rem)] max-w-2xl rounded-2xl border border-zinc-200 p-0 shadow-2xl backdrop:bg-black/50" data-admin-dialog>
        <form class="space-y-4 p-5 sm:p-7" data-admin-editor>
            <div class="flex items-center justify-between gap-3"><h2 class="text-2xl font-bold" data-admin-dialog-title></h2><button type="button" class="rounded-lg border px-3 py-1.5" data-admin-cancel>{{ __('admin.cancel') }}</button></div>
            <div class="grid gap-4 sm:grid-cols-2" data-admin-form-fields></div>
            <div data-admin-form-errors class="text-sm text-red-700" role="alert"></div>
            <button type="submit" class="w-full rounded-xl bg-gray-900 px-4 py-3 font-semibold text-white" data-admin-submit>{{ __('admin.save') }}</button>
        </form>
    </dialog>
</section>
@include('admin.partials.api-config')
@endsection
