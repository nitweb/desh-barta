@extends('frontend.dashboard')
@section('frontend_title', 'DeshBarta – Latest Bangladesh & World News')
@section('frontend_contents')

    {{-- Trending --}}
    @include('frontend.home.01_trending')

    {{-- Hero --}}
    @include('frontend.home.02_hero')

    {{-- Home Advertisement 01 --}}
    @include('frontend.home.03_advertisement_one')

    <!-- Latest grid -->
    @include('frontend.home.04_latest_grid')

    {{-- Main + Sidebar --}}
    @include('frontend.home.05_main_sidebar')

    {{-- Opinion --}}
    @include('frontend.home.06_opinion')

    {{-- Category Grid --}}
    @include('frontend.home.07_category_grid')

    {{-- Home Advertisement 02 --}}
    @include('frontend.home.08_advertisement_two')

    {{-- Video Gallery --}}
    @include('frontend.home.09_video_gallery')

    {{-- Lower Grid --}}
    @include('frontend.home.10_lower_grid')

    <!-- In case you missed it -->
    @include('frontend.home.11_in_case')

@endsection
