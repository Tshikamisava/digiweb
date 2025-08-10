<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing');
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscribers,email'
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already subscribed to our launch list.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Insert the email
            DB::table('subscribers')->insert([
                'email' => $request->email,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return back()->with('success', 'You\'ve been added to our launch list! We\'ll notify you when we go live.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Something went wrong. Please try again.'])->withInput();
        }
    }
}
