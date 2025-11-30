@php
    $offerSection = getContent('offer.content', true);
    $villas = App\Models\Villa::where('status', 1)->where('discount', '!=', null)->latest()->take(6)->get();
@endphp
{{--==========================  Offer Section Start  ==========================--}}
<section class="offer__area pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__heading text-center mb-60">
                    <h2>{{ __($offerSection->data_values->heading) }}</h2>
                    <p>
                        {{ __($offerSection->data_values->short_details) }}
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="offer__wrap">
                    <div class="swiper offer__slider">
                        <div class="swiper-wrapper">
                            @foreach ($villas as $item)
                                <div class="swiper-slide">
                                    <a href="{{ route('villa.details', [slug(strtolower($item->name)), $item->id]) }}">
                                        <div class="offer__single">
                                            <img src="{{ getImage(getFilePath('villa') . '/thumb_' . $item->main_image) }}"
                                                alt="@lang('image')">
                                            <div class="offer__title">
                                                <h4>

                                                    {{ __($item->name) }}

                                                </h4>
                                                <p>
                                                    @lang('Starts from') <span class="new__price">
                                                        {{ $general->cur_sym . discountPrice($item->price, $item->discount) }}</span>
                                                    <span
                                                        class="regular__price">{{ $general->cur_sym . showAmount($item->price) }}
                                                    </span> @lang('per night')
                                                </p>
                                            </div>
                                            <div class="offer__label">
                                                <span>@lang('Save')</span>
                                                <h4>{{ rtrim(rtrim(number_format($item->discount, 2, '.', ''), '0'), '.') }}%
                                                </h4>
                                            </div>

                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Offer Section End  ==========================--}}
