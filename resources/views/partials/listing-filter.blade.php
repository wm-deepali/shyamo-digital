<form class="listing-filter" id="filterPanel" action="{{ route('products') }}#listingMain" method="get" aria-label="Product filters">
  <div class="f-head">
    <div class="f-ttl">
      <span class="f-icon"><i class="fa-solid fa-sliders"></i></span>
      <h4>Filter By</h4>
    </div>
    <button type="reset" class="f-clear">Clear All</button>
    <label for="filterToggle" class="f-close" aria-label="Close filters"><i class="fa-solid fa-xmark"></i></label>
  </div>

  <div class="f-scroll">
    <details class="f-group" open>
      <summary>Availability</summary>
      <div class="f-body f-switches">
        <label class="f-switch"><input type="checkbox" name="in_stock" value="1" @checked(request('in_stock'))><span class="f-text">In Stock Only</span><span class="f-track"></span></label>
      </div>
    </details>

    @foreach (['category' => ['Category', $categories], 'sub' => ['Sub Category', $subCategories], 'occasion' => ['Occasion', $occasions]] as $key => [$heading, $items])
      @if ($items->isNotEmpty())
        <details class="f-group" @if ($key === 'category' || $selected[$key]) open @endif>
          <summary>{{ $heading }}</summary>
          <div class="f-body f-chips">
            @foreach ($items as $item)
              <label class="f-chip"><input type="checkbox" name="{{ $key }}[]" value="{{ $item->id }}" @checked(in_array($item->id, $selected[$key]))><span>{{ $item->name ?? $item->title }}</span></label>
            @endforeach
          </div>
        </details>
      @endif
    @endforeach

    <details class="f-group" open>
      <summary>Price</summary>
      <div class="f-body">
        @php
          $from = (int) request('price_min', $minPrice);
          $to = (int) request('price_max', $maxPrice);
        @endphp
        <div class="price-range" data-min="{{ $minPrice }}" data-max="{{ $maxPrice }}">
          <div class="range-track"><span class="range-fill"></span></div>
          <input type="range" class="range-min" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="500" value="{{ $from }}" aria-label="Minimum price">
          <input type="range" class="range-max" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="500" value="{{ $to }}" aria-label="Maximum price">
        </div>
        <div class="price-inputs">
          <label><span>Min</span><b>₹</b><input type="number" name="price_min" class="in-min" value="{{ $from }}" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="500"></label>
          <i class="price-dash"></i>
          <label><span>Max</span><b>₹</b><input type="number" name="price_max" class="in-max" value="{{ $to }}" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="500"></label>
        </div>
      </div>
    </details>

    @foreach ($attributes as $attribute)
      @php
        $key = Str::lower($attribute->name);
        $type = Str::contains($key, ['color', 'colour']) ? 'swatch'
          : (Str::contains($key, 'size') ? 'size'
          : (Str::contains($key, ['style', 'work']) ? 'check' : 'chip'));
        $picked = $selected['attr'][$attribute->id] ?? [];
      @endphp
      <details class="f-group" @if ($picked || in_array($type, ['swatch', 'check'])) open @endif>
        <summary>{{ $attribute->name }}</summary>
        <div class="f-body {{ ['swatch' => 'f-swatches', 'size' => 'f-sizes', 'check' => 'f-list', 'chip' => 'f-chips'][$type] }}">
          @foreach ($attribute->values as $value)
            @php $text = $value->value ?? $value->name; @endphp
            <label class="f-{{ $type }}" @if ($type === 'swatch') title="{{ $text }}" @endif>
              <input type="checkbox" name="attr[{{ $attribute->id }}][]" value="{{ $value->id }}" @checked(in_array($value->id, $picked))>
              @if ($type === 'swatch')
                <span style="--c: {{ $value->hex_code ?? '#cccccc' }}"></span>
              @elseif ($type === 'check')
                <span class="f-box"></span><span class="f-text">{{ $text }}</span>
              @else
                <span>{{ $text }}</span>
              @endif
            </label>
          @endforeach
        </div>
      </details>
    @endforeach

    <details class="f-group" @if (request('rating')) open @endif>
      <summary>Customer Rating</summary>
      <div class="f-body f-list">
        @foreach (['4.5' => 5, '4' => 4, '3' => 3] as $val => $stars)
          <label class="f-check"><input type="radio" name="rating" value="{{ $val }}" @checked(request('rating') == $val)><span class="f-box is-radio"></span><span class="f-text f-stars">@for ($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= $stars ? 'solid' : 'regular' }} fa-star"></i>@endfor<em>{{ number_format($val, 1) }} &amp; Above</em></span></label>
        @endforeach
      </div>
    </details>

    <details class="f-group" @if (request('discount')) open @endif>
      <summary>Discount</summary>
      <div class="f-body f-list">
        @foreach ([10, 20, 30, 40] as $d)
          <label class="f-check"><input type="radio" name="discount" value="{{ $d }}" @checked(request('discount') == $d)><span class="f-box is-radio"></span><span class="f-text">{{ $d }}% &amp; Above</span></label>
        @endforeach
      </div>
    </details>

    @if ($collections->isNotEmpty())
      <details class="f-group" @if ($selected['collection']) open @endif>
        <summary>Collection</summary>
        <div class="f-body f-list">
          @foreach ($collections as $item)
            <label class="f-check"><input type="checkbox" name="collection[]" value="{{ $item->id }}" @checked(in_array($item->id, $selected['collection']))><span class="f-box"></span><span class="f-text">{{ $item->name }}</span></label>
          @endforeach
        </div>
      </details>
    @endif
  </div>

  <div class="f-foot">
    <button type="reset" class="btn btn-outline-black">Clear All</button>
    <button type="submit" class="btn btn-primary">Apply Filters</button>
  </div>
</form>