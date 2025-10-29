<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Application</title>
    <link rel="stylesheet" href="{{ asset('css/loanapp.css') }}">
</head>
<body>
    <header class="loan-header">
        <div class="logo">
            <img src="{{ asset('images/logo-loantap.png') }}" alt="LoanTap Logo">
        </div>
        <div class="loan-title">You’re Applying for : <span>Personal Loan</span></div>
    </header>
    <div class="loan-body">
        <aside class="loan-sidebar">
            <ul class="steps">
                <li class="{{ in_array(Route::currentRouteName(), ['loan.signup', 'loan.basic.details', 'loan.inflow']) ? 'active' : '' }}">1 Basic Info</li>
                <li class="{{ Route::currentRouteName() == 'loan.offers' ? 'active' : '' }}">2 Offers</li>
                <li class="{{ Route::currentRouteName() == 'loan.kyc' ? 'active' : '' }}">3 KYC</li>
            </ul>
        </aside>
        <main class="loan-content">
            <div class="form-card">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
