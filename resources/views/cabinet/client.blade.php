@extends('layouts.app')

@section('title', 'Кабінет клієнта')

@section('content')
    <h1>Особистий кабінет клієнта</h1>

    @if (session('status'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('status') }}
        </div>
    @endif

    <p>
        Ваших бронювань: <strong>{{ $bookings->count() }}</strong> |
        <a href="{{ route('booking.form') }}">Забронювати новий номер</a>
    </p>

    <table style="width: 100%; border-collapse: collapse; background: #fff; margin-top: 16px;">
        <thead style="background: #2c3e50; color: #fff;">
        <tr>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">№</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Категорія номера</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Дата заїзду</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Дата виїзду</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Статус</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($bookings as $booking)
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->id }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->room_type }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->check_in->format('d.m.Y') }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->check_out->format('d.m.Y') }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                    @if ($booking->status === 'confirmed')
                        <span style="color: #15803d; font-weight: 600;">Підтверджено</span>
                    @elseif ($booking->status === 'cancelled')
                        <span style="color: #b91c1c; font-weight: 600;">Скасовано</span>
                    @else
                        <span style="color: #b45309; font-weight: 600;">Очікує підтвердження</span>
                    @endif
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                    @can('cancel', $booking)
                        <form method="POST" action="{{ route('booking.cancel', $booking) }}" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; color: #b91c1c; cursor: pointer; font-weight: 600; padding: 0;">Скасувати</button>
                        </form>
                    @else
                        <span style="color: #94a3b8;">Недоступно</span>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="padding: 16px; text-align: center; color: #64748b;">У вас ще немає бронювань.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
