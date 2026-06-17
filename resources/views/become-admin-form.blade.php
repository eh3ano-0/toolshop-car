<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-2">اطلاعات ادمین</h1>
          <p class="text-muted small mb-4">برای فعال شدن دسترسی ادمین، اطلاعات زیر را تکمیل کنید.</p>

          <form action="/become-admin/{{ Auth::user()->id }}" method="POST" id="registration-form">
            @csrf

            <div class="mb-3">
              <label for="national-code-register" class="form-label">کد ملی</label>
              <input value="{{ old('national_code') }}" name="national_code" id="national-code-register" class="form-control" type="text" placeholder="کد ملی" autocomplete="off" />
              @error('national_code')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-3">
              <label for="information" class="form-label">سابقه کاری</label>
              <input value="{{ old('information') }}" name="information" id="information" class="form-control" type="text" placeholder="سابقه کاری" autocomplete="off" />
            </div>

            <div class="mb-4">
              <label for="age-register" class="form-label">سن</label>
              <input value="{{ old('age') }}" name="age" id="age-register" class="form-control" type="number" min="0" max="100" placeholder="سن" />
            </div>

            <button type="submit" class="btn btn-sm btn-animated w-100">ذخیره</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
