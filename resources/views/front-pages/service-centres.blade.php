@extends('layouts.app')
@section('title', 'Service Centre')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/service-centre/service-centre.css') }}">
@endpush

@section('content')
    <section class="comman-banner">
        <div class="container">
            <ul class="crumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li class="current">Service Centre</li>
            </ul>

            <div class="banner-grid">
                <div class="banner-content">
                    <p class="eyebrow">Support Near You</p>
                    <h1>Find a Service Centre. <br /><span>Help is Close By.</span></h1>
                    <p class="banner-text">Search by PIN code, city or centre name to find the location nearest to you.</p>
                    <div class="banner-btns">
                        <a href="#centres" class="btn btn-black">Find a Centre</a>
                    </div>
                </div>

                <div class="banner-visual">
                    <span class="banner-panel"></span>
                    <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Service centres" />
                    <span class="banner-tag"><i class="fa-solid fa-location-dot"></i>Service Centre</span>
                </div>
            </div>
        </div>
    </section>

    <section class="service-secA" id="centres">
        <div class="container">
            <div class="svc-filters">
                <input type="search" id="svcSearch" placeholder="Search by PIN code, city or title"
                    aria-label="Search by PIN code, city or title">

                <select id="svcState" aria-label="State">
                    <option value="">All States</option>
                    @foreach ($states as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>

                <select id="svcCity" aria-label="City" hidden>
                    <option value="">All Cities</option>
                </select>

                <button type="button" id="svcReset" class="btn btn-outline-black">Reset</button>
            </div>

            <p class="svc-count" id="svcCount" aria-live="polite"></p>

            <div class="svc-grid">
                @foreach ($centres as $c)
                    <article class="svc-card" data-state="{{ $c->state_id }}" data-city="{{ $c->city_id }}"
                        data-city-name="{{ $c->city?->name }}"
                        data-search="{{ $c->title }} {{ $c->city?->name }} {{ $c->pincode }}">
                        @if ($c->map_url)
                            <iframe src="{{ $c->map_url }}" title="Map of {{ $c->title }}" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        @endif

                        <div class="svc-body">
                            <h3>{{ $c->title }}</h3>
                            <p><i class="fa-solid fa-location-dot"></i>
                                <span>{{ $c->address }}<br>{{ $c->city?->name }}, {{ $c->state?->name }} -
                                    {{ $c->pincode }}</span>
                            </p>
                            <a class="btn btn-black" target="_blank" rel="noopener"
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($c->title . ', ' . $c->address . ', ' . $c->city?->name . ' ' . $c->pincode) }}">
                                Get Directions
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="svc-empty" id="svcEmpty" hidden>No service centre found. Try another PIN code, city or state.</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(window).on("load", function () {
            setInterval(function () {
                $("header").addClass("header-fixed");
            }, 100);
        });

        $(function () {
            var $cards = $('.svc-card'), $state = $('#svcState'), $city = $('#svcCity'), $search = $('#svcSearch');

            function filter() {
                var term = $.trim($search.val()).toLowerCase();
                var state = $state.val(), city = $city.val(), shown = 0;

                $cards.each(function () {
                    var d = this.dataset;
                    var ok = (!state || d.state === state)
                        && (!city || d.city === city)
                        && (!term || d.search.toLowerCase().indexOf(term) !== -1);
                    this.hidden = !ok;
                    if (ok) shown++;
                });

                $('#svcCount').text(shown + (shown === 1 ? ' service centre' : ' service centres'));
                $('#svcEmpty').prop('hidden', shown > 0);
            }

            // sirf unhi cities ko dikhao jinme centre hai
            function fillCities() {
                var state = $state.val(), seen = {}, list = [];

                $cards.each(function () {
                    var d = this.dataset;
                    if (d.state === state && !seen[d.city]) {
                        seen[d.city] = true;
                        list.push({ id: d.city, name: d.cityName });
                    }
                });
                list.sort(function (a, b) { return a.name.localeCompare(b.name); });

                $city.html('<option value="">All Cities</option>');
                $.each(list, function (_, c) { $city.append($('<option>', { value: c.id, text: c.name })); });
                $city.prop('hidden', !state);
            }

            $state.on('change', function () {
                fillCities();
                filter();

                console.log('state:', $state.val(),
                    'options:', $city.find('option').length,
                    'hidden:', $city.prop('hidden'),
                    'cards:', $cards.map(function () { return this.dataset.state + '/' + this.dataset.city; }).get());
                console.log($('.svc-filters').html());
            });

            $city.on('change', filter);
            $search.on('input search', filter);
            $('#svcReset').on('click', function () {
                $search.val('');
                $state.val('');
                fillCities();
                filter();
            });

            fillCities();
            filter();
        });
    </script>
@endpush