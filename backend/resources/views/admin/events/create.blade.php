@extends('admin.layouts.app')

@section('title', 'Insert Event')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Insert Events</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.events._form', [
                'mode'   => 'create',
                'button' => 'Submit Event',
            ])
        </div>
    </div>
@endsection