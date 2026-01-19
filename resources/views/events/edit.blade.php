@extends('layouts.app')

@section('content')

<h1>Edit Event</h1>

<form action="{{ route('events.update', $event) }}" method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Title</label>

<input type="text" name="title" class="form-control" value="{{ $event->title }}" required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description" class="form-control" required>{{ $event->description }}</textarea>

</div>

<div class="mb-3">

<label>Date</label>

<input type="date" name="date" class="form-control" value="{{ $event->date }}" required>

</div>

<div class="mb-3">

<label>Start Time</label>

<input type="time" name="start_time" class="form-control" value="{{ $event->start_time }}" required>

</div>

<div class="mb-3">

<label>End Time</label>

<input type="time" name="end_time" class="form-control" value="{{ $event->end_time }}">

</div>

<div class="mb-3">

<label>Venue</label>

<input type="text" name="venue" class="form-control" value="{{ $event->venue }}" required>

</div>

<div class="mb-3">

<label>Capacity</label>

<input type="number" name="capacity" class="form-control" value="{{ $event->capacity }}" required>

</div>

<button type="submit" class="btn btn-primary">Update</button>

</form>

@endsection