@extends('layouts.loanapp')

@section('content')
    <h2>Sign Up</h2>
    <form method="POST" action="{{ route('loan.signup.post') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"          >
        </div>
        <div class="form-group">
            <label>Mobile</label>
            <div style="display: flex;">
                <input type="text" name="mobile"         >
                <button type="button" class="btn-verify-pan" style="margin-left: 10px;">Send OTP</button>
            </div>
        </div>
        <div class="form-group">
            <label>Pincode (Ex. 411006)</label>
            <input type="text" name="pincode"                    >
        </div>
        <div class="form-group">
            <label>Select a Loan City</label>
            <select name="loan_city">
                <option value="">Select City</option>
                <option value="Mumbai"             >Mumbai</option>
                <option value="Pune"               >Pune</option>
            </select>
        </div>
        <div class="form-group">
            <label>Enter Fixed Income As Per Bank Statement</label>
            <input type="text" name="fixed_income"                                 >
        </div>
        <div class="form-group">
            <input type="checkbox" name="consent" id="consent" {{ old  ('consent') ? 'checked' : '' }}>
            <label for="consent">I hereby confirm my consent and authorise LoanTap …</label>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn-continue">Continue</button>
        </div>
    </form>
@endsection
