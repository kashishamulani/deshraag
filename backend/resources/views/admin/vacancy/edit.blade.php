@extends('admin.layouts.app')

@section('title', 'Edit Vacancy')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Edit Vacancy</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.vacancy._form', ['mode' => 'edit', 'id' => $id, 'button' => 'Update Vacancy'])
        </div>
    </div>
@endsection