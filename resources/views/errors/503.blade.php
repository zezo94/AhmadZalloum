@extends('errors.layout')
@php($status = 503)
@php($title = 'Service Unavailable')
@php($description = 'We’re doing some quick maintenance. We’ll be back shortly.')
@section('meta')
    Thanks for your patience. Please check back in a few minutes.
@endsection
