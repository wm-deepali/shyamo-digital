@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Groups</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>Groups
                    </div>
                </div>
                <a href="{{ route('admin.groups.create') }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add Group</a>
            </div>

            @if(session('success'))<div class="alert-box alert-ok">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert-box alert-err">{{ session('error') }}</div>@endif

            <div class="table-wrap">
                <table class="brand-table">
                    <thead><tr><th>Order</th><th>Group</th><th>Categories</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($groups as $group)
                            <tr>
                                <td>{{ $group->sort_order }}</td>
                                <td><strong>{{ $group->name }}</strong><div class="muted">/{{ $group->slug }}</div></td>
                                <td>{{ $group->categories_count }}</td>
                                <td><span class="badge {{ $group->status ? 'badge-on' : 'badge-off' }}">{{ $group->status ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.groups.edit', $group->id) }}" class="icon-btn" title="Edit"><i class="fa fa-pen"></i></a>
                                        <form method="POST" action="{{ route('admin.groups.destroy', $group->id) }}" class="js-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-row">No groups found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px">{{ $groups->links() }}</div>

            <script>
                document.querySelectorAll('.js-delete').forEach(form => {
                    form.addEventListener('submit', e => {
                        e.preventDefault();
                        Swal.fire({ title: 'Delete group?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#b22222' })
                            .then(r => { if (r.isConfirmed) form.submit(); });
                    });
                });
            </script>
        </div>
    </div>
</div>

@include('admin.footer')
