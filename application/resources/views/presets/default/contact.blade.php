@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @php
        $contactSection = getContent('contact_us.content', true);
        $socialIcons = getContent('social_icon.element', false);
        $user = auth()->user();
    @endphp

    {{--==========================  Contact Section Start  ==========================--}}
    <section class="contact__area pt-100">
        <div class="container">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="contact__main">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="contact__info">
                                    <span>@lang('MOBILE NUMBER')</span>
                                    <a href="tel:{{ $contactSection->data_values?->contact_number ?? '' }}">{{ $contactSection->data_values?->contact_number ?? '' }}</a>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="contact__info">
                                    <span>@lang('WHATSAPP')</span>
                                    <a href="tel:{{ $contactSection->data_values?->whatsapp_number ?? '' }}">{{ $contactSection->data_values?->whatsapp_number ?? '' }}</a>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="contact__info">
                                    <span>@lang('EMAIL')</span>
                                    <a href="mailto:{{ $contactSection->data_values?->email_address ?? '' }}">{{ $contactSection->data_values?->email_address ?? '' }}</a>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="contact__info">
                                    <span>@lang('ADDRESS')</span>
                                    <p>{{ $contactSection->data_values?->address ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="contact__reservation">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="contact__reserve__title">
                                        <h4 class="text--base mb-0">@lang('Direct Reservation')</h4>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="contact__info">
                                        <span>@lang('MOBILE NUMBER')</span>
                                        <a
                                            href="tel:{{ $contactSection->data_values?->reservation_number ?? '' }}">{{ $contactSection->data_values?->reservation_number ?? '' }}</a>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="contact__info">
                                        <span>@lang('EMAIL')</span>
                                        <a
                                            href="mailto:{{ $contactSection->data_values?->reservation_email ?? '' }}">{{ $contactSection->data_values?->reservation_email ?? '' }}</a>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="contact__social">
                                        <ul class="social__list">
                                            @foreach ($socialIcons as $socialIcon)
                                                <li>
                                                    <a href="{{ $socialIcon->data_values->url }}">
                                                        @php
                                                            echo $socialIcon->data_values->social_icon;
                                                        @endphp
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact__map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28778.601469493362!2d{{ $contactSection->data_values?->longitude }}!3d{{ $contactSection->data_values?->latitude }}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sYour%20Location!5e0!3m2!1sen!2sbd!4v1752557479313!5m2!1sen!2sbd"
                            height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Contact Section End  ==========================--}}


    {{--==========================  Contact Form Section Start  ==========================--}}
    <section class="contact__form pt-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="contact__topbar">
                        <span>@lang('HAVE ANY QUESTIONS?')</span>
                        <h2>{{ __($contactSection->data_values?->title) }}</h2>
                        <p>{{ __($contactSection->data_values?->short_details) }}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact__form">
                        <form method="post" action="#" class="verify-gcaptcha">
                            @csrf
                            <div class="row g-4">
                                <div class="col-lg-12 col-md-6">
                                    <div class="contact__form__single">
                                        <input type="text" class="form-control" placeholder="@lang('Username')"
                                            id="Username" name="name"
                                            value="@if(auth()->user()){{auth()->user()->fullname}}@else{{old('name')}}@endif"
                                            @if (auth()->user()) readonly @endif required>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-6">
                                    <div class="contact__form__single">
                                        <input type="email" class="form-control" placeholder="@lang('Enter your email address')"
                                            id="email" name="email"
                                            value="@if (auth()->user()) {{ auth()->user()->email }}@else{{ old('email') }} @endif"
                                            @if (auth()->user()) readonly @endif required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="contact__form__single">
                                        <input type="text" class="form-control" placeholder="@lang('Write your subject')"
                                            id="subject" name="subject" value="{{ old('subject') }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="contact__form__single">
                                        <textarea class="form-control" name="message" placeholder="@lang('Enter your message here')..." id="message" {{ old('message') }}
                                            required>
                                        </textarea>
                                    </div>
                                </div>
                                 <div class="col-lg-12">
                                    <x-captcha></x-captcha>
                                 </div>
                                <div class="col-lg-12">
                                    <div class="contact__form__btn d-flex justify-content-center">
                                        <button type="submit" id="recaptcha"
                                            class="btn btn--sm btn--base">{{ __($contactSection->data_values?->button_name) }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Contact Form Section End  ==========================--}}
@endsection
