<?php

namespace App\Http\View\Composers;

use App\Models\Page;
use App\Services\CurrencyService;
use App\Services\StandardSortingService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SiteSettings;

class SitePageComposer
{
    private const ITEMS_PER_PAGE = '20';

    public function __construct(
        private Request $request,
        private readonly StandardSortingService $sortingService,
        private readonly CurrencyService $currencyService,
    ) {
    }

    public function compose(View $view)
    {
        // Get site pages
        $sort = $this->request->input('sort', 'position'); // Default sorting is by position
        $direction = $this->request->input('direction', 'asc');

        // Get basic query
        //$query = Page::query();
        $query = Page::where('is_hidden', 0);
        $sortedQuery = $this->sortingService->sort($query, $sort, $direction);
        $sitePages = $sortedQuery->paginate(self::ITEMS_PER_PAGE);
        //$sitePages = Page::latest()->take(12)->get();

        // Get exchangeRates
        //$exchangeRates = $this->currencyService->getExchangeRates();
        //$view->with('site_pages', $sitePages);

        $view->with([
            'whatsappLink' => SiteSettings::getWhatsAppLink(),
            'site_pages' => $sitePages,
            //'exchangeRates' => $exchangeRates
        ]);
    }
}
