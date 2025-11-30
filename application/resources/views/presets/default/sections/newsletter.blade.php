@php
    $newsletterSection = getContent('newsletter.content', true);
@endphp

{{--==========================  Newsletter Section Start  ==========================--}}
<section class="newsletter__area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="newsletter__wrap">
                    <div class="newsletter__content">
                        <h2>{{ __($newsletterSection->data_values->heading) ?? '' }}</h2>
                        <p>
                            {{ __($newsletterSection->data_values->short_details) ?? '' }}
                        </p>
                    </div>
                    <div class="newsletter__main">
                        <form action="{{ route('subscribe') }}" method="post">
                            @csrf
                            <div class="newsletter__form">
                                <label for="newsletter"
                                    class="form-label">{{ __($newsletterSection->data_values->subscription_title) ?? '' }}</label>
                                <div class="newsletter__input">
                                    <input type="email" name="email" class="form-control" id="newsletter"
                                        placeholder="@lang("Your email please")">
                                    <button>{{ __($newsletterSection->data_values->subscription_button_name) ?? '' }}</button>
                                </div>
                            </div>
                        </form>
                        <p>
                            {{ __($newsletterSection->data_values->subscription_disclaimer) ?? '' }}
                            <a href="{{url('policy/terms-of-service/42')}}">@lang("Privacy Policy")</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Newsletter Section End  ==========================--}}
