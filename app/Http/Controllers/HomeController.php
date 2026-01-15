<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contracts\PaymentInterface;
use Exception;
use App\Http\Requests\PaymentRequest;

class HomeController extends Controller
{
    
    public function index()
    {
        return view('payment');
    }


    public function payment(PaymentRequest $request, PaymentInterface $payment)
    {
        try {
            $result = $payment->charge(
                $request->input('amount'),
                $request->input('discount'),
                $request->input('tax')
            );
            
            return $result;

            //return redirect()->route('home')->with('success', "Payment processed successfully. Total amount: $" . number_format($result, 2));


            


        } catch (Exception $e) {
            return back()->with('error', "Payment failed: " . $e->getMessage());
        }
    }
 
   
}
