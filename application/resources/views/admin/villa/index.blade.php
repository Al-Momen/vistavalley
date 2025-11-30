@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('SI')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Person')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Discount')</th>
                                    <th>@lang('Square Size')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($villas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $item->name }}
                                        </td>
                                        <td>
                                            <a href="{{ route('villa.details', [slug(strtolower($item->name)), $item->id]) }}">
                                                <img src="{{ getImage(getFilePath('villa') . '/' . $item->main_image) }}"
                                                    alt="@lang('image')" class="rounded img-thumb"
                                                    style="width: 60px;height:60px;">
                                            </a>
                                        </td>
                                        <td>{{ __($item->person_capability) }}</td>
                                        <td> {{ $general->cur_sym }}{{ showAmount($item->price) }}</td>
                                        <td> {{ $item->discount > 0 ? $item->discount : 0 }}%</td>
                                        <td> {{ $item->square_size }}</td>
                                        <td>
                                            @php
                                                echo $item->statusBadge($item->status);
                                            @endphp
                                        </td>
                                        <td>
                                            @if ($item->status == 0)
                                                <button title="@lang('Status')" type="button"
                                                    class="btn btn--danger btn-sm confirmationBtn"
                                                    data-action="{{ route('admin.villa.status', $item->id) }}"
                                                    data-question="@lang('Are you sure to change this villa status?')">
                                                    <i class="la la-ban"></i>
                                                </button>
                                            @else
                                                <button title="@lang('Status')" type="button"
                                                    class="btn btn--success btn-sm confirmationBtn"
                                                    data-action="{{ route('admin.villa.status', $item->id) }}"
                                                    data-question="@lang('Are you sure to change this villa status?')">
                                                    
                                                     <i class="la la-check-circle"></i>
                                                </button>
                                            @endif

                                            <a href="{{ route('villa.details', [slug(strtolower($item->name)), $item->id]) }}"
                                                class="btn btn--primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.villa.edit', $item->id) }}"
                                                class="btn btn--primary btn-sm">
                                                <i class="fas fa-edit"></i>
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
                @if ($villas->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($villas) }}
                    </div>
                @endif
            </div>{{-- card end --}}
        </div>
    </div>
    <x-confirmation-modal></x-confirmation-modal>
@endsection

@push('breadcrumb-plugins')
    <div class="d-flex flex-wrap justify-content-end">
        <a href="{{ route('admin.villa.create') }}" class="btn btn--primary me-2">@lang('Add New')</a>
        <form action="" method="GET" class="form-inline">
            <div class="input-group justify-content-end">
                <input type="text" name="search" class="form-control" placeholder="@lang('Search by villa name')"
                    value="{{ request()->search }}">
                <button class="btn btn--primary input-group-text" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </form>
    </div>
@endpush
