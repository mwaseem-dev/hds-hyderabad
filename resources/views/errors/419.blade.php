@extends('errors.layout')

@section('title', 'Page Expired')
@section('code', '419')
@section('header', 'Session Expired')
@section('message', 'Your security session has expired due to inactivity. Please refresh the page and try submitting your order or request again.')

@section('actions')
    <button type="button" onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-yellow hover:bg-brand-yellow-hover text-slate-900 font-heading font-extrabold text-sm shadow-sm transition cursor-pointer">
        🔄 Refresh & Try Again
    </button>
    <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-sky-tint hover:bg-sky-200 text-brand-sky-deep font-heading font-extrabold text-sm transition">
        Return to Home
    </a>
@endsection

