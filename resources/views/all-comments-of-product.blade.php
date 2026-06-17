<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <div>
        <h1 class="h6 fw-bold mb-1">نظرات</h1>
        <div class="text-muted small">دیدگاه کاربران درباره این محصول</div>
      </div>
      <a href="/all-productions" class="btn btn-sm btn-outline-light">بازگشت به محصولات</a>
    </div>

    @if(count($comments) == 0)
      <div class="shop-card p-4 text-center">
        <p class="m-0 fw-bold">هیچ نظری وجود ندارد</p>
      </div>
    @else
      <div class="d-flex flex-column gap-3">
        @foreach ($comments as $comment)
          <div class="shop-card p-3 p-md-4">
            <div class="d-flex gap-3 align-items-start">
              <img class="avatar-tiny" src="{{ $comment->customer->user->avatar_url }}" alt="avatar" />

              <div class="flex-grow-1">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                  <div>
                    <div class="fw-bold">
                      {{ $comment->customer->user->first_name }} {{ $comment->customer->user->last_name }}
                      <span class="text-muted small">می‌گوید:</span>
                    </div>
                  </div>

                  <div class="d-flex flex-wrap gap-2">
                    @if((Auth::user()->customer))
                      @if(($comment->customer_id == Auth::user()->customer->id))
                        <form action="/edit-comment/form/{{ $comment->id }}" method="GET">
                          <button class="btn btn-sm btn-outline-light" title="edit" type="submit">ویرایش</button>
                        </form>
                      @endif

                      @if(($comment->customer_id == Auth::user()->customer->id) or (Auth::user()->admin))
                        <form action="/delete-comment/comment/{{ $comment->id }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-danger" title="delete" type="submit">حذف</button>
                        </form>
                      @endif
                    @endif

                    @if(Auth::user()->admin)
                      @php
                        $isBanned = Illuminate\Support\Facades\DB::table('bans')
                          ->where('user_id', $comment->customer->user->id)
                          ->exists();
                      @endphp

                      @if(!$isBanned)
                        <form action="/ban-user/user/{{ $comment->customer->user->id }}" method="POST">
                          @csrf
                          <button class="btn btn-sm btn-outline-light" title="ban" type="submit">بن</button>
                        </form>
                      @else
                        <form action="/unban-user/user/{{ $comment->customer->user->id }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-outline-light" title="unban" type="submit">آن‌بن</button>
                        </form>
                      @endif

                      <form action="/delete-comment/comment/{{ $comment->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="delete" type="submit">حذف (ادمین)</button>
                      </form>
                    @endif
                  </div>
                </div>

                <p class="mb-0 mt-3">{{ $comment->body }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4">
        {{ $comments->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</x-layout>
