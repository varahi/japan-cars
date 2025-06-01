<h5>Standard SEO</h5>
<div class="form-group">
    <label>{{ __('locallang.seo_title')  }}</label>
    <input type="text" class="form-control" name="seo_title" value="{{ optional($model->seo)->seo_title }}">
</div>
<div class="form-group">
    <label>{{ __('locallang.seo_description')  }}</label>
    <textarea name="seo_description" id="seo_description" class="form-control">{{ optional($model->seo)->seo_description }}</textarea>
</div>
<div class="form-group">
    <label>{{ __('locallang.seo_keywords')  }}</label>
    <textarea name="seo_keywords" id="seo_keywords" class="form-control">{{ optional($model->seo)->seo_keywords }}</textarea>
</div>

<h5>OpenGraph</h5>
<div class="form-group">
    <label>{{ __('locallang.og_title')  }}</label>
    <input type="text" class="form-control" name="og_title" value="{{ optional($model->seo)->og_title }}">
</div>
<div class="form-group">
    <label>{{ __('locallang.og_description')  }}</label>
    <textarea name="og_description" id="og_description" class="form-control">{{ optional($model->seo)->og_description }}</textarea>
</div>

