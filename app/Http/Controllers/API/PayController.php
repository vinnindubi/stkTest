<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Safaricom\Mpesa\Mpesa;

class PayController extends Controller
{
    public function stk(){
        $mpesa= new Mpesa();
        $BusinessShortCode='174379';
        $LipaNaMpesaPasskey='bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
         $TransactionType='CustomerPayBillOnline';
          $Amount=1;
           $PartyA='254790194570';
           $PartyB='174379';    
       $PhoneNumber='254790194570';
              $CallBackURL='https://yourdomain.com/mpesa/confirmation';
               $AccountReference='vinniebusiness';
                $TransactionDesc='payment of x';
                 $Remarks='thank you ';

    $stkPushSimulation=$mpesa->STKPushSimulation(
        $BusinessShortCode,
         $LipaNaMpesaPasskey,
          $TransactionType,
           $Amount,
            $PartyA,
            $PartyB,    
        $PhoneNumber,
               $CallBackURL,
                $AccountReference,
                 $TransactionDesc,
                  $Remarks
                );
                dd($stkPushSimulation);
    }
}
