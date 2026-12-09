<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
 body{font-family:DejaVu Sans,sans-serif;font-size:11px} h2{margin-bottom:4px}
 table{width:100%;border-collapse:collapse} th,td{border:1px solid #999;padding:5px;text-align:left} th{background:#e5e7eb}
</style></head>
<body>
<h2>Public Mural Condition Inspection Report</h2>
<p>Generated {{ now()->format('M d, Y h:i A') }}<br>
Filters — Site Type: {{ $filters['site_type'] ?? 'All' }} | Priority: {{ $filters['priority'] ?? 'All' }} | Mural Code: {{ $filters['mural_code'] ?? 'All' }}</p>
<table>
<thead><tr><th>Mural Code</th><th>Mural Name</th><th>Site Type</th><th>Inspection Date</th><th>Condition</th><th>Affected Area</th><th>Priority</th></tr></thead>
<tbody>
@forelse($inspections as $i)
<tr><td>{{ $i->mural_code }}</td><td>{{ $i->mural_name }}</td><td>{{ $i->site_type }}</td><td>{{ $i->inspection_date->format('M d, Y') }}</td><td>{{ $i->condition }}</td><td>{{ $i->affected_area_percent }}%</td><td>{{ $i->follow_up_priority }}</td></tr>
@empty
<tr><td colspan="7">No inspections match the selected filters.</td></tr>
@endforelse
</tbody></table>
</body></html>