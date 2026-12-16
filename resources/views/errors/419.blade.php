@extends('layouts.error')

@section('code', '419')
@section('slug', 'SESSION_EXPIRED')
@section('title', 'Сесія застаріла')
@section('message', 'Сторінка була відкрита занадто довго. Оновіть її та спробуйте ще раз.')
@section('actions')
    <a href="{{ url()->previous() }}" class="btn btn-primary">Повернутися</a>
    <a href="/" class="btn btn-outline">На головну</a>
@endsection
