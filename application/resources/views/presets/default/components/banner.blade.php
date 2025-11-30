    @php
        $bannerSection = getContent('banner.content', true);
    @endphp

{{--==========================  Hero Section Start  ==========================--}}
    <section class="hero__area">
        <div class="hero__bg">
            <video autoplay muted loop playsinline>
                <source src="{{getImage(getFilePath('banner').'/'.$bannerSection->data_values->video)}}" type="video/mp4">
                @lang('Your browser does not support the video tag.')
            </video>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero__content pb-60">
                        <span>{{ __($bannerSection->data_values->title) ?? '' }}</span>
                        <h1 class="text--white">{{ __($bannerSection->data_values->heading) ?? '' }}</h1>
                        <p class="text--white">
                            {{ __($bannerSection->data_values->short_details) ?? '' }}
                        </p>
                        <a href="{{url($bannerSection->data_values->button_link) }}" class="btn btn--base">
                            {{ __($bannerSection->data_values->button_title) }}
                            @php
                                echo $bannerSection->data_values->button_icon
                            @endphp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
{{--==========================  Hero Section End  ==========================--}}
