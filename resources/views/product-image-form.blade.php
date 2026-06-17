<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-3">آپلود عکس جدید برای محصول</h1>
          <form action="/set-image-for-product-frorm/{{ $product->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label class="form-label">انتخاب فایل</label>
              <input type="file" name="image_product" class="form-control" required>
              @error('image_product')
                <p class="mt-2 mb-0 alert small alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>
            <button class="btn btn-sm btn-animated w-100" type="submit">ذخیره</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
