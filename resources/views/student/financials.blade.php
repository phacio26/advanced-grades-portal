@extends('adminlte::page')

@section('title', 'My Fee Statement')

@section('content_header')
    <h1>My Fee Statement</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Account Transaction History</h3>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th class="text-right">Debit (Charges)</th>
                        <th class="text-right">Credit (Payments)</th>
                        <th class="text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @php $running_balance = 0; @endphp
                    
                    {{-- We reverse the collection to calculate the running balance from oldest to newest --}}
                    @forelse($transactions->reverse() as $transaction)
                        @php $running_balance += ($transaction->debit - $transaction->credit); @endphp
                        <tr>
                            <td>{{ $transaction->date->format('d M Y') }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td class="text-right">{{ $transaction->debit > 0 ? number_format($transaction->debit, 2) : '-' }}</td>
                            <td class="text-right">{{ $transaction->credit > 0 ? number_format($transaction->credit, 2) : '-' }}</td>
                            <td class="text-right font-weight-bold">{{ number_format($running_balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No financial records found.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-light font-weight-bold" style="font-size: 1.1rem;">
                        <td colspan="4" class="text-right">Current Balance Due:</td>
                        <td class="text-right">
                            @if($balance > 0)
                                <span class="text-danger">{{ number_format($balance, 2) }}</span>
                            @else
                                <span class="text-success">{{ number_format($balance, 2) }}</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@stop