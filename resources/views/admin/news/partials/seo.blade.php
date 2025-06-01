<h5>SEO и OpenGraph</h5>

<div class="form-group">
    <label>SEO заголовок</label>
    <input type="text" class="form-control" name="seo_title" value="{{ optional($news->seo)->seo_title }}">
</div>
<div class="form-group">
    <label>OG заголовок</label>
    <input type="text" class="form-control" name="og_title" value="{{ optional($news->seo)->og_title }}">
</div>
