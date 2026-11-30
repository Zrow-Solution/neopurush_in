@extends('layout.app')
<style>
    .stat-card {
        background: linear-gradient(145deg, #0b132b, #0f1c3f);
        transition: .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, .4);
    }

    .stat-title {
        font-size: 15px;
        color: #9aa4c7;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 42px;
        font-weight: 700;
    }
</style>
@section('content')
    <div class="nxl-content">
        <div class="main-content">

            <div class="row g-4">
                @foreach ($cards as $card)
                    <div class="col-lg-3 col-md-6">
                        <div class="card stat-card border-0 shadow p-4 rounded-4">
                            <div class="stat-title">
                                {{ $card['title'] }}
                            </div>
                            <div class="stat-value" style="color:{{ $card['color'] }}">
                                {{ number_format($card['count']) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 text-center">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Today Users</th>
                                        <th>Today Subscriptions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dailyStats as $row)
                                        <tr>
                                            <td class="fw-semibold">{{ $row['date'] }}</td>
                                            <td class="text-success fw-bold">{{ $row['users'] }}</td>
                                            <td class="text-primary fw-bold">{{ $row['subscriptions'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
