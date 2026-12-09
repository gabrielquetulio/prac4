@extends('layouts.app')
@section('title', 'Inspection Details')
@section('content')
<div class="card">
    <h2>{{ $inspection->mural_name }} <small>({{ $inspection->mural_code }})</small></h2>
    <table>
        <tr><th width="220">Site Type</th><td>{{ $inspection->site_type }}</td></tr>
        <tr><th>Inspection Date</th><td>{{ $inspection->inspection_date->format('F d, Y') }}</td></tr>
        <tr><th>Condition</th><td>{{ $inspection->condition }}</td></tr>
        <tr><th>Affected Area</th><td>{{ $inspection->affected_area_percent }}%</td></tr>
        <tr><th>Follow-up Priority</th><td><span class="badge {{ $inspection->follow_up_priority }}">{{ $inspection->follow_up_priority }}</span></td></tr>
        <tr><th>Inspection Notes</th><td>{{ $inspection->inspection_notes }}</td></tr>
        <tr><th>Recorded By</th><td>{{ $inspection->user->name }}</td></tr>
    </table>
    <br>
    <a class="btn gray" href="{{ route('inspections.index') }}">Back</a>
    <a class="btn" href="{{ route('inspections.edit', $inspection) }}">Edit</a>
    <a class="btn gray" href="{{ route('reports.index', ['mural_code' => $inspection->mural_code]) }}">View History</a>
</div>
@endsection