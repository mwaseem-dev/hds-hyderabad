@extends('errors.layout')

@section('title', 'Access Forbidden')
@section('code', '403')
@section('header', 'Access Restricted')
@section('message', 'Sorry, you do not have permission to view or perform operations on this page.')

@section('actions')
    <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-yellow hover:bg-brand-yellow-hover text-slate-900 font-heading font-extrabold text-sm shadow-sm transition">
        Return to Home
    </a>
    <a href="javascript:history.back()" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-brand-sky-tint hover:bg-sky-200 text-brand-sky-deep font-heading font-extrabold text-sm transition">
        Go Back
    </a>
@endsection

