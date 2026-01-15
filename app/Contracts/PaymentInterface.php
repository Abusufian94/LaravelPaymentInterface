<?php

namespace App\Contracts;

interface PaymentInterface
{
    public function charge(float $amount, float $discount, float $tax);
}