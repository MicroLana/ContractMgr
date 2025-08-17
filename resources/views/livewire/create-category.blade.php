<form
    wire:submit.prevent="createCategory"
    action="#"
    method="POST"
>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group mb-3">
                <label for="title">Category Title</label>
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
        <div class="col-md-5">
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <input
                    type="text"
                    name="description"
                    id="description"
                    class="form-control @error('description') is-invalid @enderror"
                    wire:model.defer="description"
                >
                @error('description')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group mb-3">
                    <button class="btn btn-primary mt-4 mb-3" type="submit">
                        <span class="fe fe-save"></span>
                        <span>Create new Category</span>
                    </button>
            </div>
        </div>
    </div>
</form>
