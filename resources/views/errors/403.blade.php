@extends('layouts.error')

@section('code', '403')
@section('slug', 'FORBIDDEN')
@section('title', 'Доступ заборонено')

@section('message')
    {{ isset($exception) && $exception->getMessage() !== '' ? $exception->getMessage() : 'У вас немає прав для перегляду цієї сторінки.' }}
@endsection
