@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="row align-items-center mb-2">
                        <div class="col">
                            <h2 class="h5 page-title">Welcome {{ auth()->user()->firstname . ' ' . auth()->user()->lastname }}!</h2>
                        </div>
                        @if (session('success_message'))
                            <div id="alertMessage" class="alert alert-success mt-2 mb-2" role="alert">
                                {{ session('success_message') }}
                            </div>
                        @endif
                        <div class="col-auto">
                            <form class="form-inline">
                                <div class="form-group d-none d-lg-inline">
                                    <label for="reportrange" class="sr-only">Date Ranges</label>
                                    <div id="reportrange" class="px-2 py-2 text-muted">
                                        <span class="small"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm"><span class="fe fe-refresh-ccw fe-16 text-muted"></span></button>
                                    <button type="button" class="btn btn-sm mr-2"><span class="fe fe-filter fe-16 text-muted"></span></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- linechart -->
{{--                    <div class="my-4">--}}
{{--                        <div id="lineChart"></div>--}}
{{--                    </div>--}}
                    <div class="row">

{{--                        <div class="col-12 col-md-12">--}}
{{--                            <div class="card shadow mb-4">--}}
{{--                                <div class="card-body text-center row">--}}
{{--                                    <div class="col-md-3 border">--}}
{{--                                        <div class="col-12 text-center mb-3 mt-1 border-bottom">--}}
{{--                                            <p class="text-uppercase mb-2">Business Contracts</p>--}}
{{--                                            <h3 class="mb-2">{{ $contracts->count() }}</h3>--}}
{{--                                        </div>--}}
{{--                                        {!! $contractsChart->container() !!}--}}
{{--                                    </div> <!-- /.card-body -->--}}
{{--                                    <div class="col-md-3 border">--}}
{{--                                            <div class="col-12 text-center mb-3 border-bottom">--}}
{{--                                                <p class="text-uppercase mb-2">Business Contracts</p>--}}
{{--                                                <h3 class="mb-2">{{ $contracts->count() }}</h3>--}}
{{--                                            </div>--}}
{{--                                            {!! $contractsChart->container() !!}--}}
{{--                                        </div> <!-- /.card-body --><div class="col-md-3 border">--}}
{{--                                            <div class="col-12 text-center mb-3 border-bottom">--}}
{{--                                                <p class="text-uppercase mb-2">Business Contracts</p>--}}
{{--                                                <h3 class="mb-2">{{ $contracts->count() }}</h3>--}}
{{--                                            </div>--}}
{{--                                            {!! $contractsChart->container() !!}--}}
{{--                                        </div> <!-- /.card-body --><div class="col-md-3 border">--}}
{{--                                            <div class="col-12 text-center mb-3 border-bottom">--}}
{{--                                                <p class="text-uppercase mb-2">Business Contracts</p>--}}
{{--                                                <h3 class="mb-2">{{ $contracts->count() }}</h3>--}}
{{--                                            </div>--}}
{{--                                            {!! $contractsChart->container() !!}--}}
{{--                                        </div> <!-- /.card-body -->--}}
{{--                                </div> <!-- /. col -->--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="col-12 col-md-3">
                            <div class="card shadow mb-4">
                                <div class="card-body text-center">
                                    <div class="col-12 text-center mb-3 border-bottom">
                                        <p class="text-uppercase mb-2">Business Contracts</p>
                                        <h3 class="mb-2">{{ $contracts->count() }}</h3>
                                    </div>
                                    {!! $contractsChart->container() !!}
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /. col -->
                        <div class="col-12 col-md-3">
                            <div class="card shadow mb-4">
                                <div class="card-body text-center">
                                    <div class="col-12 text-center mb-3 border-bottom">
                                        <p class="text-uppercase mb-2">Employee Contracts</p>
                                        <h3 class="mb-2">{{ $employees->count() }}</h3>
                                    </div>
                                    {!! $employeeChart->container() !!}
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /. col -->
                        <div class="col-12 col-md-3">
                            <div class="card shadow mb-4">
                                <div class="card-body text-center">
                                    <div class="col-12 text-center mb-3 border-bottom">
                                        <p class="text-uppercase mb-2">Staff Loan Contracts</p>
                                        <h3 class="mb-2">{{ $loans }}</h3>
                                    </div>
                                    {!! $staffChart->container() !!}
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /. col -->
                        <div class="col-12 col-md-3">
                            <div class="card shadow mb-4">
                                <div class="card-body text-center">
                                    <div class="col-12 text-center mb-3 border-bottom">
                                        <p class="text-uppercase mb-2">Vehicle Loan Contracts</p>
                                        <h3 class="mb-2">{{ $vehicles }}</h3>
                                    </div>
                                    {!! $vehicleChart->container() !!}
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /. col -->
                        <div class="col-md-6">
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <strong class="card-title">Critical Business Contracts</strong>
                                    <a class="float-right small text-muted" href="{{ route('contract.index') }}">View all</a>
                                </div>
                                <livewire:critical-contracts
                                    :contracts="$contracts"
                                />
                            </div> <!-- .card -->
                        </div> <!-- .col -->
                        @can('employee:write')
                            <div class="col-md-6">
                                <div class="card shadow mb-4">
                                    <div class="card-header">
                                        <strong class="card-title">Critical Employee Contracts</strong>
                                        <a class="float-right small text-muted" href="{{ route('employee.index') }}">View all</a>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group list-group-flush my-n3">
                                            @foreach($employees->take(5) as $employee)
                                                <div class="list-group-item">
                                                    <div class="row align-items-center">
                                                        <div class="col">
                                                            <strong>{{ $employee->person->firstname . ' ' . $employee->person->lastname}}</strong>
                                                            <div class="my-0 text-muted small">{{ $employee->position . ' : : : ' .$employee->category }}</div>
                                                        </div>
                                                        <div class="col-auto">
                                                            @if(\Carbon\Carbon::parse($employee->end_date)->isBefore(now()))
                                                                <strong class="text-danger">Expired</strong>
                                                                <div class="progress mt-2" style="height: 4px;">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%; color: red !important;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @else
                                                                <strong class="text-warning">{{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days left</strong>
                                                                <div class="progress mt-2" style="height: 4px;">
                                                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div> <!-- / .list-group -->
                                    </div> <!-- / .card-body -->
                                </div> <!-- .card -->
                            </div> <!-- .col -->
                        @endcan
                        <div class="col-md-12">
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <strong class="card-title">User Activity Report</strong>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush my-n3">
                                        {!! $chart->container() !!}
                                    </div> <!-- / .list-group -->
                                </div> <!-- / .card-body -->
                            </div> <!-- .card -->
                        </div> <!-- .col -->
                    </div> <!-- .row -->

                </div> <!-- /.col -->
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
        <script src="{{ $chart->cdn() }}"></script>
        <script src="{{ $contractsChart->cdn() }}"></script>
        <script src="{{ $employeeChart->cdn() }}"></script>
        <script src="{{ $staffChart->cdn() }}"></script>
        <script src="{{ $vehicleChart->cdn() }}"></script>
        {{ $chart->script() }}
        {{ $contractsChart->script() }}
        {{ $employeeChart->script() }}
        {{ $staffChart->script() }}
        {{ $vehicleChart->script() }}
    </main> <!-- main -->
@endsection
