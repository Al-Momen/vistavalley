@extends('admin.layouts.app')

@section('panel')
    @php
        $systemInfo = json_decode($general->system_info);
    @endphp
    @if (isset($systemInfo->message))
        <div class="row">
            @foreach (json_decode($general->system_info)->message as $msg)
                <div class="col-md-12">
                    <div class="alert border border--primary" role="alert">
                        <div class="alert__icon bg--primary"><i class="far fa-bell"></i></div>
                        <p class="alert__message">@php echo $msg; @endphp</p>
                        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="row gy-4 mb-4">

        <div class="col-sm-6">
            <div class="card p-3 rounded-3 mb-4">
                <div class="row g-0">
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-hotel"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.villa.index') }}">
                                </a>
                                <h5>{{ $widget['total_villa'] }}</h5>
                                <span>@lang('Total Villa')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-align-left"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('Total Categories')" class="dashboard-widget-link"
                                    href="{{ route('admin.category.index') }}">
                                </a>
                                <h5>{{ $widget['total_category'] }}</h5>
                                <span>@lang('Total Categories')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-calendar-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('Total Bookings')" class="dashboard-widget-link"
                                    href="{{ route('admin.booking.index') }}"></a>
                                <h5>{{ $widget['total_booking'] }}</h5>
                                <span>@lang('Total Bookings')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-calendar-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('Approved Bookings')" class="dashboard-widget-link"
                                    href="{{ route('admin.booking.index', ['status' => 'approved']) }}"></a>
                                <h5>{{ $widget['approved_booking'] }}</h5>
                                <span>@lang('Approved Bookings')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-calendar-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('Pending Bookings')" class="dashboard-widget-link"
                                    href="{{ route('admin.booking.index',['status' => 'pending']) }}"></a>
                                <h5>{{ $widget['pending_booking'] }}</h5>
                                <span>@lang('Pending Bookings')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-calendar-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('Canceled Bookings')" class="dashboard-widget-link"
                                    href="{{ route('admin.booking.index', ['status' => 'canceled']) }}"></a>
                                <h5>{{ $widget['reject_booking'] }}</h5>
                                <span>@lang('Canceled Bookings')</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-3 rounded-3">
                <div class="row g-0">
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-users"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.users.all') }}"></a>
                                <h5>{{ $widget['total_users'] }}</h5>
                                <span>@lang('Total Users')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-user-check"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.users.active') }}"></a>
                                <h5>{{ $widget['verified_users'] }}</h5>
                                <span>@lang('Active Users')</span>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-envelope"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.users.email.unverified') }}"></a>
                                <h5>{{ $widget['email_unverified_users'] }}</h5>
                                <span>@lang('Email Unverified')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-ticket-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.ticket') }}"></a>
                                <h5>{{ $widget['tickets_users'] }}</h5>
                                <span>@lang('Total Tickets')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-ticket-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.ticket.closed') }}"></a>
                                <h5>{{ $widget['closed_ticket'] }}</h5>
                                <span>@lang('Closed Tickets')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6 col-xl-6 col-xxl-4">
                        <div class="dashboard-widget">
                            <div class="dashboard-widget__icon">
                                <i class="dashboard-card-icon las la-ticket-alt"></i>
                            </div>
                            <div class="dashboard-widget__content">
                                <a title="@lang('View all')" class="dashboard-widget-link"
                                    href="{{ route('admin.ticket.answered') }}"></a>
                                <h5>{{ $widget['answered_ticket'] }}</h5>
                                <span>@lang('Answered Tickets')</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-sm-6">
                    <a href="{{ route('admin.deposit.list') }}">
                        <div class="card prod-p-card  background-pattern-white bg--primary">
                            <div class="card-body">
                                <div class="row align-items-center m-b-0">
                                    <div class="col">
                                        <h6 class="m-b-5 text-white">@lang('Total Payments')</h6>
                                        <h3 class="m-b-0 text-white">
                                            {{ $general->cur_sym }}{{ showAmount($deposit['total_deposit_amount']) }}
                                        </h3>
                                    </div>
                                    <div class="col-auto">
                                        <i class="dashboard-widget__icon fas fa-hand-holding-usd text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('admin.deposit.list') }}">
                        <div class="card prod-p-card background-pattern">
                            <div class="card-body">
                                <div class="row align-items-center m-b-0">
                                    <div class="col">
                                        <h6 class="m-b-5">@lang('Payments Charge')</h6>
                                        <h3 class="m-b-0">
                                            {{ $general->cur_sym }}{{ showAmount($deposit['total_deposit_charge']) }}
                                        </h3>
                                    </div>
                                    <div class="col-auto">
                                        <i class="dashboard-widget__icon fas fa-percentage"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">@lang('Daily Logins') (@lang('Last 10 days'))</h5>
                    <div id="login-chart"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 ">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Monthly Booking & Payments Report') (@lang('This year'))</h5>
                    <div id="booking-chart"></div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">@lang('Recent Tickets')</h5>
                        <a href="{{ route('admin.ticket.pending') }}" class="float-end"
                            target="_blank">@lang('View all')</a>
                    </div>
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light">
                            <thead>
                                <tr>
                                    <th>@lang('Subject')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($newTickets as $item)
                                    <tr>
                                        <td>
                                            <a class="" href="{{ route('admin.ticket.view', $item->id) }}"
                                                class="fw-bold">
                                                @lang('Ticket')#{{ $item->ticket }} -
                                                {{ strLimit($item->subject, 30) }}
                                            </a>
                                        </td>
                                        <td>
                                            @php echo $item->statusBadge; @endphp
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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

            var options = {
                chart: {
                    type: 'area',
                    stacked: false,
                    height: '283px'
                },
                stroke: {
                    width: [0, 3],
                    curve: 'smooth'
                },
                plotOptions: {
                    bar: {
                        columnWidth: '50%'
                    }
                },
                colors: ['#129990', '#129990'],
                series: [{
                    name: '@lang('Bookings')',
                    type: 'column',
                    data: JSON.parse('<?php echo json_encode($bookingChart['values']); ?>')
                }, {
                    name: '@lang('Payments')',
                    type: 'area',
                    data: JSON.parse('<?php echo json_encode($depositsChart['values']); ?>')
                }],
                fill: {
                    opacity: [0.85, 1],
                },
                labels: JSON.parse('<?php echo json_encode($depositsChart['labels']); ?>'),
                markers: {
                    size: 0
                },
                xaxis: {
                    type: 'text'
                },
                yaxis: {
                    min: 0
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function(y) {
                            if (typeof y !== "undefined") {
                                return "{{$general->cur_sym}}" + y.toFixed(1);
                            }
                            return y;

                        }
                    }
                },
                legend: {
                    labels: {
                        useSeriesColors: true
                    },
                    markers: {
                        customHTML: [
                            function() {
                                return ''
                            },
                            function() {
                                return ''
                            }
                        ]
                    }
                }
            }
            var chart = new ApexCharts(
                document.querySelector("#booking-chart"),
                options
            );
            chart.render();
        })();
        // [ login-chart ] start
        (function() {
            "use strict";
            var options = {
                series: [{
                    name: "User Count",
                    data: JSON.parse('<?php echo json_encode($userLogins['values']); ?>')
                }],
                chart: {
                    height: '310px',
                    type: 'area',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                colors: ['#129990'],
                labels: JSON.parse('<?php echo json_encode($userLogins['labels']); ?>'),
                xaxis: {
                    type: 'date'
                },
                yaxis: {
                    opposite: true
                },
                legend: {
                    horizontalAlign: 'left'
                }
            };

            var chart = new ApexCharts(
                document.querySelector("#login-chart"),
                options
            );
            chart.render();
        })();
    </script>
@endpush
