<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-3">تغییر اطلاعات کاربری</h1>
          <form action="/user-information/user/{{ Auth::user()->id }}" method="POST" id="registration-form">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="first-name-register" class="form-label">نام</label>
              <input value="{{ Auth::user()->first_name }}" name="first_name" id="first-name-register" class="form-control" type="text" placeholder="نام" autocomplete="off" />
              @error('first_name')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-3">
              <label for="last-name-register" class="form-label">نام خانوادگی</label>
              <input value="{{ Auth::user()->last_name }}" name="last_name" id="last-name-register" class="form-control" type="text" placeholder="نام خانوادگی" autocomplete="off" />
              @error('last_name')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-3">
              <label for="address-register" class="form-label">آدرس</label>
              <input value="{{ Auth::user()->profile->address }}" name="address" id="address-register" class="form-control" type="text" placeholder="آدرس" autocomplete="off" />
              @error('address')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-4">
              <label for="postal-code-register" class="form-label">کد پستی</label>
              <input value="{{ Auth::user()->profile->postal_code }}" name="postal_code" id="postal-code-register" class="form-control" type="text" placeholder="کد پستی" />
              @error('postal_code')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit" class="btn btn-sm btn-animated w-100">ذخیره تغییرات</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>
