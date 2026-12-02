@extends('admin.dashboard')
@section('admin_title', 'Dashboard · DeshBarta Admin')
@section('admin_contents')

    @include('admin.home.01_welcome')

    @include('admin.home.02_stats')

    @include('admin.home.03_traffic_overview')

    @include('admin.home.04_recent_posts')

    @include('admin.home.05_pending_comments')

@endsection
