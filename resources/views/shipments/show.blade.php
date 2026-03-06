


@extends('layouts.app')

@section('content')
<a href="{{ route('shipments.index') }}" class="btn btn-link mb-3">&larr; Back to list</a>

<div class="card mb-3">
  <div class="card-body">
    <h4 class="card-title mb-1">Tracking: {{ $shipment->tracking_number }}</h4>

    <div class="row mb-2">
      <div class="col-md-6">
        <p class="mb-1"><strong>Status at this point:</strong>
          @if(Str::lower($currentStatus) === 'delivered')
            <span class="badge bg-success">{{ $currentStatus }}</span>
          @elseif(Str::lower($currentStatus) === 'in transit' || Str::contains(Str::lower($currentStatus), 'transit'))
            <span class="badge bg-warning text-dark">{{ $currentStatus }}</span>
          @elseif(Str::lower($currentStatus) === 'pending')
            <span class="badge bg-secondary">{{ $currentStatus }}</span>
          @else
            <span class="badge bg-info text-dark">{{ $currentStatus }}</span>
          @endif
        </p>
        <p class="mb-0"><strong>Current location:</strong> {{ $currentLocation }}</p>
      </div>

      <div class="col-md-6 text-md-end mt-2 mt-md-0">
        <small class="text-muted">
          Ordered on: {{ \Carbon\Carbon::parse($shipment->created_at)->format('Y-m-d H:i') }}
        </small>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="col-md-6">
        <h6>Sender</h6>
        <p class="mb-1"><strong>Name:</strong> {{ $shipment->sender_name }}</p>
        <p class="mb-1"><strong>Address:</strong> {{ $shipment->sender_address }}</p>
      </div>
      <div class="col-md-6">
        <h6>Receiver</h6>
        <p class="mb-1"><strong>Name:</strong> {{ $shipment->receiver_name }}</p>
        <p class="mb-1"><strong>Address:</strong> {{ $shipment->receiver_address }}</p>
      </div>
    </div>
  </div>
</div>

{{-- Timeline --}}
<h5 class="mb-3">Status Timeline</h5>

<ul class="list-group">
  @foreach($timeline as $item)
    @php
      $s = $item['status'] ?? 'Unknown';
      $loc = $item['location'] ?? 'Unknown location';
      $ts = \Carbon\Carbon::parse($item['created_at'])->format('Y-m-d H:i');
      $sLower = Str::lower($s);
      // choose badge class
      if ($sLower === 'delivered') {
        $badge = 'badge bg-success';
      } elseif (Str::contains($sLower, 'transit') || $sLower === 'in transit') {
        $badge = 'badge bg-warning text-dark';
      } elseif ($sLower === 'pending') {
        $badge = 'badge bg-secondary';
      } elseif ($sLower === 'ordered') {
        $badge = 'badge bg-primary';
      } else {
        $badge = 'badge bg-info text-dark';
      }
    @endphp

    <li class="list-group-item d-flex justify-content-between align-items-start">
      <div>
        <div class="mb-1">
          <span class="{{ $badge }}">{{ $s }}</span>
          <strong class="ms-2">{{ $loc }}</strong>
        </div>
        <div class="small text-muted">Status detail / note (if any)</div>
      </div>

      <div class="text-end small text-muted">
        {{ $ts }}
      </div>
    </li>
  @endforeach
</ul>

@endsection