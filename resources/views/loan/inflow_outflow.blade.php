@extends('layouts.loanapp')

@section('content')
    <h2>Your inflow & outflow</h2>
    <form method="POST" action="{{ route('loan.inflow.post') }}">
        @csrf
        <div class="form-group">
            <label>Monthly Take-Home Salary *</label>
            <input type="number" name="take_home_salary" value="{{ old('take_home_salary', $take_home_salary) }}">
        </div>
        <div class="form-group">
            <label>Do you have any ongoing loans or EMI(s)? *</label>
             
            <div>
                <label>
                    <input type="radio" name="has_loans" value="yes" {{ old('has_loans', $has_loans) == 'yes' ? 'checked' : '' }}>
                    Yes, I do
                </label>
                <label style="margin-left: 20px;">
                    <input type="radio" name="has_loans" value="no" {{ old('has_loans', $has_loans) == 'no' ? 'checked' : '' }}>
                    No, I don’t
                </label>
            </div>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn-continue">Continue</button>
        </div>
    </form>
@endsection

