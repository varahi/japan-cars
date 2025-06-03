<div class="form-group">
    <label for="date">{{ __('locallang.date')  }}</label>
    <input type="datetime-local" name="date" value="{{ old('date', $booking?->date ?? '') }}" class="form-control">
    @error('date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

{{-- User --}}
<div class="form-group">
    <label for="users">{{ __('locallang.users') }}</label>
    <select name="users_id" id="users" class="form-control" required>
        <option>{{ __('locallang.select_user') }}</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                    @if(old('user_id', $selectedUser->id ?? null) == $user->id) selected @endif>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="inn">{{ __('locallang.inn')  }}</label> *
    <input type="text" name="inn" id="inn" value="{{ old('inn', $booking->inn ?? '') }}" class="form-control" required>
</div>
