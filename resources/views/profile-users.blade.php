<x-layout>
  <div class="container py-4">
    <div class="shop-card p-4 p-md-5 text-center mb-3">
      <img class="avatar-small mb-3" src="{{ Auth::user()->avatar_url }}" alt="avatar" />

      <div class="d-flex justify-content-center align-items-center gap-2">
        <h1 class="h5 fw-bold mb-0">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h1>
        @if(Auth::user()->admin)
          <span class="badge bg-success">ادمین</span>
        @endif
      </div>
      <p class="text-muted small mt-2 mb-0">تنظیمات و مدیریت حساب کاربری</p>
    </div>

    <div class="row g-3 mb-4">
      @if(Auth::user()->admin)
        <div class="col-12 col-md-6 col-lg-3">
          <a class="shop-card p-4 d-block h-100" href="/admin-information/admin/{{ Auth::user()->admin->id }}">
            <div class="fw-bold">تغییر اطلاعات ادمین</div>
            <div class="text-muted small mt-1">سابقه کاری و تنظیمات ادمین</div>
          </a>
        </div>
      @endif

      <div class="col-12 col-md-6 col-lg-3">
        <a class="shop-card p-4 d-block h-100" href="/user-information/user/{{ Auth::user()->id }}">
          <div class="fw-bold">تغییر اطلاعات</div>
          <div class="text-muted small mt-1">نام، نام خانوادگی، آدرس و ...</div>
        </a>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <a class="shop-card p-4 d-block h-100" href="/user-password/user/{{ Auth::user()->id }}">
          <div class="fw-bold">تغییر رمز عبور</div>
          <div class="text-muted small mt-1">افزایش امنیت حساب</div>
        </a>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <a class="shop-card p-4 d-block h-100" href="/avatar-form">
          <div class="fw-bold">تغییر آواتار</div>
          <div class="text-muted small mt-1">آپلود تصویر پروفایل</div>
        </a>
      </div>
    </div>

    @if(Auth::user()->role != "admin")
      <div class="shop-card p-4">
        <h2 class="h6 fw-bold mb-3">نظرات من</h2>
        @if(count($comments) == 0)
          <p class="text-muted mb-0">کامنتی موجود نیست.</p>
        @else
          <div class="list-group list-group-flush">
            @foreach ($comments as $comment)
              <a href="/show-all-comments/product/{{ $comment->product->id }}" class="list-group-item list-group-item-action bg-transparent text-white">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="text-truncate" style="max-width: 80%">{{ $comment->body }}</div>
                  <span class="small text-muted">مشاهده</span>
                </div>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    @endif
  </div>
</x-layout>
