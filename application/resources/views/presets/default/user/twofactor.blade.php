@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard__wrapper">
        <div class="row g-4">
            @if (!auth()->user()->ts)
                <div class="col-xl-6">
                    <div class="card p-4">
                        <div class="pt-0">
                            <h5>@lang('Add Your Account')</h5>
                        </div>
                        <div class="px-0 pb-0">
                            <div class="two__factor__info">
                                <p>
                                    @lang('Use the QR code or setup key on your Google Authenticator app to add your account.')
                                </p>
                                <img class="mx-auto" src="{{ $qrCodeUrl }}">
                            </div>
                            <div class="two__factor__key">
                                <label class="form-label">@lang('Setup Key')</label>
                                <div class="input-group">
                                    <input type="text" name="key" value="{{ $secret }}" class="form-control referralURL"
                                        readonly>
                                    <button type="button" class="input-group-text" id="copyBoard"> <i class="fa fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-xl-6">
                @if (auth()->user()->ts)
                    <div class="card p-4">
                        <div class="pt-0">
                            <h5 class="card-title">@lang('Disable 2FA Security')</h5>
                        </div>
                        <form action="{{ route('user.twofactor.disable') }}" method="POST">
                            <div class="px-0 pb-0">
                                <div class="two__factor__form">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $secret }}">
                                    <label class="form-label">@lang('Google Authenticatior OTP')</label>
                                    <input type="text" class="form-control" name="code" placeholder="@lang('Enter OTP')"
                                        required>
                                    <button type="submit" class="btn btn--base mt-3 w-100">@lang('Submit')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="card p-4">
                        <div class="pt-0 pb-3">
                            <h5 class="card-title">@lang('Enable 2FA Security')</h5>
                        </div>
                        <form action="{{ route('user.twofactor.enable') }}" method="POST">
                            <div class="px-0 pb-0">
                                <div class="two__factor__form">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $secret }}">
                                    <label class="form-label">@lang('Google Authenticatior OTP')</label>
                                    <input type="text" class="form-control" name="code" placeholder="@lang('Enter OTP')"
                                        required>
                                    <button type="submit" class="btn btn--base mt-3 w-100">@lang('Submit')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function ($) {
            "use strict";
            $('#copyBoard').on('click', function () {
                var copyText = document.getElementsByClassName("referralURL");
                copyText = copyText[0];
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                /*For mobile devices*/
                document.execCommand("copy");
                copyText.blur();
                this.classList.add('copied');
                setTimeout(() => this.classList.remove('copied'), 1500);
            });
        })(jQuery);
    </script>
@endpush