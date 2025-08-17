<table class="table datatables" id="dataTable-1">
    <thead>
    <tr>
        <th>#</th>
        <th>Category Title</th>
        <th>Active</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->title }}</td>
            <td>
                @if($category->active)
                    <span class="badge badge-pill badge-success text-uppercase pt-2 pb-2 pl-4 pr-4">Active</span>
                @else
                    <span class="badge badge-pill badge-warning text-uppercase pt-2 pb-2 pl-4 pr-4">Deactivated</span>
                @endif
            </td>
            <td>{{ $category->description }}</td>
            <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="text-muted sr-only">Action</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#">Edit</a>
                    <a class="dropdown-item" href="#" wire:click.prevent="removeCategory({{ $category->id }})">Remove</a>
                    @if($category->active)
                        <a class="dropdown-item" href="#" wire:click.prevent="deactivateCategory({{ $category->id }})">Deactivate</a>
                    @else
                        <a class="dropdown-item" href="#" wire:click.prevent="activateCategory({{ $category->id }})">Activate</a>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
