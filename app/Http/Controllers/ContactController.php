<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function sendMail(Request $request) {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required |email',
            'phone' => 'required |size:10',
            'subject' => 'required',
            'message' => 'required'
        ]);
        if ($validator->passes()) {
            $mailData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'subject' => $request->subject,
                'message' => $request->message
            ];
            Mail::to('suvidha.nri@gmail.com')->send(new ContactMail($mailData));
            $request->session()->flash('success', 'We will get back to you soon');
            return response()->json([
                'status' => true,
                'message' => 'We will get back to you soon'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
}
