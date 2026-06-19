@extends('layouts.soft-ui')

@section('title', 'Transaction Report')
@section('page-title', 'Transaction Report')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Transaction Report</h5>
                <p class="text-sm text-muted mb-0">Summary of parking revenue and transaction activity.</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Back to Transactions</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card bg-gradient-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-sm opacity-8 mb-1">Total Revenue</p>
                        <h4 class="mb-0">Rp {{ number_format($revenue, 0, ',', '.') }}</h4>
                    </div>
                    <i class="ni ni-money-coins text-white fs-3"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card bg-gradient-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-sm opacity-8 mb-1">Completed Transactions</p>
                        <h4 class="mb-0">{{ $completedEntries }}</h4>
                    </div>
                    <i class="ni ni-check-bold text-white fs-3"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card bg-gradient-warning text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-sm opacity-8 mb-1">Active Vehicles</p>
                        <h4 class="mb-0">{{ $activeEntries }}</h4>
                    </div>
                    <i class="ni ni-time-alarm text-white fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded-3">
                                <p class="text-sm text-secondary mb-1">Total Entries</p>
                                <h5 class="mb-0">{{ $totalEntries }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded-3">
                                <p class="text-sm text-secondary mb-1">Active Today</p>
                                <h5 class="mb-0">{{ $activeEntries }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded-3">
                                <p class="text-sm text-secondary mb-1">Completed Today</p>
                                <h5 class="mb-0">{{ $completedEntries }}</h5>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-secondary mt-3">This report summarizes transaction status and revenue earned from parked vehicles.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
