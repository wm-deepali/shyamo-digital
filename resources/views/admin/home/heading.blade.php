@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    <div class="app-content content container-fluid">
        <div class="detail-page">
            <div class="detail-page-header">
                <div>
                    <h1>Section Headings</h1>
                    <div class="crumb"><a href="{{ route('admin.home-page.index') }}">Manage Home Page</a></div>
                </div>
            </div>

            @if (session('success'))<div class="ok-box">{{ session('success') }}</div>@endif

            @if ($errors->any())
                <div class="err-box"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ route('admin.home.headings.update') }}">
                @csrf @method('PUT')

                @foreach ($headings as $key => $h)
                    <div class="section-card">
                        <div class="section-card-body">
                            <h4>{{ $h['name'] }}</h4>

                            @if ($key === 'why_chip')
                                <div class="field-group">
                                    <label class="field-label">Tag Text</label>
                                    <input type="text" name="headings[{{ $key }}][title]" class="field-input" value="{{ old("headings.$key.title", $h['title']) }}">
                                </div>
                            @else
                                <div class="field-group">
                                    <label class="field-label">Small Label</label>
                                    <input type="text" name="headings[{{ $key }}][label]" class="field-input" value="{{ old("headings.$key.label", $h['label']) }}">
                                </div>
                                <div class="two-col field-group">
                                    <div>
                                        <label class="field-label">Title</label>
                                        <input type="text" name="headings[{{ $key }}][title]" class="field-input" value="{{ old("headings.$key.title", $h['title']) }}">
                                    </div>
                                    @if ($key !== 'group')
                                        <div>
                                            <label class="field-label">Highlighted Words</label>
                                            <input type="text" name="headings[{{ $key }}][highlight]" class="field-input" value="{{ old("headings.$key.highlight", $h['highlight']) }}">
                                        </div>
                                    @endif
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Intro Text</label>
                                    <textarea name="headings[{{ $key }}][text]" class="field-input" rows="2">{{ old("headings.$key.text", $h['text']) }}</textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="action-bar">
                    <button type="submit" class="btn-primary-dash">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@include('admin.footer')