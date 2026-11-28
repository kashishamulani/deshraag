@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Welcome, {{ session('admin_name') }}</h2></div>
        <p>Use the menu on the left to manage vacancies, projects, galleries, blogs, events and campaigns.</p>
    </div>
@endsection