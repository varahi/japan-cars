<?php

namespace App\Services;

use App\Models\Seo;
use Illuminate\Http\Request;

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
}
