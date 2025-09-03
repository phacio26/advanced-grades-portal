@extends('adminlte::page')
@section('title', 'Manage Finances')
@section('content_header')<h1>Financial Statement for {{ $student->full_name }}</h1>@stop
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Transaction History</h3></div>
                <div class="card-body">
                    <table class="table">
                        <thead><tr><th>Date</th><th>Description</th><th>Debit</th><th>Credit</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->date->format('d M Y') }}</td>
                                <td>{{ $transaction->description }}</td>
                                <td>{{ $transaction->debit > 0 ? number_format($transaction->debit, 2) : '-' }}</td>
                                <td>{{ $transaction->credit > 0 ? number_format($transaction->credit, 2) : '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.financials.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center">No transactions found.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="2" class="text-right">Total:</td>
                                <td>{{ number_format($transactions->sum('debit'), 2) }}</td>
                                <td>{{ number_format($transactions->sum('credit'), 2) }}</td>
                                <td></td>
                            </tr>
                            <tr class="font-weight-bold bg-light">
                                <td colspan="4" class="text-right">Balance Due:</td>
                                <td>{{ number_format($balance, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Add New Transaction</h3></div>
                <form action="{{ route('admin.financials.store', $student) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group"><label>Date</label><input type="date" name="date" class="form-control" required></div>
                        <div class="form-group"><label>Description</label><input type="text" name="description" class="form-control" required></div>
                        <div class="form-group"><label>Type</label><select name="type" class="form-control" required><option value="DEBIT">Debit (Invoice)</option><option value="CREDIT">Credit (Payment)</option></select></div>
                        <div class="form-group"><label>Amount</label><input type="number" name="amount" step="0.01" class="form-control" required></div>
                        <button type="submit" class="btn btn-success btn-block">Add Transaction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop