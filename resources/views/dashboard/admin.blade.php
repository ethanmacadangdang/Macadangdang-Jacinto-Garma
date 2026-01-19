@extends('layouts.app')

@section('content')

<h1 class="text-center text-white mb-4 fade-in">Administrator Dashboard</h1>

<div class="row">

<div class="col-md-4 animate-delay-1">

<div class="card text-center">

<div class="card-body">

<i class="bi bi-calendar-event text-success" style="font-size: 3rem;"></i>

<h5 class="card-title">Total Events</h5>

<a href="{{ route('events.index') }}" class="card-link">{{ $totalEvents }}</a>

</div>

</div>

</div>

<div class="col-md-4 animate-delay-2">

<div class="card text-center">

<div class="card-body">

<i class="bi bi-person-check text-success" style="font-size: 3rem;"></i>

<h5 class="card-title">Total Registrations</h5>

<a href="{{ route('registrations.index') }}" class="card-link">{{ $totalRegistrations }}</a>

</div>

</div>

</div>

<div class="col-md-4 animate-delay-3">

<div class="card text-center">

<div class="card-body">

<i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>

<h5 class="card-title">Total Attendances</h5>

<a href="{{ route('attendances.index') }}" class="card-link">{{ $totalAttendances }}</a>

</div>

</div>

</div>

</div>

@endsection