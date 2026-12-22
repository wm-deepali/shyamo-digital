@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Edit Device Model</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.device-models.index') }}">Device Models</a><span>›</span>Edit Device Model
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.device-models.update', $deviceModel->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.device-models._form')

                <div class="action-bar">
                    <a href="{{ route('admin.device-models.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Update Device Model</button>
                </div>
            </form>

        </div>
    </div>
</div>

@include('admin.footer')
