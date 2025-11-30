@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-lg-8">
            <div class="base--card">
                <h5 class="text-center">@lang('Stripe Hosted')</h5>
                <div class="card-body">
                    <div class="card-wrapper mb-3"></div>
                    <form role="form" id="payment-form" method="{{$data->method}}" action="{{$data->url}}">
                        @csrf
                        <input type="hidden" value="{{$data->track}}" name="track">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <label class="form-label">@lang('Name on Card')</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form--control" name="name"
                                        value="{{ old('name') }}" required  autofocus />
                                    <span class="input-group-text"><i class="fa fa-font"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">@lang('Card Number')</label>
                                <div class="input-group">
                                    <input type="tel" class="form-control form--control" name="cardNumber"
                                         value="{{ old('cardNumber') }}" required autofocus />
                                    <span class="input-group-text"><i class="fa fa-credit-card"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <label class="form-label">@lang('Expiration Date')</label>
                                <input type="tel" class="form-control form--control" name="cardExpiry"
                                    value="{{ old('cardExpiry') }}"  required />
                            </div>
                            <div class="col-md-6 ">
                                <label class="form-label">@lang('CVC Code')</label>
                                <input type="tel" class="form-control form--control" name="cardCVC"
                                    value="{{ old('cardCVC') }}"  required />
                            </div>
                        </div>
                        <br>
                        <button class="btn btn--base btn--lg w-100" type="submit"> @lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script src="{{ asset('assets/common/js/card.js') }}"></script>

    <script>
        (function ($) {
            "use strict";
            var card = new Card({
                form: '#payment-form',
                container: '.card-wrapper',
                formSelectors: {
                    numberInput: 'input[name="cardNumber"]',
                    expiryInput: 'input[name="cardExpiry"]',
                    cvcInput: 'input[name="cardCVC"]',
                    nameInput: 'input[name="name"]'
                }
            });
        })(jQuery);
    </script>
@endpush