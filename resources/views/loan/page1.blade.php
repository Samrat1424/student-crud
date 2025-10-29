@extends('layouts.loan')

@section('content')
<div class="page page-1">
    <h1>Page 1 Title</h1>
    <form method="POST" action="{{ route('loan.page1.submit') }}">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $name ?? '') }}" class="form-control">
        </div>
        <div class="form-group">
            <label for="loan_amount">Loan Amount</label>
            <input type="text" name="loan_amount" id="loan_amount" value="{{ old('loan_amount', $loan_amount ?? '') }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Continue</button>
    </form>
</div>
@endsection
