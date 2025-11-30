@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @php
        $policyPages = getContent('policy_pages.element', false, null, true);
        $auth = getContent('authentication.content', true);
    @endphp

    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="@lang('image')" />
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="auth__form">
                        <form action="{{ route('user.register') }}" method="POST" class="verify-gcaptcha">
                            @csrf
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="auth__title">
                                        <h2 class="text--white mb-0">@lang('Register')</h2>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputUserName" class="form-label">@lang('Username')</label>
                                        <input type="text" name="username" value="{{ old('username') }}"
                                            id="inputUserName" class="form-control checkUser"
                                            placeholder="@lang('Username')">
                                        <p class="text--danger mt-1 usernameExist"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputEmail" class="form-label">@lang('E-Mail Address')</label>
                                        <input type="email" id="inputEmail" class="form-control checkUser" name="email"
                                            value="{{ old('email') }}" placeholder="@lang('Email Address')">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputPhoneNumber" class="form-label">@lang('Country')</label>
                                        <select class="select2" name="country">
                                            @foreach ($countries as $key => $country)
                                                <option data-mobile_code="{{ $country->dial_code }}"
                                                    value="{{ $country->country }}" data-code="{{ $key }}">
                                                    {{ __($country->country) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputPhoneNumber" class="form-label">@lang('Phone Number')</label>
                                        <div class="input-group">
                                            <input type="hidden" name="mobile_code">
                                            <input type="hidden" name="country_code">
                                            <span class="input-group-text mobile-code"></span>
                                            <input type="text" name="mobile" class="form-control checkUser" id="inputPhoneNumber"
                                                placeholder="Enter number">
                                            <p class="text--danger mt-1 mobileExist"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputPassword" class="form-label">@lang('Password')</label>
                                        <input type="password" id="inputPassword" name="password" class="form-control"
                                            placeholder="@lang('Password')" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-6">
                                    <div class="auth__form__single">
                                        <label for="inputConfirmPassword" class="form-label">@lang('Confirm Password')</label>
                                        <input type="password" id="inputConfirmPassword" name="password_confirmation" class="form-control"
                                            placeholder="@lang('Confirm Password')">
                                    </div>
                                </div>
                                    <x-captcha></x-captcha>

                                @if ($general->agree)
                                    <div class="col-lg-12">
                                        <div class="auth__widgets">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="agree"
                                                    @checked(old('agree')) id="checkDefault" required>
                                                <label class="form-check-label" for="checkDefault">
                                                    @lang('I agree with')
                                                    @foreach ($policyPages as $policy)
                                                        <a
                                                            href="{{ route('policy.pages', [slug($policy->data_values->title), $policy->id]) }}">
                                                            {{ __($policy->data_values->title) ?? '' }}
                                                        </a>
                                                        @if (!$loop->last)
                                                            ,
                                                        @endif
                                                    @endforeach
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-lg-12">
                                    <div class="auth__btn">
                                        <button type="submit" id="recaptcha" class="btn btn--base w-100">
                                            @lang('REGISTER')
                                        </button>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__other">
                                        <p>
                                            @lang('Already have an account?') <a href="{{ route('user.login') }}">@lang('Login')</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 order-first order-lg-last">
                    <div class="auth__content">
                        <a href="{{ route('home') }}">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                                alt="@lang('logo')"></a>
                        <h3 class="text--white">@lang('Retreat Beyond the Ordinary')</h3>
                        <p class="text--white">
                            @lang('Escape the Expected. Embrace the Extraordinary.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}

    {{--=======-** Sign Up End **-=======--}}
    <div class="modal fade" id="existModalCenter" tabindex="-1" role="dialog" aria-labelledby="existModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="existModalLongTitle">@lang('You are with us')</h5>
                    <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <h6 class="text-center my-4">@lang('You already have an account please Login ')</h6>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('user.login') }}" class="btn btn--base btn--sm">@lang('Login')</a>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('style')
    <style>
        .country-code .input-group-text {
            background: #fff !important;
        }

        .country-code select {
            border: none;
        }

        .country-code select:focus {
            border: none;
            outline: none;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            @if ($mobileCode)
                $(`option[data-code={{ $mobileCode }}]`).attr('selected', '');
            @endif

            $('select[name=country]').on('change', function() {
                $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
                $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
                $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
            });
            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));

            $('.checkUser').on('focusout', function(e) {

                var url = '{{ route('user.checkUser') }}';
                var value = $(this).val();
                var token = '{{ csrf_token() }}';
                if ($(this).attr('name') == 'mobile') {
                    var mobile = `${$('.mobile-code').text().substr(1)}${value}`;
                    var data = {
                        mobile: mobile,
                        _token: token
                    }
                }
                if ($(this).attr('name') == 'email') {
                    var data = {
                        email: value,
                        _token: token
                    }
                }
                if ($(this).attr('name') == 'username') {
                    var data = {
                        username: value,
                        _token: token
                    }
                }
                $.post(url, data, function(response) {
                    if (response.data != false && response.type == 'email') {
                        $('#existModalCenter').modal('show');
                    } else if (response.data != false) {
                        $(`.${response.type}Exist`).text(`${response.type} already exist`);
                    } else {
                        $(`.${response.type}Exist`).text('');
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
