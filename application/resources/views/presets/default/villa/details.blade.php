@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <input type="text" class="d-none" id="bookingDate" value="{{ json_encode($bookedDates) }}">
    <div class="parallax bg-img" data-background-image="{{ getImage(getFilePath('villa') . '/' . $villa->main_image) }}">
    </div>

    {{-- ==========================  SAV Details Section Start  ========================== --}}
    <section class="sav__details pt-60">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="sav__details__wrap">
                        <div class="sav__details__price">
                            <h4><span>{{ $general->cur_sym . discountPrice($villa->price, $villa->discount) }}</span>/@lang('night')
                            </h4>
                            <a href="javascript:void(0)" data-villa_id ="{{ $villa->id }}" onclick="addToWishlist(this)">
                                @php echo isWishlist($villa) @endphp
                                @lang('Bookmark')
                            </a>
                        </div>
                        <div class="sav__details__spec">
                            <ul>
                                <li>{{ $villa->square_size }} @lang('ft²')</li>
                                @foreach ($villa->features ?? [] as $item)
                                    <li>
                                        {{ __($item) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="sav__details__per">
                            <ul>
                                <li><i class="fa-solid fa-users"></i> {{ $villa->person_capability }}</li>
                                <li><i class="fa-solid fa-bed"></i> {{ $villa->bedroom }} @lang('Bedroom')</li>
                                <li><i class="fa-solid fa-bath"></i>{{ $villa->bedroom }} @lang('Bathrooms')</li>
                            </ul>
                        </div>
                        <div class="sav__details__desc sav__details__info">
                            @php
                                echo $villa->description;
                            @endphp
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('user.checkout') }}" method="GET">
                        <input type="hidden" name="villa_id" value="{{ $villa->id }}">
                        <div class="sav__details__sidebar">
                            <div class="sav__details__room">
                                <h3>@lang('In Room Amenities')</h3>
                                <ul>
                                    @foreach ($villa->amenities ?? [] as $item)
                                        <li>
                                            @php echo $item->icon;@endphp
                                            {{ __($item->text) }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="sav__details__reservation">
                                <h3>@lang('Pick Your Booking Date')</h3>
                                <div class="sav__calender">
                                    <input name="date" type="text" data-range="true"
                                        data-multiple-dates-separator=" - " data-language="en"
                                        class="datepicker-here form-control d-none" data-position='bottom right'
                                        placeholder="@lang('Date from - to')" value="{{ request()->date }}">
                                </div>

                                <div class="sav__check">
                                    <div class="sav__check__single bg--base-two">
                                        <span>@lang('Check In')</span>
                                        <h4 class="text--white mb-0 checkIn">{{ showDatetime(now(), 'D d/m/y') }}</h4>
                                    </div>
                                    <div class="sav__check__single bg--base-two text-end">
                                        <span>@lang('Check Out')</span>
                                        <h4 class="text--white mb-0 checkOut">{{ showDatetime(now(), 'D d/m/y') }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <p class="text--danger bookingAvailable d-none"></p>
                            </div>
                            <div class="sav__reservation__btn">
                                <button type="submit" class="btn btn--base w-100">
                                    @lang('MAKE A RESERVATION')
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    {{-- ==========================  SAV Details Section End  ========================== --}}
    @php
        $images = $villa->villa_images->values();
        $secondImage = $images->get(1);
        $thirdImage = $images->get(2);
        $fourthImage = $images->get(3);
        $fifthImage = $images->get(4);
        $skippedImage = $images->slice(5);
        $skippedAndTotalImageCount = $images->slice(5)->count();
    @endphp
    {{-- ==========================  SAV Details Section Start  ========================== --}}
    <section class="virtual__tour pt-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section__heading text-center mb-60">
                        <h2>@lang('Virtual Tour')</h2>
                        <p>@lang('Explore every corner of the Hilltop Villa — from its scenic deck to its serene, thoughtfully designed interiors.')</p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    <div class="virtual__gallery">
                        <a href="{{ getImage(getFilePath('villa') . '/' . $villa->villa_images->first()->image) }}">
                            <img src="{{ getImage(getFilePath('villa') . '/' . $villa->villa_images->first()->image) }}"
                                alt="image"></a>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="virtual__wrap">
                        @if ($secondImage)
                            <div class="virtual__gallery">
                                <a href="{{ getImage(getFilePath('villa') . '/' . $secondImage->image) }}">
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $secondImage->image) }}"
                                        alt="image">
                                </a>
                            </div>
                        @endif
                        @if ($thirdImage)
                            <div class="virtual__gallery">
                                <a href="{{ getImage(getFilePath('villa') . '/' . $thirdImage->image) }}">
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $thirdImage->image) }}"
                                        alt="image">
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="virtual__wrap">
                        @if ($fourthImage)
                            <div class="virtual__gallery">
                                <a href="{{ getImage(getFilePath('villa') . '/' . $fourthImage->image) }}">
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $fourthImage->image) }}"
                                        alt="image">
                                </a>
                            </div>
                        @endif
                        @if ($fifthImage)
                            <div class="virtual__gallery">
                                <a href="{{ getImage(getFilePath('villa') . '/' . $fifthImage->image) }}">
                                    @if ($skippedAndTotalImageCount)
                                        <h4 class="virtual__gallery__more">
                                            <span>{{ $skippedAndTotalImageCount }}+</span>@lang('Photos')
                                        </h4>
                                    @endif
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $fifthImage->image) }}"
                                        alt="image">
                                </a>
                            </div>
                        @endif
                        @foreach ($skippedImage ?? [] as $item)
                            <div class="virtual__gallery d-none">
                                <a href="{{ getImage(getFilePath('villa') . '/' . $item->image) }}">
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $item->image) }}" alt="image">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ==========================  SAV Details Section End  ========================== --}}
  
    @include($activeTemplate . 'sections.reservation')
    @include($activeTemplate . 'sections.newsletter')
