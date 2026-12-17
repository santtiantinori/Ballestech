<section class="my-10 rounded-3xl bg-white p-6 shadow-sm" id="resenas">
    <h2 class="text-xl font-bold text-gray-900">Reseñas</h2>
    @if (session('review_status'))
        <p role="status" class="mt-2 text-indigo-700">{{ session('review_status') }}</p>
    @endif

    @include('store.partials.rating', ['ratedProduct' => $product])

    @if ($canReview)
        <form method="POST" action="{{ route('store.reviews.store', $product) }}" class="my-5 space-y-3">
            @csrf
            <label class="block" for="rating">Puntuación</label>
            <select id="rating" name="rating" required class="rounded-lg border-gray-300">
                <option value="">Elegí de 1 a 5</option>
                @for ($value = 1; $value <= 5; $value++)
                    <option value="{{ $value }}" @selected(old('rating') == $value)>{{ $value }}</option>
                @endfor
            </select>
            @error('rating') <p role="alert" class="text-red-700">{{ $message }}</p> @enderror
            <label class="block" for="comment">Comentario</label>
            <textarea id="comment" name="comment" maxlength="1000" required class="w-full rounded-lg border-gray-300">{{ old('comment') }}</textarea>
            @error('comment') <p role="alert" class="text-red-700">{{ $message }}</p> @enderror
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-white">Publicar reseña</button>
        </form>
    @endif

    @foreach ($reviews as $review)
        <article class="mt-4 border-t pt-4">
            <h3 class="font-semibold">{{ $review->client->name }} · {{ $review->rating }}/5</h3>
            <p class="break-words">{{ $review->comment }}</p>
        </article>
    @endforeach
    {{ $reviews->links() }}
</section>
