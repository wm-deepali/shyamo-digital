@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.partials._styles')

    <div class="app-content content container-fluid">
        <div class="brand-page">

            <div class="page-head">
                <div>
                    <h1>Edit Group</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>Edit Group
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.groups.update', $group->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.groups._form')

                <div class="action-bar">
                    <a href="{{ route('admin.groups.index') }}" class="btn-secondary-dash">Cancel</a>
                    <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Save Group</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.footer')
