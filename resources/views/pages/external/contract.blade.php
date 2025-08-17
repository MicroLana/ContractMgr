@extends('layouts.guest')

@section('content')
    <main class="col-lg-10 col-md-10 col-10 mx-auto">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-10">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title"><small class="text-muted text-uppercase">Contract Number</small><br />#{{ $contract->contract_number }}</h2>
                            @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                                <h1 class="h3 text-warning"><span class="fe fe-arrow-right-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</h1>
                            @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                                <h1 class="h3 text-danger"><span class="fe fe-arrow-down-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</h1>
                            @else
                                <h1 class="h3 text-success"><span class="fe fe-arrow-up-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</h1>
                            @endif
                        </div>
                    </div>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="row mb-5">
                                <div class="col-12 text-center mb-4">
                                    {{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                    <h6>Contract Details</h6><h2 class="mb-0 text-uppercase">{{ $contract->title }}</h2>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Service Provider</p>
                                    <p class="mb-1">
                                        <strong>Kenac Computer Systems</strong><br />109 E.D Munangagwa Rd, Highlands.<br /> info@kenac.co.zw<br /> (478) 446-9234<br />
                                    </p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Contract Company</p>
                                    <p class="mb-1">
                                        <strong>{{ $contract->company->name }}</strong><br />{{ $contract->company->address }}<br />{{ $contract->company->email }}<br /> {{ $contract->company->telephone }}<br />
                                    </p>
                                </div>
                            </div> <!-- /.row -->
                            <table class="table table-borderless table-striped">
                                <thead>
                                <tr>
                                    <th scope="col" class="small text-muted text-uppercase text-center">Contract Start Date</th>
                                    <th scope="col" class="small text-muted text-uppercase text-center">Contract End Date</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="text-center">{{ $contract->start_date }}</td>
                                    <td class="text-center">{{ $contract->end_date }}</td>
                                </tr>
                                </tbody>
                            </table>
                            @if(!$contract->assets->isEmpty())
                                <p class="mt-2 mb-2">Assets</p>
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Asset Name</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Machine Type</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Machine Model</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Serial Number</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Support Type</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($contract->assets as $asset)
                                        <tr>
                                            <td class="text-center">{{ $asset->name }}</td>
                                            <td class="text-center">{{ $asset->type }}</td>
                                            <td class="text-center">{{ $asset->model }}</td>
                                            <td class="text-center">{{ $asset->serial_number }}</td>
                                            <td class="text-center">{{ $asset->support_type }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                            @if(!$contract->bills->isEmpty())
                                <p class="mt-2 mb-2">Bills</p>
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Bill Title</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Invoice Number</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Amount</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Bill Period</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Payment Status</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Due Date</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Payment Date</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($contract->bills as $bill)
                                        <tr>
                                            <td class="text-center">{{ $bill->title }}</td>
                                            <td class="text-center">{{ $bill->invoice_number }}</td>
                                            <td class="text-center">$ {{ $bill->amount }}</td>
                                            <td class="text-center">{{ $bill->start_date . ' - to - ' . $bill->end_date }}</td>
                                            <td class="text-center">{{ $bill->payment_status  }}</td>
                                            <td class="text-center">{{ $bill->due_date  }}</td>
                                            <td class="text-center">{{ $bill->payment_date  }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <p class="text-muted small">
                                        <strong>Description :</strong><br> {{ $contract->description }} </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-center">
                                        <p class="mb-2">
                                            <span class="text-muted text-uppercase">Contract Value : </span><br>
                                            <strong>$ {{ $contract->value }}</strong>
                                        </p>
                                    </div>
                                </div>
                            </div> <!-- /.row -->
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </main> <!-- main -->
@endsection
