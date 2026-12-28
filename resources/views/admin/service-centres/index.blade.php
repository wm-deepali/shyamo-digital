@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.service-centres.style')

    <div class="app-content content container-fluid">
        <div class="sc-page">
            <div class="sc-head">
                <h1>Manage Service Centres</h1>
                <a href="{{ route('admin.service-centres.create') }}" class="sc-btn">Add Service Centre</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="sc-card">
                <form method="GET" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Title, city or PIN code"
                        style="border:1px solid #e3e5e8;border-radius:8px;padding:8px 12px;min-width:240px">
                    <button class="sc-btn">Search</button>
                    @if ($search !== '')
                        <a href="{{ route('admin.service-centres.index') }}" class="sc-btn light">Clear</a>
                    @endif
                </form>

                <table class="sc-table">
                    <thead>
                        <tr><th>ID</th><th>Title</th><th>State / City</th><th>PIN</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($centres as $c)
                            <tr id="row{{ $c->id }}">
                                <td>{{ $c->id }}</td>
                                <td><b>{{ $c->title }}</b><br><small>{{ \Illuminate\Support\Str::limit($c->address, 60) }}</small></td>
                                <td>{{ $c->state?->name }} / {{ $c->city?->name }}</td>
                                <td>{{ $c->pincode }}</td>
                                <td>{{ $c->status ? 'Active' : 'Inactive' }}</td>
                                <td style="white-space:nowrap">
                                    <a href="{{ route('admin.service-centres.edit', $c) }}" class="sc-btn light">Edit</a>
                                    <button type="button" class="sc-btn red js-delete" data-id="{{ $c->id }}"
                                        data-url="{{ route('admin.service-centres.destroy', $c) }}">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No service centres found.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div style="margin-top:12px">{{ $centres->links() }}</div>
            </div>
        </div>
    </div>
</div>

@include('admin.footer')

<script>
    $(document).on('click', '.js-delete', function () {
        var url = $(this).data('url'), id = $(this).data('id');

        Swal.fire({ title: 'Delete service centre?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete' })
            .then(function (result) {
                if (!result.isConfirmed) return;
                $.ajax({ url: url, type: 'DELETE', data: { _token: "{{ csrf_token() }}" } })
                    .done(function (res) { $('#row' + id).remove(); Swal.fire('Deleted', res.message, 'success'); })
                    .fail(function () { Swal.fire('Error', 'Could not delete. Please try again.', 'error'); });
            });
    });
</script>
