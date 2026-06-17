<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <div>
        <h1 class="h6 fw-bold mb-1">نتایج جست‌وجو</h1>
        <div class="text-muted small">عبارت: <span class="fw-bold">{{ request('term') }}</span></div>
      </div>
      <a href="/search" class="btn btn-sm btn-outline-light">جست‌وجوی جدید</a>
    </div>

    @if(count($products)==0)
      <div class="shop-card p-4 text-center">
        <p class="m-0 fw-bold">موردی پیدا نشد</p>
      </div>
    @else
      <div class="row g-3">
        @foreach ($products as $product)
          <div class="col-12 col-md-6 col-lg-4">
            <div class="shop-card p-3 h-100">
              <a href="/single-product/product/{{ $product->id }}" class="d-flex gap-3 align-items-center">
                <img style="width: 84px; height: 84px; object-fit: cover;" class="rounded-4" src="{{ $product->image_url }}" alt="{{ $product->title }}" />
                <div>
                  <div class="fw-bold">{{ $product->title }}</div>
                  <div class="small text-muted">{{ $product->value }} تومان</div>
                </div>
              </a>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4">
        {{ $products->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</x-layout>
