@extends($activeTemplate . 'layouts.frontend')
@section('content')
    {{-- ==========================  Checkout Section Start  ========================== --}}
    <section class="checkout__area pt-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="checkout__wrap">
                        <form action="{{ route('user.villa.payment') }}" method="POST" class="needs-validation" novalidate>
                            @csrf
                            <input type="hidden" name="method_code">
                            <input type="hidden" name="currency">
                            <input type="hidden" name="villa_id" value="{{ $villa->id }}">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="checkout__title">
                                        <h3 class="d-flex align-items-center flex-wrap gap-2">@lang('Booking Details')
                                            @if ($checkIn && $checkOut)
                                                <p>({{ villaVacationCount($checkIn, $checkOut) }}/@lang('nights'))</p>
                                            @else
                                                <p class="stayNights">(@lang('1/night'))</p>
                                            @endif
                                        </h3>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <div class="icon__input">
                                            <input type="text" name="check_in" class="form-control checkin__datepicker"
                                                data-language="en"
                                                value="{{ old('check_out') ?? showDateTime(now(), 'Y/m/d') }}"
                                                {{ $bladeInputDisable ? 'readonly' : '' }} required>
                                            <span><i class="fa-solid fa-calendar-days"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <div class="icon__input">
                                            <input type="text" name="check_out" class="form-control checkout__datepicker"
                                                data-language="en"
                                                value="{{ old('check_out') ?: ($checkOut ? showDateTime($checkOut, 'Y/m/d') : '') }}"
                                                {{ $bladeInputDisable ? 'readonly' : '' }} required>
                                            <span>
                                                <i class="fa-solid fa-calendar-days"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="m-0">
                                    <p class="text--danger bookingAvailable d-none"></p>
                                </div>

                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="number" id="validationCustom03" name="adult_person"
                                            value="{{ old('adult_person') ?? '' }}" class="form-control"
                                            placeholder="@lang('Number of Adults')" required min="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="number" name="children_person" value="{{ old('children_person') }}"
                                            class="form-control" placeholder="@lang('Number of Children ')" min="0">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4 g-4">
                                <div class="col-lg-12">
                                    <div class="checkout__title">
                                        <h3>@lang('Guest Details')</h3>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="text" name="first_name"
                                            value="{{ auth()->user()->firstname ?? '' }}" class="form-control"
                                            placeholder="@lang('First Name')">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="text" name="last_name" value="{{ auth()->user()->lastname ?? '' }}"
                                            class="form-control" placeholder="@lang('Last Name')">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}"
                                            class="form-control" placeholder="@lang('Email Address')" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout__single">
                                        <input type="text" name="phone" value="{{ auth()->user()->mobile ?? '' }}"
                                            class="form-control" placeholder="@lang('Phone Number')" required>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="checkout__single">
                                        <textarea class="form-control" name="address" placeholder="Full Address" required>{{ $address }}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="checkout__single">
                                        <textarea class="form-control" name="note" placeholder="@lang('Booking Note')">{{ old('note') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 g-4">
                                <div class="col-lg-12">
                                    <div class="checkout__title">
                                        <h3>@lang('Payments')</h3>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout__single">
                                        <select class="select2" name="gateway" required>
                                            <option value="">@lang('Select One')</option>
                                            @foreach ($gatewayCurrency as $data)
                                                <option value="{{ $data->method_code }}" @selected(old('gateway') == $data->method_code)
                                                    data-gateway="{{ $data }}">{{ $data->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="checkout__single">
                                        <div class="input-group">
                                            <input type="number" step="any" name="amount"
                                                class="form-control form--control" value="{{ $villaFinalPrice }}"
                                                disabled required>
                                            <span class="input-group-text">{{ $general->cur_text }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4 g-4">
                                <div class="col-lg-12">
                                    <div class="checkout__title">
                                        <h3>@lang('Complimentary Pickup')</h3>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="checkout__radio">
                                        <div class="form-radio">
                                            <input class="form-check-input" type="radio" name="complimentary_pickup"
                                                id="radioDefault1" value="1" checked>
                                            <label class="form-check-label" for="radioDefault1">
                                                @lang('Yes! I would appreciate a pickup on arrival.')
                                            </label>
                                        </div>
                                        <div class="form-radio">
                                            <input class="form-check-input" value="0" type="radio"
                                                name="complimentary_pickup" id="radioDefault2">
                                            <label class="form-check-label" for="radioDefault2">
                                                @lang('No Thanks, I’ll take care of my own transportation.')
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4 g-4">
                                <div class="col-lg-12">
                                    <div class="checkout__btn d-flex justify-content-center">
                                        <button type="submit" class="btn btn--base">@lang('SUBMIT')</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ==========================  Checkout Section End  ========================== --}}
    @include($activeTemplate . 'sections.reservation')
    @include($activeTemplate . 'sections.newsletter')
@endsection

@push('style')
    <style>
        .was-validated .form-control:valid,
        .was-validated .form-control:invalid {
            background-image: none !important;
        }

        .form-control.is-valid,
        .was-validated .form-control:valid {
            border-color: hsl(var(--border-color));

        }

        .form-check-input.is-valid~.form-check-label,
        .was-validated .form-check-input:valid~.form-check-label {
            color: hsl(var(--black)/0.8) !important;
        }

        .form-check-input.is-valid:checked,
        .was-validated .form-check-input:valid:checked {
            background-color: transparent !important;
        }

        .span.select2-selection.select2-selection--single.is-invalid,
        .was-validated .form-control:invalid {
            border-color: hsl(0deg 49.77% 48.26%);
        }

        .form-control.is-valid:focus,
        .was-validated .form-control:valid:focus {
            border-color: hsl(var(--border-color));
            box-shadow: none;
        }

        .form-control.is-invalid:focus,
        .was-validated .form-control:invalid:focus {
            border-color: hsl(0deg 49.77% 48.26%);
            box-shadow: none;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('select[name=gateway]').on('change', function() {
                if (!$('select[name=gateway]').val()) {
                    $('.preview-details').addClass('d-none');
                    return false;
                }
                var resource = $('select[name=gateway] option:selected').data('gateway');
                var fixed_charge = parseFloat(resource.fixed_charge);
                var percent_charge = parseFloat(resource.percent_charge);
                var rate = parseFloat(resource.rate)
                if (resource.method.crypto == 1) {
                    var toFixedDigit = 8;
                    $('.crypto_currency').removeClass('d-none');
                } else {
                    var toFixedDigit = 2;
                    $('.crypto_currency').addClass('d-none');
                }
                $('.min').text(parseFloat(resource.min_amount).toFixed(2));
                $('.max').text(parseFloat(resource.max_amount).toFixed(2));
                var amount = parseFloat($('input[name=amount]').val());
                if (!amount) {
                    amount = 0;
                }
                if (amount <= 0) {
                    $('.preview-details').addClass('d-none');
                    return false;
                }
                $('.preview-details').removeClass('d-none');
                var charge = parseFloat(fixed_charge + (amount * percent_charge / 100)).toFixed(2);
                $('.charge').text(charge);
                var payable = parseFloat((parseFloat(amount) + parseFloat(charge))).toFixed(2);
                $('.payable').text(payable);
                var final_amo = (parseFloat((parseFloat(amount) + parseFloat(charge))) * rate).toFixed(
                    toFixedDigit);
                $('.final_amo').text(final_amo);
                if (resource.currency != '{{ $general->cur_text }}') {
                    var rateElement =
                        `<span class="fw-bold">@lang('Conversion Rate')</span> <span><span  class="fw-bold">1 {{ __($general->cur_text) }} = <span class="rate">${rate}</span>  <span class="base-currency">${resource.currency}</span></span></span>`;
                    $('.rate-element').html(rateElement)
                    $('.rate-element').removeClass('d-none');
                    $('.in-site-cur').removeClass('d-none');
                    $('.rate-element').addClass('d-flex');
                    $('.in-site-cur').addClass('d-flex');
                } else {
                    $('.rate-element').html('')
                    $('.rate-element').addClass('d-none');
                    $('.in-site-cur').addClass('d-none');
                    $('.rate-element').removeClass('d-flex');
                    $('.in-site-cur').removeClass('d-flex');
                }
                $('.base-currency').text(resource.currency);
                $('.method_currency').text(resource.currency);
                $('input[name=currency]').val(resource.currency);
                $('input[name=method_code]').val(resource.method_code);
                $('input[name=amount]').on('input');
            });
            $('input[name=amount]').on('input', function() {
                $('select[name=gateway]').change();
                $('.amount').text(parseFloat($(this).val()).toFixed(2));
            });

            if ($('select[name=gateway]').val()) {
                $('select[name=gateway]').trigger('change');
            }
        })(jQuery);
    </script>

    <script>
        $(function() {
            'use strict';
            
            let today = new Date();
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);

            function calculateStayNights() {
                const checkIn = $('input[name="check_in"]').val();
                const checkOut = $('input[name="check_out"]').val();

                if (!checkIn || !checkOut) {
                    $('.stayNights').text('');
                    return;
                }

                // Parse dates (assuming format 'yy/mm/dd' or similar)
                const inDateParts = checkIn.split('/');
                const outDateParts = checkOut.split('/');

                // Convert to yyyy, mm, dd
                const inDate = new Date(inDateParts[0], inDateParts[1] - 1, inDateParts[2]);
                const outDate = new Date(outDateParts[0], outDateParts[1] - 1, outDateParts[2]);

                const diffTime = outDate - inDate;
                const nights = diffTime / (1000 * 60 * 60 * 24);

                if (nights > 0) {
                    $('.stayNights').text(`(${nights}${nights > 1 ? '/nights' : '/night'})`);
                    var basePrice = parseFloat('{{ $villaFinalPrice }}') || 0;
                    var totalPrice = basePrice * nights;
                    $('input[name="amount"]').val(totalPrice.toFixed(2));
                } else {
                    $('.stayNights').text('');
                     $('input[name="amount"]').val(0.00);
                }

                checkAvailabilityAjax(checkIn, checkOut);
            }

            // Initialize datepickers with onSelect event
            const checkInInput = $(".checkin__datepicker");
            const checkOutInput = $(".checkout__datepicker");

            checkOutInput.datepicker({
                minDate: tomorrow,
                defaultDate: tomorrow,
                dateFormat: "yyyy/mm/dd",
                onSelect: calculateStayNights
            });

            checkInInput.datepicker({
                minDate: today,
                defaultDate: today,
                dateFormat: "yyyy/mm/dd",
                onSelect: calculateStayNights
            });

            if (!checkOutInput.val()) {
                checkOutInput.val(formatDate(tomorrow));
            }

            const phpCheckIn = "{{ $checkIn }}";

            const oldCheckIn = "{{ old('check_in') }}";
            const oldCheckOut = "{{ old('check_out') }}";

            if (oldCheckIn && oldCheckOut) {
                console.log('Old CheckIn:', oldCheckIn, 'Old CheckOut:', oldCheckOut);

                const oldCheckInDate = new Date(oldCheckIn);
                const oldCheckOutDate = new Date(oldCheckOut);

                checkInInput.val(formatDate(oldCheckInDate));
                checkOutInput.val(formatDate(oldCheckOutDate));

            } else if (phpCheckIn) {
                const checkInDate = new Date(phpCheckIn);
                checkInInput.val(formatDate(checkInDate));
            } else {
                checkInInput.val(formatDate(today));
            }

            calculateStayNights();

            // Format to dd.mm.yyyy
            function formatDate(date) {
                let day = ("0" + date.getDate()).slice(-2);
                let month = ("0" + (date.getMonth() + 1)).slice(-2);
                let year = date.getFullYear();
                return `${year}/${month}/${day}`;
            }

            // ✅ Ajax check availability function
            function checkAvailabilityAjax(from, to) {

                $.ajax({
                    url: "{{ route('check.booking.availability') }}",
                    type: "GET",
                    data: {
                        villa_id: "{{ $villa->id }}",
                        from_date: from,
                        to_date: to
                    },
                    success: function(response) {
                        if (response.status === "success") {
                            $('.bookingAvailable').text('').removeClass('d-none text--danger')
                                .addClass('text--success');
                        } else {


                            $('.bookingAvailable').text(response.message).removeClass(
                                    'd-none text--success')
                                .css('color', 'hsl(0deg 49.77% 48.26%)');
                        }
                    },
                    error: function() {
                        $('.bookingAvailable').text("Something went wrong.").removeClass('d-none');
                    }
                });
            }

            $('form.needs-validation').on('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                $(this).addClass('was-validated');
            });

            const $form = $('.needs-validation');

    if ($form.length) {
        setupFormValidation($form);
    }

    function setupFormValidation($form) {
        $form.on('submit', function (e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();

                handleInvalidForm($form);
            }

            $form.addClass('was-validated');
        });
    }

    function handleInvalidForm($form) {
        const $firstInvalidField = findFirstInvalidField($form);

        if ($firstInvalidField.length) {
            scrollToField($firstInvalidField);
            $firstInvalidField.focus();
        }
    }

    function findFirstInvalidField($form) {
        return $form.find(':invalid').first();
    }

    function scrollToField($field) {
        $('html, body').animate({
            scrollTop: $field.offset().top - 100 
        }, 500);
    }

        });
    </script>

@endpush
