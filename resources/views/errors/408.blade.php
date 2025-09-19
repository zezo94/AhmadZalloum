@extends('errors.layout')
@php($status = 408)
@php($title = 'Request Timeout')
@php($description = 'The server did not receive a complete request in time.')
@section('meta')
    Please try again later and check your internet connection.
@endsection
