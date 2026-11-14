@extends('errors.layout')

@section('title', 'Server Error')
@section('code', '500')
@section('header', 'System Error')
@section('message', 'Our system encountered an unexpected issue while processing your request. Our technical team has been notified.')

@section('actions')
    <a href="{{ url('/') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-yellow hover:bg-brand-yellow-hover text-slate-900 font-heading font-extrabold text-sm shadow-sm transition">
        Return to Home
    </a>
    <button type="button" onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-sky-tint hover:bg-sky-200 text-brand-sky-deep font-heading font-extrabold text-sm transition cursor-pointer">
        Try Again
    </button>
@endsection

