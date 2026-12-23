<form action="{{ route('admin.admin-setting.shipping.store') }}" method="POST">
    @csrf
    <div class="settings-content">

        <div class="settings-section">
            <h3 class="settings-section-title"><i class="fa-solid fa-truck-fast"></i> Shipping Charges</h3>
            <p class="settings-section-desc">Each product is charged by the shipping type of its category.</p>

            <div class="form-grid">
                <div class="field-group">
                    <label class="field-label">Default Shipping Type <span class="req">*</span></label>
                    <select name="shipping_type" class="field-select" required>
                        @foreach (['weight' => 'By Weight', 'dimension' => 'By Dimension', 'pcs' => 'By Number of Pcs'] as $value => $label)
                            <option value="{{ $value }}" {{ old('shipping_type', $shipping->shipping_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="field-hint">Used when the category has no shipping type.</span>
                </div>

                <div class="field-group">
                    <label class="field-label">Free Delivery Above (Min. Order Value)</label>
                    <div class="input-wrap">
                        <span class="input-prefix">₹</span>
                        <input type="number" min="0" step="0.01" name="free_delivery_threshold" class="field-input"
                            value="{{ old('free_delivery_threshold', $shipping->free_delivery_threshold) }}">
                    </div>
                    <span class="field-hint">Leave empty to disable free delivery.</span>
                </div>
            </div>
        </div>

        @foreach ([
            'weight' => ['By Weight', 'fa-weight-hanging', 'Uses product weight in grams.', 'min_weight', 'Minimum Weight (grams)', 'weight_step', 'Step'],
            'dim' => ['By Dimension', 'fa-ruler-combined', 'Volumetric weight: L × W × H (cm) ÷ divisor.', 'min_dim_weight', 'Minimum Weight (grams)', 'dim_step', 'Step'],
            'pcs' => ['By Number of Pcs', 'fa-cubes', 'Charge for minimum pcs, then per extra pc.', 'min_pcs', 'Minimum Number of Pcs', null, 'Pc'],
        ] as $type => [$title, $icon, $desc, $minField, $minLabel, $stepField, $unit])
            <hr class="section-divider">

            <div class="settings-section">
                <h3 class="settings-section-title"><i class="fa-solid {{ $icon }}"></i> {{ $title }}</h3>
                <p class="settings-section-desc">{{ $desc }}</p>

                <div class="form-grid">
                    @if ($type === 'dim')
                        <div class="field-group">
                            <label class="field-label">Volumetric Divisor</label>
                            <input type="number" min="1" name="dim_divisor" class="field-input"
                                value="{{ old('dim_divisor', $shipping->dim_divisor) }}" required>
                        </div>
                    @endif

                    <div class="field-group">
                        <label class="field-label">{{ $minLabel }}</label>
                        <input type="number" min="{{ $type === 'pcs' ? 1 : 0 }}" name="{{ $minField }}" class="field-input"
                            value="{{ old($minField, $shipping->{$minField}) }}">
                    </div>

                    @if ($stepField)
                        <div class="field-group">
                            <label class="field-label">Extra Weight Step</label>
                            <select name="{{ $stepField }}" class="field-select">
                                @foreach ([100 => '100 gm', 200 => '200 gm', 250 => '250 gm', 500 => '500 gm', 1000 => '1 Kg'] as $g => $label)
                                    <option value="{{ $g }}" {{ old($stepField, $shipping->{$stepField}) == $g ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                <div class="form-grid-3" style="margin-top:16px">
                    @foreach (['charge' => 'Base Charge', 'extra' => 'Per Extra ' . $unit] as $suffix => $suffixLabel)
                        @foreach (['local' => 'Local', 'state' => 'State Wise', 'inter' => 'Inter State'] as $zone => $zoneLabel)
                            @php $field = "{$type}_{$zone}_{$suffix}"; @endphp
                            <div class="field-group">
                                <label class="field-label">{{ $zoneLabel }} – {{ $suffixLabel }}</label>
                                <input type="number" min="0" step="0.01" name="{{ $field }}" class="field-input"
                                    value="{{ old($field, $shipping->{$field}) }}">
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="action-bar">
        <button type="submit" class="btn-primary-dash"><i class="fa fa-floppy-disk"></i> Save Shipping Settings</button>
    </div>
</form>