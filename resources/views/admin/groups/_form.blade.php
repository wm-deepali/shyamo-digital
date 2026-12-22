@php $group = $group ?? new \App\Models\Group; @endphp

<div class="section-card" style="max-width:640px">
    <div class="section-card-header"><h5>Group Information</h5></div>
    <div class="section-card-body">
        <div class="field-group">
            <label class="field-label">Name <span class="req">*</span></label>
            <input type="text" name="name" class="field-input" required value="{{ old('name', $group->name) }}" placeholder="e.g. Mobile Accessories">
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">Slug</label>
            <input type="text" name="slug" class="field-input" value="{{ old('slug', $group->slug) }}" placeholder="auto-generated">
            @error('slug')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">Sort Order</label>
            <input type="number" min="0" name="sort_order" class="field-input" value="{{ old('sort_order', $group->sort_order ?? 0) }}">
        </div>
        <div class="field-group">
            <label class="field-label">Status</label>
            <select name="status" class="field-select">
                <option value="1" {{ old('status', $group->status ?? 1) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !old('status', $group->status ?? 1) ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
</div>