@endsection

@push('script')
    <script>
        function addToWishlist(element) {
            "use strict";
            var isAddingToWishlist = false;
            var isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

            if (!isAddingToWishlist && isLoggedIn) {
                isAddingToWishlist = true;
                var villaId = $(element).data('villa_id');

                $.ajax({
                    url: "{{ route('user.wishlist.added') }}",
                    type: 'get',
                    data: {
                        villaId: villaId,
                    },
                    complete: function() {
                        isAddingToWishlist = false;
                    },
                    success: function(response) {

                        if (response.hasOwnProperty('message')) {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            var heartIcon = $(element).find('i');

                            if (response.message.includes('Added')) {
                                heartIcon.removeClass('fa-regular fa-bookmark').addClass(
                                    'fa-solid fa-bookmark text--base');
                            } else if (response.message.includes('Removed')) {
                                heartIcon.removeClass('fa-solid fa-bookmark text--base').addClass(
                                    'fa-regular fa-bookmark');
                            }
                        } else {
                            Toast.fire({
                                icon: 'warning',
                                title: response.error
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = 'Error occurred while updating the wishlist.';
                        Toast.fire({
                            icon: 'error',
                            title: errorMessage
                        });
                    }
                });
            } else if (!isLoggedIn) {
                window.location.href = "{{ route('user.login') }}";

            }
        }
    </script>

    <script>
        (function($) {
            "use strict";
            // Laravel or static booked date list
            const bookedDates = JSON.parse($('#bookingDate').val());

            const today = new Date();
            $('.datepicker-here').datepicker({
                range: true,
                multipleDatesSeparator: ' - ',
                minDate: today,
                date: [today, today],
                onSelect: function(formattedDate, date, inst) {
                    if (date && date.length === 2) {
                        let checkInDate = formatDate(date[0]);
                        let checkOutDate = formatDate(date[1]);

                        $('.checkIn').text(checkInDate);
                        $('.checkOut').text(checkOutDate);

                        const from = parseFormattedDate(checkInDate);
                        const to = parseFormattedDate(checkOutDate);

                        checkAvailabilityAjax(from, to); // 👈 Ajax call separated
                    }
                },
                onRenderCell: function(date, cellType) {
                    if (cellType === 'day') {
                        const yyyy = date.getFullYear();
                        const mm = String(date.getMonth() + 1).padStart(2, '0');
                        const dd = String(date.getDate()).padStart(2, '0');
                        const formatted = `${yyyy}-${mm}-${dd}`;

                        if (bookedDates.includes(formatted)) {
                            return {
                                disabled: true
                            };
                        }
                    }
                }
            });

            function formatDate(dateObj) {
                const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
                const dayName = days[dateObj.getDay()];
                const day = String(dateObj.getDate()).padStart(2, '0');
                const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                const year = String(dateObj.getFullYear()).slice(-2);
                return `${dayName} ${day}/${month}/${year}`;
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
                                'd-none text--success').addClass('text--danger');
                        }
                    },
                    error: function() {
                        $('.bookingAvailable').text("Something went wrong.").removeClass('d-none');
                    }
                });
            }


            function parseFormattedDate(dateStr) {

                const parts = dateStr.split(' ')[1].split('/');
                const day = parts[0];
                const month = parts[1];
                const year = '20' + parts[2];
                return `${year}-${month}-${day}`;
            }

        })(jQuery);
    </script>
@endpush
