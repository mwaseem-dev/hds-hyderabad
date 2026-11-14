@extends('errors.layout')

@section('title', 'Page Not Found')
@section('code', '404')
@section('header', 'Page Not Found')
@section('message', 'The delivery page, shop item, or address you are looking for does not exist or has been moved.')

@section('actions')
    <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-yellow hover:bg-brand-yellow-hover text-slate-900 font-heading font-extrabold text-sm shadow-sm transition">
        Return to Home
    </a>
    <a href="{{ route('shop.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-sky-tint hover:bg-sky-200 text-brand-sky-deep font-heading font-extrabold text-sm transition">
        Browse Shop Catalog
    </a>
@endsection

