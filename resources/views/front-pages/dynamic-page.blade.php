@extends('layouts.app')
@section('title', $page->meta_title ?: $page->heading)

@push('styles')
    @if ($page->meta_description)
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}">
@endpush

@section('content')
    <section class="common-policies-secA">
        <div class="container-fluid">
            <div class="banner">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                            <i class="fa-solid fa-chevron-right"></i>
                        </li>
                        <li aria-current="page">{{ $page->heading }}</li>
                    </ol>
                </nav>

                <div class="heading">
                    <h1>{{ $page->heading }}</h1>
                    @if ($page->short_description)
                        <p>{{ $page->short_description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="common-policies-secB">
        <div class="container-fluid">
            <div class="website-content">
                @if ($page->updated_at)
                    <p><strong>Last updated:</strong> {{ $page->updated_at->format('d F Y') }}</p>
                @endif

                {!! $page->renderedContent($setting) !!}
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