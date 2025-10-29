@extends('layouts.loanapp')

@section('content')
    <div>
        <div class="card-header">
            {{ $offer['name'] ?? 'Personal Term Loan' }}
        </div>
        <div class="card-content">
            <form method="POST" action="{{ route('loan.offer.detail.post') }}">
                @csrf
                
                
                <div class="form-group">
                    <label>Loan Amount</label>
                    <select name="loan_amount" class="full-width-input"> 
                        @foreach($loanAmountOptions as $amt)
                        <option value="{{ $amt }}" {{ $amt == $loan_amount ? 'selected' : '' }}>
                            ₹{{ number_format($amt) }} 

                        </option>
                        @endforeach 
                    </select>
                </div>

                <div class="form-group">
                    <label>Tenure</label>
                    <select name="tenure" class="full-width-input">
                        
                        @foreach($tenureOptions as $ten)
                        <option value="{{ $ten }}" {{ $ten == $tenure ? 'selected' : '' }}>
                            {{ $ten }} Months
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="detail-row">  
                    <div class="label">Monthly Instalment</div>
                    <div class="value">₹{{ number_format($monthly_instalment) }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Interest Rate</div>
                    <div class="value">{{ $interest_rate }}% Per Month</div>
                </div>
                <div class="detail-row">
                    <div class="label">Processing Fee (GST Incl.)</div>
                    <div class="value">₹{{ number_format($processing_fee) }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Prepayment Charges</div>
                    <div class="value">{{ $prepayment_charges }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Documents Required</div>
                    <div class="value">{{ $documents_required }}</div>
                </div>

                <div>
                    <a href="{{ route('loan.offers') }}" class="back-link">← Back to all Offers</a>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn-continue">Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection
