@extends('errors.layout')

@section('title', 'Page Expired')
@section('code', '419')
@section('header', 'Session Expired')
@section('message', 'Your security session has expired due to inactivity. Please refresh the page and try submitting your order or request again.')

@section('actions')
    <button type="button" onclick="window.location.reload();" class="hds-btn hds-btn-sun w-full sm:w-auto cursor-pointer">
        🔄 Refresh & Try Again
    </button>
    <a href="{{ route('home') }}" class="hds-btn hds-btn-white w-full sm:w-auto">
        Return to Home
    </a>
@endsection
