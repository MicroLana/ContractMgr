<div class="card shadow mb-2">
    <div class="card-header">
        <h4 class="card-title">Create a new Contract</h4>
    </div>
    <div class="card-body">
        <form
            wire:submit.prevent="createEmployeeContract"
            action="#"
            method="POST"
        >
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="category" class="ml-3">Employee Contract Category</label>
                    <select
                        type="text"
                        id="category"
                        name="category"
                        class="form-control @error('category') is-invalid @enderror"
                        wire:model.defer="category"
                    >
                        <option>-- Select contract category --</option>
                        <option value="ATTACHMENT">ATTACHMENT</option>
                        <option value="SPECIAL_REQUEST">SPECIAL REQUEST</option>
                        <option value="GAP_YEAR">GAP YEAR</option>
                        <option value="GRADUATE_TRAINEE">GRADUATE TRAINEE</option>
                        <option value="FIXED_TERM">FIXED TERM</option>
                    </select>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label for="person" class="ml-3">Employee</label>
                    <select
                        type="text"
                        id="person"
                        name="person"
                        class="form-control @error('person') is-invalid @enderror"
                        wire:model.defer="person"
                    >
                        <option>-- Select Employee --</option>
                        @foreach($people as $person)
                            <option value="{{ $person->id }}">{{ $person->employee_code .' - ' . $person->firstname .' '. $person->lastname }}</option>
                        @endforeach
                    </select>
                    @error('person')
                    <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="startDate" class="ml-3">Start Date</label>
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
                <div class="col-md-6 form-group mb-3">
                    <label for="endDate" class="ml-3">End Date</label>
                    <input
                        type="date"
                        id="endDate"
                        name="endDate"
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
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="position" class="ml-3">Employee Position</label>
                    <input
                        type="text"
                        id="position"
                        name="position"
                        class="form-control @error('position') is-invalid @enderror"
                        wire:model.defer="position"
                    >
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label for="value" class="ml-3">Contract Amount</label>
                    <input
                        type="number"
                        id="value"
                        name="value"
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
            <button class="btn btn-primary mt-3 mb-3" type="submit">
                <span class="fe fe-save"></span>
                <span>Create Contract</span>
            </button>
        </form>
    </div>
</div> <!-- / .card -->
