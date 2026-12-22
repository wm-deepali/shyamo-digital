{{-- Cards only: used by the page and by the AJAX "Load More" response --}}
@foreach ($products as $product)
    @include('partials.product-card', ['c' => $product->toCard()])
@endforeach