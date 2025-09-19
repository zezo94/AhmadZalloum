@extends('errors.layout')
@php($status = 422)
@php($title = 'Unprocessable Entity')
@php($description = 'Some of the submitted data is invalid.')
@section('meta')
    Check your inputs and try again (email format, required fields, file sizes, etc.).
@endsection
