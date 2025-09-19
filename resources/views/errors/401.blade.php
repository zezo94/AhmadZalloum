@extends('errors.layout')
@php($status = 401)
@php($title = 'Unauthorized')
@php($description = 'You must be logged in to access this page.')
@php($extraAction = '<a class="btn" href="/login">Sign In</a>')
@section('meta')
    If you have an account, sign in and try again. Otherwise, contact an administrator if you believe this is a mistake.
@endsection
