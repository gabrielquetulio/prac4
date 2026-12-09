@extends('layouts.app')
@section('title', 'Inspections')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <h2>Inspection Records</h2>
        <a class="btn" href="{{ route('inspections.create') }}">+ Add Inspection</a>
    </div>
    <table>
        <thead><tr><th>Code</th><th>Mural</th><th>Site Type</th><th>Date</th><th>Condition</th><th>Area %</th><th>Priority</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($inspections as $i)
            <tr>
                <td>{{ $i->mural_code }}</td><td>{{ $i->mural_name }}</td><td>{{ $i->site_type }}</td>
                <td>{{ $i->inspection_date->format('M d, Y') }}</td><td>{{ $i->condition }}</td>
                <td>{{ $i->affected_area_percent }}%</td>
                <td><span class="badge {{ $i->follow_up_priority }}">{{ $i->follow_up_priority }}</span></td>
                <td class="actions">
                    <a class="btn sm" href="{{ route('inspections.show', $i) }}">View</a>
                    <a class="btn sm gray" href="{{ route('inspections.edit', $i) }}">Edit</a>
                    <form method="POST" action="{{ route('inspections.destroy', $i) }}" onsubmit="return confirm('Delete this inspection? Other inspections of this mural will be kept.')">
                        @csrf @method('DELETE')
                        <button class="btn sm red" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">No inspections recorded yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px">{{ $inspections->links() }}</div>
</div>
@endsection