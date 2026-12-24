@php $group = $group ?? new \App\Models\Group; @endphp

<div class="section-card" style="max-width:640px">
    <div class="section-card-header"><h5>Group Information</h5></div>
    <div class="section-card-body">
        <div class="field-group">
            <label class="field-label">Name <span class="req">*</span></label>
            <input type="text" name="name" id="group-name" class="field-input" required value="{{ old('name', $group->name) }}" placeholder="e.g. Mobile Accessories">
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="field-group">
            <label class="field-label">Slug</label>
            <input type="text" name="slug" id="group-slug" class="field-input" value="{{ old('slug', $group->slug) }}" placeholder="auto-generated from name">
            @error('slug')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="field-group">
            <label class="field-label">Sort Order</label>
            <input type="number" min="0" name="sort_order" class="field-input" value="{{ old('sort_order', $group->sort_order ?? 0) }}">
        </div>

        @foreach (['status' => ['Status', 'Active', 'Inactive', 1], 'show_in_navbar' => ['Show in Navbar', 'Yes', 'No', 0], 'show_on_home' => ['Show on Home', 'Yes', 'No', 0]] as $field => [$label, $on, $off, $default])
            <div class="field-group">
                <label class="field-label">{{ $label }}</label>
                <select name="{{ $field }}" class="field-select">
                    <option value="1" {{ old($field, $group->$field ?? $default) ? 'selected' : '' }}>{{ $on }}</option>
                    <option value="0" {{ !old($field, $group->$field ?? $default) ? 'selected' : '' }}>{{ $off }}</option>
                </select>
            </div>
        @endforeach
    </div>
</div>

<div class="section-card" style="max-width:640px">
    <div class="section-card-header"><h5>Home Page Banner</h5></div>
    <div class="section-card-body">
        <div class="field-group">
            <label class="field-label">Banner Text</label>
            <input type="text" name="sub_title" class="field-input" maxlength="255" value="{{ old('sub_title', $group->sub_title) }}" placeholder="Stylish covers that protect your phone.">
            @error('sub_title')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="field-group">
            <label class="field-label">Banner Image</label>
            <input type="file" name="image" id="group-image" class="field-input" accept=".jpg,.jpeg,.png,.webp">
            <div class="field-hint">Portrait image, around 700 × 900. Max 4 MB.</div>
            @error('image')<div class="field-error">{{ $message }}</div>@enderror

            <img id="group-image-preview" src="{{ $group->image_url }}" alt=""
                style="{{ $group->image ? '' : 'display:none;' }}max-height:180px;margin-top:10px;border-radius:8px">

            @if ($group->image)
                <label style="display:block;margin-top:8px">
                    <input type="checkbox" name="remove_image" value="1"> Remove image
                </label>
            @endif
        </div>
    </div>
</div>

<script>
(function () {
    const nameInput = document.getElementById('group-name');
    const slugInput = document.getElementById('group-slug');
    let manual = slugInput.value !== '';

    const slugify = t => t.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');

    nameInput.addEventListener('input', () => { if (!manual) slugInput.value = slugify(nameInput.value); });
    slugInput.addEventListener('input', () => manual = slugInput.value !== '');

    document.getElementById('group-image').addEventListener('change', function () {
        const img = document.getElementById('group-image-preview');
        if (!this.files[0]) return;
        img.src = URL.createObjectURL(this.files[0]);
        img.style.display = 'block';
    });
})();
</script>