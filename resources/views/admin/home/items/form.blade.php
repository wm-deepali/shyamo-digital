@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    @php $config = \App\Models\HomeItem::SECTIONS[$section]; $has = fn($f) => in_array($f, $config['fields']); @endphp

    <div class="app-content content container-fluid">
        <div class="detail-page">
            <div class="detail-page-header">
                <h1>{{ $item->exists ? 'Edit' : 'Add' }} — {{ $config['name'] }}</h1>
            </div>

            @if ($errors->any())
                <div class="err-box"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                action="{{ $item->exists ? route('admin.home.items.update', $item) : route('admin.home.items.store') }}">
                @csrf
                @if ($item->exists) @method('PUT') @endif
                <input type="hidden" name="section" value="{{ $section }}">

                <div class="section-card">
                    <div class="section-card-body">
                        @foreach (['label' => 'Small Label', 'title' => 'Title *', 'description' => 'Description', 'coupon_code' => 'Coupon Code', 'badge' => $section === 'why' ? 'Icon Class (e.g. fa-solid fa-headset)' : 'Badge (e.g. ₹1,500)'] as $field => $text)
                            @if ($field === 'title' || $has($field))
                                <div class="field-group">
                                    <label class="field-label">{{ $text }}</label>
                                    <input type="text" name="{{ $field }}" class="field-input" value="{{ old($field, $item->$field) }}">
                                </div>
                            @endif
                        @endforeach

                        @if ($has('button'))
                            <div class="two-col field-group">
                                <div>
                                    <label class="field-label">Button Text</label>
                                    <input type="text" name="button_text" class="field-input" value="{{ old('button_text', $item->button_text) }}">
                                </div>
                                <div>
                                    <label class="field-label">Button Link</label>
                                    <input type="text" name="button_url" class="field-input" value="{{ old('button_url', $item->button_url) }}" placeholder="/products">
                                </div>
                            </div>
                        @endif

                        @if ($has('ends_at'))
                            <div class="field-group">
                                <label class="field-label">Offer Ends At</label>
                                <input type="datetime-local" name="ends_at" class="field-input" value="{{ old('ends_at', $item->ends_at?->format('Y-m-d\TH:i')) }}">
                            </div>
                        @endif

                        @foreach (['image' => $section === 'reel' ? 'Thumbnail' : ($section === 'why' ? 'Side Picture (optional, first one is used)' : 'Image'), 'logo' => 'Logo', 'video' => 'Video (MP4/WebM, max 20 MB)'] as $field => $text)
                            @if (($field === 'image' && $section !== 'point') || $has($field))
                                <div class="field-group">
                                    <label class="field-label">{{ $text }}</label>
                                    <input type="file" name="{{ $field }}" class="field-input" accept="{{ $field === 'video' ? 'video/mp4,video/webm' : 'image/*' }}">
                                    @if ($item->$field)
                                        @if ($field === 'video')
                                            <video src="{{ $item->fileUrl($field) }}" controls style="max-height:160px;margin-top:8px"></video>
                                        @else
                                            <img src="{{ $item->fileUrl($field) }}" alt="" style="max-height:100px;margin-top:8px">
                                        @endif
                                    @endif
                                </div>
                            @endif
                        @endforeach

                        <div class="field-group">
                            <label class="field-label">Sort Order</label>
                            <input type="number" min="0" name="sort_order" class="field-input" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                        </div>

                        <label><input type="checkbox" name="status" value="1" {{ old('status', $item->status ?? true) ? 'checked' : '' }}> Active</label>
                    </div>
                </div>

                <div class="action-bar">
                    <a href="{{ route('admin.home.items.index', ['section' => $section]) }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" class="btn-primary-dash">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@include('admin.footer')