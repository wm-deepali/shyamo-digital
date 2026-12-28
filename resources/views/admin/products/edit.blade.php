@include('admin.top-header')

@php
    // $product comes from the controller
    $priceType = old('price_type', $product->price_type ?? 'single');
    $slabs = old('slabs', $product->priceSlabs->toArray()) ?: [['min_qty' => 1]];
    $selBrands = old('device_brands', $product->deviceBrands->pluck('id')->all());
    $selModels = old('device_models', $product->deviceModels->pluck('id')->all());
    $selCollections = old('collections', $product->collections->pluck('id')->all());
    $selValues = old('attribute_values') ? array_map('intval', collect(old('attribute_values'))->flatten()->all()) : ($selectedAttributeValues ?? []);
    $addons = old('addons', $product->addons->toArray());
    $tabs = [
        'description' => ['Description', 'Product details. Hidden if left empty.'],
        'size_fit' => ['Charging Wire & Warranty', 'Charging wire and warranty details, one point per line. Hidden if left empty.'],
        'shipping_delivery' => ['Shipping', 'One point per line. Hidden if left empty.'],
        'returns_exchange' => ['Returns', 'One point per line. Hidden if left empty.'],
        'compatibility_guide' => ['Compatibility Guide', 'Shown in a popup on the product page. Hidden if left empty.'],
    ];
@endphp

