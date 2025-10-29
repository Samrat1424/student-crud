@extends('layouts.loanapp')

@section('content')
    <h2>Fill up the basic details</h2>
    <form method="POST" action="{{ route('loan.basic.details.post') }}">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $name) }}">
        </div>
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" name="dob" id="dob" value="{{ old('dob', $dob) }}">
        </div>
        <div class="form-group">
            <label for="pan">PAN</label>
            <input type="text" name="pan" id="pan" value="{{ old('pan', $pan) }}">
            <button type="button" class="btn-verify-pan">Verify PAN Card</button>
        </div>
        <div class="form-group">
            <input type="checkbox" name="agree" id="agree" {{ old('agree') ? 'checked' : '' }}>
            <label for="agree">I Accept, I have read, agreed, and understood the Privacy Policy, Terms & Conditions…</label>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn-continue">Continue</button>
        </div>
    </form>
@endsection
