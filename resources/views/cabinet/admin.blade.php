@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
    <h1>Кабінет адміністратора</h1>

    <p>Гравців: <strong>{{ $players }}</strong></p>
    <p>Турнірів: <strong>{{ $tournaments }}</strong></p>
    <p>Новин: <strong>{{ $news }}</strong></p>
    <p>Користувачів: <strong>{{ $users }}</strong>
        (тренерів: {{ $coaches }}, гравців: {{ $playersRole }})</p>

    <p><a href="{{ route('users.index') }}">Керувати користувачами та ролями</a></p>
@endsection
