@extends('admin.layouts.app')

@section('title', 'Insert Story')

@section('content')
       <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>Insert Stories <small>Add Stories in Deshraag Website</small></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            @include('admin.blog._form', [
                'mode'   => 'create',
                'button' => 'Submit Story',
            ])
        </div>
    </div>
@endsection