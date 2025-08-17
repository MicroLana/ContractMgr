@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-11 col-xl-11">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title"><small class="text-muted text-uppercase">Loan Balance</small><br />$ {{ $vehicleLoan->loan_amount - $vehicleLoan->balance() }}</h2>
                        </div>
                        @can('vehicle:write')
                            <div class="col-auto">
                                <form action="#" method="POST">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <a href="#" class="btn btn-danger">Delete</a>
                                <a href="{{ route('loan.edit', $vehicleLoan) }}" class="btn btn-primary">Update</a>
                            </div>
                        @endcan
                    </div>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="row mb-5">
                                <div class="col-12 text-center mb-4">
                                    {{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                    <h6>Contract Details</h6>
                                </div>
                                <div class="col-6 row">
                                    <div class="col-12 text-center mb-4">
                                        {{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                        <h2 class="mb-0 text-uppercase">Staff Vehicle Loan</h2>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <p class="small text-muted text-uppercase mb-2">Employee Details</p>
                                        <p class="mb-1">
                                            <strong>{{ $vehicleLoan->person->firstname . ' ' . $vehicleLoan->person->lastname }}</strong><br />{{ $vehicleLoan->person->employee_code }}<br />{{ $vehicleLoan->tenure . ' months' }}<br /> {{ $vehicleLoan->loan_amount }}<br />
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 row">
                                    <div class="col-12 text-center mb-4">
                                        {{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                        <h2 class="mb-0 text-uppercase">Vehicle Details</h2>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <p class="small text-muted text-uppercase mb-2">Car Make</p>
                                        <p class="mb-1">
                                            <strong>{{ $vehicleLoan->name }}</strong><br />{{ 'Engine: '.$vehicleLoan->engine_number }}<br />{{ 'Registration: '.$vehicleLoan->registration }}<br /> {{ 'Chassis: '.$vehicleLoan->chassis_number }}<br />
                                        </p>
                                    </div>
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
                                    <td class="text-center">{{ $vehicleLoan->start_date }}</td>
                                    <td class="text-center">{{ $vehicleLoan->end_date }}</td>
                                </tr>
                                </tbody>
                            </table>
                            <p class="mt-2 mb-2">Loan Repayments</p>
                            @if($vehicleLoan->vehicle_repayments->isNotEmpty())
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">#</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Monthly Payment</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Due Date</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Payment Status</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vehicleLoan->vehicle_repayments as $repayment)
                                        <tr>
                                            <td class="text-center">{{ $repayment->id }}</td>
                                            <td class="text-center">{{ $repayment->amount }}</td>
                                            <td class="text-center">{{ $repayment->due_date }}</td>
                                            <td class="text-center">{{ $repayment->status }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
{{--                                                    <a class="dropdown-item" href="#">Edit</a>--}}
{{--                                                    <a class="dropdown-item" href="#">Remove</a>--}}
                                                    @if($repayment->status === 'pending')
                                                        <form action="{{ route('v-repayment.update', $repayment) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="dropdown-item">Cost Paid</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif

                            <p class="mt-3 mb-2">Additional Costs</p>
                            @if($vehicleLoan->vehicle_costs->isEmpty())
                                <div class="row">
                                    <div class="col-9">
                                        <div class="alert alert-secondary" role="alert">
                                            <span class="fe fe-alert-octagon fe-16 mr-2"></span> This contract does not have any assets! </div>
                                    </div>
                                    <div class="col-3">
                                        <a href="{{ route('cost.create', $vehicleLoan) }}" class="btn btn-primary alert">
                                            <span class="fe fe-plus fe-16"></span> Add additional costs
                                        </a>
                                    </div>
                                </div>
                            @else
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Title</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Currency</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Rate</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">ZWL Value</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">USD Value</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Cost Date</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Status</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vehicleLoan->vehicle_costs as $repayment)
                                        <tr>
                                            <td class="text-center">{{ $repayment->title }}</td>
                                            <td class="text-center">{{ $repayment->currency }}</td>
                                            <td class="text-center">{{ $repayment->currency_rate }}</td>
                                            <td class="text-center">{{ $repayment->zw_amount }}</td>
                                            <td class="text-center">{{ $repayment->usd_amount }}</td>
                                            <td class="text-center">{{ $repayment->cost_date }}</td>
                                            <td class="text-center">{{ $repayment->status }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#">Edit</a>
                                                    <a class="dropdown-item" href="#">Remove</a>
                                                    <a class="dropdown-item" href="#">Cost Paid</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                            <div class="row mt-5">
                                <div class="col-md-6 text-center">
                                    <p class="mb-2 h5">
                                        <span class="text-muted">Contract Value : </span>
                                        <strong>$ {{ $vehicleLoan->loan_amount }}</strong>
                                    </p><br>
                                    <p class="mb-2 h5">
                                        <span class="text-muted">Additional Cost Balance : </span>
                                        <strong>$ {{ $vehicleLoan->cost() - $vehicleLoan->cost_balance() }}</strong>
                                    </p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="mb-2 h5">
                                        <span class="text-muted">Contract Balance : </span>
                                        <strong>$ {{ $vehicleLoan->loan_amount - $vehicleLoan->balance() }}</strong>
                                    </p>
                                </div>
                            </div> <!-- /.row -->
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
        <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="list-group list-group-flush my-n3">
                            <div class="list-group-item bg-transparent">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="fe fe-box fe-24"></span>
                                    </div>
                                    <div class="col">
                                        <small><strong>Package has uploaded successfull</strong></small>
                                        <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                                        <small class="badge badge-pill badge-light text-muted">1m ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item bg-transparent">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="fe fe-download fe-24"></span>
                                    </div>
                                    <div class="col">
                                        <small><strong>Widgets are updated successfull</strong></small>
                                        <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                                        <small class="badge badge-pill badge-light text-muted">2m ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item bg-transparent">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="fe fe-inbox fe-24"></span>
                                    </div>
                                    <div class="col">
                                        <small><strong>Notifications have been sent</strong></small>
                                        <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                                        <small class="badge badge-pill badge-light text-muted">30m ago</small>
                                    </div>
                                </div> <!-- / .row -->
                            </div>
                            <div class="list-group-item bg-transparent">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="fe fe-link fe-24"></span>
                                    </div>
                                    <div class="col">
                                        <small><strong>Link was attached to menu</strong></small>
                                        <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                                        <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                    </div>
                                </div>
                            </div> <!-- / .row -->
                        </div> <!-- / .list-group -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body px-5">
                        <div class="row align-items-center">
                            <div class="col-6 text-center">
                                <div class="squircle bg-success justify-content-center">
                                    <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Control area</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="squircle bg-primary justify-content-center">
                                    <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Activity</p>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-6 text-center">
                                <div class="squircle bg-primary justify-content-center">
                                    <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Droplet</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="squircle bg-primary justify-content-center">
                                    <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Upload</p>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-6 text-center">
                                <div class="squircle bg-primary justify-content-center">
                                    <i class="fe fe-users fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Users</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="squircle bg-primary justify-content-center">
                                    <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                                </div>
                                <p>Settings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main> <!-- main -->
@endsection
