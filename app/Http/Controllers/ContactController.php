<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function send(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'bodyMessage' => $request->message,
    ];

    Mail::send('emails.contact', $data, function ($mail) use ($request) {
        $mail->to('daffaalkahfi32@gmail.com') // email tujuan (admin sekolah)
             ->from($request->email, $request->name)
             ->subject('Pesan Baru dari Form Kontak');
    });

    return back()->with('success', 'Pesan berhasil dikirim!');
}
}
