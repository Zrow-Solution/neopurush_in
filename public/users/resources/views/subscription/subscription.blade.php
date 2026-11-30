@extends('layout.app')

<style>
    .app-skin-dark .pagination .page-link,
    [data-bs-theme="dark"] .pagination .page-link {
        background: transparent;
        color: #cbd5e1;
        border-color: rgba(255, 255, 255, .1);
    }

    .app-skin-dark .pagination .page-item.active .page-link,
    [data-bs-theme="dark"] .pagination .page-item.active .page-link {
        background: #3454d1;
        border-color: #3454d1;
        color: #fff;
    }

    .app-skin-dark .pagination .page-item.disabled .page-link,
    [data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
        opacity: .5;
    }

    .app-skin-dark .card-footer p,
    [data-bs-theme="dark"] .card-footer p {
        color: #9aa4c7;
    }
</style>

@section('content')
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Subscription</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Subscription</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            <!-- Date Filter Card -->
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <form method="GET" action="{{ route('subscription') }}">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">From Date</label>
                                        <input type="date" name="from_date" id="fromDate"
                                            value="{{ $filters['from_date'] ?? '' }}" class="form-control">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">To Date</label>
                                        <input type="date" name="to_date" id="toDate"
                                            value="{{ $filters['to_date'] ?? '' }}" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary flex-fill">
                                                <i class="feather feather-filter me-2"></i>Filter
                                            </button>
                                            <a href="{{ route('subscription') }}" class="btn btn-light-brand">
                                                <i class="feather feather-x"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            @if (!empty($filters['from_date']) || !empty($filters['to_date']))
                                <div class="alert alert-dismissible alert-info mt-3 mb-0" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="feather feather-info me-2"></i>
                                        <span>
                                            Showing results
                                            @if (!empty($filters['from_date']))
                                                from
                                                <strong>{{ \Carbon\Carbon::parse($filters['from_date'])->format('d M Y') }}</strong>
                                            @endif
                                            @if (!empty($filters['to_date']))
                                                to
                                                <strong>{{ \Carbon\Carbon::parse($filters['to_date'])->format('d M Y') }}</strong>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover" id="subscriptionTable">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Client</th>
                                            <th>Subject</th>
                                            <th>Amount</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Payment Method</th>
                                            <th>Status</th>
                                            <th>Merchant</th>
                                            <th>Set ZROW2</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($subscriptions as $subscription)
                                            <tr class="single-item subscription-row"
                                                data-date="{{ $subscription->start_date }}">
                                                <td class="ps-3">
                                                    <span
                                                        class="fw-bold text-primary">{{ $subscriptions->firstItem() + $loop->index }}</span>
                                                </td>
                                                <td>
                                                    <div>
                                                        @if (!empty($subscription->first_name) || !empty($subscription->email))
                                                            <span class="text-truncate-1-line fw-semibold">
                                                                {{ trim($subscription->first_name . ' ' . $subscription->last_name) ?: 'User' }}
                                                            </span>

                                                            @if (!empty($subscription->email))
                                                                <small class="fs-12 fw-normal text-muted">
                                                                    <i class="feather feather-mail me-1"></i>
                                                                    {{ $subscription->email }}
                                                                </small>
                                                            @endif
                                                        @else
                                                            <span class="fw-semibold">
                                                                <i class="feather feather-phone me-1"></i>
                                                                {{ $subscription->mobile }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="feather feather-layers me-2 text-primary"></i>
                                                        <div>
                                                            <span
                                                                class="fw-semibold">{{ $subscription->plan_name ?? 'N/A' }}</span>
                                                            <br>
                                                            <small class="text-muted">
                                                                <i class="feather feather-clock me-1"></i>
                                                                {{ $subscription->duration_value ?? '' }}
                                                                {{ ucfirst($subscription->duration_type ?? '') }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="fw-bold text-dark">
                                                    <span class="text-primary fs-6">₹</span>
                                                    <span
                                                        class="fw-bold">{{ number_format($subscription->total_amount ?? $subscription->amount, 2) }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="feather feather-calendar me-2 text-success"></i>
                                                        <div>
                                                            <span>{{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }}</span>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ \Carbon\Carbon::parse($subscription->start_date)->format('h:iA') }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="feather feather-calendar me-2 text-danger"></i>
                                                        <div>
                                                            <span>{{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}</span>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ \Carbon\Carbon::parse($subscription->end_date)->format('h:iA') }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if (!empty($subscription->payment_type))
                                                        @php
                                                            $paymentColors = [
                                                                'zwitch' => 'info',
                                                                'paypal' => 'primary',
                                                                'stripe' => 'purple',
                                                                'razorpay' => 'indigo',
                                                                'cash' => 'success',
                                                                'card' => 'warning',
                                                            ];
                                                            $color =
                                                                $paymentColors[
                                                                    strtolower($subscription->payment_type)
                                                                ] ?? 'info';
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $color }} text-{{ $color }} d-flex align-items-center gap-1 w-fit">
                                                            <i class="feather feather-credit-card me-1"></i>
                                                            {{ ucfirst($subscription->payment_type) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-soft-secondary text-secondary">
                                                            <i class="feather feather-minus me-1"></i>
                                                            N/A
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($subscription->status == 'active')
                                                        <div
                                                            class="badge bg-soft-success text-success d-flex align-items-center gap-1 w-fit">
                                                            <i class="feather feather-check-circle"></i>
                                                            Active
                                                        </div>
                                                    @elseif($subscription->status == 'inactive')
                                                        <div
                                                            class="badge bg-soft-danger text-danger d-flex align-items-center gap-1 w-fit">
                                                            <i class="feather feather-x-circle"></i>
                                                            Inactive
                                                        </div>
                                                    @elseif($subscription->status == 'cancel' || $subscription->status == 'cancelled')
                                                        <div
                                                            class="badge bg-soft-warning text-warning d-flex align-items-center gap-1 w-fit">
                                                            <i class="feather feather-alert-circle"></i>
                                                            Cancelled
                                                        </div>
                                                    @else
                                                        <div
                                                            class="badge bg-soft-secondary text-secondary d-flex align-items-center gap-1 w-fit">
                                                            <i class="feather feather-help-circle"></i>
                                                            {{ ucfirst($subscription->status) }}
                                                        </div>
                                                    @endif
                                                </td>

                                                {{-- Merchant ID (current value) --}}
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary"
                                                        id="merchant-{{ $subscription->id }}">
                                                        {{ $subscription->merchant_id ?? 'NULL' }}
                                                    </span>
                                                </td>

                                                {{-- Toggle --}}
                                                <td>
                                                    @php
                                                        $isZrow = $subscription->merchant_id === 'ZROW2';
                                                        $isNull = empty($subscription->merchant_id);
                                                        $locked = !$isZrow && !$isNull; // THEB1 etc.
                                                    @endphp
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input merchant-toggle" type="checkbox"
                                                            data-id="{{ $subscription->id }}"
                                                            {{ $isZrow ? 'checked' : '' }} {{ $locked ? 'disabled' : '' }}
                                                            title="{{ $locked ? 'Merchant already set: ' . $subscription->merchant_id : '' }}">
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center py-5">
                                                    <div class="p-5">
                                                        <i class="feather feather-inbox text-muted"
                                                            style="font-size: 48px;"></i>
                                                        <h5 class="mt-3 text-muted">No Subscriptions Found</h5>
                                                        <p class="text-muted mb-0">No subscription records available</p>
                                                        @if (!empty($filters['from_date']) || !empty($filters['to_date']))
                                                            <a href="{{ route('subscription') }}"
                                                                class="btn btn-sm btn-light-brand mt-3">
                                                                <i class="feather feather-x me-1"></i>Clear Filters
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Pagination --}}
                        @if ($subscriptions->hasPages())
                            <div class="card-footer d-flex justify-content-center">
                                {{ $subscriptions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (window.jQuery && $.fn.DataTable && $.fn.DataTable.isDataTable('#subscriptionTable')) {
                    $('#subscriptionTable').DataTable().destroy();
                }
            }, 300);
        });

        document.querySelectorAll('.merchant-toggle').forEach(function(box) {
            box.addEventListener('change', function() {
                const enabled = this.checked;
                const id = this.dataset.id;
                const label = document.getElementById('merchant-' + id);

                box.disabled = true;

                fetch("{{ route('subscription.setMerchant') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id: id,
                            enabled: enabled
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error('not updated');
                        }
                        label.textContent = data.merchant_id ?? 'NULL';
                        box.disabled = false;
                    })
                    .catch(() => {
                        box.checked = !enabled; // wapas pehle jaisa
                        box.disabled = false;
                        alert('Update failed. The merchant ID may already be set.');
                    });
            });
        });
    </script>
@endsection
