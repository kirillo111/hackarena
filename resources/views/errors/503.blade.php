@extends('layouts.error')

@section('code', '503')
@section('slug', 'MAINTENANCE')
@section('title', 'Технічні роботи')
@section('message', 'HackArena оновлюється. Зовсім скоро все запрацює — спробуйте трохи пізніше.')
@section('actions')
    <a href="/" class="btn btn-primary">Оновити</a>
@endsection
