<div class="form-group">
    <label for="name">{{ __('locallang.name') }}</label>
    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control">
    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="email">{{ __('locallang.email') }} (не редактируем)</label>
    <input type="email" id="email" value="{{ $user->email }}" class="form-control" readonly>
</div>

<div class="form-group">
    <label for="avatar">{{ __('locallang.avatar') }}</label>
    <input type="file" name="avatar" class="form-control">
</div>

@if ($user->avatar)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="img-thumbnail" style="width: 100px; height: 100px;">
@endif
