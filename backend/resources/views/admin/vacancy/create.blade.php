@extends('admin.layouts.app')

@section('title', 'Insert Vacancy')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Insert Vacancy</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.vacancy._form', ['mode' => 'create', 'button' => 'Submit Vacancy'])
        </div>
    </div>
@endsection