@extends('layouts.admin')

@section('title', 'Редагування: '.$item->title)

@section('content')
    <x-admin.page-head kicker="Події / #{{ $item->id }} / Редагування" :title="$item->title">
        <x-slot:actions>
            <a href="{{ route('admin.items.show', $item) }}" class="btn btn-ghost">Скасувати</a>
        </x-slot:actions>
    </x-admin.page-head>

    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data" class="mt-8" novalidate>
        @csrf
        @method('PUT')
        @include('admin.items._form')

        <div class="sticky bottom-0 mt-6 flex justify-end gap-2 border-t border-line bg-void/90 py-4 backdrop-blur">
            <a href="{{ route('admin.items.show', $item) }}" class="btn btn-ghost">Скасувати</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check" /> Зберегти зміни</button>
        </div>
    </form>
@endsection
