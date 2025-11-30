@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard__wrapper">
        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard__topbar">
                    <div class="dashboard__btn">
                        <form action="" method="GET">
                            <div class="mb-3 d-flex justify-content-end w-100 ms-auto">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control bg--white"
                                        value="{{ request()->search }}" placeholder="@lang('Search by Booking Number')">
                                    <button type="submit" class="input-group-text bg--base text-white border-0">
                                        <i class="las la-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="dashboard__table">
                    <table class="table table--responsive--md">
                        <thead>
                            <tr>
                                <th>@lang('Booking Number')</th>
                                <th>@lang('Villa')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Stay Duration')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings ?? [] as $item)
                                <tr>
                                    <td>#{{ $item->booking_number }}</td>
                                    <td>
                                        {{__($item->villa->name)}}
                                    </td>
                                    <td>{{ $general->cur_sym . showAmount($item->price) }} </td>
                                    <td>{{ villaVacationCount($item->check_in, $item->check_out) }}/@lang('nights')
                                    </td>
                          
                                    <td>
                                        @php
                                            echo $item->statusBadge($item->status);
                                        @endphp
                                    </td>
                                    <td>
                                        <div class="action__btn">
                                             
                                            <a href="{{route('user.booking.details',$item->id)}}" class="btn btn--base" title="@lang('Details')">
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
            {{ $bookings->links() }}
        </div>
    </div>



    {{-- APPROVE MODAL --}}
    <div id="detailModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Details')</h5>
                    <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <ul class="list-group userData mb-2">
                    </ul>
                    <div class="feedback"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark btn--sm" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .list-group-item {
            background-color: transparent;
        }
    </style>
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";
            $('.detailBtn').on('click', function() {
                var modal = $('#detailModal');

                var userData = $(this).data('info');
                var html = '';
                if (userData) {
                    userData.forEach(element => {
                        if (element.type != 'file') {
                            html += `
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>${element.name}</span>
                                    <span">${element.value}</span>
                                </li>`;
                        }
                    });
                }

                modal.find('.userData').html(html);

                if ($(this).data('admin_feedback') != undefined) {
                    var adminFeedback = `
                            <div class="my-3">
                                <strong>@lang('Admin Feedback')</strong>
                                <p>${$(this).data('admin_feedback')}</p>
                            </div>
                        `;
                } else {
                    var adminFeedback = '';
                }

                modal.find('.feedback').html(adminFeedback);


                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
