<div class="col-12">
    @push('styles')
        <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
    @endpush
    <h2 class="mb-2 ml-3 page-title">Create Business Contract</h2>
    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="card-title">Create a new Contract</h5>
        </div>
        <div class="card-body">
            <form
                wire:submit.prevent="createContract"
                action="#"
                method="POST"
            >
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="title">Contract Title <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="title"
                            >
                            @error('title')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div> <!-- /.col -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="contractNumber">Contract Number <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="contractNumber"
                                id="contractNumber"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contractNumber"
                            >
                            @error('contractNumber')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="category">Contract Category <span class="text-danger">*</span></label>
                            <select
                                type="text"
                                id="category"
                                name="category"
                                class="form-control @error('category') is-invalid @enderror"
                                wire:model.defer="category"
                            >
                                <option>Select Contract Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                            @error('category')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="company">Contract Organization <span class="text-danger">*</span></label>
                            <select
                                type="text"
                                id="company"
                                name="company"
                                class="form-control @error('company') is-invalid @enderror"
                                wire:model.defer="company"
                            >
                                <option>Select Organization</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="startDate">Contract Start Date <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                id="startDate"
                                name="startDate"
                                class="form-control @error('startDate') is-invalid @enderror"
                                wire:model.defer="startDate"
                            >
                            @error('startDate')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div> <!-- /.col -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="endDate">Contract End Date <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                name="endDate"
                                id="endDate"
                                class="form-control @error('endDate') is-invalid @enderror"
                                wire:model.defer="endDate"
                            >
                            @error('endDate')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="value">Contract Value <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                name="value"
                                id="value"
                                class="form-control @error('value') is-invalid @enderror"
                                wire:model.defer="value"
                            >
                            @error('value')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="reference_number">Contract Reference Number</label>
                            <input
                                type="text"
                                name="reference_number"
                                id="reference_number"
                                class="form-control @error('reference_number') is-invalid @enderror"
                                wire:model.defer="reference_number"
                            >
                            @error('reference_number')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="description">Contract Description <span class="text-danger">*</span></label>
                            <textarea
                                type="text"
                                rows="3"
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                wire:model.defer="description"
                            ></textarea>
                            @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div> <!-- /.col -->
                    <div class="col-md-6">
                        <div class="">
                            <label for="attachment">Attach Contract Document <span class="text-danger">*</span></label>
                            <input
                                type="file"
                                id="attachment"
                                name="attachment"
                                class="@error('attachment') is-invalid @enderror"
                            />
                            @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div> <!-- /.col -->
                </div>
                <div class="row">
                    <div class="col-4">
                        <button class="btn btn-primary mt-3 mb-3" type="submit">
                            <span class="fe fe-save"></span>
                            <span>Create Contract</span>
                        </button>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('company.create') }}" class="btn btn-secondary mt-3 mb-3">
                            <span>+ Create an organization</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div> <!-- / .card -->
    @push('scripts')
        <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
        <script>
            // Get a reference to the file input element
            const inputElement = document.querySelector('input[id="attachment"]');

            // Create a FilePond instance
            const pond = FilePond.create(inputElement);
            FilePond.setOptions({
                server: {
                    url: '/upload',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }
            })
        </script>
    @endpush
</div>
