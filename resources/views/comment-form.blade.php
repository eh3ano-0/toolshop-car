<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-2">ثبت نظر</h1>
          <p class="text-muted small mb-4">نظر شما پس از ثبت، در صفحه محصول نمایش داده می‌شود.</p>

          <form action="/add-comment/product/{{ $product->id }}" method="POST" id="registration-form">
            @csrf

            <div class="mb-3">
              <label for="comment-register" class="form-label">متن نظر</label>
              <input name="body" id="comment-register" class="form-control" type="text" placeholder="نظرتان را بنویسید..." autocomplete="off" />
              @error('body')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-sm btn-animated flex-grow-1">ثبت نظر</button>
              <a href="/single-product/product/{{ $product->id }}" class="btn btn-sm btn-outline-light flex-grow-1">بازگشت</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
