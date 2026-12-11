@props(['name', 'label', 'type' => 'text', 'value' => null, 'step' => null, 'required' => false, 'hint' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-semibold">{{ $label }}@if ($required)<span class="text-danger"> *</span>@endif</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
           @if ($step) step="{{ $step }}" @endif
           class="form-control @error($name) is-invalid @enderror">
    @if ($hint)<div class="form-text">{{ $hint }}</div>@endif
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
