<table class="table datatables" id="dataTable-2">
    <thead>
    <tr>
        <th>#</th>
        <th>Permission Name</th>
        <th>Guard Name</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
        @foreach($permissions as $permission)
            <tr>
                <td>{{ $permission->id }}</td>
                <td>{{ $permission->name }}</td>
                <td>{{ $permission->guard_name }}</td>
                <td>
                    <a class="btn btn-success" href="{{ route('permissions.show', $permission) }}">View</a>
                    <a class="btn btn-warning" href="{{ route('permissions.edit', $permission) }}">Edit</a>
                    <form class="btn" method="POST" action="{{ route('permissions.destroy', $permission->id) }}" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
