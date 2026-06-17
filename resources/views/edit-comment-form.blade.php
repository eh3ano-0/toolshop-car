<x-layout>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="shop-card p-4 p-md-5">
          <h1 class="h6 fw-bold mb-3">ویرایش نظر</h1>
          <form action="/edit-comment/comment/{{ $comment->id }}" method="POST" id="registration-form">
            @csrf
            @method('PUT')
            <div class="mb-4">
              <label for="comment-body" class="form-label">متن نظر</label>
              <input value="{{ $comment->body }}" name="body" id="comment-body" class="form-control" type="text" placeholder="نظر" autocomplete="off" />
              @error('body')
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
