@extends('admin.layouts.app')
@section('panel')
    <div class="d-flex flex-wrap justify-content-end mb-3">
        <form action="">
            <div class="d-inline">
                <div class="input-group justify-content-end">
                    <input type="text" name="search" value="{{ request()->search }}" class="form-control bg--white"
                        placeholder="@lang('Search Booking number, product title')...">
                    <button class="btn btn--primary input-group-text"><i class="fa fa-search"></i></button>
                </div>
            </div>
        </form>
    </div>
    @include('admin.components.tabs.booking')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two custom-data-table">
                            <thead>
                                <tr>
                                    <th>@lang('Booking No')</th>
                                    <th>@lang('User')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Stay Duration')</th>
                                    <th>@lang('Adult Person')</th>
                                    <th>@lang('Children Person')</th>
                                    <th>@lang('Complimentary Pickup')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $item)
                                    <tr>
                                        <td><strong>#{{ __($item->booking_number) }}</strong></td>
                                        <td><a href="{{ route('admin.users.detail', $item->user->id) }}">{{ $item->user?->username }}</a> </td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($item->price) }}
                                        </td>
                                        <td>{{ villaVacationCount($item->check_in, $item->check_out) }}/@lang('nights')
                                        </td>
                                        <td>{{ $item->adult_person }}</td>
                                        <td>{{ $item->children_person }}</td>
                                        <td>
                                            @if ($item->complimentary_pickup)
                                                @lang('Yes')
                                            @else
                                                @lang('No')
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                echo $item->statusBadge($item->status);
                                            @endphp
                                        </td>
                                        <td>
                                            <a href="{{ route('villa.details', [slug(strtolower($item->villa->name)), $item->villa->id]) }}"
                                                class="btn btn-sm btn--primary ms-1" title="@lang('Details')">
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.deposit.details', $item->deposit->id) }}"
                                                class="btn btn-sm btn--primary ms-1" title="@lang('Payment')">
                                                <i class="las la-money-bill-wave-alt"></i>
                                            </a>
                                            <a href="{{ route('admin.booking.details', $item->id) }}"
                                                class="btn btn-sm btn--primary ms-1" title="@lang('Booking Details')">
                                                <i class="las la-calendar-check"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>{{-- table end --}}
                    </div>
                </div>
                @if ($bookings->hasPages())
                    <div class="card-footer py-4">
                        @php echo paginateLinks($bookings) @endphp
                    </div>
                @endif
            </div>{{-- card end --}}
        </div>
    </div>
@endsection


@push('script')
    <script>
        (function($) {
            "use strict";
            $('.editModalBtn').on('click', function() {
                var modal = $('#editCategoryModal');
                var id = $(this).data('id');
                modal.find('input[name=id]').val(id);
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
