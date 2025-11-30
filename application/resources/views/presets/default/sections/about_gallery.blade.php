@php
$aboutGalleryElements = getContent('about_gallery.element', false, 3);

@endphp

{{--==========================  About Gallery Section Start  ==========================--}}
<div class="about__gallery pt-100">
    <div class="about__gallery__single">
        <img class="fit-image" src="{{ getImage(getFilePath('about_gallery') . '/' . $aboutGalleryElements->first()->data_values->image) }}"
            alt="@lang('image')">
    </div>
    <div class="about__gallery__single active">
        <img class="fit-image" src="{{ getImage(getFilePath('about_gallery') . '/' . $aboutGalleryElements->skip(1)->first()->data_values->image) }}"
            alt="@lang('image')">
    </div>
    <div class="about__gallery__single">
        <img class="fit-image" src="{{ getImage(getFilePath('about_gallery') . '/' . $aboutGalleryElements->skip(2)->first()->data_values->image) }}"
            alt="@lang('image')">
    </div>
</div>
{{--==========================  About Gallery Section End  ==========================--}}
