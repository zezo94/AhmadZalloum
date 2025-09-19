@extends('errors.layout')
@php($status = 404)
@php($title = 'Page Not Found')
@php($description = 'The page you’re looking for doesn’t exist or is no longer available.')
@section('meta')
    Verify the URL or return to the homepage to continue.
@endsection
