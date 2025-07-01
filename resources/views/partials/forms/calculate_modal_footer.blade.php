<div id="calculate_modal_footer" class="cl_modal">
    <div class="calculate-content">
        <span class="calculate_close calculate_close_footer">&times;</span>
        <form id="calculate_form_footer" action="{{ route('calculate_form.store') }}" method="POST">
            @csrf
            @include('partials.forms.partials.calculate_fields')
        </form>
    </div>
</div>
