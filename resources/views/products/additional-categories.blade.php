<fieldset class="mt-3 space-y-1">
    <legend class="text-sm font-medium text-gray-700">Categorías adicionales</legend>
    @foreach ($categories as $category)
        <label class="block text-sm">
            <input type="checkbox" name="additional_categories[]" value="{{ $category->id }}"
                   @checked(in_array($category->id, old('additional_categories', $selectedCategories)))>
            {{ $category->name }}
        </label>
    @endforeach
    @error('additional_categories.*') <p role="alert" class="text-red-700">{{ $message }}</p> @enderror
</fieldset>
