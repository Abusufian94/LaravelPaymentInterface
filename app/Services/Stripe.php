<?php 
namespace App\Services;
use App\Contracts\PaymentInterface;
use Exception;

class Stripe implements PaymentInterface
{
    public function charge(float $amount, float $discount, float $tax)
    {
        try {
            if($discount < $amount){
                throw new Exception("Discount cannot be greater than amount");
            }
       
            
            return $result = ($amount*$tax/100) - $discount ;

        } catch (Exception $th) {
            return ($th->getMessage());
        }


    }
}