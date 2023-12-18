@extends('live-stock::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>
        This view is loaded from module: {!! config('live-stock.name') !!}
    </p>
@endsection
