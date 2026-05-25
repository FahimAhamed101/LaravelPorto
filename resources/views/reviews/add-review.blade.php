<div class="col-md-4">
    <div class="card border-0">
        <div class="card-header bg-white">
            <h3 class="mt-2">Add Review</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('review.store') }}" method="post">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="mb-3">
                    <label for="review-title" class="form-label">Title</label>
                    <input
                        type="text"
                        name="title"
                        id="review-title"
                        value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="review-body" class="form-label">Review</label>
                    <textarea
                        name="body"
                        id="review-body"
                        rows="4"
                        class="form-control @error('body') is-invalid @enderror"
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="review-rating" class="form-label">Rating</label>
                    <select
                        name="rating"
                        id="review-rating"
                        class="form-select @error('rating') is-invalid @enderror"
                    >
                        <option value="">Choose rating</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating') == $i)>
                                {{ $i }} {{ $i === 1 ? 'star' : 'stars' }}
                            </option>
                        @endfor
                    </select>
                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary rounded-0">
                    Submit Review
                </button>
            </form>
        </div>
    </div>
</div>
