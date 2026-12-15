<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $contacts = Contact::latest()->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        abort_unless(config('services.recaptcha.secret_key') && config('services.recaptcha.site_key'), 503);
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        $result = $response->json();

        if (! $response->successful() || ($result['success'] ?? false) !== true) {
            return back()->withErrors([
                'captcha' => 'Please verify you are not a robot.',
            ])->withInput();
        }

        // Save to database
        $contact = Contact::create(
            $request->except('g-recaptcha-response')
        );

        Mail::send('emails.contact', ['contact' => $contact], function ($m) use ($contact) {
            $m->from('admin@goldcheers.com.my', 'Senang Platform Website');
            $m->replyTo($contact->email, $contact->full_name);
            $m->to('admin@goldcheers.com.my', 'Admin')
                ->subject('New Contact Message from '.$contact->full_name.': '.$contact->subject);
        });

        return back()->with('success', 'Your message has been sent successfully!');
    }

    public function quote(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        // Here you can handle the quote request, e.g., save it to the database or send an email

        return back()->with('success', 'Your quote request has been submitted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = Contact::findOrFail($id);

        return view('admin.contacts.view', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Contact message deleted successfully.');
    }
}
