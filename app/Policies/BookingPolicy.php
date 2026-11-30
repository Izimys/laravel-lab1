<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['manager', 'admin'])
            || $booking->user_id === $user->id;
    }

    public function confirm(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['manager', 'admin'])
            && $booking->status === 'pending';
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($booking->status === 'cancelled') {
            return false;
        }

        if ($user->hasAnyRole(['manager', 'admin'])) {
            return true;
        }

        return $user->can('manageOwnBooking')
            && $booking->user_id === $user->id
            && $booking->check_in->isFuture();
    }
}
