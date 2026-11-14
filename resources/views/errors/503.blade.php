@extends('errors.layout')

@section('title', 'Service Unavailable')
@section('code', '503')
@section('header', 'Under Scheduled Maintenance')
@section('message', 'HDS Hyderabad is currently undergoing brief maintenance to improve our delivery platform. We will be back online shortly.')

@section('actions')
    <button type="button" onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-yellow hover:bg-brand-yellow-hover text-slate-900 font-heading font-extrabold text-sm shadow-sm transition cursor-pointer">
        Check Again
    </button>
@endsection

