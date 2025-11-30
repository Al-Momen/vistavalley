@php
    $serviceSection = getContent('service.content', true);
    $serviceSectionElements = getContent('service.element', false, 10, true);
@endphp
{{--==========================  Service Section Start  ==========================--}}
<section class="service__area pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__heading text-center mb-60">
                    <h2>{{ __($serviceSection->data_values->heading) ?? '' }}</h2>
                    <p>
                        {{ __($serviceSection->data_values->short_details) ?? '' }}
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="service__wrap">
                    <div class="swiper service__slider">
                        <div class="swiper-wrapper">
                            @foreach ($serviceSectionElements ?? [] as $item)
                                <div class="swiper-slide">
                                    <div class="service__single">
                                        <img src="{{ getImage(getFilePath('service') . '/' . $item->data_values->image) }}"
                                            alt="image">
                                        <div class="service__title">
                                            <h4>{{__($item->data_values->title)}}</h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="service__info">
                            <p>
                                {{ __($serviceSection->data_values->description) ?? '' }}
                            </p>
                        </div>
                        <div class="swiper__bottombar">
                            <div class="swiper__arrow">
                                <div class="swiper-button-prev">
                                    <i class="las la-long-arrow-alt-left"></i>
                                </div>
                                <div class="swiper-button-next">
                                    <i class="las la-long-arrow-alt-right"></i>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Service Section End  ==========================--}}
