<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InfoController extends Controller
{
    public function about()
    {
        return view("pages.info.about");
    }

    public function faq()
    {
        return view("pages.info.faq");
    }

    public function contact()
    {
        return view("pages.info.contact");
    }

    public function contactsent()
    {
        return view("pages.info.contactsent");
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        $senderName = $request->name;
        $senderEmail = $request->email;
        $message = $request->message;
        $receiverEmail = config("mail.from.address");

        Mail::send(
            'pages.info.contactemail', [
                'name' => $senderName,
                'email' => $senderEmail,
                'comment' => $message
            ],
            function ($mail) use ($senderEmail, $receiverEmail) {
                $mail->from($senderEmail);
                $mail->to($receiverEmail)
                    ->subject('Contact Form');
            }
        );

        return redirect("info/contactsent");
    }

    public function features()
    {
        return view("pages.info.features");
    }

    public function privacypolicy()
    {
        return view("pages.info.privacypolicy");
    }

    public function termsandconditions()
    {
        return view("pages.info.termsandconditions");
    }

    public function changelocale($locale)
    {
        app()->setLocale($locale);
        session()->put('locale', $locale);
        return redirect()->back();
    }
}
