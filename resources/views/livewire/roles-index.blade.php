<table class="table datatables" id="dataTable-1">
    <thead>
        <tr>
            <th>#</th>
            <th>Role Name</th>
            <th>Guard Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>{{ $role->guard_name }}</td>
                <td>
                    <a class="btn btn-success" href="{{ route('roles.show', $role) }}">View</a>
                    <a class="btn btn-warning" href="{{ route('roles.edit', $role) }}">Edit</a>
                    <form class="btn" method="POST" action="{{ route('roles.destroy', $role->id) }}" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
