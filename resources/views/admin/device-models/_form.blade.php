@php $deviceModel = $deviceModel ?? new \App\Models\DeviceModel; @endphp

<div class="create-layout">
    <div>
        <div class="section-card">
            <div class="section-card-header">
                <h5>Device Model Information</h5>
            </div>
            <div class="section-card-body">

                <div class="field-group">
                    <label class="field-label">Device Brand <span class="req">*</span></label>
                    <select name="device_brand_id" class="field-select" required>
                        <option value="">Select brand</option>
                        @foreach($deviceBrands as $item)
                            <option value="{{ $item->id }}" {{ old('device_brand_id', $deviceModel->device_brand_id ?? request('device_brand_id')) == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('device_brand_id')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Name <span class="req">*</span></label>
                    <input type="text" name="name" id="name" class="field-input" required
                        value="{{ old('name', $deviceModel->name) }}" placeholder="e.g. Galaxy S24">
                    @error('name')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Slug</label>
                    <div class="slug-wrap">
                        <span class="slug-prefix">/model/</span>
                        <input type="text" name="slug" id="slug" class="field-input slug-input"
                            value="{{ old('slug', $deviceModel->slug) }}" placeholder="auto-generated">
                    </div>
                    @error('slug')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Series</label>
                    <input type="text" name="series" class="field-input" maxlength="60"
                        value="{{ old('series', $deviceModel->series) }}" placeholder="e.g. S Series">
                    @error('series')
                    <div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Image</label>
                    <input type="file" name="image" class="field-input" accept="image/*" data-preview="modelPreview">
                    @error('image')
                    <div class="field-error">{{ $message }}</div>@enderror
                    <div id="modelPreview" style="margin-top:8px;{{ $deviceModel->image ? '' : 'display:none' }}">
                        <img src="{{ $deviceModel->image_url }}" alt="" style="max-width:140px">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="section-card">
            <div class="section-card-header">
                <h5>Status</h5>
            </div>
            <div class="section-card-body">
                <select name="status" class="field-select">
                    <option value="1" {{ old('status', $deviceModel->status ?? 1) ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !old('status', $deviceModel->status ?? 1) ? 'selected' : '' }}>Inactive
                    </option>
                </select>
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