@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Edit Device Brand</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.device-brands.index') }}">Device Brands</a><span>›</span>Edit Device Brand
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.device-brands.update', $deviceBrand->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.device-brands._form')

                <div class="action-bar">
                    <a href="{{ route('admin.device-brands.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Update Device Brand</button>
                </div>
            </form>

        </div>
    </div>
</div>

@include('admin.footer')
