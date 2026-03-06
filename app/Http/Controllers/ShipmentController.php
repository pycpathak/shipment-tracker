<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    // GET /shipments
    public function index(Request $request)
    {
        $q = $request->query('q');

        $query = Shipment::query();

        if ($q) {
            $query->where('tracking_number', 'like', "%{$q}%")
                  ->orWhere('receiver_name', 'like', "%{$q}%");
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('shipments.index', compact('shipments', 'q'));
    }

    // GET /shipments/{shipment}
    // public function show(Shipment $shipment)
    // {
    //     $shipment->load('statusLogs'); // ordered via relation
    //     return view('shipments.show', compact('shipment'));
    // }

    public function show(Shipment $shipment)
    {
        // ensure logs are loaded and sorted chronologically
        $shipment->load(['statusLogs' => function($q) {
            $q->orderBy('created_at', 'asc');
        }]);

        // prepare timeline: start with "Ordered" at the shipment created_at
        $timeline = collect();

        $timeline->push([
            'status'     => 'Ordered',
            'location'   => $shipment->sender_address ?: ($shipment->receiver_address ?: null),
            'created_at' => $shipment->created_at,
        ]);

        foreach ($shipment->statusLogs as $log) {
            $timeline->push([
                'status'     => $log->status,
                'location'   => $log->location,
                'created_at' => $log->created_at,
            ]);
        }

        // determine the last meaningful log (if any)
        $lastLog = $shipment->statusLogs->last();

        // current status = last log's status if present, otherwise shipment->status
        $currentStatus = $lastLog->status ?? $shipment->status;

        // current location = last log's location if present, otherwise destination city or unknown
        $currentLocation = $lastLog->location
            ?? $shipment->destination_city
            ?? 'Unknown location';

        return view('shipments.show', compact('shipment', 'timeline', 'currentStatus', 'currentLocation'));
    }
}