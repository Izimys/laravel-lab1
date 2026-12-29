@extends('layouts.app')

@section('title', 'Кабінет менеджера готелю')

@section('content')
    <h1>Кабінет менеджера готелю</h1>

    @if (session('status'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('status') }}
        </div>
    @endif

    <p>
        Номерів у базі: <strong>{{ $roomsCount }}</strong> —
        <a href="{{ route('rooms.admin') }}">Перейти до адміністрування номерів</a>
    </p>

    <h2 style="margin-top: 24px;">Заявки на бронювання</h2>

    <table style="width: 100%; border-collapse: collapse; background: #fff; margin-top: 12px;">
        <thead style="background: #2c3e50; color: #fff;">
        <tr>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">№</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Клієнт</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Категорія</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Заїзд — Виїзд</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Статус</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($bookings as $booking)
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->id }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->name }} ({{ $booking->email }})</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->room_type }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $booking->check_in->format('d.m.Y') }} — {{ $booking->check_out->format('d.m.Y') }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                    @if ($booking->status === 'confirmed')
                        <span style="color: #15803d; font-weight: 600;">Підтверджено</span>
                    @elseif ($booking->status === 'cancelled')
                        <span style="color: #b91c1c; font-weight: 600;">Скасовано</span>
                    @else
                        <span style="color: #b45309; font-weight: 600;">Очікує</span>
                    @endif
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                    <div style="display: flex; gap: 10px;">
                        @can('confirm', $booking)
                            <form method="POST" action="{{ route('booking.confirm', $booking) }}" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background: none; border: none; color: #15803d; cursor: pointer; font-weight: 600; padding: 0;">Підтвердити</button>
                            </form>
                        @endcan

                        @can('cancel', $booking)
                            <form method="POST" action="{{ route('booking.cancel', $booking) }}" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background: none; border: none; color: #b91c1c; cursor: pointer; font-weight: 600; padding: 0;">Скасувати</button>
                            </form>
                        @endcan

                        @if (auth()->user()->cannot('confirm', $booking) && auth()->user()->cannot('cancel', $booking))
                            <span style="color: #94a3b8;">—</span>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="padding: 16px; text-align: center; color: #64748b;">Бронювань ще немає.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
