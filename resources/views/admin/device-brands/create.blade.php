@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Add Device Brand</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.device-brands.index') }}">Device Brands</a><span>›</span>Add Device Brand
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.device-brands.store') }}" enctype="multipart/form-data">
                @csrf

                @include('admin.device-brands._form')

                <div class="action-bar">
                    <a href="{{ route('admin.device-brands.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Save Device Brand</button>
                </div>
            </form>

        </div>
    </div>
</div>

@include('admin.footer')
