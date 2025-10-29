@extends('layouts.loanapp')

@section('content')
    <h2>Please select the product</h2>
    <form method="POST" action="{{ route('loan.offers.post') }}">
        @csrf
        <div class="offer-list">
            @foreach ($offers as $idx => $offer)
            <div class="form-group offer-card">
                <input type="radio" name="selected_offer" id="offer_{{ $idx }}" value="{{ $offer['name'] }}" {{ ($selected_offer == $offer['name']) ? 'checked' : '' }}>
                <label for="offer_{{ $idx }}">
                    <div class="offer-title">{{ $offer['name'] }}</div>
                    <div class="offer-details">
                        <div>Max loan Amount: ₹{{ $offer['max_amount'] }}</div>
                        @if(!empty($offer['monthly_instalment']))
                        <div>Monthly Instalment: {{ $offer['monthly_instalment'] }}</div>
                        @endif
                        <div>Max Tenure: {{ $offer['max_tenure'] }}</div>
                    </div>
                </label>
                
            </div>
            @endforeach 
        </div>
        <div class="form-footer">
            <button type="submit" class="btn-continue">Continue</button>
        </div>
    </form>
@endsection
