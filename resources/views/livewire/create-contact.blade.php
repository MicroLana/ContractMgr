<form
    action="{{ route('contact.save') }}"
    method="POST"
>
    @csrf
    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col" class="small text-muted text-uppercase text-center">Organization</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Firstname</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Lastname</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Email Address</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Mobile Phone</th>
            <th scope="col" class="small text-muted text-uppercase text-center">Remove</th>
        </tr>
        </thead>
        <tbody>
        @foreach($contactsArray as $index => $contact)
            <tr>
                <td>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <select
                                type="text"
                                name="contactsArray[{{ $index }}][company_id]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contactsArray.{{$index}}.company_id"
                                readonly
                            >
                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>
                    </div> <!-- /.col -->
                </td>
                <td>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <input
                                type="text"
                                name="contactsArray[{{ $index }}][firstname]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contactsArray.{{$index}}.firstname"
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
                                name="contactsArray[{{ $index }}][lastname]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contactsArray.{{$index}}.lastname"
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
                                name="contactsArray[{{ $index }}][email]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contactsArray.{{ $index }}.email"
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
                                name="contactsArray[{{ $index }}][phone]"
                                class="form-control @error('title') is-invalid @enderror"
                                wire:model.defer="contactsArray.{{ $index }}.phone"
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
                            <a class="btn btn-danger" wire:click.prevent="removeContactFromArray({{ $index }})">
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
                <button class="btn btn-secondary mt-4 mb-3" type="submit" wire:click.prevent="addContactToArray">
                    <span class="fe fe-plus"></span>
                    <span>Add contact to list</span>
                </button>
            </div>
        </div>
    </div>
    <div class="form-group mb-3">
        <button class="btn btn-primary mt-4 mb-3" type="submit">
            <span class="fe fe-save"></span>
            <span>Save all contacts</span>
        </button>
    </div>
</form>
