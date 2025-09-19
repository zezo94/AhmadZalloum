@extends('errors.layout')
@php($status = 419)
@php($title = 'Page Expired')
@php($description = 'Your session has expired or the CSRF token is invalid.')
@php($extraAction = '<a class="btn" href="/" onclick="location.reload()">Refresh</a>')
@section('meta')
    Reload the page and submit the form again. Make sure cookies are enabled in your browser.
@endsection
