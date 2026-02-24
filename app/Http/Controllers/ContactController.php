<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
   public function quote_submit(Request $request){
        // Validate the request data
       $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits:10', // 10-digit phone validation
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
             'email' => 'required|email',
        ]);

        // Send email (you can use phone instead of email in body)

            Mail::send('emails.quote', [
                'name' => $request->name,
                'phone' => $request->phone,
                'subject' => $request->subject,
                 'email' => $request->email,
                'user_message' => $request->message // <-- rename here
            ], function($message) use ($request) {
                $message->to(env('C_EMAIL')) 
                    ->cc('indiamarketingsolution1@gmail.com')
                        ->subject('New Query From Website Contact form');
            });
        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your message has been sent.'
        ]);
    }



     public function subscribe_submit(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email'
        ]);

        $data = [
            'email' => $request->email
        ];

        // Send email notification
         Mail::send('emails.subscribe', $data, function ($message) use ($data) {
            $message->to(env('C_EMAIL'))
        ->cc('indiamarketingsolution1@gmail.com');
            $message->subject('New Subscription');
        });

       
         return response()->json(['success' => true, 'message' => 'Thank you for subscribing!']);
    }
}
