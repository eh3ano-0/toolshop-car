<x-layout>
  <div class="container py-4">
    <div class="shop-card p-4 p-md-5">
      <h1 class="h6 fw-bold mb-3">جست‌وجو</h1>
      <form action="/search-user-input/result" method="GET" class="d-flex gap-2">
        <input
          type="text"
          id="searchInput"
          name="term"
          class="form-control form-input"
          placeholder="اسم محصول،دسته بندی..."
          value="{{ request('term') }}"
        />
        <button type="submit" class="btn btn-sm btn-animated">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>
  </div>
</x-layout>
