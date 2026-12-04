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

        $e = fn ($v) => nl2br(e($v));

        try {
            // Envoi du mail en HTML (contenu échappé)
            Mail::html(
                "<p><strong>Nom :</strong> {$e($request->name)}</p>
                 <p><strong>Email :</strong> {$e($request->email)}</p>
                 <p><strong>Sujet :</strong> {$e($request->subject)}</p>
                 <p><strong>Message :</strong><br>{$e($request->message)}</p>",
                function ($mail) use ($request) {
                    $mail->to(config('portfolio.profile.email'))
                         ->subject('[Portfolio] ' . $request->subject)
                         ->replyTo($request->email, $request->name);
                }
            );
        } catch (\Throwable $ex) {
            report($ex);
            return back()->withInput()->withErrors([
                'mail' => "Le message n'a pas pu être envoyé. Écrivez-moi directement à " . config('portfolio.profile.email'),
            ]);
        }

        return back()->with('success', 'Votre message a été envoyé avec succès !');
    }
}
