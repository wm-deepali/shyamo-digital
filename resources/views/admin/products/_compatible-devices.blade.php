<div class="section-card">
    <div class="section-card-header">
        <h5>Compatible Devices</h5>
        <div style="display:flex;gap:6px">
            <input type="text" id="new-brand-name" class="field-input" placeholder="New brand name" style="height:34px;width:180px">
            <button type="button" class="btn-secondary-dash" id="add-brand">+ New Brand</button>
        </div>
    </div>
    <div class="section-card-body" id="device-list" style="max-height:320px;overflow:auto">
        @forelse($deviceBrands as $brand)
            <div class="field-group dev-group">
                <label class="check-toggle"><input type="checkbox" class="dev-brand" name="device_brands[]" value="{{ $brand->id }}" {{ in_array($brand->id, $selBrands) ? 'checked' : '' }}> <strong>{{ $brand->name }}</strong></label>
                <div class="dev-models chip-wrap" style="margin-left:20px">
                    @foreach($brand->models as $model)
                        <label class="check-toggle"><input type="checkbox" name="device_models[]" value="{{ $model->id }}" {{ in_array($model->id, $selModels) ? 'checked' : '' }}> {{ $model->name }}</label>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="field-hint" id="no-brands">No device brands added yet.</div>
        @endforelse
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = "{{ url('admin/products/quick-brand') }}";
    const token = $('#productForm input[name=_token]').val();
    const modelRow = `<div class="model-add" style="display:flex;gap:6px;width:100%">
        <input type="text" class="field-input new-model-name" placeholder="New model name" style="height:32px;max-width:220px">
        <button type="button" class="btn-secondary-dash add-model">+ Add Model</button></div>`;

    $('#device-list .dev-models').append(modelRow);

    function save(url, input, done) {
        const name = input.val().trim();
        if (!name) return input.focus();

        $.post(url, { _token: token, name: name }, null, 'json')
            .done(function (item) { input.val(''); done(item); })
            .fail(function (xhr) { alert(xhr.responseJSON?.message || 'Could not save. Please try again.'); });
    }

    $('#add-brand').on('click', function () {
        save(baseUrl, $('#new-brand-name'), function (b) {
            let box = $(`.dev-brand[value="${b.id}"]`);

            if (!box.length) {
                const group = $(`<div class="field-group dev-group">
                    <label class="check-toggle"><input type="checkbox" class="dev-brand" name="device_brands[]" value="${b.id}"> <strong>${esc(b.name)}</strong></label>
                    <div class="dev-models chip-wrap" style="margin-left:20px">${modelRow}</div></div>`);
                $('#no-brands').remove();
                $('#device-list').append(group);
                box = group.find('.dev-brand').on('change', toggleModels);
            }

            box.prop('checked', true);
            toggleModels();
            box[0].scrollIntoView({ block: 'nearest' });
        });
    });

    $(document).on('click', '.add-model', function () {
        const row = $(this).closest('.model-add');
        const brandId = row.closest('.dev-group').find('.dev-brand').val();

        save(`${baseUrl}/${brandId}/model`, row.find('.new-model-name'), function (m) {
            let box = row.siblings().find(`input[value="${m.id}"]`);

            if (!box.length) {
                const chip = $(`<label class="check-toggle"><input type="checkbox" name="device_models[]" value="${m.id}"> ${esc(m.name)}</label>`);
                row.before(chip);
                box = chip.find('input');
            }

            box.prop('checked', true);
        });
    });

    // Enter dabane par product form submit na ho
    $(document).on('keydown', '#new-brand-name, .new-model-name', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        $(this).next('button').click();
    });
});
</script>