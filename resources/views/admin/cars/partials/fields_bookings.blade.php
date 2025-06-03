{{-- Bookings --}}
<div class="form-group">
    <label for="bookings">{{ __('locallang.bookings')  }}</label>
    <select name="bookings[]" id="bookings" class="form-control" multiple readonly="">
        @foreach($bookings as $book)
            <option value="{{ $book->id }}" @if(in_array($book->id, old('bookings', $selectedCategories ?? []))) selected @endif>
                {{ $book->title }}
            </option>
        @endforeach
    </select>
</div>
