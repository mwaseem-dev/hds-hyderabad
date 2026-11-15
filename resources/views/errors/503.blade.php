@extends('errors.layout')

@section('title', 'Service Unavailable')
@section('code', '503')
@section('header', 'Under Scheduled Maintenance')
@section('message', 'HDS Hyderabad is currently undergoing brief maintenance to improve our delivery platform. We will be back online shortly.')

@section('actions')
    <button type="button" onclick="window.location.reload();" class="hds-btn hds-btn-sun w-full sm:w-auto cursor-pointer">
        Check Again
    </button>
@endsection
