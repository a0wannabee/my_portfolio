<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactAdminController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->orderByDesc('id')->paginate(10);

        return view('post.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        // Dibuka = dianggap sudah dibaca
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('post.contacts.show', compact('contact'));
    }
}
