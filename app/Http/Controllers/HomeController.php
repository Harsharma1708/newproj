<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\HomeContactFormMail;

class HomeController extends Controller
{
    // Show the home page view with form
    public function index()
    {
        return view('home');
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validate incoming form data
        $request->validate([
            'your-name'     => 'required|string|max:255',
            'your-email'    => 'required|email|max:255',
            'tel-922'       => 'nullable|string|max:20',
            'your-subject'  => 'required|string|max:255',
            'your-message'  => 'required|string',
        ]);

        // Prepare data
        $formData = [
            'name'    => $request->input('your-name'),
            'email'   => $request->input('your-email'),
            'number'  => $request->input('tel-922'),
            'subject' => $request->input('your-subject'),
            'message' => $request->input('your-message'),
        ];

        // Store in database
        //DB::table('bangardetail')->insert($formData);

        // Send email to company emailsanushri@ziplink.in
        Mail::to('anushri@ziplink.in')
            ->cc('ziplink.info@gmail.com')
            ->send(new HomeContactFormMail($formData));

        // Redirect back with success message
        return redirect()->back()->with('success', 'Thank you! Your message has been received.');
    }
}
