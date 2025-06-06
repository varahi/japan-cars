<nav>
    <ul>
        <li><a href="/">{{ __('locallang.main_page')  }}</a></li>
        @foreach($site_pages as $page)
            <li><a href="{{ route('pages.show', $page->slug) }}">{{ $page->title }}</a></li>
        @endforeach
    </ul>
</nav>
