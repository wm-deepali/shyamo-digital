@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.service-centres.style')

    <div class="app-content content container-fluid">
        <div class="sc-page">
            <div class="sc-head">
                <h1>{{ $centre->exists ? 'Edit' : 'Add' }} Service Centre</h1>
                <a href="{{ route('admin.service-centres.index') }}" class="sc-btn light">Back</a>
            </div>

            <form method="POST" class="sc-card"
                action="{{ $centre->exists ? route('admin.service-centres.update', $centre) : route('admin.service-centres.store') }}">
                @csrf
                @if ($centre->exists) @method('PUT') @endif

                <div class="sc-grid">
                    <div>
                        <label for="state_id">Select State *</label>
                        <select name="state_id" id="state_id" class="input" required>
                            <option value="">Select State</option>
                            @foreach ($states as $s)
                                <option value="{{ $s->id }}" @selected(old('state_id', $centre->state_id) == $s->id)>{{ $s->name }}</option>
                            @endforeach
                        </select>
                        @error('state_id') <div class="sc-error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="city_id">Select City *</label>
                        <select name="city_id" id="city_id" class="input" required>
                            <option value="">Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected(old('city_id', $centre->city_id) == $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                        @error('city_id') <div class="sc-error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="title">Title *</label>
                        <input type="text" name="title" id="title" class="input" maxlength="255" required
                            value="{{ old('title', $centre->title) }}">
                        @error('title') <div class="sc-error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="pincode">PIN Code *</label>
                        <input type="text" name="pincode" id="pincode" class="input" maxlength="6" pattern="\d{6}"
                            inputmode="numeric" required value="{{ old('pincode', $centre->pincode) }}">
                        @error('pincode') <div class="sc-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <label for="address">Full Address *</label>
                        <textarea name="address" id="address" class="input" rows="3" required>{{ old('address', $centre->address) }}</textarea>
                        @error('address') <div class="sc-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <label for="map_url">Map Location (Embedded)</label>
                        <textarea name="map_url" id="map_url" class="input" rows="3"
                            placeholder="Google Maps > Share > Embed a map > Copy HTML">{{ old('map_url', $centre->map_url) }}</textarea>
                        @error('map_url') <div class="sc-error">{{ $message }}</div> @enderror
                        @if ($centre->map_url)
                            <iframe src="{{ $centre->map_url }}" style="width:100%;height:220px;border:0;margin-top:10px" loading="lazy"></iframe>
                        @endif
                    </div>

                    <div class="full">
                        <label><input type="checkbox" name="status" value="1"
                            @checked(old('_token') ? old('status') : $centre->status)> Active (website par dikhega)</label>
                    </div>

                    <div class="full">
                        <button type="submit" class="sc-btn">{{ $centre->exists ? 'Update' : 'Submit' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.footer')

<script>
    $('#state_id').on('change', function () {
        var $city = $('#city_id').html('<option value="">Select City</option>');
        var stateId = this.value;
        if (!stateId) return;

        $.getJSON("{{ route('admin.service-centres.cities', ':id') }}".replace(':id', stateId))
            .done(function (list) {
                if ($('#state_id').val() !== stateId) return; // state changed meanwhile
                $.each(list, function (_, c) {
                    $city.append($('<option>', { value: c.id, text: c.name }));
                });
            });
    });
</script>
