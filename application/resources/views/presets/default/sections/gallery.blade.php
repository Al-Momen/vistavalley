@php
    $gallerySection = getContent('gallery.content', true);
    $gallerySectionElements = getContent('gallery.element', false, 8, true);
@endphp
{{--==========================  Gallery Section Start  ==========================--}}
<section class="gallery__area py-60 mt-100">
    <img class="gallery__sp" src="{{ asset('assets/images/frontend/shape/gs-1.png') }}" alt="image">
    <img class="gallery__sp sp-2" src="{{ asset('assets/images/frontend/shape/gs-2.png') }}" alt="image">
    <img class="gallery__sp sp-3" src="{{ asset('assets/images/frontend/shape/gs-3.png') }}" alt="image">
    <img class="gallery__sp sp-4" src="{{ asset('assets/images/frontend/shape/gs-4.png') }}" alt="image">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="gallery__main">
                    @foreach ($gallerySectionElements->take(2) ?? [] as $item)
                        <div class="gallery__single {{$loop->iteration == 2 ? 'two': ''}}">
                            <a href="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}">
                                <img class="fit-image" src="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}"
                                    alt="image"></a>
                        </div>
                    @endforeach
                </div>
                <div class="gallery__title">
                    <h2>{{ __($gallerySection->data_values->heading) ?? '' }}</h2>
                    <p>
                        {{ __($gallerySection->data_values->short_details) ?? '' }}
                    </p>
                    <div class="gallery__btn">
                        <a href="{{ getImage(getFilePath('gallery') . '/' . $gallerySectionElements->first()->data_values->image) }}"
                            class="btn btn--base">
                            <img class="fit-image d-none"
                                src="{{ getImage(getFilePath('gallery') . '/' . $gallerySectionElements->first()->data_values->image) }}"
                                alt="image">
                            @php
                                echo $gallerySection->data_values->button_icon;
                            @endphp
                        </a>
                    </div>
                </div>
                <div class="gallery__main five">
                    @foreach ($gallerySectionElements->skip(2)->take(2) ?? [] as $item)
                        <div class="gallery__single">
                            <a href="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}">
                                <img class="fit-image" src="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}"
                                    alt="@lang('image')"></a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div class="gallery__main gl__three d-none d-lg-flex">
                    @foreach ($gallerySectionElements->skip(4)->take(2) ?? [] as $item)
                        <div class="gallery__single">
                            <a href="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}">
                                <img class="fit-image" src="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}"
                                    alt="@lang('image')"></a>
                        </div>
                    @endforeach
                </div>
                <div class="gallery__main d-none d-lg-flex four">
                    @foreach ($gallerySectionElements->skip(6)->take(2) ?? [] as $item)
                        <div class="gallery__single">
                            <a href="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}">
                                <img class="fit-image" src="{{ getImage(getFilePath('gallery') . '/' . $item->data_values->image) }}"
                                    alt="@lang('image')"></a>
                        </div>
                    @endforeach
                </div>
                <div class="gallery__info">
                    <p>
                        {{ __($gallerySection->data_values->description) ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Gallery Section End  ==========================--}}
