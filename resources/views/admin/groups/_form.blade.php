@php $group = $group ?? new \App\Models\Group; @endphp

<div class="section-card" style="max-width:640px">
    <div class="section-card-header">
        <h5>Group Information</h5>
    </div>
    <div class="section-card-body">
        <div class="field-group">
            <label class="field-label">Name <span class="req">*</span></label>
            <input type="text" name="name" id="group-name" class="field-input" required
                value="{{ old('name', $group->name) }}" placeholder="e.g. Mobile Accessories">
            @error('name')
            <div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">Slug</label>
            <input type="text" name="slug" id="group-slug" class="field-input" value="{{ old('slug', $group->slug) }}"
                placeholder="auto-generated from name">
            <small style="color:#888">Slug: <strong id="slug-preview"></strong></small>
            @error('slug')
            <div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">Sort Order</label>
            <input type="number" min="0" name="sort_order" class="field-input"
                value="{{ old('sort_order', $group->sort_order ?? 0) }}">
        </div>
        <div class="field-group">
            <label class="field-label">Status</label>
            <select name="status" class="field-select">
                <option value="1" {{ old('status', $group->status ?? 1) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !old('status', $group->status ?? 1) ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="field-group">
            <label class="field-label">Show in Navbar</label>
            <select name="show_in_navbar" class="field-select">
                <option value="0" {{ !old('show_in_navbar', $group->show_in_navbar) ? 'selected' : '' }}>No</option>
                <option value="1" {{ old('show_in_navbar', $group->show_in_navbar) ? 'selected' : '' }}>Yes</option>
            </select>
        </div>
    </div>
</div>

<script>
    (function () {
        const nameInput = document.getElementById('group-name');
        const slugInput = document.getElementById('group-slug');
        const preview = document.getElementById('slug-preview');
        const isEdit = @json($group->exists);

        // Mirrors Laravel's Str::slug for normal English text
        function slugify(text) {
            return text.normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
                .replace(/_+/g, '-')
                .replace(/@/g, '-at-')
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        // Don't overwrite an existing or manually typed slug
        let manual = slugInput.value !== '' && (isEdit || slugInput.value !== slugify(nameInput.value));

        function showPreview() {
            preview.textContent = slugify(slugInput.value || nameInput.value) || '-';
        }

        nameInput.addEventListener('input', function () {
            if (!manual) slugInput.value = slugify(this.value);
            showPreview();
        });

        slugInput.addEventListener('input', function () {
            manual = this.value !== '';
            showPreview();
        });

        slugInput.addEventListener('change', function () {
            this.value = slugify(this.value || nameInput.value);
            showPreview();
        });

        showPreview();
    })();
</script>