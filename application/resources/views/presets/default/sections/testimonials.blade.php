@php
    $testimonialsSection = getContent('testimonials.content', true);
    $testimonialsSectionElements = getContent('testimonials.element', false, 8, true);
@endphp

{{--==========================  Testimonials Section Start  ==========================--}}
<section class="testimonials__area pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__heading text-center mb-60">
                    <h2>{{ __($testimonialsSection->data_values->heading) ?? '' }}</h2>
                    <p>
                        {{ __($testimonialsSection->data_values->short_details) ?? '' }}
                    </p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="testimonials__wrap">
                    <div class="swiper testimonials__slider">
                        <div class="swiper-wrapper">
                            @foreach ($testimonialsSectionElements ?? [] as $item)
                                <div class="swiper-slide">
                                    <div class="testimonial__single">
                                        <div class="testimonial__img">
                                            <img src="{{getImage(getFilePath('testimonials').'/'.$item->data_values?->image)}}" alt="image">
                                        </div>
                                        <div class="testimonial__content">
                                            <span><i class="fa-solid fa-quote-right"></i></span>
                                            <p>
                                                {{ __($item->data_values->short_description) ?? '' }}
                                            </p>
                                            <h4>{{ __($item->data_values?->name) ?? '' }}</h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                         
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
{{--==========================  Testimonials Section End  ==========================--}}
