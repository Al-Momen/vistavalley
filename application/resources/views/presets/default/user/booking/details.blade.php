@extends($activeTemplate . 'layouts.master')
@section('content')
<div class="dashboard__wrapper">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="book--wrap card p-4">
                <div class="book--img">
                    <a
                        href="{{ route('villa.details', [slug(strtolower($bookingDetails->villa->name)), $bookingDetails->villa->id]) }}">
                        <img class="fit--img"
                            src="{{ getImage(getFilePath('villa') . '/' . $bookingDetails?->villa->main_image) }}"
                            alt="@lang('Villa Image')">
                    </a>
                </div>
                <div class="booking-info">
                    <ul>
                        <li>
                            <h4 class="mb-1">{{ $bookingDetails?->villa->name }}</h4>
                            <p class="booking-days"><i class="fa-regular fa-clock"></i>
                                {{ villaVacationCount($bookingDetails->check_in, $bookingDetails->check_out) }}
                                @lang('Nights')
                            </p>
                        </li>
                        <li>
                            <a href="{{ route('villa.details', [slug(strtolower($bookingDetails->villa->name)), $bookingDetails->villa->id]) }}">
                                    {{ __($bookingDetails?->villa->title) }}
                                </a>
                        </li>
                        <li>
                            <h5 class="mb-0">
                                @php
                                    $discountPrice = discountPrice($bookingDetails?->villa->price,$bookingDetails?->villa->discount);
                                    $totalFinalPrice = showAmount($discountPrice);
                                @endphp
                                {{ $general->cur_sym }}{{ $totalFinalPrice }}
                            </h5>
                        </li>
                        <li>
                            <a href="{{ route('villa.details', [slug(strtolower($bookingDetails->villa->name)), $bookingDetails->villa->id]) }}"
                                class="btn btn--sm btn--base w-100">
                                <i class="fas fa-arrow-right"></i>
                                @lang('View Details')</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="profile__wrap card p-4">
                <h5 class="mb-20">@lang('Booking Info')</h5>
                <ul>
                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Full Name'):
                        <span class="fw--500">{{ $bookingDetails->user?->fullname }}</span>

                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Email'):
                        <span class="fw--500">{{ $bookingDetails->user?->email }}</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Phone'):
                        <span class="fw--500">{{ $bookingDetails->user?->mobile }}</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Check In'):
                        <span class="fw--500">{{ showDateTime($bookingDetails->check_in,'M,d,Y') }}</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Check Out'):
                        <span class="fw--500">{{ showDateTime($bookingDetails->check_out,'M,d,Y') }}</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Stay Duration'):
                        <span class="fw--500">{{ villaVacationCount($bookingDetails->check_in, $bookingDetails->check_out) }} @lang('nights')</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Total Price'):
                        <span
                            class="fw--500 badge badge--success">{{ $general->cur_sym }}{{ showAmount($bookingDetails->price) }}</span>
                    </li>

                    <li class="list-group-item border-0 border-bottom px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Get Discount'):
                        <span class="fw--500 badge badge--success">{{ showAmount($bookingDetails->villa->discount) ?? 0 }}%</span>
                    </li>

                    <li class="list-group-item border-0 px-0 border-bottom d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Payment Status'):
                        <span class="fw--500">@php
                            echo $bookingDetails->statusBadge($bookingDetails->status);
                            @endphp</span>
                    </li>
                     <li class="list-group-item border-0  px-0 d-flex justify-content-between gap-2 flex-wrap">
                        @lang('Note'):
                       <span class="fw--500">{{ $bookingDetails->note ?? 'n/a' }}</span>
                    </li>
                </ul>
            </div>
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