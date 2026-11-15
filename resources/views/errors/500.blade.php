@extends('errors.layout')

@section('title', 'Server Error')
@section('code', '500')
@section('header', 'System Error')
@section('message', 'Our system encountered an unexpected issue while processing your request. Our technical team has been notified.')

@section('actions')
    <a href="{{ url('/') }}" class="hds-btn hds-btn-sun w-full sm:w-auto">
        Return to Home
    </a>
    <button type="button" onclick="window.location.reload();" class="hds-btn hds-btn-white w-full sm:w-auto cursor-pointer">
        Try Again
    </button>
@endsection
