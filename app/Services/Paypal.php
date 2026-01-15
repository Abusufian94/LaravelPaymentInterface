<?php 
namespace App\Services;
use App\Contracts\PaymentInterface;
use Exception;
use Log;
class Paypal implements PaymentInterface
{
    public function charge(float $amount, float $discount, float $tax)
    {
        try {
            $discountAmount = $amount * ($discount / 100);
             $taxAmount = $amount * ($tax / 100);

             
            if($discountAmount > $amount){

                return response()->json([
                    'success' => false,
                    "message" =>  "Discount cannot be greater than amount"],400);
                
            }
       

           
            $res = $amount - $discountAmount + $taxAmount;
            log::info($res);
            return floatval($res) ;

        } catch (Exception $th) {

            return response()->json([
                    'success' => false,
                    "message" => $th->getMessage()],400);
        
            
        }


    }
}