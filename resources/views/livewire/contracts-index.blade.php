<table class="table datatables" id="dataTable-1">
    <thead>
    <tr>
        <th>#</th>
        <th>Contract Title</th>
        <th>Contract Type</th>
        <th>Contract Value</th>
        <th>Company</th>
        <th>Active</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Days Left</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach($contracts as $contract)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $contract->title }}</td>
            <td>{{ $contract->category->title }}</td>
            <td>{{ '$ '.$contract->value }}</td>
            <td>{{ $contract->company->name }}</td>
            <td>
                @if($contract->active && \Carbon\Carbon::parse($contract->end_date)->isAfter(now()))
                    @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                        <span class="spinner-grow spinner-grow-sm text-warning" role="status" aria-hidden="true"></span>
                    @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                        <span class="spinner-grow spinner-grow-sm text-danger" role="status" aria-hidden="true"></span>
                    @else
                        <span class="spinner-grow spinner-grow-sm text-success" role="status" aria-hidden="true"></span>
                    @endif
                    <span class="badge badge-pill badge-success text-uppercase">Active</span>
                @else
                    <span class="badge badge-pill badge-danger text-uppercase">inactivate</span>
                @endif
            </td>
            <td>{{ $contract->start_date }}</td>
            <td>{{ $contract->end_date }}</td>
            <td>
                @if(\Carbon\Carbon::parse($contract->end_date)->isBefore(now()))
                    <span class="text-danger">Expired</span>
                @else
                    @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                        <span class="text-warning">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                    @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                        <span class="text-danger"> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                    @else
                        <span class="text-success">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                    @endif
                @endif
            </td>
            <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="text-muted sr-only">Action</span>
                </button>
{{--                <div class="dropdown-menu dropdown-menu-right">--}}
{{--                    <a class="dropdown-item" href="{{ route('contract.edit', $contract) }}">Edit</a>--}}
{{--                    <a class="dropdown-item" href="#" wire:click.prevent="removeContract({{ $contract->id }})">Remove</a>--}}
{{--                    <a class="dropdown-item" href="{{ route('contract.show', $contract) }}">View</a>--}}
{{--                </div>--}}
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ route('contract.show', $contract) }}">View</a>
                    <a class="dropdown-item" href="{{ route('contract.edit', $contract) }}">Edit</a>
                    <form action="{{ route('contract.archive', $contract) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="dropdown-item">Archive</button>
                    </form>
                    <a class="dropdown-item" href="#" wire:click.prevent="removeContract({{ $contract->id }})">Remove</a>
                </div>
            </td>
        </tr>
    @endforeach
{{--        @foreach($contracts as $contract)--}}
{{--            <tr>--}}
{{--                <td>{{ $contract->id }}</td>--}}
{{--                <td>{{ $contract->title }}</td>--}}
{{--                <td>{{ $contract->category->title }}</td>--}}
{{--                <td>{{ '$ '.$contract->value }}</td>--}}
{{--                <td>{{ $contract->company->name }}</td>--}}
{{--                <td>--}}
{{--                    @if($contract->active)--}}
{{--                        @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)--}}
{{--                            <span class="spinner-grow spinner-grow-sm text-warning" role="status" aria-hidden="true"></span>--}}
{{--                        @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)--}}
{{--                            <span class="spinner-grow text-danger" role="status" aria-hidden="true"></span>--}}
{{--                        @else--}}
{{--                            <span class="spinner-grow spinner-grow-sm text-success" role="status" aria-hidden="true"></span>--}}
{{--                        @endif--}}
{{--                        <span class="badge badge-pill badge-success text-uppercase">Active</span>--}}
{{--                    @else--}}
{{--                        <span class="badge badge-pill badge-warning text-uppercase">Deactivated</span>--}}
{{--                    @endif--}}
{{--                </td>--}}
{{--                <td>{{ $contract->start_date }}</td>--}}
{{--                <td>{{ $contract->end_date }}</td>--}}
{{--                <td>--}}
{{--                    @if(\Carbon\Carbon::parse($contract->end_date)->isBefore(now()))--}}
{{--                        <span class="text-danger">Expired</span>--}}
{{--                    @else--}}
{{--                        @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)--}}
{{--                            <span class="text-warning">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>--}}
{{--                        @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)--}}
{{--                            <span class="text-danger"> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>--}}
{{--                        @else--}}
{{--                            <span class="text-success">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>--}}
{{--                        @endif--}}
{{--                    @endif--}}
{{--                </td>--}}
{{--                <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
{{--                        <span class="text-muted sr-only">Action</span>--}}
{{--                    </button>--}}
{{--                    <div class="dropdown-menu dropdown-menu-right">--}}
{{--                        <a class="dropdown-item" href="{{ route('contract.show', $contract) }}">View</a>--}}
{{--                        <a class="dropdown-item" href="{{ route('contract.edit', $contract) }}">Edit</a>--}}
{{--                        <form action="{{ route('contract.archive', $contract) }}" method="POST">--}}
{{--                            @csrf--}}
{{--                            @method('PUT')--}}
{{--                            <button type="submit" class="dropdown-item">Archive</button>--}}
{{--                        </form>--}}
{{--                        <a class="dropdown-item" href="#" wire:click.prevent="removeContract({{ $contract->id }})">Remove</a>--}}
{{--                    </div>--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--        @endforeach--}}
    </tbody>
</table>
