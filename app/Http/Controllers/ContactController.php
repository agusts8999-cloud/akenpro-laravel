<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'service' => 'nullable|string',
            'message' => 'required|string',
        ]);

        // Here you can add email sending logic if needed
        // For now, we'll just redirect to WhatsApp

        $waNumber = setting('whatsapp_number', '6281219752227');
        $message = "Halo Akenpro, saya ingin bertanya:\n\n";
        $message .= "Nama: {$validated['name']}\n";
        $message .= "Email: {$validated['email']}\n";
        $message .= "Telepon: {$validated['phone']}\n";
        if ($validated['service']) {
            $message .= "Layanan: {$validated['service']}\n";
        }
        $message .= "\nPesan:\n{$validated['message']}";

        $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($message);

        return redirect($waUrl);
    }
}
