@php
    $whySection = getContent('why_choose_us.content', true);
@endphp
{{--==========================  Why Choose Section Start  ==========================--}}
<section class="why__choose mt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="why__choose__left">
                    <div class="why__img">
                        <img src="{{ getImage(getFilePath('why_choose_us') . '/' . $whySection->data_values->image_one) }}"
                            alt="@lang('Image')">
                    </div>
                    <p>
                        {{ __($whySection->data_values->description) }}
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="why__choose__right">
                    <div class="why__choose__content">
                        <span>{{ __($whySection->data_values->heading) ?? '' }}</span>
                        <h2>{{ __($whySection->data_values->title) ?? '' }}</h2>
                        <p>
                            {{ __($whySection->data_values->short_details) }}
                        </p>
                    </div>
                    <div class="why__img two">
                        <img src="{{ getImage(getFilePath('why_choose_us') . '/' . $whySection->data_values->image_two) }}"
                            alt="@lang('Image')">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Why Choose Section End  ==========================--}}
