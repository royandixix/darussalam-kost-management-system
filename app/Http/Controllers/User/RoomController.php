<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $allowedStatuses = [
            'all',
            'available',
            'occupied',
            'maintenance',
            'reserved',
        ];

        $status = $request->query('status', 'all');

        if (! in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $allRooms = Room::query()
            ->withExists('activeBookings')
            ->orderBy('room_number')
            ->get();

        $summary = [
            'total' => $allRooms->count(),
            'available' => 0,
            'occupied' => 0,
            'maintenance' => 0,
            'reserved' => 0,
        ];

        foreach ($allRooms as $room) {
            $key = $room->displayStatus();

            if (array_key_exists($key, $summary) && $key !== 'total') {
                $summary[$key]++;
            }
        }

        $rooms = $status === 'all'
            ? $allRooms
            : $allRooms->filter(
                fn (Room $room) => $room->displayStatus() === $status
            )->values();

        return view('user.rooms.index', compact(
            'rooms',
            'summary',
            'status'
        ));
    }

    public function show(Room $room)
    {
        $room->loadExists('activeBookings');

        return view('user.rooms.show', compact('room'));
    }
}
