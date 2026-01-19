@extends('layouts.app')

@section('content')

<h1>Create Event</h1>

<form action="{{ route('events.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Title</label>

<input type="text" name="title" class="form-control" required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description" class="form-control" required></textarea>

</div>

<div class="mb-3">

<label>Date</label>

<input type="date" name="date" class="form-control" required>

</div>

<div class="mb-3">

<label>Start Time</label>

<input type="time" name="start_time" class="form-control" required>

</div>

<div class="mb-3">

<label>End Time</label>

<input type="time" name="end_time" class="form-control">

</div>

<div class="mb-3">

<label>Venue</label>

<input type="text" name="venue" class="form-control" required>

</div>

<div class="mb-3">

<label>Capacity</label>

<input type="number" name="capacity" class="form-control" required>

</div>

<button type="submit" class="btn btn-primary">Create</button>

</form>

@endsection