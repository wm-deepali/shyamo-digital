@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Device Models</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>Device Models
                    </div>
                </div>
                <a href="{{ route('admin.device-models.create') }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add Device Model</a>
            </div>

            @if(session('success'))<div class="alert-box alert-ok">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert-box alert-err">{{ session('error') }}</div>@endif

            <form method="GET" class="filter-bar">
                <input type="text" name="search" class="field-input" placeholder="Search model…" value="{{ request('search') }}">
                <select name="device_brand_id" class="field-select" onchange="this.form.submit()">
                    <option value="">All brands</option>
                    @foreach($deviceBrands as $item)
                        <option value="{{ $item->id }}" {{ request('device_brand_id') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="field-select" onchange="this.form.submit()">
                    <option value="">All status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button class="btn-secondary-dash" type="submit">Filter</button>
                @if(request()->hasAny(['search', 'status', 'device_brand_id']))
                    <a href="{{ route('admin.device-models.index') }}" class="btn-secondary-dash">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="brand-table">
                    <thead>
                        <tr><th>Model</th><th>Brand</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($deviceModels as $deviceModel)
                            <tr>
                                <td><strong>{{ $deviceModel->name }}</strong><div class="muted">/{{ $deviceModel->slug }}</div></td>
                                <td>{{ $deviceModel->brand?->name ?? '—' }}</td>
                                <td><span class="badge {{ $deviceModel->status ? 'badge-on' : 'badge-off' }}">{{ $deviceModel->status ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.device-models.edit', $deviceModel->id) }}" class="icon-btn" title="Edit"><i class="fa fa-pen"></i></a>
                                        <form method="POST" action="{{ route('admin.device-models.destroy', $deviceModel->id) }}" class="js-delete" data-text="This device model will be deleted.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-row">No device models found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px">{{ $deviceModels->links() }}</div>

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
