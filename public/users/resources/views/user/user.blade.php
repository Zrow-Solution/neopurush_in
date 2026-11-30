@extends('layout.app')
@section('content')
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Users</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Users</li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover" id="proposalList">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Proposal</th>
                                            <th>Contact Number</th>
                                            <th>Gender</th>
                                            <th>Status</th>
                                            <th>Subscribed</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userTableBody">
                                        @forelse ($users as $user)
                                            <tr class="single-item user-row" data-date="{{ $user->created_at }}">
                                                <td class="ps-3">
                                                    <span class="fw-bold text-primary">{{ $loop->iteration }}</span>
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0)" class="hstack gap-3">
                                                        <div>
                                                            <span class="text-truncate-1-line fw-semibold">
                                                                {{ $user->first_name }} {{ $user->last_name }}
                                                            </span>
                                                            <small class="fs-12 fw-normal text-muted">
                                                                <i class="feather feather-mail me-1"></i>
                                                                {{ $user->email }}
                                                            </small>
                                                            <br>
                                                            <small class="fs-11 text-muted">
                                                                <i class="feather feather-calendar me-1"></i>
                                                                Joined:
                                                                {{ \Carbon\Carbon::parse($user->created_at)->format('d M, Y') }}
                                                            </small>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="d-flex align-items-center">
                                                        <i class="feather feather-phone me-2 text-muted"></i>
                                                        {{ $user->mobile ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($user->gender == 'male')
                                                        <span class="badge bg-soft-info text-info">
                                                            <i class="feather feather-user me-1"></i>Male
                                                        </span>
                                                    @elseif($user->gender == 'female')
                                                        <span class="badge bg-soft-warning text-warning">
                                                            <i class="feather feather-user me-1"></i>Female
                                                        </span>
                                                    @else
                                                        <span class="badge bg-soft-secondary text-secondary">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($user->status == 1)
                                                        <div class="badge bg-soft-success text-success">
                                                            <i class="feather feather-check-circle me-1"></i>Active
                                                        </div>
                                                    @else
                                                        <div class="badge bg-soft-danger text-danger">
                                                            <i class="feather feather-x-circle me-1"></i>Inactive
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="pe-3">
                                                    @if ($user->is_subscribe == 1)
                                                        <div class="badge bg-soft-primary text-primary">
                                                            <i class="feather feather-check me-1"></i>Yes
                                                        </div>
                                                    @else
                                                        <div class="badge bg-soft-secondary text-secondary">
                                                            <i class="feather feather-x me-1"></i>No
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <img src="{{ asset('assets/images/no-data.png') }}" alt="No Data Found"
                                                        style="max-width: 200px;">
                                                    <h5 class="mt-3 text-muted">No Users Found</h5>
                                                    <p class="text-muted mb-0">Try adjusting your filters</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
@endsection
