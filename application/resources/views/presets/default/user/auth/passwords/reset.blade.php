@extends($activeTemplate . 'layouts.frontend')
@section('content')

    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="verification-code-wrapper mx-auto auth__form">
                        <div class="verification-area">
                            <form method="POST" action="{{ route('user.password.update') }}">
                                @csrf
                                <div class="auth__form">
                                    <div class="row g-4">
                                        <div class="col-lg-12">
                                            <div class="auth__title">
                                                <h2 class="text--white mb-0">{{ __($pageTitle) }}</h2>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <p class="text--white">
                                                @lang("Your account is verified successfully. Now you can change your password. Please enter a strong password and don't share it with anyone.")
                                            </p>
                                        </div>
                                        <input type="hidden" name="email" value="{{ $email }}">
                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <div class="col-md-6">
                                            <div class="auth__form__single">
                                                <label for="inputPassword" class="form-label">@lang('Password')</label>
                                                <input type="password" class="form-control" placeholder="@lang('Password')"
                                                    name="password" required id="inputPassword">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="auth__form__single">
                                                <label for="inputConfirmPassword" class="form-label">@lang('Confirm Password')</label>
                                                <input type="password" id="inputConfirmPassword" class="form-control"
                                                   name="password_confirmation" required
                                                    placeholder="@lang('Confirm Password')">
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="auth__btn">
                                                <button type="submit" class="btn btn--base w-100">
                                                    @lang('SUBMIT')
                                                </button>
                                            </div>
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
                            @lang('Where luxury meets tranquility. Welcome to Vista Valley.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
