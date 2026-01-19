@extends('layouts.app')

@section('content')

<h1 class="text-center text-white mb-4 fade-in"><i class="bi bi-calendar-event"></i> Events</h1>

<div class="text-center mb-4">

<a href="{{ route('events.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Create Event</a>

</div>

<div class="table-responsive fade-in">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>

<th><i class="bi bi-tag"></i> Title</th>

<th><i class="bi bi-calendar"></i> Start Date</th>

<th><i class="bi bi-geo-alt"></i> End Date</th>

<th><i class="bi bi-hash"></i> Capacity</th>

<th><i class="bi bi-gear"></i> Actions</th>

</tr>

</thead>

<tbody>

@foreach($events as $event)

<tr>

<td>{{ $event->title }}</td>

<td>{{ $event->start_date ? $event->start_date->format('Y-m-d') : 'N/A' }}</td>

<td>{{ $event->end_date ? $event->end_date->format('Y-m-d') : 'N/A' }}</td>

<td>{{ $event->capacity }}</td>

<td>

<a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i> View</a>

<a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>

<form action="{{ route('events.destroy', $event) }}" method="POST" style="display:inline">

@csrf

@method('DELETE')

<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection