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
                                    value="{{ request()->search }}" placeholder="@lang('Search by villa name')">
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
                            <th>@lang('Title')</th>
                            <th>@lang('Date')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wishlists as $wishlist)
                        <tr>
                            <td>
                                <div class="table__pt">
                                    <img src="{{ getImage(getFilePath('villa') . '/' . $wishlist->villa->main_image) }}"
                                        class="fit-image img-thumbnail" alt="@lang('image')">
                                    <a href="{{ route('villa.details', [slug(strtolower($wishlist->villa->name)), $wishlist->villa->id]) }}"
                                        title="{{ __($wishlist->villa->name) }}">
                                        {{ Str::limit(__($wishlist->villa->name ?? ''), 30) }}
                                    </a>
                                </div>
                            </td>
                            <td>
                                {{showDateTime($wishlist->created_at,'M d, Y')}}
                            </td>
                            <td>
                                <div class="action__btn">
                                    <a href="javascript:void(0)"
                                        class="btn btn--sm btn--danger confirmationBtn action--btn text--white"
                                        title="@lang('Remove')" data-question="@lang('Did you remove this bookmark')?"
                                        data-action="{{ route('user.remove.wishlist', $wishlist->id) }}">
                                        <i class="la la-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center" colspan="100%">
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


@if ($wishlists->hasPages())
<div class="row mx-xxl-5 mx-lg-0 my-4">
    <div class="col-lg-12 justify-content-end d-flex">
        {{ $wishlists->links() }}
    </div>
</div>
@endif
<x-confirmation-modal />
@endsection