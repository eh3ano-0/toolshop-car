<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-2">تکمیل پروفایل</h1>
          <p class="text-muted small mb-4">برای خرید و ثبت سفارش، اطلاعات پروفایل را تکمیل کنید.</p>

          <form action="/complete-profile-user/{{ Auth::user()->id }}" method="POST" id="registration-form">
            @csrf

            <div class="mb-3">
              <label for="phone-register" class="form-label">شماره موبایل</label>
              <input value="{{ old('phone') }}" name="phone" id="phone-register" class="form-control" type="text" placeholder="شماره موبایل" autocomplete="off" />
              @error('phone')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-3">
              <label for="address-register" class="form-label">آدرس</label>
              <input value="{{ old('address') }}" name="address" id="address-register" class="form-control" type="text" placeholder="آدرس" autocomplete="off" />
              @error('address')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-4">
              <label for="postal-code-register" class="form-label">کد پستی</label>
              <input value="{{ old('postal_code') }}" name="postal_code" id="postal-code-register" class="form-control" type="text" placeholder="کد پستی" />
              @error('postal_code')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit" class="btn btn-sm btn-animated w-100">اتمام پروفایل</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
