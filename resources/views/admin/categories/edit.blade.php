@include('admin.top-header')

<div class="main-section">
    @include('admin.header')

    <style>
        :root {
            --bg: #f1f2f4; --surface: #ffffff; --border: #e3e5e8;
            --text-primary: #202223; --text-secondary: #6d7175; --text-hint: #8c9196;
            --accent: #303d89; --accent-light: #f0f1fc; --green: #007a5e; --green-bg: #e3f1ec;
            --red: #b22222; --red-bg: #fce8e8; --radius-sm: 8px; --radius-md: 12px;
            --shadow-card: 0 1px 3px rgba(0,0,0,.08), 0 0 0 1px var(--border);
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .form-page { background: var(--bg); padding: 24px 28px; min-height: 100vh; font-family: var(--font); color: var(--text-primary); }
        .form-page * { box-sizing: border-box; }
        .form-page-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .form-page-header h1 { font-size: 20px; font-weight: 650; color: var(--text-primary); margin: 0; }
        .crumb { font-size: 12.5px; color: var(--text-hint); margin-top: 3px; }
        .crumb a { color: var(--accent); text-decoration: none; }
        .crumb a:hover { text-decoration: underline; }
        .crumb span { margin: 0 5px; }

        .btn-primary-dash, .btn-secondary-dash { display: inline-flex; align-items: center; gap: 6px; border-radius: var(--radius-sm); padding: 8px 18px; font-size: 13px; cursor: pointer; text-decoration: none !important; font-family: var(--font); transition: background .15s, box-shadow .15s; }
        .btn-primary-dash { background: var(--accent); color: #fff !important; border: none; font-weight: 600; box-shadow: 0 1px 3px rgba(48,61,137,.25); }
        .btn-primary-dash:hover:not(:disabled) { background: #252f70; }
        .btn-primary-dash:disabled { opacity: .65; cursor: not-allowed; }
        .btn-secondary-dash { background: var(--surface); color: var(--text-primary) !important; border: 1px solid var(--border); font-weight: 500; }
        .btn-secondary-dash:hover { background: var(--bg); }

        .form-layout { display: grid; grid-template-columns: 1fr 320px; gap: 20px; align-items: start; }
        @media(max-width:900px) { .form-layout { grid-template-columns: 1fr; } }
        @media(max-width:768px) { .form-page { padding: 16px; } }

        .section-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); box-shadow: var(--shadow-card); overflow: hidden; margin-bottom: 16px; }
        .section-card:last-child { margin-bottom: 0; }
        .section-card-header { padding: 14px 20px; border-bottom: 1px solid var(--border); background: #fafafa; }
        .section-card-header h5 { font-size: 13px; font-weight: 650; color: var(--text-primary); margin: 0; letter-spacing: .01em; }
        .section-card-body { padding: 20px; }

        .field-group { margin-bottom: 16px; }
        .field-group:last-child { margin-bottom: 0; }
        .field-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); letter-spacing: .03em; text-transform: uppercase; margin-bottom: 6px; }
        .field-label .req { color: var(--red); margin-left: 2px; }
        .field-input, .field-select, .field-textarea { width: 100%; height: 38px; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 0 12px; font-size: 13.5px; color: var(--text-primary); background: var(--surface); outline: none; transition: border-color .15s, box-shadow .15s; font-family: var(--font); }
        .field-input:focus, .field-select:focus, .field-textarea:focus, .field-select-sm:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(48,61,137,.12); }
        .field-textarea { height: auto; padding: 10px 12px; resize: vertical; min-height: 80px; }
        .field-hint { font-size: 11.5px; color: var(--text-hint); margin-top: 4px; }
        .field-error { font-size: 11.5px; color: var(--red); margin-top: 4px; }

        .slug-wrap { position: relative; }
        .slug-prefix { position: absolute; left: 0; top: 0; bottom: 0; display: flex; align-items: center; padding: 0 10px; background: var(--bg); border: 1px solid var(--border); border-right: none; border-radius: var(--radius-sm) 0 0 var(--radius-sm); font-size: 12px; color: var(--text-hint); white-space: nowrap; pointer-events: none; }
        .slug-input { padding-left: 76px !important; }

        .current-image-wrap { border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 12px; background: var(--bg); margin-bottom: 14px; display: flex; align-items: center; gap: 12px; }
        .current-image-wrap img { width: 64px; height: 64px; border-radius: var(--radius-sm); object-fit: cover; border: 1px solid var(--border); }
        .current-image-info { font-size: 12px; color: var(--text-secondary); }
        .current-image-info strong { display: block; font-size: 13px; color: var(--text-primary); margin-bottom: 2px; }

        .file-upload-area { border: 2px dashed var(--border); border-radius: var(--radius-md); padding: 26px 20px; text-align: center; cursor: pointer; transition: border-color .15s, background .15s; position: relative; }
        .file-upload-area:hover { border-color: var(--accent); background: var(--accent-light); }
        .file-upload-area input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .file-upload-area .upload-icon { font-size: 24px; color: var(--text-hint); margin-bottom: 6px; }
        .file-upload-area p { font-size: 13px; color: var(--text-secondary); margin: 0; }
        .file-upload-area small { font-size: 11.5px; color: var(--text-hint); }

        #imagePreview { display: none; margin-top: 12px; text-align: center; }
        #imagePreview img { max-width: 100%; border-radius: var(--radius-sm); border: 1px solid var(--border); }
        #imagePreview button { font-size: 12px; color: var(--red); background: none; border: none; cursor: pointer; padding: 0; margin-top: 6px; }

        .note-editor.note-frame { border: 1px solid var(--border); border-radius: var(--radius-sm); box-shadow: none; }
        .note-editor .note-toolbar { background: #fafafa; border-bottom: 1px solid var(--border); }

        .toggle-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--bg); }
        .toggle-row:first-child { padding-top: 0; }
        .toggle-row:last-child { border-bottom: none; padding-bottom: 0; }
        .toggle-label { font-size: 13px; font-weight: 500; color: var(--text-primary); }
        .toggle-sub { font-size: 11.5px; color: var(--text-hint); margin-top: 2px; }
        .field-select-sm { height: 32px; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 0 28px 0 10px; font-size: 12.5px; color: var(--text-primary); background: var(--surface); outline: none; font-family: var(--font); min-width: 90px; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%238c9196'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 9px center; }

        .action-bar { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); box-shadow: var(--shadow-card); padding: 14px 20px; display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 20px; }

        .cat-identity { display: flex; align-items: center; gap: 12px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 12px 16px; box-shadow: var(--shadow-card); }
        .cat-identity-thumb, .cat-identity-placeholder { width: 48px; height: 48px; border-radius: var(--radius-sm); border: 1px solid var(--border); flex-shrink: 0; object-fit: cover; }
        .cat-identity-placeholder { background: var(--bg); display: flex; align-items: center; justify-content: center; color: var(--text-hint); font-size: 18px; }
        .cat-identity-name { font-size: 14px; font-weight: 650; color: var(--text-primary); }
        .cat-identity-id { font-size: 12px; color: var(--text-hint); margin-top: 2px; }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css">

    <div class="app-content content container-fluid">
        <div class="form-page">

            <div class="form-page-header">
                <div>
                    <h1>Edit Category</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <span>›</span>
                        <a href="{{ route('admin.categories.index') }}">Categories</a>
                        <span>›</span>
                        Edit Category
                    </div>
                </div>
                <div class="cat-identity">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" class="cat-identity-thumb" alt="{{ $category->name }}">
                    @else
                        <div class="cat-identity-placeholder"><i class="fa fa-folder"></i></div>
                    @endif
                    <div>
                        <div class="cat-identity-name">{{ $category->name }}</div>
                        <div class="cat-identity-id">ID #{{ $category->id }}</div>
                    </div>
                </div>
            </div>

            @php $hasChildren = $category->children()->exists(); @endphp

            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data" id="categoryForm">
                @csrf
                @method('PUT')

                <div class="form-layout">

                    <!-- LEFT column -->
                    <div>
                        <div class="section-card">
                            <div class="section-card-header"><h5>Basic Information</h5></div>
                            <div class="section-card-body">

                                <div class="field-group">
                                    <label class="field-label">Name <span class="req">*</span></label>
                                    <input type="text" name="name" id="name" class="field-input" required
                                        value="{{ old('name', $category->name) }}" placeholder="e.g. Charging Cables">
                                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Slug</label>
                                    <div class="slug-wrap">
                                        <span class="slug-prefix">/cat/</span>
                                        <input type="text" name="slug" id="slug" class="field-input slug-input"
                                            value="{{ old('slug', $category->slug) }}" placeholder="auto-generated">
                                    </div>
                                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                                    <div class="field-hint">Auto-filled from name. Edit to customise the URL.</div>
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Sub Title</label>
                                    <input type="text" name="sub_title" class="field-input"
                                        value="{{ old('sub_title', $category->sub_title) }}" placeholder="Short description shown on the category card">
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Group</label>
                                    <select name="group_id" id="groupSelect" class="field-select">
                                        <option value="">— No group (e.g. LED TV) —</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}" {{ old('group_id', $category->group_id) == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('group_id')<div class="field-error">{{ $message }}</div>@enderror
                                    <div class="field-hint" id="groupHint">The menu group this category appears under.</div>
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Parent Category</label>
                                    <select name="parent_id" id="parentSelect" class="field-select" {{ $hasChildren ? 'disabled' : '' }}>
                                        <option value="">— None (top-level) —</option>
                                        @foreach($parents as $parent)
                                            <option value="{{ $parent->id }}" data-group="{{ $parent->group_id }}"
                                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')<div class="field-error">{{ $message }}</div>@enderror
                                    <div class="field-hint">{{ $hasChildren ? 'This category has sub categories, so it stays top-level.' : 'Pick a parent to make this a sub category.' }}</div>
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Shipping Type <span class="req">*</span></label>
                                    <select name="shipping_type" class="field-select" required>
                                        <option value="weight" {{ old('shipping_type', $category->shipping_type) === 'weight' ? 'selected' : '' }}>By Weight</option>
                                        <option value="dimension" {{ old('shipping_type', $category->shipping_type) === 'dimension' ? 'selected' : '' }}>By Dimension</option>
                                        <option value="pcs" {{ old('shipping_type', $category->shipping_type) === 'pcs' ? 'selected' : '' }}>By Number of Pcs</option>
                                    </select>
                                    @error('shipping_type')<div class="field-error">{{ $message }}</div>@enderror
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Default GST</label>
                                    <select name="tax_class_id" class="field-select">
                                        <option value="">— Use default class —</option>
                                        @foreach($taxClasses as $tc)
                                            <option value="{{ $tc->id }}" {{ old('tax_class_id', $category->tax_class_id) == $tc->id ? 'selected' : '' }}>
                                                {{ $tc->name }} ({{ rtrim(rtrim(number_format($tc->rate, 2), '0'), '.') }}%){{ $tc->is_default ? ' · Default' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="field-hint">Applies to every product in this category unless the product has its own class.</div>
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Sort Order</label>
                                    <input type="number" name="sort_order" class="field-input" placeholder="0"
                                        value="{{ old('sort_order', $category->sort_order) }}" style="max-width:120px">
                                    <div class="field-hint">Lower numbers appear first.</div>
                                </div>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header"><h5>Size Chart</h5></div>
                            <div class="section-card-body">
                                <div class="field-group">
                                    <textarea name="size_chart" id="size_chart" class="field-textarea">{{ old('size_chart', $category->size_chart) }}</textarea>
                                    <div class="field-hint">Add a table or text with measurements. Shown to customers on products in this category.</div>
                                </div>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header"><h5>SEO</h5></div>
                            <div class="section-card-body">
                                <div class="field-group">
                                    <label class="field-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="field-input"
                                        value="{{ old('meta_title', $category->meta_title) }}" placeholder="Page title for search engines">
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Meta Description</label>
                                    <textarea name="meta_description" class="field-textarea"
                                        placeholder="Brief description shown in search results (150–160 chars recommended)">{{ old('meta_description', $category->meta_description) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT column -->
                    <div>
                        <div class="section-card">
                            <div class="section-card-header"><h5>Image</h5></div>
                            <div class="section-card-body">

                                @if($category->image)
                                    <div class="current-image-wrap" id="currentImageWrap">
                                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                                        <div class="current-image-info">
                                            <strong>Current image</strong>
                                            Upload a new file below to replace it.
                                        </div>
                                    </div>
                                @endif

                                <div class="file-upload-area" id="uploadArea">
                                    <input type="file" name="image" accept="image/*" id="imageInput">
                                    <div class="upload-icon"><i class="fa fa-cloud-upload"></i></div>
                                    <p>Click or drag an image here</p>
                                    <small>PNG, JPG, WEBP — max 2 MB</small>
                                </div>
                                <div id="imagePreview">
                                    <img id="previewImg" src="" alt="Preview">
                                    <div><button type="button" onclick="clearImage()"><i class="fa fa-times"></i> Remove</button></div>
                                </div>
                                @error('image')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header"><h5>Settings</h5></div>
                            <div class="section-card-body" style="padding:16px 20px">

                                <div class="toggle-row">
                                    <div>
                                        <div class="toggle-label">Status</div>
                                        <div class="toggle-sub">Visible to customers</div>
                                    </div>
                                    <select name="status" class="field-select-sm">
                                        <option value="1" {{ (string) (int) old('status', $category->status) === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ (string) (int) old('status', $category->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <div class="toggle-row">
                                    <div>
                                        <div class="toggle-label">Popular</div>
                                        <div class="toggle-sub">Show in popular list</div>
                                    </div>
                                    <select name="is_popular" class="field-select-sm">
                                        <option value="0" {{ (string) (int) old('is_popular', $category->is_popular) === '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ (string) (int) old('is_popular', $category->is_popular) === '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>

                                <div class="toggle-row">
                                    <div>
                                        <div class="toggle-label">Featured</div>
                                        <div class="toggle-sub">Highlight on homepage</div>
                                    </div>
                                    <select name="is_featured" class="field-select-sm">
                                        <option value="0" {{ (string) (int) old('is_featured', $category->is_featured) === '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ (string) (int) old('is_featured', $category->is_featured) === '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>

                                <div class="toggle-row">
                                    <div>
                                        <div class="toggle-label">Show In Navbar</div>
                                        <div class="toggle-sub">Display in main menu</div>
                                    </div>
                                    <select name="show_in_navbar" class="field-select-sm">
                                        <option value="0" {{ (string) (int) old('show_in_navbar', $category->show_in_navbar) === '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ (string) (int) old('show_in_navbar', $category->show_in_navbar) === '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="redirect" value="{{ $redirect ?? url()->previous() }}">

                <div class="action-bar">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" id="saveBtn" class="btn-primary-dash">
                        <i class="fa fa-save"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.footer')

<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
<script>
$('#size_chart').summernote({
    height: 280,
    placeholder: 'Add size chart table or measurements…',
    toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link']],
        ['view', ['codeview']]
    ]
});

// Auto-generate slug (an existing slug is not overwritten)
let manualSlug = $('#slug').val() !== '';
$('#slug').on('input', function () { manualSlug = true; });
$('#name').on('input', function () {
    if (!manualSlug) {
        $('#slug').val($(this).val().toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, ''));
    }
});

document.getElementById('categoryForm').addEventListener('submit', function () {
    const btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving…';
});

document.getElementById('imageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imagePreview').style.display = 'block';
        document.getElementById('uploadArea').style.display = 'none';
        const cur = document.getElementById('currentImageWrap');
        if (cur) cur.style.display = 'none';
    };
    reader.readAsDataURL(file);
});

function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadArea').style.display = 'block';
    const cur = document.getElementById('currentImageWrap');
    if (cur) cur.style.display = 'flex';
}

// Group <-> Parent behaviour
(function () {
    const group = document.getElementById('groupSelect');
    const parent = document.getElementById('parentSelect');
    const hint = document.getElementById('groupHint');
    const defaultHint = hint.textContent;

    function filterParents() {
        Array.from(parent.options).forEach(o => {
            if (!o.value) return;
            const ok = !group.value || o.dataset.group === group.value;
            o.hidden = !ok;
            o.disabled = !ok;
        });
        if (parent.value && parent.selectedOptions[0].disabled) parent.value = '';
    }

    function syncFromParent() {
        if (parent.value) {
            group.value = parent.selectedOptions[0].dataset.group || '';
            group.disabled = true; // sub category inherits the group
            hint.textContent = 'Inherited from the parent category.';
        } else {
            group.disabled = false;
            hint.textContent = defaultHint;
        }
    }

    group.addEventListener('change', filterParents);
    parent.addEventListener('change', () => { syncFromParent(); filterParents(); });

    syncFromParent();
    filterParents();
})();
</script>