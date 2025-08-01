<div class="form-group">
    <label for="name">{{ __('locallang.name') }}</label>
    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control">
    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="email">{{ __('locallang.email') }} (не редактируем)</label>
    <input type="email" id="email" value="{{ $user->email }}" class="form-control" readonly>
</div>


@if ($userRole == 'admin')
<div class="form-group">
    <label for="password">{{ __('locallang.new_password') }}</label>
    <input type="password" class="form-control" id="password" name="password">
    <small class="form-text text-muted">{{ __('locallang.leave_blank') }}</small>
</div>

<div class="form-group">
    <label for="password_confirmation">{{ __('locallang.confirm_new_password') }}</label>
    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
</div>
@endif

<div class="form-group">
    <label for="phone">{{ __('locallang.phone') }}</label>
    <input type="tel" id="phone" name="phone" value="{{ $user->phone }}" class="form-control">
</div>

@if ($userRole == 'user')
<div class="form-group">
    <label for="deposit">{{ __('locallang.deposit') }}</label>
    <input type="tel" id="deposit" name="deposit" value="{{ $user->deposit }}" class="form-control">
</div>
@endif

@if ($userRole == 'user')
<div class="form-group">
    <label for="agreement">{{ __('locallang.agreement') }}</label>
    <input type="file" name="agreement" class="form-control">
</div>

@if ($user->agreement)
    <img src="{{ asset('/storage/' . $user->agreement) }}" alt="{{ $user->agreement }}" class="img-thumbnail" style="max-width: 260px;">
    <div class="form-group">
        <label for="delete_agreement">{{ __('locallang.delete_agreement') }}</label><br />
        <input type="checkbox" name="delete_agreement" id="delete_agreement" value="1">
    </div>
@endif
@endif

@if ($userRole == 'user')
<div class="form-group">
    <label for="receipt">{{ __('locallang.receipt') }}</label>
    <input type="file" name="receipt" class="form-control">
</div>

@if ($user->receipt)
    <img src="{{ asset('/storage/' . $user->receipt) }}" alt="{{ $user->receipt }}" class="img-thumbnail" style="max-width: 260px;">
    <div class="form-group">
        <label for="delete_receipt">{{ __('locallang.delete_receipt') }}</label><br />
        <input type="checkbox" name="delete_receipt" id="delete_receipt" value="1">
    </div>
@endif
@endif


{{--<div class="form-group">--}}
{{--    <label for="password">{{ __('locallang.password') }}</label>--}}
{{--    <input type="password" id="password" name="password" class="form-control" required>--}}
{{--</div>--}}

{{--<div class="form-group">--}}
{{--    <label for="password_confirmation">{{ __('locallang.confirm_password') }}</label>--}}
{{--    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>--}}
{{--</div>--}}

<div class="form-group">
    <label for="roles">{{ __('locallang.roles') }}</label>
    <select name="roles[]" id="roles" class="form-control" multiple>
        @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
    @error('roles') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="avatar">{{ __('locallang.avatar') }}</label>
    <input type="file" name="avatar" class="form-control">
</div>

@if ($user->avatar)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="img-thumbnail" style="max-width: 260px;">
    <div class="form-group">
        <label for="delete_avatar">{{ __('locallang.delete_image') }}</label><br />
        <input type="checkbox" name="delete_avatar" id="delete_avatar" value="1">
    </div>
@endif
