@extends('layouts.app')

@section('content')

<h1>{{ $event->title }}</h1>

<p>{{ $event->description }}</p>

<p>Date: {{ $event->date }}</p>

<p>Time: {{ $event->start_time }} - {{ $event->end_time }}</p>

<p>Venue: {{ $event->venue }}</p>

<p>Capacity: {{ $event->capacity }}</p>

@php
$registration = \App\Models\Registration::where('user_id', 1)->where('event_id', $event->id)->first();
@endphp

@if($registration)

<p>Status: {{ $registration->status }}</p>

@else

<form action="{{ route('events.register', $event) }}" method="POST">

@csrf

<button type="submit" class="btn btn-primary">Register for Event</button>

</form>

@endif

<h2>Registrations</h2>

<ul>

@foreach($event->registrations as $reg)

<li>{{ $reg->user->name ?? 'User' }} - Status: {{ $reg->status }}</li>

@endforeach

</ul>

@endsection