@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-12 col-xl-10">
                    <div class="row align-items-center mb-4">
                        <div class="col-auto">
                            <button type="button" class="btn btn-danger">Delete</button>
                            <button type="button" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="row mb-5">
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Organization</p>
                                    <p class="mb-1">
                                        <h4>{{ $company->name }}</h4>{{ $company->address }}<br />{{ $company->email }}<br /> {{ $company->telephone }}<br />
                                    </p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="small text-muted text-uppercase mb-2">Contracts & Contacts</p>
                                    <p class="mb-1">
                                        <strong>Contracts</strong> : : : {{ $company->contracts->count() }}<br /><strong>Contacts Available</strong> : : : {{ $company->contacts->count() }}<br />
                                    </p>
                                </div>
                            </div> <!-- /.row -->
                            <p class="mt-2 mb-2">Organization Contacts</p>
                            @if($company->contacts->isEmpty())
                                <div class="row">
                                    <div class="col-9">
                                        <div class="alert alert-secondary" role="alert">
                                            <span class="fe fe-alert-octagon fe-16 mr-2"></span> This contract does not have any contacts! </div>
                                    </div>
                                    <div class="col-3">
                                        <a href="{{ route('contact.create', $company) }}" class="btn btn-primary">
                                            <span class="fe fe-plus fe-16"></span> Add Contact
                                        </a>
                                    </div>
                                </div>
                            @else
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contact Name</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contact Email</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contact Mobile Number</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($company->contacts as $contact)
                                        <tr>
                                            <td class="text-center">{{ $contact->firstname . ' ' . $contact->lastname }}</td>
                                            <td class="text-center">{{ $contact->email }}</td>
                                            <td class="text-center">{{ $contact->phone }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#">Edit</a>
                                                    <a class="dropdown-item" href="#">Remove</a>
                                                    <a class="dropdown-item" href="#">View</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="col-3">
                                    <a href="{{ route('contact.create', $company) }}" class="btn btn-primary">
                                        <span class="fe fe-plus fe-16"></span> Add Contact
                                    </a>
                                </div>
                            @endif
                            <p class="mt-4 mb-2">Organization Contracts</p>
                            @if($company->contracts->isEmpty())
                                <div class="row">
                                    <div class="col-9">
                                        <div class="alert alert-secondary" role="alert">
                                            <span class="fe fe-alert-octagon fe-16 mr-2"></span> This contract does not have any contracts! </div>
                                    </div>
                                    <div class="col-3">
                                        <a href="#" class="btn btn-primary">
                                            <span class="fe fe-plus fe-16"></span> Add Contract
                                        </a>
                                    </div>
                                </div>
                            @else
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contract Title</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contract Active Status</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contract Start Date</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Contract End Date</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Days Left</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($company->contracts as $contract)
                                        <tr>
                                            <td class="text-center">{{ $contract->title }}</td>
                                            <td class="text-center">
                                                @if($contract->active)
                                                    <span class="badge badge-pill badge-success pt-2 pb-2 pl-4 pr-4 text-uppercase">Active</span>
                                                @else
                                                    <span class="badge badge-pill badge-danger pt-2 pb-2 pl-4 pr-4 text-uppercase">Active</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $contract->start_date }}</td>
                                            <td class="text-center">{{ $contract->end_date }}</td>
                                            <td class="text-center">
                                                @if(\Carbon\Carbon::parse($contract->end_date)->isBefore(now()))
                                                    <span class="text-danger">Expired</span>
                                                @else
                                                    @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                                                        <p class="text-warning text-center"><span class="fe fe-arrow-right-circle"></span> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</p>
                                                    @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                                                        <p class="text-danger text-center"><span class="fe fe-arrow-down-circle"></span> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</p>
                                                    @else
                                                        <p class="text-success text-center"><span class="fe fe-arrow-up-circle"></span> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</p>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="{{ route('contract.edit', $contract) }}">Edit</a>
                                                    <a class="dropdown-item" href="#">Remove</a>
                                                    <a class="dropdown-item" href="{{ route('contract.show', $contract) }}">View</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="col-3">
                                    <a href="{{ route('contract.create') }}" class="btn btn-primary">
                                        <span class="fe fe-plus fe-16"></span> Add New Contract
                                    </a>
                                </div>
                            @endif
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
