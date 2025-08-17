<table class="table datatables" id="dataTable-1">
    <thead>
    <tr>
        <th>#</th>
        <th>Company Name</th>
        <th>Telephone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
        @foreach($companies as $company)
            <tr>
                <td>{{ $company->id }}</td>
                <td>{{ $company->name }}</td>
                <td>{{ $company->telephone }}</td>
                <td>{{ $company->email }}</td>
                <td>{{ $company->address }}</td>
                <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text-muted sr-only">Action</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('company.edit', $company) }}">Edit</a>
                        <form action="{{ route('company.delete', $company) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="dropdown-item">Remove</button>
                        </form>
                        <a class="dropdown-item" href="{{ route('company.show', $company) }}">View</a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
