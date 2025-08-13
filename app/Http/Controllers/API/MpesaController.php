<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MpesaController extends Controller
{
   public function generateAccessToken(){

    // *** Authorization Request in PHP ***|
        $consumer_key="QP1RAVsnfef9ua8VMX7q2G43YfzRdFiWGzO58n0DGLGbBU92";
        $consumer_secret="DezlfTUipb2vmGAQXdci9EY01GW6QL5WP4kMDfI9KAA7qXF0sDEEl0yMtE7jvfA1";
        $ch = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
       
        curl_setopt($ch, CURLOPT_HTTPHEADER, [ 'Authorization: Basic ' . base64_encode($consumer_key . ':' . $consumer_secret)]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $access_token= json_decode($response);
        return $access_token->access_token;
    }
    public function stkpush(){
        
    }
}
