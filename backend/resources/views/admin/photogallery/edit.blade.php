@extends('admin.layouts.app')

@section('title', 'Edit Photo Album')

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Edit Photo Album</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.photogallery._form', ['mode' => 'edit', 'button' => 'Update Album', 'id' => $id])
        </div>
    </div>
@endsection