@extends('layouts.app')

@section('content')

<h1 class="text-center text-white mb-4 fade-in"><i class="bi bi-check-circle"></i> All Attendances</h1>

<div class="table-responsive fade-in">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>

<th><i class="bi bi-person"></i> User</th>

<th><i class="bi bi-calendar-event"></i> Event</th>

<th><i class="bi bi-info-circle"></i> Status</th>

<th><i class="bi bi-clock"></i> Check In Time</th>

</tr>

</thead>

<tbody>

@foreach($attendances as $attendance)

<tr>

<td>{{ $attendance->registration->user->name }}</td>

<td>{{ $attendance->registration->event->title }}</td>

<td>

@if($attendance->status == 'present')

<span class="badge bg-success">Present</span>

@elseif($attendance->status == 'late')

<span class="badge bg-warning">Late</span>

@else

<span class="badge bg-secondary">{{ $attendance->status }}</span>

@endif

</td>

<td>{{ $attendance->check_in_time ? $attendance->check_in_time->format('Y-m-d H:i:s') : 'N/A' }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection