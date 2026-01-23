<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Envoi du mail en HTML
        Mail::html(
            "<p><strong>Nom :</strong> {$request->name}</p>
             <p><strong>Email :</strong> {$request->email}</p>
             <p><strong>Sujet :</strong> {$request->subject}</p>
             <p><strong>Message :</strong> {$request->message}</p>",
            function ($mail) use ($request) {
                $mail->to('wassilatongui10@gmail.com')
                     ->subject($request->subject)
                     ->from($request->email, $request->name);
            }
        );

        return back()->with('success', 'Votre message a été envoyé avec succès !');
    }
}
