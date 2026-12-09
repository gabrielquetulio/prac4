@extends('layouts.app')
@section('title', 'Edit Inspection')
@section('content')
<div class="card">
    <h2>Edit Inspection</h2>
    <form method="POST" action="{{ route('inspections.update', $inspection) }}">
        @csrf
        @method('PUT')
        @include('inspections._form')
    </form>
</div>
@endsection