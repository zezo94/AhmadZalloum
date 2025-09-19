@extends('errors.layout')
@php($status = 500)
@php($title = 'Internal Server Error')
@php($description = 'An unexpected error occurred. The incident has been logged.')
@section('meta')
    If the issue persists, share the page URL and time of occurrence with the support team.
@endsection
