@extends('layouts.app')

@section('title', '404 | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}" />
@endpush

@section('content')


      <section class="comman-banner error-page">
        <div class="container">
          <div class="error-card">
            <span class="err-code" aria-hidden="true">404</span>

            <div class="err-body">
              <span class="status">Page Not Found</span>

              <div class="heading">
                <h3>
                  This Page Has <br />
                  <span>Lost Its Charge</span>
                </h3>
                <p class="msg">
                  The page you are looking for may have been moved or no longer
                  exists. Let us take you back to the Goolie collection.
                </p>
              </div>

              <div class="btn-grp">
                <a href="{{ route('home') }}" class="btn btn-black">
                  <i class="fa-solid fa-house" aria-hidden="true"></i> Back to
                  Home
                </a>
                <a
                  href="all-product-listing.html"
                  class="btn btn-outline-black"
                >
                  <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                  Shop All Products
                </a>
              </div>
            </div>
          </div>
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
    </script>

@endpush
