<div class="form-group">
    <label for="brand">{{ __('locallang.brand')  }}</label> *
    <input type="text" name="brand" id="brand" value="{{ old('brand', $car->brand ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="model">{{ __('locallang.model')  }}</label> *
    <input type="text" name="model" id="model" value="{{ old('model', $car->model ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="slug">{{ __('locallang.slug')  }}</label> *
    <input type="text" name="slug" id="slug" value="{{ old('slug', $car->slug ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="description">{{ __('locallang.description')  }}</label>
    <textarea id="description" name="description" class="form-control" rows="10">{{ old('description', $car->description ?? '') }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description'); // 'description' — id textarea
    });
</script>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($car->image))
    @if ($car->image)
        <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif

<div class="form-group">
    <label for="vin_number">{{ __('locallang.vin_number')  }}</label>
    <input type="text" name="vin_number" id="vin_number" value="{{ old('vin_number', $car->vin_number ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.purchase_date')  }}</label>
    <input type="datetime-local" name="purchase_date" value="{{ old('purchase_date', $car?->purchase_date ?? '') }}" class="form-control">
    @error('purchase_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.auction')  }}</label>
    <input type="text" name="auction" id="auction" value="{{ old('auction', $car->auction ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="lot_number">{{ __('locallang.lot_number')  }}</label>
    <input type="text" name="lot_number" id="lot_number" value="{{ old('lot_number', $car->lot_number ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="price">{{ __('locallang.price')  }}</label>
    <input type="text" id="price" name="price" class="form-control"
           value="{{ old('price', optional($model)->price) }}"
           placeholder="{{ __('locallang.enter_price')  }}" step="0.01">
    @error('price')
    <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.loading_date')  }}</label>
    <input type="datetime-local" name="loading_date" value="{{ old('loading_date', $car?->loading_date ?? '') }}" class="form-control">
    @error('loading_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.unloading_date')  }}</label>
    <input type="datetime-local" name="unloading_date" value="{{ old('unloading_date', $car?->unloading_date ?? '') }}" class="form-control">
    @error('unloading_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.broker')  }}</label>
    <input type="text" name="broker" id="broker" value="{{ old('broker', $car->broker ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.transport_type')  }}</label>
    <input type="text" name="transport_type" id="transport_type" value="{{ old('transport_type', $car->transport_type ?? '') }}" class="form-control">
</div>


