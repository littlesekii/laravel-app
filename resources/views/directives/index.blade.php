@extends('directives.directives')
@section('title', 'Directives')


@section('body') 
    <ul>
    @foreach ($directives as $key => $directive)
        <li>{{ $key . ' - ' . $directive }}</li>
    @endforeach
    </ul>
@endsection
