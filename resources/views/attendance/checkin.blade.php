@extends('layouts.app')

@section('content')

<h1 class="text-center text-white mb-4 fade-in">Check In to Event</h1>

@if(isset($success))

<div class="alert alert-success fade-in">{{ $success }}</div>

@endif

@if(session('success'))

<div class="alert alert-success fade-in">{{ session('success') }}</div>

@endif

@if(session('error'))

<div class="alert alert-danger fade-in">{{ session('error') }}</div>

@endif

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card fade-in">

<div class="card-body">

<form action="{{ route('attendance.checkin') }}" method="POST">

@csrf

@if(isset($event))

<input type="hidden" name="event_id" value="{{ $event->id }}">

<div class="alert alert-info">Checking in for: <strong>{{ $event->title }}</strong></div>

@else

<div class="mb-3">

<label for="event_id" class="form-label"><i class="bi bi-calendar"></i> Select Event</label>

<select name="event_id" id="event_id" class="form-control" required>

<option value="">Choose Event</option>

@foreach(\App\Models\Event::all() as $eventOption)

<option value="{{ $eventOption->id }}">{{ $eventOption->title }}</option>

@endforeach

</select>

</div>

@endif

<div class="mb-3">

<label for="name" class="form-label"><i class="bi bi-person"></i> Student Name</label>

<input type="text" name="name" id="name" class="form-control" required placeholder="Enter full name">

</div>

<div class="mb-3">

<label for="department" class="form-label"><i class="bi bi-building"></i> Department</label>

<select name="department" id="department" class="form-control" required>

<option value="">Choose Department</option>

<option value="SITE">SITE</option>

<option value="SNAHS">SNAHS</option>

<option value="SBAHM">SBAHM</option>

<option value="SASTE">SASTE</option>

</select>

</div>

<button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-circle"></i> Check In</button>

</form>

</div>

</div>

</div>

</div>

@if(isset($attendances) && $attendances->count() > 0)

<h2 class="text-white mt-4 fade-in">Checked In Students</h2>

<div class="table-responsive fade-in">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>

<th><i class="bi bi-person"></i> Name</th>

<th><i class="bi bi-building"></i> Department</th>

<th><i class="bi bi-info-circle"></i> Status</th>

<th><i class="bi bi-clock"></i> Check In Time</th>

<th><i class="bi bi-trash"></i> Action</th>

</tr>

</thead>

<tbody>

@foreach($attendances as $attendance)

<tr>

<td>{{ $attendance->registration->user->name }}</td>

<td>{{ $attendance->registration->user->department }}</td>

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

<td>

<form action="{{ route('attendance.delete', $attendance) }}" method="POST" style="display:inline;">

@csrf

@method('DELETE')

<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this attendance?')"><i class="bi bi-trash"></i> Delete</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endif

@endsection