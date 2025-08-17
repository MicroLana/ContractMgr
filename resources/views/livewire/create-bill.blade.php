<form
    action="{{ route('bill.save') }}"
    method="POST"
>
    @csrf
    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col" class="small text-muted text-uppercase text-center">Contract</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Bill Name</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Invoice Number</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Amount</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Start Date</th>
            <th scope="col" class="small text-muted text-uppercase text-center">End Date</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Due Date</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Remove</th>
        </tr>
        </thead>
        <tbody>
        @foreach($billsArray as $index => $bill)
            <tr>
                <td>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <select
                                type="text"
                                name="billsArray[{{ $index }}][contract_id]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{$index}}.contract_id"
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
                                name="billsArray[{{ $index }}][title]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{$index}}.title"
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
                                name="billsArray[{{ $index }}][invoice_number]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{$index}}.invoice_number"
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
                                type="number"
                                name="billsArray[{{ $index }}][amount]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{ $index }}.amount"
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
                                type="date"
                                name="billsArray[{{ $index }}][start_date]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{ $index }}.end_date"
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
                                type="date"
                                name="billsArray[{{ $index }}][end_date]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{ $index }}.end_date"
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
                                type="date"
                                name="billsArray[{{ $index }}][due_date]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="billsArray.{{ $index }}.due_date"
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
                            <a class="btn btn-danger" wire:click.prevent="removeBillFromArray({{ $index }})">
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
                <button class="btn btn-secondary mt-4 mb-3" type="submit" wire:click.prevent="addBillToArray">
                    <span class="fe fe-plus"></span>
                    <span>Add bill to the list</span>
                </button>
            </div>
        </div>
    </div>
    <div class="form-group mb-3">
        <button class="btn btn-primary mt-4 mb-3" type="submit">
            <span class="fe fe-save"></span>
            <span>Add Bill to Contract</span>
        </button>
    </div>
</form>
