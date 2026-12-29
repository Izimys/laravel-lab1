@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
    <h1>Кабінет адміністратора готелю «Luxury⭐»</h1>

    <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
        <p>Номерів у фонді: <strong>{{ $roomsCount }}</strong></p>
        <p>Усього бронювань: <strong>{{ $bookingsCount }}</strong> (очікують підтвердження: <strong>{{ $pendingBookings }}</strong>)</p>
        <p>Клієнтів: <strong>{{ $clientsCount }}</strong> | Менеджерів: <strong>{{ $managersCount }}</strong></p>
        <p>Записів у блозі: <strong>{{ $total }}</strong> | Авторів: <strong>{{ $authors }}</strong></p>
    </div>

    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="{{ route('rooms.admin') }}" style="background: #2c3e50; color: #fff; padding: 9px 15px; border-radius: 5px; text-decoration: none;">Керування номерами</a>
        <a href="{{ route('users.index') }}" style="background: #2c3e50; color: #fff; padding: 9px 15px; border-radius: 5px; text-decoration: none;">Користувачі та ролі</a>
        <a href="{{ route('stats.pages') }}" style="background: #2c3e50; color: #fff; padding: 9px 15px; border-radius: 5px; text-decoration: none;">Статистика відвідувань</a>
        <a href="{{ route('blog.admin') }}" style="background: #475569; color: #fff; padding: 9px 15px; border-radius: 5px; text-decoration: none;">Керування блогом</a>
    </div>
@endsection
