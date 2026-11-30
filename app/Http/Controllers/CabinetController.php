<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'roomsCount' => Room::count(),
                'bookingsCount' => Booking::count(),
                'pendingBookings' => Booking::where('status', 'pending')->count(),
                'clientsCount' => User::role('client')->count(),
                'managersCount' => User::role('manager')->count(),
                'total' => Blog::count(),
                'authors' => User::role('author')->count(),
            ]);
        }

        if ($user->hasRole('manager')) {
            return view('cabinet.manager', [
                'roomsCount' => Room::count(),
                'bookings' => Booking::with('user')
                    ->orderByDesc('created_at')
                    ->get(),
            ]);
        }

        if ($user->hasRole('client')) {
            return view('cabinet.client', [
                'bookings' => Booking::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('check_in')
                    ->get(),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'own' => Blog::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('dt_created')
                    ->get(),
            ]);
        }

        abort(403);
    }
}
