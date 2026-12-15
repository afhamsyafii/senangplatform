<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Support\ContactCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
    public function store(ContactRequest $request, ContactCaptcha $captcha): RedirectResponse
    {
        $fields = $request->safe()->only(['full_name', 'email', 'phone', 'subject', 'message']);
        if (! $captcha->passes($request->validated('g-recaptcha-response'), $request->getHost())) {
            return to_route('contact')->withInput($fields)->withErrors(['captcha' => __('Verification failed. Please try again.')]);
        }

        $key = 'contact:'.hash_hmac('sha256', serialize($fields), config('app.key'));
        if (! Cache::add($key, true, 120)) {
            return to_route('contact')->with('notice', __('An identical request was recently submitted. Please wait before retrying.'));
        }

        try {
            $contact = Contact::create($fields);
        } catch (\Throwable $exception) {
            Cache::forget($key);
            throw $exception;
        }

        $recipient = config('platform.contact_recipient');
        $sender = config('mail.from.address');
        $saved = __('Enquiry saved. Email notification could not be confirmed.');
        if (config('mail.default') === 'log' || ! filter_var($recipient, FILTER_VALIDATE_EMAIL) || ! filter_var($sender, FILTER_VALIDATE_EMAIL)) {
            return to_route('contact')->with('notice', $saved);
        }

        try {
            $sent = Mail::send('emails.contact', ['contact' => $contact], function ($mail) use ($contact, $recipient, $sender) {
                $mail->from($sender)->replyTo($contact->email, $contact->full_name)
                    ->to($recipient)->subject('New contact enquiry');
            });
        } catch (\Throwable) {
            logger()->warning('Contact notification failed', ['contact_id' => $contact->id]);

            return to_route('contact')->with('notice', $saved);
        }

        return $sent ? to_route('contact')->with('success', __('Enquiry saved. Email notification submitted.'))
            : to_route('contact')->with('notice', $saved);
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
