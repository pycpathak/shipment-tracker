@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Shipments</h3>
  <form class="d-flex" method="get" action="{{ route('shipments.index') }}">
    <input class="form-control me-2" type="search" name="q" placeholder="Search tracking number or receiver" value="{{ old('q', $q) }}">
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </form>
</div>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Tracking</th>
      <th>Receiver</th>
      <th>Destination City</th>
      <th>Status</th>
      <th>Date</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    {{-- @php print_r($shipments); @endphp --}}
    @forelse($shipments as $s)
      <tr>
        <td>{{ $s->tracking_number }}</td>
        <td>{{ $s->receiver_name }}</td>
        <td>{{ $s->destination_city }}</td>
        <td>
          @if($s->status === 'Delivered')
            <span class="badge bg-success">{{ $s->status }}</span>
          @elseif($s->status === 'In Transit')
            <span class="badge bg-warning text-dark">{{ $s->status }}</span>
          @else
            <span class="badge bg-secondary">{{ $s->status }}</span>
          @endif
        </td>
        <td>{{ $s->created_at->format('Y-m-d') }}</td>
        <td><a href="{{ route('shipments.show', $s) }}" class="btn btn-sm btn-primary">View</a></td>
      </tr>
    @empty
      <tr><td colspan="6">No shipments found.</td></tr>
    @endforelse
  </tbody>
</table>

<div class="d-flex ">
  <div>Showing {{ $shipments->firstItem() ?? 0 }} - {{ $shipments->lastItem() ?? 0 }} of {{ $shipments->total() }}</div>
  <div>{{ $shipments->links() }}</div>
</div>
@endsection