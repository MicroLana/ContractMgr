@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title"><small class="text-muted text-uppercase">Employee Code</small><br />#{{ $employee->employee_code }}</h2>
                            @if(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) >= 30)
                                <h1 class="h3 text-warning"><span class="fe fe-arrow-right-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</h1>
                            @elseif(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 30)
                                <h1 class="h3 text-danger"><span class="fe fe-arrow-down-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</h1>
                            @else
                                <h1 class="h3 text-success"><span class="fe fe-arrow-up-circle fe-24 mr-2"></span>Your contract is valid and will expire in {{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</h1>
                            @endif
                        </div>
                        @can('contract:write')
                            <div class="col-auto">
                                <button type="button" class="btn btn-danger" disabled>Delete</button>
                                <a href="{{ route('employee.edit', $employee) }}" class="btn btn-primary">Update</a>
                            </div>
                        @endcan
                    </div>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="row mb-5">
                                <div class="col-12 text-center mb-4">
                                    {{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                    <h6>Contract Details</h6>
                                    <h2 class="mb-0 text-uppercase">{{ $employee->firstname .' '.$employee->lastname }}</h2>
                                    @if($employee->active)
                                        <h6 class="mb-0 text-uppercase badge badge-success">{{ $employee->position .' : : : '. $employee->category }}</h6>
                                    @else
                                        <h6 class="mb-0 text-uppercase badge badge-warning">{{ $employee->position .' : : : '. $employee->category }}</h6>
                                    @endif
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Employer</p>
                                    <p class="mb-1">
                                        <strong>Kenac Computer Systems</strong><br />109 E.D Munangagwa Rd, Highlands.<br /> info@kenac.co.zw<br /> (478) 446-9234<br />
                                    </p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Employee</p>
                                    <p class="mb-1">
                                        <strong>{{ $employee->person->firstname .' '. $employee->person->lastname }}</strong><br />{{ $employee->person->address }}<br />{{ $employee->person->email }}<br /> {{ $employee->person->mobile }}<br />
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
                                    <td class="text-center">{{ $employee->start_date }}</td>
                                    <td class="text-center">{{ $employee->end_date }}</td>
                                </tr>
                                </tbody>
                            </table>
                            <div class="row mt-5">
                                <div class="col-md-5">
                                    <p class="text-muted small">
                                        <strong>Department :</strong> {{ $employee->person->department }} </p>
                                </div>
                                @role('human_resources')
                                    <div class="col-md-5">
                                        <div class="text-right mr-2">
                                            <p class="mb-2 h5">
                                                <span class="text-muted">Contract Value : </span>
                                                <strong>${{ $employee->value }}</strong>
                                            </p>
                                        </div>
                                    </div>
                                @endrole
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
