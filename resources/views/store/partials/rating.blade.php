<p class="mt-2 text-sm text-gray-600">
    @if ($ratedProduct->reviews_count)
        <span aria-hidden="true" class="text-amber-600">★</span>
        {{ number_format($ratedProduct->reviews_avg_rating, 1, ',', '.') }}/5
        · {{ $ratedProduct->reviews_count }} {{ $ratedProduct->reviews_count === 1 ? 'reseña' : 'reseñas' }}
    @else
        Sin reseñas
    @endif
</p>
