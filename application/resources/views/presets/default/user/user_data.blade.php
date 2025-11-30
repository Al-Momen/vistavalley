


@extends($activeTemplate . 'layouts.frontend')
@section('content')
    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <form method="POST" action="{{ route('user.data.submit') }}">
                        @csrf
                        <div class="auth__form">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="auth__title">
                                        <h2 class="text--white mb-0">@lang('User Data')</h2>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputFirstName" class="form-label">@lang('First Name')</label>
                                        <input type="text" id="inputFirstName" name="firstname" id="firstname"
                                            value="{{ old('firstname') }}" class="form-control"
                                            placeholder="@lang('First Name')" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputLastName" class="form-label">@lang('Last Name')</label>
                                        <input type="text" id="inputLastName" name="lastname" id="lastname"
                                            value="{{ old('lastname') }}" class="form-control"
                                            placeholder="@lang('Last Name')" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputAddress" class="form-label">@lang('Address')</label>
                                        <input type="text" id="inputAddress" name="address" id="address"
                                            value="{{ old('address') }}" class="form-control"
                                            placeholder="@lang('Address')" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputState" class="form-label">@lang('State')</label>
                                        <input type="text" id="inputState" name="state" id="state"
                                            value="{{ old('state') }}" class="form-control"
                                            placeholder="@lang('State')" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputZipCode" class="form-label">@lang('Zip Code')</label>
                                        <input type="text" id="inputZipCode" class="form-control" name="zip" 
                                        value="{{ old('zip') }}" placeholder="@lang('Enter Zip Code')" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="auth__form__single">
                                        <label for="inputCity" class="form-label">@lang('City')</label>
                                        <input type="text" id="inputCity" class="form-control" name="city" 
                                        value="{{ old('city') }}" placeholder="@lang('City')" required>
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
                <div class="col-lg-6 order-first order-lg-last">
                    <div class="auth__content">
                        <a href="{{ route('home') }}">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                                alt="@lang('logo')">
                        </a>
                        <h3 class="text--white">@lang('Beyond Comfort. Into Bliss')</h3>
                        <p class="text--white">
                            @lang('Surround yourself with beauty. Stay with elegance.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}
@endsection
