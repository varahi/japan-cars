<div class="choice_city">
    <span>Ваш город: </span>
    <select id="city-selector" onchange="changeCity(event)" style="max-width: 150px;">
        @foreach(config('cities') as $key => $value)
            <option value="{{ $key }}" {{ session('city') == $key ? 'selected' : '' }}>{{ $value }}</option>
        @endforeach
    </select>
</div>

<script>
    function changeCity(event) {
        const selectedCity = event.target.value;
        fetch('/set-city', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ city: selectedCity })
        }).then(response => {
            if (response.ok) {
                window.location.reload();
            }
        });
    }
</script>
