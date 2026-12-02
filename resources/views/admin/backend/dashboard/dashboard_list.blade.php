@extends('admin.dashboard')
@section('admin_title', 'Dashboard · DeshBarta Admin')
@section('admin_contents')

    @include('admin.backend.dashboard.01_welcome')

    @include('admin.backend.dashboard.02_stats')

    @include('admin.backend.dashboard.03_traffic_overview')

    @include('admin.backend.dashboard.04_recent_posts')

    @include('admin.backend.dashboard.05_pending_comments')

@endsection
