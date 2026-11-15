@extends('errors.layout')

@section('title', 'Page Not Found')
@section('code', '404')
@section('header', 'Page Not Found')
@section('message', 'The delivery page, shop item, or address you are looking for does not exist or has been moved.')

@section('actions')
    <a href="{{ route('home') }}" class="hds-btn hds-btn-sun w-full sm:w-auto">
        Return to Home
    </a>
    <a href="{{ route('shop.index') }}" class="hds-btn hds-btn-white w-full sm:w-auto">
        Browse Shop Catalog
    </a>
@endsection
