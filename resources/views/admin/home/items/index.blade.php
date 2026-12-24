@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    <div class="app-content content container-fluid">
        <div class="detail-page">
            <div class="detail-page-header">
                <div>
                    <h1>{{ \App\Models\HomeItem::SECTIONS[$section]['name'] }}</h1>
                    <div class="crumb"><a href="{{ route('admin.home-page.index') }}">Manage Home Page</a></div>
                </div>
                <a href="{{ route('admin.home.items.create', ['section' => $section]) }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add</a>
            </div>

            @if (session('success'))<div class="ok-box">{{ session('success') }}</div>@endif

            <div class="section-card">
                <table class="data-table">
                    <thead><tr><th>Image</th><th>Title</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ $item->fileUrl('image') }}" alt="" class="thumb">
                                    @elseif ($section === 'why')
                                        <i class="{{ $item->badge ?: 'fa-solid fa-star' }}"></i>
                                    @endif
                                </td>
                                <td><strong>{{ $item->title }}</strong></td>
                                <td>{{ $item->sort_order }}</td>
                                <td><span class="pill {{ $item->status ? 'pill-on' : 'pill-off' }}">{{ $item->status ? 'Active' : 'Hidden' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.home.items.edit', $item) }}" class="icon-btn" title="Edit"><i class="fa fa-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.home.items.toggle', $item) }}">
                                            @csrf
                                            <button class="icon-btn" title="Show / Hide"><i class="fa {{ $item->status ? 'fa-eye-slash' : 'fa-eye' }}"></i></button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.home.items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                                            @csrf @method('DELETE')
                                            <button class="icon-btn danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;padding:32px">Nothing added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('admin.footer')