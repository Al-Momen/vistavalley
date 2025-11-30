<div class="row">
    <div class="col">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'all' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'all']) }}">@lang('All')</a>
            </li>
                <li class="nav-item">
                <a class="nav-link {{ request()->status == 'pending' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'pending']) }}">@lang('Pending')
                    @if ($pendingBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $pendingBookingCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'initiated' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'initiated']) }}">@lang('Initiated')
                    @if ($initiatedBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $initiatedBookingCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'approved' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'approved']) }}">@lang('Active')
                    @if ($activeBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $activeBookingCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'running' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'running']) }}">@lang('Running ')
                    @if ($runningBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $runningBookingCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'complete' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'complete']) }}">@lang('Complete')
                    @if ($completeBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $completeBookingCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->status == 'canceled' ? 'active' : '' }}"
                    href="{{ route('admin.booking.index', ['status' => 'canceled']) }}">@lang('Canceled')
                    @if ($rejectBookingCount)
                        <span class="badge rounded-pill bg--white text-muted">{{ $rejectBookingCount }}</span>
                    @endif
                </a>
            </li>
        
        </ul>
    </div>
</div>