<div class="main-section">
    @include('admin.header')

    <style>
        :root {
            --bg: #f1f2f4;
            --surface: #fff;
            --border: #e3e5e8;
            --text-primary: #202223;
            --text-secondary: #6d7175;
            --text-hint: #8c9196;
            --accent: #303d89;
            --accent-light: #f0f1fc;
            --green: #007a5e;
            --green-bg: #e3f1ec;
            --red: #b22222;
            --red-bg: #fce8e8;
            --radius-sm: 8px;
            --radius-md: 12px;
            --shadow-card: 0 1px 3px rgba(0, 0, 0, .08), 0 0 0 1px var(--border);
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .cke_notifications_area,
        .cke_notification,
        .cke_notification_warning {
            display: none !important;
        }

        .cke {
            border-radius: var(--radius-sm) !important;
            border: 1px solid var(--border) !important;
            overflow: hidden;
        }

        .cke_top {
            background: #fafafa !important;
            border-bottom: 1px solid var(--border) !important;
        }

        .product-page {
            background: var(--bg);
            padding: 24px 28px;
            min-height: 100vh;
            font-family: var(--font);
            color: var(--text-primary);
        }

        .product-page * {
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 20px;
            font-weight: 650;
            margin: 0;
        }

        .crumb {
            font-size: 12.5px;
            color: var(--text-hint);
            margin-top: 3px;
        }

        .crumb a {
            color: var(--accent);
            text-decoration: none;
        }

        .crumb span {
            margin: 0 5px;
        }

        .prod-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 10px 14px;
            box-shadow: var(--shadow-card);
        }

        .prod-identity img {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-sm);
            object-fit: cover;
        }

        .prod-identity strong {
            display: block;
            font-size: 14px;
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .prod-identity small {
            font-size: 12px;
            color: var(--text-hint);
        }

        .product-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 20px;
            align-items: start;
        }

        .section-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .section-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-card-header h5 {
            font-size: 13px;
            font-weight: 650;
            margin: 0;
        }

        .section-card-body {
            padding: 20px;
        }

        .field-group {
            margin-bottom: 16px;
        }

        .field-group:last-child {
            margin-bottom: 0;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: .03em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .field-label .req {
            color: var(--red);
            margin-left: 2px;
        }

        .field-input,
        .field-select,
        .field-textarea {
            width: 100%;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 0 12px;
            font-size: 13.5px;
            color: var(--text-primary);
            background: var(--surface);
            outline: none;
            font-family: var(--font);
        }

        .field-textarea {
            height: auto;
            padding: 10px 12px;
            min-height: 90px;
            resize: vertical;
        }

        .field-input:focus,
        .field-select:focus,
        .field-textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(48, 61, 137, .12);
        }

        .field-input[readonly] {
            background: var(--bg);
            color: var(--text-secondary);
        }

        .field-hint {
            font-size: 11.5px;
            color: var(--text-hint);
            margin-top: 4px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .grid-2 .field-group {
            margin: 0;
        }

        .final-price-box {
            background: var(--accent-light);
            border: 1px solid #c7cdf5;
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
            color: var(--accent);
            font-weight: 700;
            font-size: 20px;
        }

        .final-price-box .label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .slab-row {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .check-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 13px;
            margin: 0 0 8px;
        }

        .check-toggle:hover,
        .check-toggle:has(input:checked) {
            border-color: var(--accent);
            background: var(--accent-light);
        }

        .check-toggle input {
            accent-color: var(--accent);
            margin: 0;
        }

        .chip-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip-wrap .check-toggle {
            margin: 0;
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .upload-area {
            border: 2px dashed var(--border);
            border-radius: var(--radius-md);
            padding: 20px;
            text-align: center;
            position: relative;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .upload-area:hover {
            border-color: var(--accent);
            background: var(--accent-light);
        }

        .upload-area input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .media-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .thumb-box {
            position: relative;
        }

        .thumb-box img,
        .thumb-box video {
            width: 76px;
            height: 76px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            border: 1px solid var(--border);
            display: block;
        }

        .thumb-box video {
            width: 120px;
            background: #000;
        }

        .thumb-box.sm img {
            width: 50px;
            height: 50px;
        }

        .thumb-default {
            text-align: center;
            margin-top: 4px;
            font-size: 11px;
            color: var(--text-hint);
        }

        .remove-btn {
            position: absolute;
            top: -6px;
            right: -6px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--red);
            color: #fff;
            border: 2px solid #fff;
            font-size: 11px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .content-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            padding: 10px 20px 0;
            border-bottom: 1px solid var(--border);
            background: #fafafa;
        }

        .content-tab-btn {
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 9px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .content-tab-btn.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }

        .content-tab-panel {
            display: none;
        }

        .content-tab-panel.active {
            display: block;
        }

        .variants-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .variants-table th {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--text-hint);
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            background: #fafafa;
            text-align: left;
            white-space: nowrap;
        }

        .variants-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .variants-table .field-input,
        .variants-table .field-select {
            height: 34px;
            font-size: 13px;
            min-width: 90px;
        }

        .variant-row-excluded {
            opacity: .55;
            background: #fafafa;
        }

        .variant-note {
            font-size: 11.5px;
            color: var(--text-hint);
            padding: 10px 20px;
            background: #fafafa;
        }

        .attr-accordion {
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            margin-bottom: 10px;
            overflow: hidden;
        }

        .attr-accordion-header {
            display: flex;
            justify-content: space-between;
            padding: 12px 14px;
            cursor: pointer;
            background: #fafafa;
            font-size: 13px;
            font-weight: 600;
        }

        .attr-accordion-body {
            display: none;
            padding: 14px;
        }

        .attr-accordion.open .attr-accordion-body {
            display: block;
        }

        .attr-badge {
            font-size: 10px;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 20px;
            background: var(--accent-light);
            color: var(--accent);
            margin-left: 6px;
        }

        .btn-primary-dash,
        .btn-secondary-dash,
        .btn-outline-accent {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: var(--radius-sm);
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none !important;
            font-family: var(--font);
        }

        .btn-primary-dash {
            background: var(--accent);
            color: #fff !important;
            border: none;
        }

        .btn-primary-dash:disabled {
            opacity: .65;
        }

        .btn-secondary-dash {
            background: var(--surface);
            color: var(--text-primary) !important;
            border: 1px solid var(--border);
            font-weight: 500;
        }

        .btn-outline-accent {
            background: var(--accent-light);
            color: var(--accent);
            border: 1px solid #c7cdf5;
            margin-bottom: 16px;
        }

        .action-bar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            padding: 14px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        @media(max-width:960px) {
            .product-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:640px) {
            .product-page {
                padding: 16px;
            }

            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .slab-row {
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="app-content content container-fluid">
        <div class="product-page">

            <div class="page-header">
                <div>
                    <h1>Edit Product</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.products.index') }}">Products</a><span>›</span>Edit Product
                    </div>
                </div>
                @if($product->exists)
                    @php $defaultImg = $product->images->firstWhere('is_default', true) ?? $product->images->first(); @endphp
                    <div class="prod-identity">
                        @if($defaultImg)<img src="{{ asset('storage/' . $defaultImg->image) }}"
                        alt="{{ $product->name }}">@endif
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <small>ID #{{ $product->id }} · {{ $product->status ? 'Active' : 'Inactive' }}</small>
                        </div>
                    </div>
                @endif
            </div>

            @if ($errors->any())
                <div class="section-card" style="border-color:#f3b9b9">
                    <div class="section-card-body" style="color:var(--red);font-size:13px">
                        <strong>Please fix the following:</strong>
                        <ul style="margin:8px 0 0 18px;padding:0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.update', $product->id) }}"
                enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')

                <div class="product-layout">
                    <div>
                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Basic Information</h5>
                            </div>
                            <div class="section-card-body">
                                <div class="field-group">
                                    <label class="field-label">Category <span class="req">*</span></label>
                                    <select name="category_id" id="category_id" class="field-select" required>
                                        <option value="">— Select Category —</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field-group" id="subcategory-wrapper" style="display:none">
                                    <label class="field-label">Sub Category</label>
                                    <select name="subcategory_id" id="subcategory_id" class="field-select">
                                        @if(old('subcategory_id', $product->subcategory_id))
                                            <option value="{{ old('subcategory_id', $product->subcategory_id) }}" selected>
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Product Name <span class="req">*</span></label>
                                    <input type="text" name="name" id="product_name" class="field-input" required
                                        value="{{ old('name', $product->name) }}"
                                        placeholder="e.g. 20W Type-C Fast Charger">
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Slug</label>
                                    <input type="text" name="slug" id="slug" class="field-input"
                                        value="{{ old('slug', $product->slug) }}" placeholder="auto-generated">
                                    <div class="field-hint">Optional — auto-generated from product name if left blank
                                    </div>
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Short Description</label>
                                    <textarea name="short_description" class="field-textarea"
                                        rows="3">{{ old('short_description', $product->short_description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Content</h5>
                            </div>
                            <div class="content-tabs">
                                @foreach($tabs as $field => [$label, $hint])
                                    <button type="button" class="content-tab-btn {{ $loop->first ? 'active' : '' }}"
                                        data-tab="{{ $field }}">{{ $label }}</button>
                                @endforeach
                            </div>
                            <div class="section-card-body">
                                @foreach($tabs as $field => [$label, $hint])
                                    <div class="content-tab-panel {{ $loop->first ? 'active' : '' }}"
                                        data-panel="{{ $field }}">
                                        <textarea name="{{ $field }}" id="{{ $field }}"
                                            class="field-textarea">{{ old($field, $product->$field) }}</textarea>
                                        <div class="field-hint">{{ $hint }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Pricing</h5>
                            </div>
                            <div class="section-card-body">
                                @if(\App\Services\Tax::enabled())
                                    <div class="field-hint" style="margin-bottom:14px">Prices are entered
                                        <b>{{ \App\Services\Tax::inclusive() ? 'including' : 'excluding' }} GST</b> (GST
                                        &amp; Invoice settings).
                                    </div>
                                @endif
                                <div class="field-group">
                                    <label class="field-label">Price Type</label>
                                    <select name="price_type" id="price_type" class="field-select">
                                        <option value="single" {{ $priceType === 'single' ? 'selected' : '' }}>Single
                                            Price</option>
                                        <option value="slab" {{ $priceType === 'slab' ? 'selected' : '' }}>Quantity Range
                                            Price</option>
                                    </select>
                                </div>
                                <div class="grid-3">
                                    <div>
                                        <label class="field-label">Retailer Price</label>
                                        <input type="number" step="0.01" min="0" name="mrp" id="mrp" class="field-input"
                                            value="{{ old('mrp', $product->mrp) }}">
                                    </div>
                                    <div class="single-only">
                                        <label class="field-label">Discount Type</label>
                                        <select name="discount_type" id="discount_type" class="field-select">
                                            <option value="amount" {{ old('discount_type', $product->discount_type) === 'amount' ? 'selected' : '' }}>Amount (₹)
                                            </option>
                                            <option value="percentage" {{ old('discount_type', $product->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage
                                                (%)</option>
                                        </select>
                                    </div>
                                    <div class="single-only">
                                        <label class="field-label">Discount</label>
                                        <input type="number" step="0.01" min="0" name="discount" id="discount"
                                            class="field-input" value="{{ old('discount', $product->discount) }}">
                                    </div>
                                </div>
                                <div class="final-price-box single-only">
                                    <span class="label">Final Price</span>
                                    <span>₹<span id="price-display">0.00</span></span>
                                    <input type="hidden" name="price" id="price"
                                        value="{{ old('price', $product->price) }}">
                                </div>
                                <div id="slab-box" style="margin-top:14px">
                                    <div class="field-hint">Price per piece. Leave Max empty on the last range for "and
                                        above".</div>
                                    <div id="slab-rows">
                                        @foreach($slabs as $i => $s)
                                            <div class="slab-row">
                                                <input type="number" min="1" name="slabs[{{ $i }}][min_qty]"
                                                    class="field-input" placeholder="Min qty"
                                                    value="{{ $s['min_qty'] ?? '' }}">
                                                <input type="number" min="1" name="slabs[{{ $i }}][max_qty]"
                                                    class="field-input" placeholder="Max qty"
                                                    value="{{ $s['max_qty'] ?? '' }}">
                                                <input type="number" min="0" step="0.01" name="slabs[{{ $i }}][price]"
                                                    class="field-input" placeholder="Price ₹"
                                                    value="{{ $s['price'] ?? '' }}">
                                                <button type="button" class="btn-secondary-dash slab-remove">×</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn-secondary-dash" id="slab-add"
                                        style="margin-top:10px">+ Add Range</button>
                                </div>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Media</h5>
                            </div>
                            <div class="section-card-body">
                                @if($product->images->count())
                                    <label class="field-label">Current Images</label>
                                    <div class="media-grid" id="existingMedia" style="margin:0 0 16px">
                                        @foreach($product->images as $img)
                                            <div class="thumb-box">
                                                <img src="{{ asset('storage/' . $img->image) }}" alt="">
                                                <button type="button" class="remove-btn remove-existing"
                                                    data-name="delete_images[]" data-id="{{ $img->id }}">×</button>
                                                <div class="thumb-default"><input type="radio" name="default_type"
                                                        value="old_{{ $img->id }}" {{ $img->is_default ? 'checked' : '' }}>
                                                    Default</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="field-group">
                                    <label class="field-label">Upload Images</label>
                                    <div class="upload-area">
                                        <input type="file" id="images" name="images[]" multiple accept="image/*">
                                        Click or drag images — max 6, 2 MB each
                                    </div>
                                    <div id="previewContainer" class="media-grid"></div>
                                </div>
                                @if($product->videos->count())
                                    <label class="field-label">Current Videos</label>
                                    <div class="media-grid" style="margin:0 0 16px">
                                        @foreach($product->videos as $vid)
                                            <div class="thumb-box">
                                                <video src="{{ asset('storage/' . $vid->video) }}" muted></video>
                                                <button type="button" class="remove-btn remove-existing"
                                                    data-name="delete_videos[]" data-id="{{ $vid->id }}">×</button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="field-group">
                                    <label class="field-label">Upload Video</label>
                                    <div class="upload-area">
                                        <input type="file" id="videos" name="videos[]" multiple accept="video/*">
                                        Click or drag video — max 3, 20 MB each
                                    </div>
                                    <div id="videoPreviewContainer" class="media-grid"></div>
                                </div>
                            </div>
                        </div>

                        <div class="section-card" id="shipping-card">
                            <div class="section-card-header">
                                <h5>Shipping Details</h5>
                            </div>
                            <div class="section-card-body">
                                <div class="ship-weight" style="margin-bottom:16px">
                                    <label class="field-label">Weight (grams)</label>
                                    <input type="number" min="1" name="weight" class="field-input"
                                        value="{{ old('weight', $product->weight) }}">
                                </div>
                                <div class="ship-dimension">
                                    <div class="grid-3">
                                        @foreach(['length' => 'Length (cm)', 'width' => 'Width (cm)', 'height' => 'Height (cm)'] as $field => $label)
                                            <div>
                                                <label class="field-label">{{ $label }}</label>
                                                <input type="number" min="0" step="0.01" name="{{ $field }}"
                                                    class="field-input" value="{{ old($field, $product->$field) }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="ship-pcs field-hint">This category charges by number of pcs, so nothing is
                                    needed here.</div>
                            </div>
                        </div>

                        @include('admin.products._compatible-devices')

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Addon Options</h5>
                                <button type="button" class="btn-secondary-dash" id="add-addon-row">+ Add
                                    Option</button>
                            </div>
                            <div class="section-card-body" style="padding:0;overflow-x:auto">
                                <table class="variants-table">
                                    <thead>
                                        <tr>
                                            <th>Detail</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="addon-table-body">
                                        @foreach($addons as $i => $addon)
                                            <tr>
                                                <td><input type="text" name="addons[{{ $i }}][detail]" class="field-input"
                                                        value="{{ $addon['detail'] ?? '' }}"></td>
                                                <td><input type="text" name="addons[{{ $i }}][description]"
                                                        class="field-input" value="{{ $addon['description'] ?? '' }}"></td>
                                                <td><input type="number" step="0.01" name="addons[{{ $i }}][price]"
                                                        class="field-input" value="{{ $addon['price'] ?? '' }}"></td>
                                                <td><button type="button" class="btn-secondary-dash addon-remove">×</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="attribute-container"></div>
                        <div id="variant-btn-wrapper" style="display:none">
                            <button type="button" id="generate-variants" class="btn-outline-accent"><i
                                    class="fa fa-cogs"></i> Generate / Refresh Variants</button>
                        </div>
                        <div id="variant-container"></div>
                    </div>

                    <div>
                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Status</h5>
                            </div>
                            <div class="section-card-body">
                                <select name="status" class="field-select">
                                    <option value="1" {{ old('status', $product->status ?? 1) ? 'selected' : '' }}>
                                        Active</option>
                                    <option value="0" {{ !old('status', $product->status ?? 1) ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Inventory</h5>
                            </div>
                            <div class="section-card-body">
                                <div class="field-group">
                                    <label class="field-label">GST</label>
                                    <select name="tax_class_id" id="tax_class_id" class="field-select">
                                        <option value="">— Use category / default class —</option>
                                        @foreach($taxClasses as $tc)
                                            <option value="{{ $tc->id }}" {{ old('tax_class_id', $product->tax_class_id) == $tc->id ? 'selected' : '' }}>{{ $tc->name }}
                                                ({{ rtrim(rtrim(number_format($tc->rate, 2), '0'), '.') }}%){{ $tc->is_default ? ' · Default' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="field-hint">Filled from the category. Change only if this product
                                        differs.</div>
                                </div>
                                <div class="grid-2">
                                    <div class="field-group">
                                        <label class="field-label">SKU</label>
                                        <input type="text" name="sku" class="field-input"
                                            value="{{ old('sku', $product->sku) }}">
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label">Stock</label>
                                        <input type="number" min="0" name="stock" class="field-input"
                                            value="{{ old('stock', $product->stock) }}">
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label">Min Qty</label>
                                        <input type="number" min="1" name="min_qty" class="field-input"
                                            value="{{ old('min_qty', $product->min_qty) }}" placeholder="1">
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label">Dispatch Time</label>
                                        <input type="text" name="delivery_time" class="field-input"
                                            value="{{ old('delivery_time', $product->delivery_time) }}"
                                            placeholder="e.g. 2–4 days">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>Collections</h5>
                            </div>
                            <div class="section-card-body">
                                @foreach($collections as $collection)
                                    <label class="check-toggle"><input type="checkbox" name="collections[]"
                                            value="{{ $collection->id }}" {{ in_array($collection->id, $selCollections) ? 'checked' : '' }}> <span>{{ $collection->name }}</span></label>
                                @endforeach
                            </div>
                        </div>

                        <div class="section-card">
                            <div class="section-card-header">
                                <h5>SEO</h5>
                            </div>
                            <div class="section-card-body">
                                <div class="field-group">
                                    <label class="field-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="field-input"
                                        value="{{ old('meta_title', $product->meta_title) }}">
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Meta Description</label>
                                    <textarea name="meta_description"
                                        class="field-textarea">{{ old('meta_description', $product->meta_description) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="action-bar">
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" id="saveBtn" class="btn-primary-dash"><i class="fa fa-save"></i> Update
                        Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    const isEdit = @json($product->exists);
    const selectedValues = @json($selValues);
    const existing = @json($existingVariantsByType ?? (object) []);
    const shippingTypes = @json($shippingTypes);
    const gstMap = @json($gstMap);
    const storageUrl = "{{ asset('storage') }}";
    const subUrl = "{{ url('admin/products/subcategories') }}";
    const attrUrl = "{{ url('admin/products/category-attributes') }}";
    const TYPES = ['price', 'image', 'stock', 'sku'];
    const esc = v => $('<i>').text(v ?? '').html().replace(/"/g, '&quot;');
    const comboKey = ids => ids.map(Number).sort((a, b) => a - b).join(',');

    let variantData = {}, variantFiles = {}, images = [], videos = [];
    let slabNext = {{ max(array_keys($slabs)) + 1 }};
    let addonNext = {{ count($addons) ? max(array_keys($addons)) + 1 : 0 }};

    function resetVariantData() {
        TYPES.forEach(t => variantData[t] = {});
    }
    resetVariantData();
    TYPES.forEach(t => (existing[t] || []).forEach(v => variantData[t][comboKey(v.attribute_value_ids)] = v));

    CKEDITOR.config.versionCheck = false;
    @json(array_keys($tabs)).forEach(id => CKEDITOR.replace(id));

    $('.content-tab-btn').on('click', function () {
        const tab = $(this).data('tab');
        $('.content-tab-btn, .content-tab-panel').removeClass('active');
        $(this).addClass('active');
        $('[data-panel="' + tab + '"]').addClass('active');
        setTimeout(() => CKEDITOR.instances[tab].resize('100%', 200), 0);
    });

    $('#product_name').on('input', function () {
        if (!isEdit) $('#slug').val(this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''));
    });

    /* Pricing */
    function calc(mrp, discount, type) {
        return Math.max(0, type === 'percentage' ? mrp - mrp * discount / 100 : mrp - discount).toFixed(2);
    }
    function calcPrice() {
        const p = calc(+$('#mrp').val() || 0, +$('#discount').val() || 0, $('#discount_type').val());
        $('#price').val(p);
        $('#price-display').text(p);
    }
    function togglePrice() {
        const slab = $('#price_type').val() === 'slab';
        $('#slab-box').toggle(slab);
        $('.single-only').toggle(!slab);
    }
    $('#mrp, #discount, #discount_type').on('input change', calcPrice);
    $('#price_type').on('change', togglePrice);

    $('#slab-add').on('click', function () {
        const n = slabNext++;
        $('#slab-rows').append(`<div class="slab-row">
        <input type="number" min="1" name="slabs[${n}][min_qty]" class="field-input" placeholder="Min qty">
        <input type="number" min="1" name="slabs[${n}][max_qty]" class="field-input" placeholder="Max qty">
        <input type="number" min="0" step="0.01" name="slabs[${n}][price]" class="field-input" placeholder="Price ₹">
        <button type="button" class="btn-secondary-dash slab-remove">×</button></div>`);
    });
    $(document).on('click', '.slab-remove', function () { $(this).closest('.slab-row').remove(); });

    /* Shipping, GST, devices */
    function toggleShipping() {
        const type = shippingTypes[$('#subcategory_id').val() || $('#category_id').val()];
        $('#shipping-card').toggle(!!type);
        $('.ship-weight, .ship-dimension').toggle(!!type && type !== 'pcs');
        $('.ship-pcs').toggle(type === 'pcs');
    }
    function setGst() {
        $('#tax_class_id').val(gstMap[$('#subcategory_id').val()] || gstMap[$('#category_id').val()] || '');
    }
    function toggleModels() {
        $('.dev-brand').each(function () {
            const box = $(this).closest('.dev-group').find('.dev-models');
            box.toggle(this.checked);
            if (!this.checked) box.find('input').prop('checked', false);
        });
    }
    $('.dev-brand').on('change', toggleModels);

    /* Select All Brands */
    if ($('.dev-brand').length) {
        $('.dev-brand').first().closest('.dev-group').before(
            '<label class="check-toggle"><input type="checkbox" id="select-all-brands"> <strong>Select All Brands</strong></label>'
        );

        const syncSelectAll = () => {
            const total = $('.dev-brand').length;
            const checked = $('.dev-brand:checked').length;
            $('#select-all-brands')
                .prop('checked', checked === total)
                .prop('indeterminate', checked > 0 && checked < total);
        };

        $('#select-all-brands').on('change', function () {
            $('.dev-brand').prop('checked', this.checked);
            toggleModels();
        });

        $('.dev-brand').on('change', syncSelectAll);
        syncSelectAll(); // old() values ke liye
    }

    /* Addons */
    $('#add-addon-row').on('click', function () {
        const n = addonNext++;
        $('#addon-table-body').append(`<tr>
        <td><input type="text" name="addons[${n}][detail]" class="field-input" placeholder="e.g. Gift Wrapping"></td>
        <td><input type="text" name="addons[${n}][description]" class="field-input"></td>
        <td><input type="number" step="0.01" name="addons[${n}][price]" class="field-input"></td>
        <td><button type="button" class="btn-secondary-dash addon-remove">×</button></td></tr>`);
    });
    $(document).on('click', '.addon-remove', function () { $(this).closest('tr').remove(); });

    /* Images and videos */
    function fileChange(input, list, max, render) {
        const files = Array.from(input.files);
        if (list.length + files.length > max) alert('Maximum ' + max + ' files allowed');
        else list.push(...files);
        input.value = '';
        render();
    }
    function renderImages() {
        const noOld = !$('#existingMedia .thumb-box').length;
        $('#previewContainer').html(images.map((f, i) => `<div class="thumb-box"><img src="${URL.createObjectURL(f)}">
        <button type="button" class="remove-btn remove-image" data-i="${i}">×</button>
        <div class="thumb-default"><input type="radio" name="${isEdit ? 'default_type' : 'default_image'}" value="${isEdit ? 'new_' + i : i}" ${noOld && i === 0 ? 'checked' : ''}> Default</div></div>`).join(''));
    }
    function renderVideos() {
        $('#videoPreviewContainer').html(videos.map((f, i) => `<div class="thumb-box"><video src="${URL.createObjectURL(f)}" muted></video>
        <button type="button" class="remove-btn remove-video" data-i="${i}">×</button></div>`).join(''));
    }
    $('#images').on('change', function () { fileChange(this, images, 6, renderImages); });
    $('#videos').on('change', function () { fileChange(this, videos, 3, renderVideos); });
    $(document).on('click', '.remove-image', function () { images.splice($(this).data('i'), 1); renderImages(); });
    $(document).on('click', '.remove-video', function () { videos.splice($(this).data('i'), 1); renderVideos(); });
    $(document).on('click', '.remove-existing', function () {
        if (!confirm('Remove this file?')) return;
        $('<input>').attr({ type: 'hidden', name: $(this).data('name'), value: $(this).data('id') }).appendTo('#productForm');
        $(this).closest('.thumb-box').remove();
    });

    /* Category, sub category, attributes */
    function loadSubcategories(categoryId, selected) {
        $('#subcategory-wrapper').hide();
        if (!categoryId) return $('#subcategory_id').html('');
        $.get(subUrl + '/' + categoryId, function (list) {
            $('#subcategory_id').html('<option value="">Select Sub Category</option>' + list.map(s => `<option value="${s.id}">${esc(s.name)}</option>`).join(''));
            $('#subcategory_id').val(selected || '');
            $('#subcategory-wrapper').toggle(list.length > 0);
            toggleShipping();
        });
    }

    function loadAttributes(showExisting) {
        const categoryId = $('#category_id').val();
        $('#attribute-container, #variant-container').html('');
        $('#variant-btn-wrapper').hide();
        if (!categoryId) return;

        $.get(attrUrl + '/' + categoryId, { sub: $('#subcategory_id').val() }, function (list) {
            if (!list.length) return;

            const blocks = list.map(item => {
                const a = item.attribute;
                const values = (a.values || []).map(v => `<label class="check-toggle">
                <input type="checkbox" class="attribute-value" name="attribute_values[${a.id}][]" value="${v.id}"
                    data-attribute-id="${a.id}" data-value-name="${esc(v.value)}" data-variant="${item.used_for_variant ? 1 : 0}"
                    data-price="${item.price_dependent ? 1 : 0}" data-image="${item.image_dependent ? 1 : 0}"
                    data-stock="${item.stock_dependent ? 1 : 0}" data-sku="${item.sku_dependent ? 1 : 0}"
                    ${selectedValues.includes(v.id) ? 'checked' : ''}> ${esc(v.value)}</label>`).join('');
                const open = (a.values || []).some(v => selectedValues.includes(v.id));
                return `<div class="attr-accordion ${open ? 'open' : ''}">
                <div class="attr-accordion-header"><span>${esc(a.name)}${item.used_for_variant ? '<span class="attr-badge">Variant</span>' : ''}</span><i class="fa fa-chevron-down"></i></div>
                <div class="attr-accordion-body"><div class="chip-wrap">${values || '<span class="field-hint">No values configured for this attribute.</span>'}</div></div></div>`;
            }).join('');

            $('#attribute-container').html(`<div class="section-card"><div class="section-card-header"><h5>Attributes</h5></div><div class="section-card-body">${blocks}</div></div>`);
            $('#variant-btn-wrapper').toggle(list.some(i => i.used_for_variant));
            if (showExisting) renderVariants();
        });
    }

    $(document).on('click', '.attr-accordion-header', function () { $(this).parent().toggleClass('open'); });

    $('#category_id').on('change', function () {
        $('#subcategory_id').html('');
        resetVariantData();
        loadSubcategories(this.value);
        loadAttributes(false);
        setGst();
        toggleShipping();
    });
    $('#subcategory_id').on('change', function () {
        resetVariantData();
        loadAttributes(false);
        setGst();
        toggleShipping();
    });

    /* Variants */
    function captureVariants(type) {
        $(`.variant-row[data-type="${type}"]`).each(function () {
            const key = String($(this).attr('data-key'));
            const data = variantData[type][key] || {};
            $(this).find('[data-field]').each(function () {
                const field = $(this).data('field');
                if (field === 'excluded') data.is_available = !this.checked;
                else data[field] = this.value;
            });
            variantData[type][key] = data;
        });
    }

    function cartesian(groups) {
        return groups.reduce((all, group) => all.flatMap(c => group.map(v => [...c, v])), [[]]);
    }

    function variantRow(type, index, combo) {
        const key = comboKey(combo.map(c => c.id));
        const d = variantData[type][key] || {};
        const prefix = `variants_${type}[${index}]`;
        const off = d.is_available === false;
        const input = (field, attrs) => `<input ${attrs} data-field="${field}" name="${prefix}[${field}]" class="field-input" value="${esc(d[field])}">`;
        let cells = `<td><strong>${combo.map(c => esc(c.name)).join(' / ')}</strong>
        <input type="hidden" data-field="id" name="${prefix}[id]" value="${d.id || ''}">
        ${combo.map(c => `<input type="hidden" name="${prefix}[values][]" value="${c.id}">`).join('')}</td>`;

        if (type === 'sku') cells += `<td>${input('sku', 'type="text"')}</td>`;
        if (type === 'stock') cells += `<td>${input('stock', 'type="number"')}</td>`;
        if (type === 'price') {
            cells += `<td>${input('mrp', 'type="number" step="0.01"')}</td>
            <td><select data-field="discount_type" name="${prefix}[discount_type]" class="field-select">
                <option value="amount">Amount</option><option value="percentage" ${d.discount_type === 'percentage' ? 'selected' : ''}>%</option></select></td>
            <td>${input('discount', 'type="number" step="0.01"')}</td>
            <td>${input('price', 'type="number" step="0.01" readonly')}</td>`;
        }
        if (type === 'image') {
            const old = (d.images || []).map(img => `<div class="thumb-box sm"><img src="${storageUrl}/${img.image}">
            <button type="button" class="remove-btn remove-existing" data-name="delete_variant_images[]" data-id="${img.id}">×</button></div>`).join('');
            cells += `<td style="min-width:220px"><div class="media-grid">${old}</div>
            <div class="upload-area" style="padding:10px"><input type="file" class="variant-image-input" data-key="${type + ':' + key}" data-prefix="${prefix}" multiple accept="image/*">Add images</div>
            <div class="media-grid" data-preview="${type + ':' + key}"></div></td>`;
        }
        cells += `<td><label style="font-size:11.5px;white-space:nowrap"><input type="checkbox" data-field="excluded" name="${prefix}[excluded]" ${off ? 'checked' : ''}> Not offered</label></td>`;

        return `<tr class="variant-row ${off ? 'variant-row-excluded' : ''}" data-type="${type}" data-key="${key}">${cells}</tr>`;
    }

    function renderVariants() {
        const heads = {
            price: '<th>Retailer Price</th><th>Discount Type</th><th>Discount</th><th>Final Price</th>',
            image: '<th>Image</th>', stock: '<th>Stock</th>', sku: '<th>SKU</th>'
        };
        const titles = { price: 'Price Variants', image: 'Image Variants', stock: 'Stock Variants', sku: 'SKU Variants' };
        let html = '';

        TYPES.forEach(type => {
            captureVariants(type);
            const groups = {};
            $('.attribute-value:checked').each(function () {
                if ($(this).data('variant') != 1 || $(this).data(type) != 1) return;
                const id = $(this).data('attribute-id');
                (groups[id] = groups[id] || []).push({ id: this.value, name: $(this).attr('data-value-name') });
            });
            if (!Object.keys(groups).length) return;

            const rows = cartesian(Object.values(groups)).map((c, i) => variantRow(type, i, c)).join('');
            html += `<div class="section-card"><div class="section-card-header"><h5>${titles[type]}</h5></div>
            <div style="overflow-x:auto"><table class="variants-table"><thead><tr><th>Variant</th>${heads[type]}<th>Available</th></tr></thead><tbody>${rows}</tbody></table></div>
            <div class="variant-note">Tick "Not offered" for a combination that doesn't exist. Use Stock = 0 for one that is temporarily sold out.</div></div>`;
        });

        $('#variant-container').html(html);
        Object.keys(variantFiles).forEach(renderVariantFiles);
    }
    $('#generate-variants').on('click', renderVariants);

    function renderVariantFiles(key) {
        $(`[data-preview="${key}"]`).html((variantFiles[key] || []).map((f, i) => `<div class="thumb-box sm"><img src="${URL.createObjectURL(f)}">
        <button type="button" class="remove-btn remove-variant-file" data-key="${key}" data-i="${i}">×</button></div>`).join(''));
    }
    $(document).on('change', '.variant-image-input', function () {
        const key = $(this).attr('data-key');
        variantFiles[key] = variantFiles[key] || [];
        fileChange(this, variantFiles[key], 6, () => renderVariantFiles(key));
    });
    $(document).on('click', '.remove-variant-file', function () {
        const key = $(this).attr('data-key');
        variantFiles[key].splice($(this).data('i'), 1);
        renderVariantFiles(key);
    });
    $(document).on('change', '[data-field="excluded"]', function () {
        $(this).closest('tr').toggleClass('variant-row-excluded', this.checked);
    });
    $(document).on('input change', '.variant-row [data-field="mrp"], .variant-row [data-field="discount"], .variant-row [data-field="discount_type"]', function () {
        const row = $(this).closest('tr');
        const get = f => row.find(`[data-field="${f}"]`).val();
        row.find('[data-field="price"]').val(calc(+get('mrp') || 0, +get('discount') || 0, get('discount_type')));
    });

    /* Submit */
    $('#productForm').on('submit', function () {
        const attach = (input, files) => {
            const dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
        };
        attach(document.getElementById('images'), images);
        attach(document.getElementById('videos'), videos);
        $('.variant-image-input').each(function () {
            attach(this, variantFiles[$(this).attr('data-key')] || []);
            this.name = $(this).data('prefix') + '[images][]';
        });
        $('#saveBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
    });

    /* First load */
    calcPrice();
    togglePrice();
    toggleModels();
    toggleShipping();
    loadSubcategories($('#category_id').val(), $('#subcategory_id').val());
    loadAttributes(true);
</script>

@include('admin.footer')