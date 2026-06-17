<x-layout>
  <!-- Hero / site description -->
  <section class="shop-hero">
    <div class="hero-blobs" aria-hidden="true">
      <span class="blob blob-1"></span>
      <span class="blob blob-2"></span>
      <span class="blob blob-3"></span>
    </div>

    <div class="container position-relative">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="hero-copy js-reveal">
            <div class="hero-pill mb-3">
              <i class="fas fa-bolt ms-2"></i>
              تجربه‌ی خرید سریع و مرتب
            </div>

            <h1 class="display-6 fw-bold mb-3 hero-title">خرید آنلاین لوازم یدکی خودرو</h1>

            <p class="lead text-muted mb-4 hero-subtitle">
              قطعات مورد نیازتان را با جست‌وجوی ساده پیدا کنید، مقایسه کنید و با چند کلیک سفارش بدهید.
            </p>

            <div class="d-flex flex-wrap gap-2 gap-md-3">
              @auth
                <a class="btn btn-light btn-lg btn-animated btn-ripple" href="/all-productions">
                    <i class="fas fa-store ms-2"></i>
                    مشاهده محصولات
                </a>

                <a class="btn btn-outline-light btn-lg btn-ripple" href="/shopping-cart">
                  <i class="fas fa-shopping-cart ms-2"></i>
                  سبد خرید
                </a>
              @else
                <a class="btn btn-outline-light btn-lg btn-ripple" href="/#auth" data-scroll-to="auth">
                  <i class="fas fa-user-circle ms-2"></i>
                  ورود / ثبت‌نام
                </a>
              @endauth
            </div>

            <div class="hero-trust mt-4 d-flex flex-wrap gap-2">
              <span class="badge badge-soft">
                <i class="fas fa-search ms-1"></i>
                جست‌وجوی سریع
              </span>
              <span class="badge badge-soft">
                <i class="fas fa-tags ms-1"></i>
                نمایش شفاف اطلاعات
              </span>
              <span class="badge badge-soft">
                <i class="fas fa-headset ms-1"></i>
                پشتیبانی
              </span>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="hero-media js-reveal" data-parallax>
            <div class="media-frame">
              <img src="{{ asset('pride.png') }}" class="img-fluid" alt="car" loading="lazy" />
            </div>
            <div class="media-glow" aria-hidden="true"></div>
          </div>
        </div>
      </div>

      <!-- Small highlight cards -->
      <div class="row g-3 mt-4 hero-highlights">
        <div class="col-md-4 js-reveal">
          <div class="mini-card">
            <div class="mini-icon"><i class="fas fa-layer-group"></i></div>
            <div>
              <div class="fw-bold">دسته‌بندی‌های مرتب</div>
              <div class="text-muted small">پیدا کردن قطعه، ساده‌تر از همیشه</div>
            </div>
          </div>
        </div>
        <div class="col-md-4 js-reveal">
          <div class="mini-card">
            <div class="mini-icon"><i class="fas fa-bolt"></i></div>
            <div>
              <div class="fw-bold">عملکرد سریع</div>
              <div class="text-muted small">تجربه‌ی روان با طراحی جدید</div>
            </div>
          </div>
        </div>
        <div class="col-md-4 js-reveal">
          <div class="mini-card">
            <div  class="mini-icon"><i class="fas fa-shield-alt"></i></div>
            <div>
              <div class="fw-bold">حس اطمینان</div>
              <div class="text-muted small" >فرم‌های استاندارد و پیام‌های واضح</div>
            </div >
          </div>
        </div>
      </div>
    </div>

    <div class="hero-wave" aria-hidden="true"></div>
  </section>

  <!-- Auth section (separate from description) -->
  <section class="shop-auth-section" >
    <div class="container" >
      <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
          <div class="shop-card p-4 p-md-5 auth-card auth-card--elevated js-reveal" id="auth"   data-auth-context="{{ old('auth_context') }}">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
              <div>
                <h2 class="h5 fw-bold mb-1">ورود و ثبت‌نام</h2>
                <p class="text-muted mb-0">همین‌جا حساب بسازید یا وارد شوید.</p>
              </div>

              <!-- Mobile switcher (tabs) -->
              <div class="auth-tabs d-md-none" role="tablist" aria-label="ورود و ثبت نام">
                <button class="btn btn-sm btn-outline-light active" type="button" data-auth-tab="register">ثبت‌نام</button>
                <button class="btn btn-sm btn-outline-light" type="button" data-auth-tab="login">ورود</button>
              </div>
            </div>

            <div class="auth-grid">
              <div class="auth-divider d-none d-md-flex" aria-hidden="true">
                <span>.یا.</span>
              </div>

              <!-- Register -->
              <section class="auth-pane" data-auth-pane="register">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h3 class="h6 fw-bold mb-0">ثبت‌نام سریع</h3>
                  <span class="badge bg-light text-dark border">کمتر از ۱ دقیقه</span>
                </div>

                <form action="/register" method="POST" class="vstack gap-3" novalidate>
                  @csrf
                  <input type="hidden" name="auth_context" value="register" />

                  <div>
                    <label for="first-name-register" class="form-label">نام</label>
                    <input
                      value="{{ old('auth_context') === 'register' ? old('first_name') : '' }}"
                      name="first_name"
                      id="first-name-register"
                      class=" form-input"
                      type="text"
                      placeholder="امیر..."
                      autocomplete="given-name"
                    />
                    @if(old('auth_context') === 'register')
                      @error('first_name')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                  </div>

                  <div>
                    <label for="last-name-register" class="form-label">نام خانوادگی</label>
                    <input
                      value="{{ old('auth_context') === 'register' ? old('last_name') : '' }}"
                      name="last_name"
                      id="last-name-register"
                      class=" form-input "
                      type="text"
                      placeholder="امیری..."
                      autocomplete="family-name"
                    />
                    @if(old('auth_context') === 'register')
                      @error('last_name')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                  </div>

                  <div>
                    <label for="email-register" class="form-label">ایمیل</label>
                    <input
                      value="{{ old('auth_context') === 'register' ? old('email') : '' }}"
                      name="email"
                      id="email-register"
                      class="form-input"
                      type="email"
                      placeholder="you@example.com"
                      autocomplete="email"
                    />
                    @if(old('auth_context') === 'register')
                      @error('email')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                  </div>

                  <div>
                    <label for="password-register" class="form-label ">رمز عبور</label>
                    <div class="input-group input-group-merged">
                      <input name="password" id="password-register" class=" form-control form-input" type="password" placeholder="password" autocomplete="new-password" />
                      <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password-register" aria-label="نمایش/مخفی کردن رمز">
                        <i class="far fa-eye"></i>
                      </button>
                    </div>
                    @if(old('auth_context') === 'register')
                      @error('password')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                    <div class="form-text shop-muted">حداقل ۸ کاراکتر.</div>
                  </div>

                  <button type="submit" class="btn btn-sm btn-animated w-100">
                    <i class="fas fa-user-plus ms-2"></i>
                    ثبت‌نام
                  </button>
                </form>
              </section>

              <!-- Login -->
              <section class="auth-pane" data-auth-pane="login">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h3 class="h6 fw-bold mb-0">ورود</h3>
                  <span class="badge bg-light text-dark border">خوش آمدید</span>
                </div>

                <form action="/login" method="POST" class="vstack gap-3" novalidate>
                  @csrf
                  <input type="hidden" name="auth_context" value="login" />

                  <div>
                    <label for="email-login" class="form-label">ایمیل</label>
                    <input
                      value="{{ old('auth_context') === 'login' ? old('email') : '' }}"
                      name="email"
                      id="email-login"
                      class=" form-input"
                      type="email"
                      placeholder="you@example.com"
                      autocomplete="email"
                    />
                    @if(old('auth_context') === 'login')
                      @error('email')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                  </div>

                  <div>
                    <label for="password-login" class="form-label">رمز عبور</label>
                    <div class="input-group input-group-merged">
                      <input name="password" id="password-login" class="form-control form-input" type="password" placeholder="رمز عبور" autocomplete="current-password" />
                      <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password-login" aria-label="نمایش/مخفی کردن رمز">
                        <i class="far fa-eye"></i>
                      </button>
                    </div>
                    @if(old('auth_context') === 'login')
                      @error('password')
                        <p class="mt-2 mb-0 small alert alert-danger shadow-sm">{{ $message }}</p>
                      @enderror
                    @endif
                  </div>

                  <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="fas fa-sign-in-alt ms-2"></i>
                    ورود
                  </button>

                  <div class="small text-muted">
                    با ورود/ثبت‌نام، <span class="fw-semibold">قوانین</span> و <span class="fw-semibold">حریم خصوصی</span> را می‌پذیرید.
                  </div>
                </form>
              </section>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
              <span class="badge badge-soft">ارسال سریع</span>
              <span class="badge badge-soft">قیمت شفاف</span>
              <span class="badge badge-soft">پشتیبانی</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</x-layout>
