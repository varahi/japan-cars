<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoService
{
    public function updateSeo(Request $request, $model)
    {
        // Get SEO data
        $seoData = $request->validate([
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_type' => 'nullable|string|max:255',
            'og_url' => 'nullable|string|max:255',
            'og_image' => 'nullable|string|max:255',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_card' => 'nullable|string|max:255',
            'twitter_site' => 'nullable|string|max:255',
            'twitter_creator' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image' => 'nullable|string|max:255',
            'twitter_url' => 'nullable|string|max:255',
        ]);

        // Update if SEO exist
        if ($model->seo) {
            $model->seo->update($seoData);
        } else {
            // If an SEO entry does not exist, create a new one and link it to the model.
            $model->seo()->create($seoData);
        }
    }

    public function prepareSeoData($page): array
    {
        // Seo title
        if($page->seo->seo_title) {
            $seoTitle = $page->title;
        } else {
            $seoTitle = $page->title . ' - '. env('SEO_TITLE');
        }

        // Seo description
        if($page instanceof Page) {
            $seoDescription = Str::limit(strip_tags($page->teaser ?? $page->bodytext ?? ''), 160);
        } else {
            $seoDescription = Str::limit(strip_tags($page->teaser ?? $page->description ?? ''), 160);
        }
        if(empty($seoDescription)) {
            $seoDescription = env('SEO_DESCRIPTION');
        }

        return [
            'title' => $seoTitle,
            'description' => $seoDescription,
        ];
    }

    public function getAbsoluteImageUrl(?string $imagePath): ?string
    {
        if ($imagePath) {
            $relativeImage = $imagePath ? Storage::url($imagePath) : '';
            return config('app.url') . $relativeImage;
        }

        return null;
    }
}
