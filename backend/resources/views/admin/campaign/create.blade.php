@extends('admin.layouts.app')

@section('title', 'Add Campaign')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Add Campaign</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.campaign._form', [
                'mode'   => 'create',
                'button' => 'Submit Campaign',
            ])
        </div>
    </div>
@endsection