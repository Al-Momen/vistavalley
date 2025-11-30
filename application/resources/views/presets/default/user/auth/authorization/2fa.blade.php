@extends($activeTemplate . 'layouts.frontend')
@section('content')
    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image" />
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="verification-code-wrapper mx-auto auth__form">
                        <div class="verification-area">
                            <form action="{{ route('user.go2fa.verify') }}" method="POST" class="submit-form">
                                @csrf
                                <div class="row g-4">
                                    <div class="mb-2">
                                        <p class="verification-text text-center mb-2 text--white">
                                            @lang('2FA Verification')
                                        </p>
                                    </div>
                                    @include($activeTemplate . 'components.verification_code')
                                    <div class="col-lg-12">
                                        <div class="auth__btn">
                                            <button type="submit" class="btn btn--base w-100">
                                                @lang('SAVE')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-first order-lg-last">
                    <div class="auth__content">
                        <a href="{{ route('home') }}">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                                alt="@lang('logo')">
                        </a>
                        <h3 class="text--white">@lang('Beyond the Usual, Into the Unique')</h3>
                        <p class="text--white">
                            @lang('Quiet Luxury, Bold Simplicity.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}
@endsection


@push('style')
    <style>
        .verification-code::after {
            background-color: transparent !important;
        }

        .verification-code-wrapper {
            background-color: hsl(var(--base-two)/0.75) !important;
            border: 1px solid hsl(var(--white)/0.08) !important;
        }

        .verification-code span {
            color: hsl(var(--white)) !important;
            background: transparent !important;
        }

        .verification-code input {
            color: hsl(var(--white)) !important;
        }
    </style>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";

            $('#code').on('input change', function() {
                var xx = document.getElementById('code').value;
                $(this).val(function(index, value) {
                    value = value.substr(0, 7);
                    return value.replace(/\W/gi, '').replace(/(.{3})/g, '$1 ');
                });
            });
        })(jQuery)
    </script>
@endpush
