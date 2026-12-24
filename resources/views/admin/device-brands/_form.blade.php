@php $deviceBrand = $deviceBrand ?? new \App\Models\DeviceBrand; @endphp

<div class="create-layout">
    <div>
        <div class="section-card">
            <div class="section-card-header">
                <h5>Device Brand Information</h5>
            </div>
            <div class="section-card-body">
                <div class="field-group">
                    <label class="field-label">Name <span class="req">*</span></label>
                    <input type="text" name="name" id="name" class="field-input" required
                        value="{{ old('name', $deviceBrand->name) }}" placeholder="e.g. Samsung">
                    @error('name')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Slug</label>
                    <div class="slug-wrap">
                        <span class="slug-prefix">/brand/</span>
                        <input type="text" name="slug" id="slug" class="field-input slug-input"
                            value="{{ old('slug', $deviceBrand->slug) }}" placeholder="auto-generated">
                    </div>
                    @error('slug')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Sort Order</label>
                    <input type="number" min="0" name="sort_order" class="field-input" style="max-width:120px"
                        value="{{ old('sort_order', $deviceBrand->sort_order ?? 0) }}">
                    <div class="field-hint">Lower numbers appear first.</div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="section-card">
            <div class="section-card-header">
                <h5>Logo</h5>
            </div>
            <div class="section-card-body">
                @if($deviceBrand->logo)
                    <div class="upload-current">
                        <img src="{{ asset('storage/' . $deviceBrand->logo) }}" alt="Logo">
                        <span class="muted">Current logo. Upload a new file to replace it.</span>
                    </div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="logo" accept="image/*" data-preview="logoPreview">
                    <p>{{ $deviceBrand->logo ? 'Replace logo' : 'Upload logo' }}</p>
                    <small>PNG, JPG, WEBP, max 2 MB</small>
                </div>
                <div class="upload-preview" id="logoPreview"><img src="" alt="Logo preview"></div>
                @error('logo')
                <div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="section-card">
            <div class="section-card-header">
                <h5>Status</h5>
            </div>
            <div class="section-card-body">
                <div class="field-group">
                    <label class="field-label">Status</label>
                    <select name="status" class="field-select">
                        <option value="1" {{ old('status', $deviceBrand->status ?? 1) ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ !old('status', $deviceBrand->status ?? 1) ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>

                <div class="field-group">
                    <label class="field-label">Show in Navbar</label>
                    <select name="show_in_navbar" class="field-select">
                        <option value="0" {{ !old('show_in_navbar', $deviceBrand->show_in_navbar) ? 'selected' : '' }}>
                            No</option>
                        <option value="1" {{ old('show_in_navbar', $deviceBrand->show_in_navbar) ? 'selected' : '' }}>
                            Yes</option>
                    </select>
                    <div class="field-hint">Shown under "Shop by Phone Model" in the header.</div>
                    @error('show_in_navbar')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const name = document.getElementById('name');
        const slug = document.getElementById('slug');
        let manual = slug.value.trim() !== '';
        slug.addEventListener('input', () => manual = true);
        name.addEventListener('input', () => {
            if (manual) return;
            slug.value = name.value.toLowerCase().trim().replace(/&/g, 'and')
                .replace(/\+/g, ' plus').replace(/\s+/g, '-').replace(/[^\w-]+/g, '');
        });

        document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
            input.addEventListener('change', () => {
                const box = document.getElementById(input.dataset.preview);
                const file = input.files[0];
                if (!file) { box.style.display = 'none'; return; }
                const r = new FileReader();
                r.onload = e => { box.querySelector('img').src = e.target.result; box.style.display = 'block'; };
                r.readAsDataURL(file);
            });
        });
    })();
</script>