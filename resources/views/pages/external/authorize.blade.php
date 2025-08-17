@extends('layouts.guest')

@section('content')
    <form class="col-lg-3 col-md-4 col-10 mx-auto" method="POST" action="{{ route('external.verify') }}">
        @csrf
        <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/">
            <img src="{{ asset('assets/logo.png') }}" class=" mx-auto mb-4" width="180" height="40" alt="Kenac Computer Systems">
        </a>
        <h1 class="h6 mb-3">Verify Identity for Authorization</h1>
        <div class="form-group">
            <label for="contract_number">Contract Number</label>
            <input type="text" id="contract_number" name="contract_number" class="form-control form-control-lg @error('contract_number') is-invalid @enderror" placeholder="Contract Number" required autofocus>

            @error('contract_number')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address" required="" autocomplete="email" autofocus>

            @error('email')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label for="organization">Organization</label>
            <select type="text" id="organization" name="organization" class="form-control form-control-lg @error('organization') is-invalid @enderror" required>
                <option>Select Organization</option>
                @foreach($companies as $company)
                    <option value="{{ $company->name }}">{{ $company->name }}</option>
                @endforeach
            </select>
            @error('organization')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <button class="btn btn-lg btn-primary" type="submit">Verify Identity</button>
        <p class="mt-4 mb-3 text-muted">&copy; Kenac Computer Systems: {{ date('Y') }}</p>
    </form>
@endsection
