@extends('layouts.app')
@section('title', 'Add Inspection')
@section('content')
<div class="card">
    <h2>Add Inspection</h2>
    <form method="POST" action="{{ route('inspections.store') }}">
        @csrf
        @include('inspections._form')
    </form>
</div>
@endsection