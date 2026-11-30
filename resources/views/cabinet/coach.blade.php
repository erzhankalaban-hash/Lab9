@extends('layouts.app')

@section('title', 'Кабінет тренера')

@section('content')
    <h1>Кабінет тренера</h1>

    <p>Гравців у клубі: <strong>{{ $players }}</strong></p>
    <p>Створено мною: <strong>{{ $mine }}</strong></p>
    <p>Турнірів: <strong>{{ $tournaments }}</strong></p>
    <p>Новин: <strong>{{ $news }}</strong></p>

    <p>
        <a href="{{ route('players.create') }}">Додати гравця</a> |
        <a href="{{ route('news.admin') }}">Керування новинами</a>
    </p>
@endsection
