@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard__wrapper">
        <div class="row g-4">
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('user.booking') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('All Bookings')</h5>
                        <p>{{ $widget['total_bookings'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/dc-1.png') }}" alt="image">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('user.booking') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Approved Bookings')</h5>
                        <p>{{ $widget['approved_bookings'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/dc-4.png') }}" alt="image">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('user.booking') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Pending Bookings')</h5>
                        <p>{{ $widget['pending_bookings'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/dc-2.png') }}" alt="image">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('user.booking') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Canceled Bookings')</h5>
                        <p>{{ $widget['canceled_bookings'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/dc-6.png') }}" alt="image">
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('user.get.wishlist') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Bookmark')</h5>
                        <p>{{ $widget['bookmarks'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/dc-3.png') }}" alt="image">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('ticket') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Total Tickets')</h5>
                        <p>{{ $widget['total_support'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/tickets.png') }}" alt="image">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('ticket.open') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Active Tickets')</h5>
                        <p>{{ $widget['active_supports'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/tickets.png') }}" alt="@lang('image')">
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('ticket') }}" class="d-block w-100">
                    <div class="dashboard__card">
                        <h5>@lang('Open Tickets')</h5>
                        <p>{{ $widget['open_supports'] }}</p>
                        <img class="dc__img" src="{{ asset('assets/images/frontend/shape/tickets.png') }}" alt="@lang('image')">
                    </div>
                </a>
            </div>
            
        </div>

        <div class="row g-4 mt-4">
            <div class="col-xl-12 col-sm-12">
                <div class="card p-4">
                    <div id="chart"></div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="dh__title">
                    <h5>@lang('Latest Bookings')</h5>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="dashboard__table">
                    <table class="table table--responsive--md">
                        <thead>
                            <tr>
                                <th>@lang('SI')</th>
                                <th>@lang('Villa')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Complimentary Pickup')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings ?? [] as $item)
                                <tr>
                                    <td>#{{ $loop->iteration }}</td>
                                    <td>
                                       {{__($item->villa->name)}}
                                    </td>
                                    <td class="text--base">{{ $general->cur_sym . $item->villa->price }} </td>

                                    <td>{{ villaVacationCount($item->check_in, $item->check_out) }}/@lang('nights')
                                    </td>
                                  
                                    <td>
                                        @php
                                            echo $item->statusBadge($item->status);
                                        @endphp
                                    </td>
                                    <td>
                                        <div class="action__btn">
                                            <a href="{{ route('user.booking.details', $item->villa_id) }}"
                                                class="btn btn--base">
                                                <i class="fa-solid fa-circle-info"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center text--black" colspan="100%">
                                        {{ __($emptyMessage) }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/admin/js/apexcharts.min.js') }}"></script>
    <script>
        (function() {
            "use strict";
            
            var orderOptions = {
                chart: {
                    type: 'bar',
                    height: 400
                },
                series: [{
                    name: 'Villa Bookings',
                    data: <?php echo json_encode($monthlyBooking['quantities']); ?>
                }],
                xaxis: {
                    categories: <?php echo json_encode($monthlyBooking['months']); ?>
                },
                colors: ['#129b92'],
                title: {
                    text: '@lang("Monthly Booking Villa")',
                    align: 'center'
                }
            };

            var orderChart = new ApexCharts(
                document.querySelector("#chart"),
                orderOptions
            );
            orderChart.render();
        })();
    </script>
@endpush
