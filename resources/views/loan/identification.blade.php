@extends('layouts.loanapp')

@section('content')         
    <h2>Personal Identification Details</h2>
    <form method="POST" action="{{ route('loan.identification.post') }}">
        @csrf

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $name ?? '') }}" class="full-width-input">
        </div>

        <div class="form-group">
            <label>Gender*</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="male" {{ old('gender', $gender ?? '') == 'male' ? 'checked' : '' }}> Male</label>
                <label><input type="radio" name="gender" value="female" {{ old('gender', $gender ?? '') == 'female' ? 'checked' : '' }}> Female</label>
            </div>
        </div>

        <div class="form-group">
            <label>Marital Status*</label>
            <div class="radio-group">
                <label><input type="radio" name="marital_status" value="married" {{ old('marital_status', $marital_status ?? '') == 'married' ? 'checked' : '' }}> Married</label>
                <label><input type="radio" name="marital_status" value="single" {{ old('marital_status', $marital_status ?? '') == 'single' ? 'checked' : '' }}> Single</label>
                <label><input type="radio" name="marital_status" value="other" {{ old('marital_status', $marital_status ?? '') == 'other' ? 'checked' : '' }}> Other</label>
            </div>
        </div>

        <div class="form-group">
            <label>Number of Dependents</label>
            <input type="text" name="dependents" value="{{ old('dependents', $dependents ?? '') }}" class="full-width-input">
        </div>

        <div class="form-group">
            <label>Education Level</label>
            <select name="education" class="full-width-input">
                <option value="">Select</option>
                <option value="graduate" {{ old('education', $education ?? '') == 'graduate' ? 'selected' : '' }}>Graduate</option>
                <option value="post_graduate" {{ old('education', $education ?? '') == 'post_graduate' ? 'selected' : '' }}>Post Graduate</option>
            </select>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-continue">Continue</button>
        </div>
    </form>
@endsection
