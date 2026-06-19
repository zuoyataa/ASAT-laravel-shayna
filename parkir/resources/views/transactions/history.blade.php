@extends('layouts.soft-ui')

@section('title', 'Transaction History')
@section('page-title', 'Transaction History')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Transaction History</h5>
                <p class="text-sm text-muted mb-0">Review completed and active parking transactions.</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Back to Transactions</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Ticket No</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Plate</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vehicle Type</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Location</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Entry</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Exit</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Payment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $transaction->no_tiket }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $transaction->no_polisi }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs text-capitalize mb-0">{{ $transaction->type->jenis }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $transaction->location->location_name }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $transaction->masuk->format('d M Y H:i') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ optional($transaction->keluar)->format('d M Y H:i') ?? '-' }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">Rp {{ number_format($transaction->total_bayar ?? 0, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <p class="text-xs text-secondary mb-0">No transaction history available.</p>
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
@endsection
