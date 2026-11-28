@extends('layouts.app')

@section('title', 'Мій кабінет')

@section('content')
    <h1>Мій кабінет</h1>

    <p><strong>Користувач:</strong> {{ $user->name }}</p>
    <p><strong>Пошта:</strong> {{ $user->email }}</p>
    <p><strong>Зареєстровано:</strong> {{ $user->created_at->format('d.m.Y') }}</p>

    <h2>Створені мною гравці ({{ $players->count() }})</h2>

    <p><a href="{{ route('players.create') }}">Додати гравця</a></p>

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Гравець</th>
            <th>Позиція</th>
            <th>Країна</th>
            <th>Турнірів</th>
            <th>Створено</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($players as $i => $player)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <a href="{{ route('players.show', $player) }}">
                        {{ $player->last_name }} {{ $player->first_name }}
                    </a>
                </td>
                <td>{{ $player->position }}</td>
                <td>{{ $player->country?->name ?? '—' }}</td>
                <td>{{ $player->tournaments_count }}</td>
                <td>{{ $player->created_at->format('d.m.Y H:i') }}</td>
                <td><a href="{{ route('players.edit', $player) }}">Редагувати</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Ви ще не створили жодного гравця.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
