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
                                        value="{{ request()->search }}" placeholder="@lang('Search by transactions')">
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
                                <th>@lang('Trx')</th>
                                <th>@lang('Transacted')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Detail')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td class="fw--500">
                                        {{ $trx->trx }}
                                    </td>

                                    <td>
                                        {{ showDateTime($trx->created_at) }}
                                    </td>

                                    <td class="budget">
                                        {{ $general->cur_sym }}{{ showAmount($trx->post_balance) }}
                                    </td>

                                    <td>{{ __($trx->details) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
