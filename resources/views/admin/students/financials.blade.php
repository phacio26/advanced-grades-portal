@extends('adminlte::page')
@section('title', 'My Fee Statement')
@section('content_header')<h1>My Fee Statement</h1>@stop
@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title">Account History</h3></div>
        <div class="card-body">
            <table class="table">
                <thead><tr><th>Date</th><th>Description</th><th>Debit</th><th>Credit</th><th>Balance</th></tr></thead>
                <tbody>
                    @php $running_balance = 0; @endphp
                    @forelse($transactions->reverse() as $transaction)
                    @php $running_balance += ($transaction->debit - $transaction->credit); @endphp
                    <tr>
                        <td>{{ $transaction->date->format('d M Y') }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td>{{ $transaction->debit > 0 ? number_format($transaction->debit, 2) : '-' }}</td>
                        <td>{{ $transaction->credit > 0 ? number_format($transaction->credit, 2) : '-' }}</td>
                        <td>{{ number_format($running_balance, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No financial records found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="font-weight-bold bg-light">
                        <td colspan="4" class="text-right">Current Balance Due:</td>
                        <td>{{ number_format($balance, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@stop