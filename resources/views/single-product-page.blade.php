<x-layout>
  <div class="container py-4">
    <div class="shop-card p-3 p-md-4">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <img class="w-100 rounded-4" style="height: 360px; object-fit: cover;" src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" />

          <div class="d-flex flex-wrap gap-2 mt-3">
            <form action="/search-brand/{{ $product->brand->name }}/result" method="GET">
              <button type="submit" class="btn btn-sm btn-outline-light">برند: {{ $product->brand->name }}</button>
            </form>
            <form action="/search-category/{{ $product->category->name }}/result" method="GET">
              <button type="submit" class="btn btn-sm btn-outline-light">دسته‌بندی: {{ $product->category->name }}</button>
            </form>
            <span class="btn btn-sm btn-light disabled">وسیله: {{ $product->vehicle }}</span>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="d-flex flex-column h-100">
            <div class="mb-3">
              <h1 class="h4 fw-bold mb-2">{{ $product->title }}</h1>
              <p class="text-muted mb-0">{{ $product->information }}</p>
            </div>

            <div class="shop-card-2 p-3 rounded-4 mb-3">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <div class="small text-muted">قیمت</div>
                  <div class="h5 fw-bold mb-0">{{ $product->value }} تومان</div>
                </div>
                <div class="text-end">
                  <div class="small text-muted">کد محصول</div>
                  <div class="fw-bold">#{{ $product->id }}</div>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <form action="/show-all-comments/product/{{ $product->id }}" method="GET">
                <button class="btn btn-sm btn-outline-light" type="submit">مشاهده نظرات</button>
              </form>

              @if((bool)!Auth::user()->admin)
                <form action="/add-to-order/product/{{ $product->id }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-animated" type="submit">افزودن به سبد خرید</button>
                </form>
              @endif

              @if ((bool) Auth::user()->customer)
                <form action="/delete-from-product-list/product/{{ $product->id }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger" type="submit">حذف محصول از لیست</button>
                </form>
              @endif
            </div>

            @if(Auth::user()->customer and Auth::user()->customer->orders)
              @if(Auth::user()->customer->orders()->where('product_id', $product->id)->exists())
                <div class="mt-3">
                  <form action="/comment-form/{{ $product->id }}" method="GET">
                    <button class="btn btn-sm btn-outline-light" type="submit">ثبت نظر</button>
                  </form>
                </div>
              @endif
            @endif

            <div class="mt-auto pt-4">
              <a href="/all-productions" class="btn btn-sm btn-light">بازگشت به محصولات</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
