@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard__wrapper">
        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard__topbar">
                    <div class="dashboard__btn">
                        <a href="{{ route('ticket.open') }}" class="btn btn--sm btn--base"> <i class="fa fa-plus"></i>
                            @lang('New Ticket')</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="dashboard__table">
                    <table class="table table--responsive--md">
                        <thead>
                            <tr>
                                <th>@lang('Subject')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Priority')</th>
                                <th>@lang('Last Reply')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supports as $support)
                                <tr>
                                    <td>
                                        <a href="{{ route('ticket.view', $support->ticket) }}">
                                            [@lang('Ticket')#{{ $support->ticket }}] {{ __($support->subject) }}
                                        </a>
                                    </td>
                                    <td>
                                        @php echo $support->statusBadge; @endphp
                                    </td>
                                    <td>
                                        @if ($support->priority == 1)
                                            <span class="badge badge--base">@lang('Low')</span>
                                        @elseif($support->priority == 2)
                                            <span class="badge badge--info">@lang('Medium')</span>
                                        @elseif($support->priority == 3)
                                            <span class="badge badge--success">@lang('High')</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($support->last_reply)->diffForHumans() }}
                                    </td>

                                    <td>
                                        <div class="action__btn">
                                            <a href="{{ route('ticket.view', $support->ticket) }}" class="btn btn--base">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $supports->links() }}
        </div>
    </div>
@endsection
