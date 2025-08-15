<?php

namespace App\Http\Controllers;

use App\Mail\AboutContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    public function index()
    {
        return view('about');
    }

    // public function submitForm(Request $request)
    // {
    //     // Validation
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'message' => 'required|string',
    //     ]);

    //     // Data email me bhejne ke liye
    //     $details = [
    //         'name' => $request->input('name'),
    //         'email' => $request->input('email'),
    //         'message' => $request->input('message'),
    //     ];


    //     // Send mail using Mailable class 
    //     Mail::to('anushri@ziplink.in')
    //         ->cc('ziplink.info@gmail.com')
    //         ->send(new AboutContactFormMail($details));
    //     // Redirect back with success message
    //     return back()->with('success', 'Form submit ho gaya hai!');
    // }
    public function submitForm(Request $request)
    {
         Log::info('Request data received:', $request->all());
        try {
            Log::info('Form submission started.');

            // Validation
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'message' => 'required|string',
            ]);
            Log::info('Validation passed.', [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                // Avoid logging message if sensitive, but can log length for debug
                'message_length' => strlen($request->input('message')),
            ]);

            // Prepare details for email
            $details = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'message' => $request->input('message'),
            ];

            Log::info('Sending mail with details:', $details);

            // Send mail using Mailable class
            Mail::to('anushri@ziplink.in')
                ->cc('ziplink.info@gmail.com')
                ->send(new AboutContactFormMail($details));

            Log::info('Mail sent successfully.');

            // Redirect back with success message
            // Redirect back with success message
            return back()->with('success', 'Thank you! Your message has been received');
        } catch (\Exception $e) {
            Log::error('Error in submitForm:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
