<div class="form-group">
    <label for="categories">{{ __('locallang.categories') }}</label> *
    <select name="categories[]" id="categories" class="form-control" multiple required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @if(in_array($cat->id, old('categories', $selectedCategories ?? []))) selected @endif>
                {{ $cat->title }}
            </option>
        @endforeach
    </select>
</div>
