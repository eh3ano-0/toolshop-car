<x-layout>
  <div class="container py-4">
    <div class="shop-card p-4 p-md-5 mb-3">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h1 class="h5 fw-bold mb-1">سلام {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h1>
          <div class="text-muted small">
            @if(Auth::user()->role == "admin" && Auth::user()->admin)
              خوش آمدید، <strong>ADMIN</strong>
            @else
              خوش آمدید
            @endif
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          @if(Auth::user()->customer or Auth::user()->admin)
            <a class="btn btn-sm btn-animated" href="/all-productions">مشاهده محصولات</a>
            <a class="btn btn-sm btn-outline-light" href="/shopping-cart">سبد خرید</a>
          @else
            <a class="btn btn-sm btn-animated" href="/complete-profile-user/{{ Auth::user()->id }}">تکمیل پروفایل</a>
          @endif
          <a class="btn btn-sm btn-light" href="/single-profile/user/{{ Auth::user()->id }}">تنظیمات حساب</a>
        </div>
      </div>
    </div>

    @if(Auth::user()->role == "admin" && Auth::user()->admin)
      <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
          <a class="shop-card p-4 d-block h-100" href="/ban-list">
            <div class="fw-bold">لیست بن</div>
            <div class="text-muted small mt-1">مدیریت کاربران بن شده</div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="shop-card p-4 d-block h-100" href="/add-category">
            <div class="fw-bold">افزودن دسته‌بندی</div>
            <div class="text-muted small mt-1">تعریف دسته جدید</div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="shop-card p-4 d-block h-100" href="/add-brand">
            <div class="fw-bold">افزودن برند</div>
            <div class="text-muted small mt-1">تعریف برند جدید</div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="shop-card p-4 d-block h-100" href="/add-product">
            <div class="fw-bold">افزودن محصول</div>
            <div class="text-muted small mt-1">ثبت محصول جدید</div>
          </a>
        </div>
      </div>
    @endif

    @if(!(Auth::user()->customer or Auth::user()->admin))
      <div class="shop-card p-4 mt-3 text-center">
        <p class="m-0 text-muted">برای دیدن محصولات ابتدا باید پروفایل خود را کامل کنید.</p>
      </div>
    @endif
  </div>
</x-layout>
