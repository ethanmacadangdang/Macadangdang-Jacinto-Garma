@extends('layouts.app')

@section('content')

<h1 class="text-center text-white mb-4 fade-in"><i class="bi bi-person-check"></i> All Registrations</h1>

<div class="table-responsive fade-in">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>

<th><i class="bi bi-person"></i> User</th>

<th><i class="bi bi-calendar-event"></i> Event</th>

<th><i class="bi bi-info-circle"></i> Status</th>

<th><i class="bi bi-clock"></i> Registered At</th>

</tr>

</thead>

<tbody>

@foreach($registrations as $registration)

<tr>

<td>{{ $registration->user->name }}</td>

<td>{{ $registration->event->title }}</td>

<td>

@if($registration->status == 'confirmed')

<span class="badge bg-success">Confirmed</span>

@elseif($registration->status == 'waitlist')

<span class="badge bg-warning">Waitlist</span>

@else

<span class="badge bg-secondary">{{ $registration->status }}</span>

@endif

</td>

<td>{{ $registration->registered_at->format('Y-m-d H:i:s') }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection