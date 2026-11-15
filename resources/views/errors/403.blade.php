@extends('errors.layout')

@section('title', 'Access Forbidden')
@section('code', '403')
@section('header', 'Access Restricted')
@section('message', 'Sorry, you do not have permission to view or perform operations on this page.')

@section('actions')
    <a href="{{ route('home') }}" class="hds-btn hds-btn-sun w-full sm:w-auto">
        Return to Home
    </a>
    <a href="javascript:history.back()" class="hds-btn hds-btn-white w-full sm:w-auto">
        Go Back
    </a>
@endsection
