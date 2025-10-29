<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoanFlowController extends Controller 
{
   public function showSignup() // Step 1: Show signup form
{
    return view('loan.signup', [                                                                                     // Passing default empty values to the view
        'email' => '',             
        'mobile' => '',
        'pincode' => '',                                                                                              // These keys should match the form input names
        'loan_city' => '',
        'fixed_income' => '',
        
       
        
    ]);
          
}  

    
    
    public function postSignup(Request $request)                                                            // Step 1: Handle signup form submission
    {
        $validated = $request->validate([     // Validate incoming request data
            'email' => 'required|email',      
            'mobile' => 'required|string',
            'pincode' => 'required|string',          
            'loan_city' => 'required|string',
            'fixed_income' => 'required|string',
        ]);
        session(['loan.signup' => $validated]); //loan.signup is the key in the session where we store the validated data
        return redirect()->route('loan.basic.details'); //redirect to the next step in the flow. 
    }

    public function showBasicDetails()
    {
        $data = session('loan.basic_details', [  //defining variables to be passed to the view
                                                 
            'name' => '', 
            'dob' => '',
            'pan' => '', 
        ]);
        return view('loan.basic_details', $data);   
         
    }

    public function postBasicDetails(Request $request)
    //$request is the variable name you’ll use inside the method to access all HTTP request data (like form inputs, query parameters, files, headers, etc.).
         
    {
        $validated = $request->validate([   //validate incoming request data
                                             //if validation fails, Laravel will automatically redirect back to the previous page with error messages
            'name' => 'required|string',
            'dob' => 'required|date',
            'pan' => 'required|string',
        ]);
        session(['loan.basic_details' => $validated]);  //
        return redirect()->route('loan.inflow');  
    }

    public function showInflow() 
    {
        $data = session('loan.inflow', [ //retrieving previously saved data from session, if any
            'take_home_salary' => '',        
            'has_loans' => '',
        ]);
        return view('loan.inflow_outflow', $data);

    
      
    }
     
    public function postInflow(Request $request)
    
     
    {
        
        $validated = $request->validate([
            'take_home_salary' => 'required|numeric',
            'has_loans' => 'required|string',
        ]);
        session(['loan.inflow' => $validated]);
        return redirect()->route('loan.offers'); 
    }

    public function showOffers()   
    {
        // dummy offers
        $offers = [ 
            [
                'name' => 'Personal Term Loan',
                
                'max_amount' => '14L',
                'monthly_instalment' => '₹2539 / lac',
                'max_tenure' => '5 Yrs',
            ],
            [
                'name' => 'Personal Overdraft', 
                'max_amount' => '12.5L',
                'monthly_instalment' => '',
                'max_tenure' => '5 Yrs',
            
                
            ], 
        ];
        return view('loan.offers', [
            'offers' => $offers,
            'selected_offer' => old('selected_offer', session('loan.offers.selected', ''))
            
        ]);   
    }

    public function postOffers(Request $request)
    {
        $validated = $request->validate([
            'selected_offer' => 'required|string',
        ]);
        session(['loan.offers.selected' => $validated]); //
        return redirect()->route('loan.offer.detail');  // define this later
        
        
        
    }

   public function showOfferDetail() // 
{
    // dummy or computed data
    $loanAmountOptions = [100000, 200000, 450000, 600000];
    $tenureOptions = [12, 24, 36, 48, 60];
    $loan_amount = session('loan.offer_detail.loan_amount', 450000);
    $tenure = session('loan.offer_detail.tenure', 36);

    // compute monthly instalment etc (dummy logic)
    $monthly_instalment = 16269; //
     //
     //
    $interest_rate = 1.50;
    $processing_fee = 10620;
    $prepayment_charges = 'Nil';
    $documents_required = 'Bank Statement (6 Months) / Salary Slip';

    return view('loan.offer_detail', compact(   // compact creates an array containing variables and their values
        'loanAmountOptions', 'tenureOptions', 'loan_amount', 'tenure',
        'monthly_instalment', 'interest_rate', 'processing_fee',
        'prepayment_charges', 'documents_required'
        
    )); 
}

public function postOfferDetail(Request $request) // Request is a class that encapsulates all the information about an HTTP request.
                                                //it provides methods to access request data, such as input values, query parameters, and uploaded files.
{                                               
                                                 
    $data = $request->validate([ // validate incoming request data
        'loan_amount' => 'required|numeric', 
        'tenure' => 'required|numeric',
        
    ]);
    session(['loan.offer_detail' => $data]);  /// Storing the validated data in the session under the key 'loan.offer_detail'
    return redirect()->route('loan.identification'); // Redirecting the user to the next step in the loan application process, which is the identification step.
}  



public function showIdentification()
{
    $data = session('loan.identification', [  //retrieving previously saved data from session, if any
        'identity_type' => '',
        'identity_number' => '',
    ]);
    return view('loan.identification', $data);
}

public function postIdentification(Request $request)
{
    $data = $request->validate([
        'identity_type' => 'required|string',
        'identity_number' => 'required|string',
    ]);
    session(['loan.identification' => $data]);
    return redirect()->route('loan.kyc');
}








    



    // Add methods for showKyc, postKyc, etc. for pages  beyond these four
}