@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $pageTitle }}</h5>
                <form method="GET" class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">From</label>
                        <input type="date" name="from" value="{{ $from }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">To</label>
                        <input type="date" name="to" value="{{ $to }}" class="form-control">
                    </div>
                    <div class="col-md-4 align-self-end">
                        <button class="btn btn--base">Filter</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Opened At</th>
                                <th>Opening Balance</th>
                                <th>Closed At</th>
                                <th>Closing Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $r)
                                <tr>
                                    <td>{{ $r->id }}</td>
                                    <td>{{ showDateTime($r->opened_at) }}</td>
                                    <td>{{ showAmount($r->opening_balance) }}</td>
                                    <td>{{ $r->closed_at ? showDateTime($r->closed_at) : '-' }}</td>
                                    <td>{{ showAmount($r->closing_balance) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $rows->links() }}
            </div>
        </div>
    </div>
 </div>
@endsection

