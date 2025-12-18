<?php

namespace App\Http\Controllers;

use App\Contact;
use Illuminate\Http\Request;

class CustomerSmsSendController extends Controller
{
    public function sendSms(Request $request)
    {

        try {
            $contact = Contact::find($request->contact);
            $response = $this->SentSMS($contact->mobile, env("APP_NAME"), $request->sms_body);
            if(isset($response)){
                $output = ['success' => true,'msg' =>__("SMS Sent Successfully.")];
            }

        } catch (\Exception $e) {
            $output = ['success' => false,'msg' =>__("messages.something_went_wrong")];
        }

        return back()->with('output', $output);
    }


    function SentSMS($to, $appname, $text) {

        $url = "http://isms.mimsms.com/smsapi";
        $data = [
        "api_key" => "C200186063a29df9ca7c37.19895666",
        "type" => "text",
        "contacts" => $to,
        "senderid" => "8809601004780",
        "msg" => $text
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
        }

}
