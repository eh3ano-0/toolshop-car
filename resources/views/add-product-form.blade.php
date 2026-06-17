<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">
        <div class="shop-card p-4 p-md-5">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
              <h1 class="h6 fw-bold mb-1">اضافه کردن محصول</h1>
              <div class="text-muted small">ابتدا دسته‌بندی و برند را انتخاب کنید.</div>
            </div>
            <a href="/all-productions" class="btn btn-sm btn-outline-light">بازگشت</a>
          </div>

          <form action="/add-product" method="POST" id="registration-form">
            @csrf

            <div class="row g-3">
              <div class="col-md-6">
                <div class="shop-card-2 p-3 rounded-4 h-100">
                  <div class="fw-bold mb-2">دسته‌بندی</div>
                  @if (count($categories) == 0)
                    <p class="m-0 small alert alert-danger shadow-sm">دسته‌بندی موجود نیست. ابتدا دسته‌بندی بسازید.</p>
                  @else
                    <div class="list-group">
                      @foreach ($categories as $category)
                        <label class="list-group-item bg-transparent text-white border-0">
                          <input class="form-check-input me-2" type="radio" name="category" value="{{ $category->name }}" {{ $loop->first ? 'checked' : '' }}>
                          {{ $category->name }}
                        </label>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>

              <div class="col-md-6">
                <div class="shop-card-2 p-3 rounded-4 h-100">
                  <div class="fw-bold mb-2">برند</div>
                  @if (count($brands) == 0)
                    <p class="m-0 small alert alert-danger shadow-sm">برندی موجود نیست. ابتدا برند بسازید.</p>
                  @else
                    <div class="list-group">
                      @foreach ($brands as $brand)
                        <label class="list-group-item bg-transparent text-white border-0">
                          <input class="form-check-input me-2" type="radio" name="brand" value="{{ $brand->name }}" {{ $loop->first ? 'checked' : '' }}>
                          {{ $brand->name }}
                        </label>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>

              <div class="col-12">
                <div class="shop-divider my-1"></div>
              </div>

              <div class="col-md-6">
                <div class="mb-3">
                  <label for="title-register" class="form-label">عنوان</label>
                  <input value="{{ old('title') }}" name="title" id="title-register" class="form-input" type="text" placeholder="عنوان" autocomplete="off" />
                  @error('title')
                    <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="mb-3">
                  <label for="vehicle-register" class="form-label">وسیله نقلیه</label>
                  <input value="{{ old('vehicle') }}" name="vehicle" id="vehicle-register" class="form-input" type="text" placeholder="مثلاً پراید، پژو 206..." autocomplete="off" />
                  @error('vehicle')
                    <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div class="col-12">
                <div class="mb-3">
                  <label for="information-register" class="form-label">اطلاعات</label>
                  <input value="{{ old('information') }}" name="information" id="information-register" class="form-input" type="text" placeholder="توضیحات کوتاه محصول" autocomplete="off" />
                  @error('information')
                    <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="mb-4">
                  <label for="value-register" class="form-label">قیمت (تومان)</label>
                  <input value="{{ old('value') }}" name="value" id="value-register" class="form-input" type="number" min="0" placeholder="قیمت..." autocomplete="off" />
                  @error('value')
                    <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div class="col-12">
                @if (count($brands)>0 and count($categories) > 0)
                  <button type="submit" class="btn btn-sm btn-animated w-100">اضافه کردن محصول</button>
                @else
                  <button disabled type="button" class="btn btn-sm btn-secondary w-100">ابتدا برند و دسته‌بندی بسازید</button>
                @endif
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
