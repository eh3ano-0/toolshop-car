<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-3">تغییر رمز عبور</h1>
          <form action="/user-password/user/{{ Auth::user()->id }}" method="POST" id="registration-form">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="current-password-register" class="form-label">رمز عبور فعلی</label>
              <input name="current_password" id="current-password-register" class="form-control" type="password" placeholder="رمز عبور فعلی" autocomplete="off" />
              @error('current_password')
                <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-4">
              <label for="new-password-register" class="form-label">رمز عبور جدید</label>
              <input name="new_password" id="new-password-register" class="form-control" type="password" placeholder="رمز عبور جدید" autocomplete="off" />
              @error('new_password')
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
