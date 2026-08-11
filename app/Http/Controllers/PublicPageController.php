<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function privacy(): View
    {
        return view('public-pages.privacy');
    }

    public function terms(): View
    {
        return view('public-pages.terms');
    }

    public function about(): View
    {
        return view('public-pages.about');
    }

    public function support(): View
    {
        return view('public-pages.support');
    }

    public function submitSupport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = config(
            'mail.support_address',
            env('SUPPORT_EMAIL', 'support@publiknet.id')
        );

        Mail::raw(
            implode(PHP_EOL, [
                'Nama: ' . $validated['name'],
                'Email: ' . $validated['email'],
                'Telepon: ' . ($validated['phone'] ?: '-'),
                'Kategori: ' . $validated['category'],
                'Subjek: ' . $validated['subject'],
                '',
                'Pesan:',
                $validated['message'],
            ]),
            function ($mail) use ($validated, $recipient): void {
                $mail->to($recipient)
                    ->replyTo(
                        $validated['email'],
                        $validated['name']
                    )
                    ->subject(
                        '[PublikNet Support] '
                        . $validated['category']
                        . ' - '
                        . $validated['subject']
                    );
            }
        );

        return back()->with(
            'success',
            'Permintaan bantuan berhasil dikirim. Tim support akan menghubungi Anda.'
        );
    }
}
