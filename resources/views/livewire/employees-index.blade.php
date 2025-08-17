<table class="table datatables" id="dataTable-1">
    <thead>
    <tr>
        <th>#</th>
        <th>Employee</th>
        <th>Phone</th>
        <th>Department</th>
        <th>Position</th>
        @role('human_resources')
            <th>Contract Value</th>
        @else
            <th>Contract Type</th>
        @endrole
        <th>Active</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Days</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
        @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->person->employee_code . ' - ' . $employee->person->firstname . ' ' . $employee->person->lastname }}</td>
                <td>{{ $employee->person->mobile }}</td>
                <td>{{ $employee->person->department }}</td>
                <td>{{ $employee->position }}</td>
                @role('human_resources')
                    <td>{{ $employee->value }}</td>
                @else
                    <td>{{ $employee->category }}</td>
                @endrole
                <td>
                    @if($employee->active && \Carbon\Carbon::parse($employee->end_date)->isAfter(now()))
                        @if(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) >= 30)
                            <span class="spinner-grow spinner-grow-sm text-warning" role="status" aria-hidden="true"></span>
                        @elseif(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 30)
                            <span class="spinner-grow text-danger" role="status" aria-hidden="true"></span>
                        @else
                            <span class="spinner-grow spinner-grow-sm text-success" role="status" aria-hidden="true"></span>
                        @endif
                        <span class="badge badge-pill badge-success text-uppercase">Active</span>
                    @else
                        <span class="badge badge-pill badge-danger text-uppercase">Inactivate</span>
                    @endif
                </td>
                <td>{{ $employee->start_date }}</td>
                <td>{{ $employee->end_date }}</td>
                <td>
                    @if(\Carbon\Carbon::parse($employee->end_date)->isBefore(now()))
                        <span class="text-danger">Expired</span>
                    @else
                        @if(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) >= 30)
                            <span class="text-warning">{{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</span>
                        @elseif(now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) < 30)
                            <span class="text-danger"> {{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</span>
                        @else
                            <span class="text-success">{{ now()->diffInDays(\Carbon\Carbon::parse($employee->end_date)) }} days.</span>
                        @endif
                    @endif
                </td>
                <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text-muted sr-only">Action</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('employee.edit', $employee) }}">Edit</a>
{{--                        @role('human_resources')--}}
                            <form action="{{ route('employee.delete', $employee) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item">Remove</button>
                            </form>
{{--                        @endrole--}}
                        <a class="dropdown-item" href="{{ route('employee.show', $employee) }}">View</a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
