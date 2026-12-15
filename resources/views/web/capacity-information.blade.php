@extends('layouts.homepage')

@section('title', 'Capacity Information | Sui Southern Gas Company Limited')
@section('body_class', 'home-inner home-five home-green')
@section('meta_description', 'Capacity information for gas transmission and for distribution in Sindh, Karachi and Balochistan, available as PDF documents.')

@section('content')

<!-- Loader -->
<div class="loader-wrapper" aria-hidden="true">
    <div class="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<!-- Header -->
@include('partials.header-inner', ['navItems' => $navItems])

<!-- Heading, tabs and PDFs (Livewire). All styles for this section live in the component file. -->
<livewire:capacity-information />

<x-footer />

@endsection
