@extends('errors.layout')
@php($status = 403)
@php($title = 'Forbidden')
@php($description = 'You do not have permission to perform this action.')
@section('meta')
    Check your account permissions or contact your administrator.
@endsection
