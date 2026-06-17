<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-3">اضافه کردن برند</h1>
          <form action="/add-brand" method="POST" id="registration-form">
            @csrf
            <div class="mb-3">
              <label for="category-code-register" class="form-label">نام برند</label>
              <input name="name" id="category-code-register" class="form-input" type="text" placeholder="نام برند" autocomplete="off" />
              @error('name')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>
            <button type="submit" class="btn btn-sm btn-animated w-100">اضافه کردن برند</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
