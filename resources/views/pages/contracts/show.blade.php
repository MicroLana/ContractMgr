@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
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
                        @can('contract:write')
                            <div class="col-auto">
                                <livewire:delete-contract
                                    :contract="$contract"
                                />
                                <a href="{{ route('contract.edit', $contract) }}" class="btn btn-primary" disabled>Update</a>
                            </div>
                        @endcan
                    </div>
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="row mb-5">
                                <div class="col-12 text-center mb-4">
{{--                                    <img src="" class="navbar-brand-img brand-sm mx-auto mb-4" alt="...">--}}
                                    <h6>Contract Details</h6><h2 class="mb-0 text-uppercase">
                                        @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                                            <span class="spinner-grow spinner-grow-sm text-warning" role="status" aria-hidden="true"></span>
                                        @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                                            <span class="spinner-grow spinner-grow-sm text-danger" role="status" aria-hidden="true"></span>
                                        @else
                                            <span class="spinner-grow text-success" role="status" aria-hidden="true"></span>
                                        @endif{{ $contract->title }}</h2>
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
                            <p class="mt-2 mb-2">Assets</p>
                            @if($contract->assets->isEmpty())
                                <div class="row">
                                    <div class="col-9">
                                        <div class="alert alert-secondary" role="alert">
                                            <span class="fe fe-alert-octagon fe-16 mr-2"></span> This contract does not have any assets! </div>
                                    </div>
                                    <div class="col-3">
                                        <a href="{{ route('asset.create', $contract) }}" class="btn btn-primary">
                                            <span class="fe fe-plus fe-16"></span> Add assets
                                        </a>
                                    </div>
                                </div>
                            @else
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Asset Name</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Machine Type</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Machine Model</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Serial Number</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Support Type</th>
                                        <th scope="col" class="small text-muted text-uppercase text-center">Action</th>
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
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="{{ route('asset.edit', $asset) }}">Edit</a>
                                                    <form action="{{ route('asset.delete', $asset) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item">Remove</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="col-3">
                                    <a href="{{ route('asset.create', $contract) }}" class="btn btn-primary">
                                        <span class="fe fe-plus fe-16"></span> Add assets
                                    </a>
                                </div>
                            @endif
                            <p class="mt-2 mb-2">Bills</p>
                            @if($contract->bills->isEmpty())
                                <div class="row">
                                    <div class="col-9">
                                        <div class="alert alert-secondary" role="alert">
                                            <span class="fe fe-alert-octagon fe-16 mr-2"></span> This contract does not have any bills! </div>
                                    </div>
                                    <div class="col-3">
                                        <a href="{{ route('bill.create', $contract) }}" class="btn btn-primary">
                                            <span class="fe fe-plus fe-16"></span> Add bills
                                        </a>
                                    </div>
                                </div>
                            @else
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
                                        <th scope="col" class="small text-muted text-uppercase text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($contract->bills as $bill)
                                        <tr>
                                            <td class="text-center">{{ $bill->title }}</td>
                                            <td class="text-center">{{ $bill->invoice_number }}</td>
                                            <td class="text-center">$ {{ $bill->amount }}</td>
                                            <td class="text-center">{{ $bill->start_date . ' - to - ' . $bill->end_date }}</td>
                                            <td class="text-center">
                                                @if($bill->payment_status == 'Paid')
                                                    <span class="badge badge-success pt-1 pb-1 pl-3 pr-3">{{ $bill->payment_status  }}</span>
                                                @else
                                                    <span class="badge badge-danger pt-1 pb-1 pl-3 pr-3">{{ $bill->payment_status  }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $bill->due_date  }}</td>
                                            <td class="text-center">{{ $bill->payment_date  }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="text-muted sr-only">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="{{ route('bill.edit', $bill) }}">Edit</a>
                                                    <form action="{{ route('bill.delete', $bill) }}", method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item">Remove</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="col-3">
                                    <a href="{{ route('bill.create', $contract) }}" class="btn btn-primary">
                                        <span class="fe fe-plus fe-16"></span> Add bills
                                    </a>
                                </div>
                            @endif
                            <div class="row mt-5">
                                <div class="col-md-5">
                                    <p class="text-muted small">
                                        <strong>Description :</strong> {{ $contract->description }} </p>
                                </div>
                                <div class="col-md-5">
                                    <div class="text-right mr-2">
                                        <p class="mb-2 h5">
                                            <span class="text-muted">Contract Value : </span>
                                            <strong>$ {{ $contract->value }}</strong>
                                        </p>
                                        <p class="mb-2 h5">
                                            <span class="text-muted">Contract Balance : </span>
                                            <strong>$ {{ $contract->value - $contract->balance() }}</strong>
                                        </p>
                                    </div>
                                </div>
                            </div> <!-- /.row -->
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col-12 -->
                <div class="col-md-10">
                    <div class="card shadow mb-4">
                        <div class="card-header pr-5 pl-5">
                            <strong class="card-title">Contract Comments Thread</strong>
                            <span class="float-right"><i class="fe fe-message-circle mr-2"></i>{{ $contract->comments->count() }}</span>
                        </div>
                        <div class="card-body pr-5 pl-5">
                            @foreach($contract->comments as $comment)
                                <div class="row align-items-center mb-2">
                                    <div class="col">
                                        <strong>{{ $comment->user->firstname . ' ' . $comment->user->lastname}}</strong>
                                        <div class="mb-2">{{ $comment->description }}</div>
                                        <small class="text-muted">{{ $comment->created_at }}</small>
                                    </div>
                                    <div class="col-auto">
                                        <span class="circle circle-sm bg-light">
                                            <i class="fe fe-corner-down-left"></i>
                                        </span>
                                    </div>
                                </div> <!-- .row-->
                                <hr class="my-1">
                            @endforeach
                            <h6 class="mb-3">Response</h6>
                            <livewire:create-comment
                                :key="$contract->slug"
                                :contract="$contract"
                            />
                        </div> <!-- .card-body -->
                    </div> <!-- .card -->
                </div> <!-- .col-md -->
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
