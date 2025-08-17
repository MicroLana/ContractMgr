@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h2 class="mb-2 page-title">Update Employee</h2>
                    <div class="card shadow mb-2">
                        <div class="card-header">
                            <h4 class="card-title">Create a new Contract</h4>
                        </div>
                        <div class="card-body">
                            <form
                                action="{{ route('person.update', $person) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-4 form-group mb-3">
                                        <label for="firstname" class="ml-3">Employee Firstname <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            id="firstname"
                                            name="firstname"
                                            class="form-control @error('firstname') is-invalid @enderror"
                                            value="{{ $person->firstname }}"
                                        >
                                        @error('firstname')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label for="middle_name" class="ml-3">Employee Middle Name(s)</label>
                                        <input
                                            type="text"
                                            id="middle_name"
                                            name="middle_name"
                                            class="form-control @error('middle_name') is-invalid @enderror"
                                            value="{{ $person->middle_name }}"
                                        >
                                        @error('middle_name')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label for="lastname" class="ml-3">Employee Lastname <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            id="lastname"
                                            name="lastname"
                                            class="form-control @error('lastname') is-invalid @enderror"
                                            value="{{ $person->lastname }}"
                                        >
                                        @error('lastname')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="mobile" class="ml-3">Mobile Phone <span class="text-danger">*</span></label>
                                        <input
                                            type="tel"
                                            id="mobile"
                                            name="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            value="{{ $person->mobile }}"
                                        >
                                        @error('mobile')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="email" class="ml-3">Employee Email Address <span class="text-danger">*</span></label>
                                        <input
                                            type="email"
                                            id="email"
                                            name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ $person->email }}"
                                        >
                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="department" class="ml-3">Department <span class="text-danger">*</span></label>
                                        <select
                                            type="text"
                                            id="department"
                                            name="department"
                                            class="form-control @error('department') is-invalid @enderror"
                                        >
                                            <option value="{{ $person->department }}">{{ $person->department }}</option>
                                            <option>--------------------------------</option>
                                            <option>-- Select employee department --</option>
                                            <option value="Software Department">Software Department</option>
                                            <option value="Sales Department">Sales Department</option>
                                            <option value="Finance & Admin Department">Finance & Admin Department</option>
                                            <option value="Datacenter Department">Datacenter Department</option>
                                            <option value="Services Department">Services Department</option>
                                        </select>
                                        @error('department')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="employee_code" class="ml-3">Employee Code <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            id="employee_code"
                                            name="employee_code"
                                            class="form-control @error('employee_code') is-invalid @enderror"
                                            value="{{ $person->employee_code }}"
                                        >

                                        @error('employee_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="address" class="ml-3">Employee Address <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            id="address"
                                            name="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            value="{{ $person->address }}"
                                        >
                                        @error('address')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <button class="btn btn-primary mt-3 mb-3" type="submit">
                                    <span class="fe fe-save"></span>
                                    <span>Save Employee</span>
                                </button>
                            </form>
                        </div>
                    </div> <!-- / .card -->

                </div> <!-- .col-12 -->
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
