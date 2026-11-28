@extends('admin.layouts.app')

@section('title', 'Edit Project / Activity')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Edit Project / Activity</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.project._form', ['mode' => 'edit', 'id' => $id, 'button' => 'Update', 'years' => $years])
        </div>
    </div>
@endsection