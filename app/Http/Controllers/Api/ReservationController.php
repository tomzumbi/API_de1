<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\MenuItem;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reservation_date' => 'required|date',
            'number_of_guests' => 'required|integer|min:1'
        ]);

        $count = Reservation::count() + 1;
        $code = 'RES-' . Carbon::now()->format('Ymd') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $reservation = Reservation::create([
            'customer_id' => auth()->id(),
            'reservation_number' => $code,
            'reservation_date' => $request->reservation_date,
            'number_of_guests' => $request->number_of_guests,
            'special_requests' => $request->special_requests,
            'status' => 'pending'
        ]);

        return response()->json($reservation);
    }

    public function addItem(Request $request, $id)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $reservation = Reservation::findOrFail($id);
        $menu = MenuItem::findOrFail($request->menu_item_id);

        ReservationItem::create([
            'reservation_id' => $reservation->id,
            'menu_item_id' => $menu->id,
            'quantity' => $request->quantity,
            'price' => $menu->price
        ]);

        $subtotal = $reservation->items()->sum(DB::raw('price * quantity'));
        $service = $subtotal * 0.1;

        $reservation->update([
            'subtotal' => $subtotal,
            'service_charge' => $service,
            'total' => $subtotal + $service
        ]);

        return response()->json(['message' => 'Item added']);
    }

    public function confirm(Request $request, $id)
    {
        $table = Table::where('table_number', $request->table_number)->firstOrFail();
        $reservation = Reservation::findOrFail($id);

        $reservation->update([
            'status' => 'confirmed',
            'table_number' => $table->table_number
        ]);

        $table->update(['is_available' => false]);

        return response()->json(['message' => 'Confirmed']);
    }

    public function show($id)
    {
        return response()->json(
            Reservation::with('items.menuItem')->findOrFail($id)
        );
    }

    public function customerReservations($id)
    {
        return response()->json(
            Reservation::where('customer_id', $id)
                ->with('items.menuItem')
                ->paginate(10)
        );
    }

    public function pay($id)
    {
        return DB::transaction(function () use ($id) {
            $reservation = Reservation::findOrFail($id);
            $reservation->update([
                'status' => 'completed',
                'payment_status' => 'paid'
            ]);

            Table::where('table_number', $reservation->table_number)
                ->update(['is_available' => true]);

            return response()->json(['message' => 'Paid']);
        });
    }

    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Cancelled']);
    }
}
