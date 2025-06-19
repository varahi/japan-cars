@foreach($faqs as $item)
    <div class="col-md-6">
        <button class="accordion_faq">{{ $item->question }}</button>
        <div class="panel_faq">
            <p>{!! $item->answer !!}</p>
        </div>
    </div>

    @if ($loop->iteration % 2 == 0)
        </div><div class="row"> <!-- Закрываем текущий ряд и открываем новый, каждые 2 элемента -->
        @endif
        @endforeach

        {{-- Закрываем последний ряд, если он неполный --}}
        @if ($faqs->count() % 2 != 0)
    </div>
    @endif
