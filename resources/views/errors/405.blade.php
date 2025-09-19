@extends('errors.layout')
@php($status = 405)
@php($title = 'Method Not Allowed')
@php($description = 'The HTTP method used for this route is not supported.')
@section('meta')
    Use the correct request method (GET/POST/PUT/DELETE) for this endpoint.
@endsection
