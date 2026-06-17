<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <div>
        <h1 class="h6 fw-bold mb-1">لیست کاربران بن شده</h1>
        <div class="text-muted small">مدیریت محدودیت کاربران</div>
      </div>
      <a href="/" class="btn btn-sm btn-outline-light">داشبورد</a>
    </div>

    @if(count($bans)==0)
      <div class="shop-card p-4 text-center">
        <p class="m-0 fw-bold">کاربر بن شده ای موجود نیست</p>
      </div>
    @else
      <div class="shop-card p-0 overflow-hidden">
        <div class="table-responsive">
          <table class="table table-dark table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="py-3">ایمیل</th>
                <th class="py-3 text-end">اقدامات</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($bans as $ban)
                <tr>
                  <td>{{ $ban->email }}</td>
                  <td class="text-end">
                    <form action="/unban-user/user/{{ $ban->user_id }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-light" type="submit">آن‌بن</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-4">
        {{ $bans->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</x-layout>
