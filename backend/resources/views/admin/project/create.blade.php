@extends('admin.layouts.app')

@section('title', 'Insert Project / Activity')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Insert Project / Activity</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.project._form', ['mode' => 'create', 'button' => 'Submit', 'years' => $years])
        </div>
    </div>
@endsection