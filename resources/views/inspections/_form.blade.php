{{-- Shared by create and edit. old() keeps entered values after failed validation. --}}
@php $v = fn ($f, $d = '') => old($f, isset($inspection) ? ($f === 'inspection_date' ? $inspection->inspection_date->format('Y-m-d') : $inspection->$f) : $d); @endphp

<div class="row">
    <div>
        <label>Mural Code</label>
        <input name="mural_code" placeholder="MUR-001" value="{{ $v('mural_code') }}">
        @error('mural_code')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Mural Name</label>
        <input name="mural_name" value="{{ $v('mural_name') }}">
        @error('mural_name')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
<div class="row">
    <div>
        <label>Site Type</label>
        <select name="site_type">
            <option value="">-- Select --</option>
            @foreach(\App\Models\MuralInspection::SITE_TYPES as $t)
                <option value="{{ $t }}" @selected($v('site_type') === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('site_type')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Inspection Date</label>
        <input type="date" name="inspection_date" max="{{ now()->toDateString() }}" value="{{ $v('inspection_date') }}">
        @error('inspection_date')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
<div class="row">
    <div>
        <label>Condition</label>
        <select name="condition">
            <option value="">-- Select --</option>
            @foreach(\App\Models\MuralInspection::CONDITIONS as $c)
                <option value="{{ $c }}" @selected($v('condition') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('condition')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Affected Area (%)</label>
        <input type="number" name="affected_area_percent" min="0" max="100" step="1" value="{{ $v('affected_area_percent') }}">
        @error('affected_area_percent')<div class="err">{{ $message }}</div>@enderror
    </div>
</div>
<label>Inspection Notes</label>
<textarea name="inspection_notes" rows="4">{{ $v('inspection_notes') }}</textarea>
@error('inspection_notes')<div class="err">{{ $message }}</div>@enderror
<p style="font-size:13px;color:#6b7280">Follow-up priority is calculated automatically when you save.</p>
<button class="btn green" type="submit">Save</button>
<a class="btn gray" href="{{ route('inspections.index') }}">Cancel</a>