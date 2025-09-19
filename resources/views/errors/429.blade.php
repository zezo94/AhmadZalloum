@extends('errors.layout')
@php($status = 429)
@php($title = 'Too Many Requests')
@php($description = 'You have sent too many requests in a short period.')
@section('meta')
    Please wait a moment and try again to avoid a temporary rate limit.
@endsection
