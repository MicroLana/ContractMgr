<form
    wire:submit.prevent="createCompany"
    action="#"
    method="POST"
>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="title">Company Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    wire:model.defer="name"
                >
                @error('name')
                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                @enderror
            </div>
        </div> <!-- /.col -->
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="contractNumber">Company Telephone Number</label>
                <input
                    type="text"
                    name="telephone"
                    id="telephone"
                    class="form-control @error('telephone') is-invalid @enderror"
                    wire:model.defer="telephone"
                >
                @error('telephone')
                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="email">Company Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    wire:model.defer="email"
                >
                @error('email')
                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="contractNumber">Company Address</label>
                <input
                    type="text"
                    name="address"
                    id="address"
                    class="form-control @error('address') is-invalid @enderror"
                    wire:model.defer="address"
                >
                @error('address')
                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                @enderror
            </div>
        </div>
    </div>
    <div>
        <button class="btn btn-primary mt-3 mb-3" type="submit">
            <span class="fe fe-save"></span>
            <span>Add new organization</span>
        </button>
    </div>
</form>
