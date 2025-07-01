<div id="calculate_modal" class="cl_modal">
    <div class="calculate-content">
        <span class="calculate_close">&times;</span>
        <form id="calculate_form" action="{{ route('calculate_form.store') }}" method="POST">
            @csrf
            @include('partials.forms.partials.calculate_fields')
        </form>
    </div>
</div>
