@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<div class="card">
    <h2>Inspection Reports</h2>
    <p>
        <a class="btn sm gray" href="{{ route('reports.index') }}">Inspection Register</a>
        <a class="btn sm gray" href="{{ route('reports.index', ['priority' => 'Urgent']) }}">Urgent Follow-up Report</a>
    </p>
    {{-- Filters combine: site type + priority + mural code (history) --}}
    <form method="GET" action="{{ route('reports.index') }}" class="row">
        <div><label>Site Type</label>
            <select name="site_type"><option value="">All</option>
                @foreach(\App\Models\MuralInspection::SITE_TYPES as $t)<option value="{{ $t }}" @selected($filters['site_type'] === $t)>{{ $t }}</option>@endforeach
            </select></div>
        <div><label>Priority</label>
            <select name="priority"><option value="">All</option>
                @foreach(\App\Models\MuralInspection::PRIORITIES as $p)<option value="{{ $p }}" @selected($filters['priority'] === $p)>{{ $p }}</option>@endforeach
            </select></div>
        <div><label>Mural Code (History)</label>
            <select name="mural_code"><option value="">All</option>
                @foreach($muralCodes as $c)<option value="{{ $c }}" @selected($filters['mural_code'] === $c)>{{ $c }}</option>@endforeach
            </select></div>
        <div style="flex:0 0 auto"><button class="btn" type="submit">Apply Filters</button>
            <a class="btn gray" href="{{ route('reports.index') }}">Reset Filters</a></div>
    </form>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <strong>{{ $inspections->count() }} result(s)</strong>
        <span>
            <a class="btn sm red" href="{{ route('reports.pdf', request()->query()) }}">Export PDF</a>
            <a class="btn sm green" href="{{ route('reports.excel', request()->query()) }}">Export Excel</a>
        </span>
    </div>
    <table>
        <thead><tr><th>Mural Code</th><th>Mural Name</th><th>Site Type</th><th>Inspection Date</th><th>Condition</th><th>Affected Area</th><th>Priority</th></tr></thead>
        <tbody>
        @forelse($inspections as $i)
            <tr>
                <td>{{ $i->mural_code }}</td><td>{{ $i->mural_name }}</td><td>{{ $i->site_type }}</td>
                <td>{{ $i->inspection_date->format('M d, Y') }}</td><td>{{ $i->condition }}</td>
                <td>{{ $i->affected_area_percent }}%</td>
                <td><span class="badge {{ $i->follow_up_priority }}">{{ $i->follow_up_priority }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7">No inspections match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection