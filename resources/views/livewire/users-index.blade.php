<table class="table datatables" id="dataTable-1">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Active</th>
        <th>Email</th>
        <th>User Role</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $user->firstname . ' ' . $user->lastname }}</td>
            <td>{{ $user->mobile }}</td>
            <td>
                @if($user->active)
                    <span class="badge badge-pill badge-success text-uppercase pt-2 pb-2 pl-4 pr-4">Active</span>
                @else
                    <span class="badge badge-pill badge-warning text-uppercase pt-2 pb-2 pl-4 pr-4">Inactive</span>
                @endif
            </td>
            <td>{{ $user->email }}</td>
            <td>
                @if($user->hasRole('administrator'))
                    <span class="badge badge-pill badge-success text-uppercase pt-2 pb-2 pl-4 pr-4">Administrator</span>
                @elseif($user->hasRole('executive'))
                    <span class="badge badge-pill badge-warning text-uppercase pt-2 pb-2 pl-4 pr-4">Executive Head</span>
                @elseif($user->hasRole('human_resources'))
                    <span class="badge badge-pill badge-secondary text-uppercase pt-2 pb-2 pl-4 pr-4">Human Resources</span>
                @elseif($user->hasRole('manager'))
                    <span class="badge badge-pill badge-light text-uppercase pt-2 pb-2 pl-4 pr-4">Manager</span>
                @elseif($user->hasRole('user'))
                    <span class="badge badge-pill badge-light text-uppercase pt-2 pb-2 pl-4 pr-4">System User</span>
                @else
                    <span class="badge badge-pill badge-danger text-uppercase pt-2 pb-2 pl-4 pr-4">Unassigned</span>
                @endif
            </td>
            <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="text-muted sr-only">Action</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ route('user.edit', $user) }}">Edit</a>
                    <a class="dropdown-item" href="#" wire:click.prevent="removeUser({{ $user->id }})">Remove</a>
                    @if($user->active)
                        <a class="dropdown-item" href="#" wire:click.prevent="deactivateUser({{ $user->id }})">Deactivate User</a>
                    @else
                        <a class="dropdown-item" href="#" wire:click.prevent="activateUser({{ $user->id }})">Activate User</a>
                    @endif
                    <a class="dropdown-item" href="#">View</a>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
