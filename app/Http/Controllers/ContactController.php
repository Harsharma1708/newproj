<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'your-name' => 'required|string|max:255',
            'your-email' => 'required|email|max:255',
            'number' => 'nullable|string|max:20',
            'your-subject' => 'required|string|max:255',
            'your-message' => 'required|string',
        ]);

        // Insert data into DB
        /*DB::table('bangardetail')->insert([
            'name' => $request->input('your-name'),
            'email' => $request->input('your-email'),
            'number' => $request->input('number'),
            'subject' => $request->input('your-subject'),
            'message' => $request->input('your-message'),
        ]);*/

        // Prepare details for email
        $details = [
            'name' => $request->input('your-name'),
            'email' => $request->input('your-email'),
            'number' => $request->input('number'),
            'subject' => $request->input('your-subject'),
            'message' => $request->input('your-message'),
        ];

        // Send mail using Mailable class
        Mail::to('anushri@ziplink.in')
            ->cc('ziplink.info@gmail.com')
            ->send(new ContactFormMail($details));

        // Redirect back with success message and anchor
        return redirect()->back()
            ->with('success', 'Thank you! Your message has been received.')
            ->withFragment('contact-form');
    }
}
