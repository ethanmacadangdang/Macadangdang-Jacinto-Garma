@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>

<p>Total Events: {{ \App\Models\Event::count() }}</p>

<p>Total Registrations: {{ \App\Models\Registration::count() }}</p>

<p>Total Attendances: {{ \App\Models\Attendance::where('status', 'present')->count() }}</p>

@endsection