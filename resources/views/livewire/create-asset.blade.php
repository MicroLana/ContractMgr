<form
    action="{{ route('asset.save') }}"
    method="POST"
>
    @csrf
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col" class="small text-muted text-uppercase text-center">Contract</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Asset Name</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Machine Type</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Machine Model</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Serial Number</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Support Type</th>
                <th scope="col" class="small text-muted text-uppercase text-center">Remove</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assetsArray as $index => $asset)
                <tr>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <select
                                    type="text"
                                    name="assetsArray[{{ $index }}][contract_id]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{$index}}.contract_id"
                                    readonly
                                >
                                    <option value="{{ $contract->id }}">{{ $contract->title }}</option>
                                </select>
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <input
                                    type="text"
                                    name="assetsArray[{{ $index }}][name]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{$index}}.name"
                                >
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <input
                                    type="text"
                                    name="assetsArray[{{ $index }}][type]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{$index}}.type"
                                >
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <input
                                    type="text"
                                    name="assetsArray[{{ $index }}][model]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{ $index }}.model"
                                >
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <input
                                    type="text"
                                    name="assetsArray[{{ $index }}][serial_number]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{ $index }}.serial_number"
                                >
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <input
                                    type="text"
                                    name="assetsArray[{{ $index }}][support_type]"
                                    class="form-control @error('title') is-invalid @enderror"
                                    wire:model.defer="assetsArray.{{ $index }}.support_type"
                                >
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> <!-- /.col -->
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <a class="btn btn-danger" wire:click.prevent="removeAssetFromArray({{ $index }})">
                                    &times;
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="row">
        <div class="col-3">
            <div class="form-group mb-3">
                <button class="btn btn-secondary mt-4 mb-3" type="submit" wire:click.prevent="addAssetToArray">
                    <span class="fe fe-plus"></span>
                    <span>Add asset to the list</span>
                </button>
            </div>
        </div>
    </div>
    <div class="form-group mb-3">
        <button class="btn btn-primary mt-4 mb-3" type="submit">
            <span class="fe fe-save"></span>
            <span>Add Assets to Contract</span>
        </button>
    </div>
</form>
