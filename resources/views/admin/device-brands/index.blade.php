@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Device Brands</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>Device Brands
                    </div>
                </div>
                <a href="{{ route('admin.device-brands.create') }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add Device Brand</a>
            </div>

            @if(session('success'))<div class="alert-box alert-ok">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert-box alert-err">{{ session('error') }}</div>@endif

            <form method="GET" class="filter-bar">
                <input type="text" name="search" class="field-input" placeholder="Search brand…" value="{{ request('search') }}">
                <select name="status" class="field-select" onchange="this.form.submit()">
                    <option value="">All status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button class="btn-secondary-dash" type="submit">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.device-brands.index') }}" class="btn-secondary-dash">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="brand-table">
                    <thead>
                        <tr><th>Order</th><th>Logo</th><th>Brand</th><th>Models</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($deviceBrands as $deviceBrand)
                            <tr>
                                <td>{{ $deviceBrand->sort_order }}</td>
                                <td>
                                    @if($deviceBrand->logo)
                                        <img src="{{ asset('storage/' . $deviceBrand->logo) }}" class="brand-logo" alt="{{ $deviceBrand->name }}">
                                    @else
                                        <div class="brand-logo-ph"><i class="fa fa-image"></i></div>
                                    @endif
                                </td>
                                <td><strong>{{ $deviceBrand->name }}</strong><div class="muted">/{{ $deviceBrand->slug }}</div></td>
                                <td>{{ $deviceBrand->models_count }}</td>
                                <td><span class="badge {{ $deviceBrand->status ? 'badge-on' : 'badge-off' }}">{{ $deviceBrand->status ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.device-brands.edit', $deviceBrand->id) }}" class="icon-btn" title="Edit"><i class="fa fa-pen"></i></a>
                                        <a href="{{ route('admin.device-models.index', ['device_brand_id' => $deviceBrand->id]) }}" class="icon-btn" title="View models"><i class="fa fa-mobile"></i></a>
                                        <form method="POST" action="{{ route('admin.device-brands.destroy', $deviceBrand->id) }}" class="js-delete" data-text="This device brand will be deleted.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-row">No device brands found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px">{{ $deviceBrands->links() }}</div>

        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.js-delete').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?', text: form.dataset.text, icon: 'warning',
                showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#b22222'
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });
</script>

@include('admin.footer')
