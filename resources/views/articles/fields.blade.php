<div>
    <label for="section">القسم</label>
    <select name="section" id="section">
        <option value="">منوّعات</option>
        @foreach(\App\Models\Article::SECTIONS as $name)
            <option @selected(old('section',$article->section ?? '') === $name)>{{ $name }}</option>
        @endforeach
    </select>
</div>
<fieldset>
    <legend>رسم الغلاف</legend>
    <div class="covers">
    @foreach(\App\Models\Article::COVERS as $key=>$name)
        <label><img src="{{ asset('mihbar/'.$key.'-card.webp') }}" alt="">
        <input type="radio" name="cover" value="{{ $key }}" @checked(old('cover',$article->cover ?? '') === $key)> {{ $name }}</label>
    @endforeach
    </div>
    <label><input type="radio" name="cover" value="" @checked(!old('cover',$article->cover ?? ''))> اختيار تلقائي</label>
</fieldset>
<div>
    <label for="intro">مقدمة قصيرة (اختيارية)</label>
    <textarea id="intro" name="intro" rows="2" maxlength="500">{{ old('intro',$article->intro ?? '') }}</textarea>
</div>
<p class="meta">اترك سطرًا فارغًا بين الفقرات. ابدأ فقرة بعلامة <bdi dir="ltr">## </bdi> لعنوان فرعي أو <bdi dir="ltr">&gt; </bdi> لاقتباس.</p>
