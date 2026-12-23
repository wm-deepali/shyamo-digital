@php $a = $a ?? []; @endphp
<div class="fields">
  <div class="form-group s-6"><input type="text" id="{{ $key }}Name" data-field="name" value="{{ $a['name'] ?? '' }}" placeholder=" " /><label for="{{ $key }}Name">Full name</label></div>
  <div class="form-group has-prefix s-6"><span class="prefix">+91</span><input type="tel" id="{{ $key }}Phone" data-field="phone" value="{{ $a['phone'] ?? '' }}" placeholder=" " inputmode="numeric" maxlength="10" /><label for="{{ $key }}Phone">Phone number</label></div>
  <div class="form-group s-4"><input type="text" id="{{ $key }}Pin" data-field="pincode" value="{{ $a['pincode'] ?? '' }}" placeholder=" " inputmode="numeric" maxlength="6" /><label for="{{ $key }}Pin">PIN code</label></div>
  <div class="form-group s-4">
    <select id="{{ $key }}State" data-field="state_id" class="js-state">
      <option value="">Select state</option>
      @foreach ($states as $state)
        <option value="{{ $state->id }}" @selected(($a['state_id'] ?? null) == $state->id)>{{ $state->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="form-group s-4">
    <select id="{{ $key }}City" data-field="city_id" class="js-city" data-selected="{{ $a['city_id'] ?? '' }}"><option value="">Select city</option></select>
  </div>
  <div class="form-group s-5"><input type="text" id="{{ $key }}House" data-field="address_line_1" value="{{ $a['address_line_1'] ?? '' }}" placeholder=" " /><label for="{{ $key }}House">Shop / Building no.</label></div>
  <div class="form-group s-7"><input type="text" id="{{ $key }}Street" data-field="address_line_2" value="{{ $a['address_line_2'] ?? '' }}" placeholder=" " /><label for="{{ $key }}Street">Street / Area / Locality</label></div>
  <div class="form-group s-12"><input type="text" id="{{ $key }}Landmark" data-field="landmark" placeholder=" " /><label for="{{ $key }}Landmark">Landmark (optional)</label></div>
</div>

<fieldset class="type-group">
  <legend>Address type</legend>
  <div class="type-options">
    @foreach (['shop' => ['Shop', 'fa-store'], 'warehouse' => ['Warehouse', 'fa-warehouse'], 'other' => ['Other', 'fa-location-dot']] as $value => [$label, $icon])
      <label class="type-chip"><input type="radio" name="type_{{ $key }}" value="{{ $value }}" @checked(($a['address_type'] ?? 'shop') === $value) /><span><i class="fa-solid {{ $icon }}" aria-hidden="true"></i> {{ $label }}</span></label>
    @endforeach
  </div>
</fieldset>