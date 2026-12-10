<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactStoreRequest;
use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.public.contact');
    }

    public function store(ContactStoreRequest $request)
    {
        if ($request->filled('website')) {
            return redirect()->back()->with('success', 'Thank you for reaching out to Bongo Tanbo Travels! Our tour specialist will contact you shortly.');
        }

        $message = ContactMessage::create($request->validated());
        SiteCacheService::forgetAdminCounts();

        try {
            $adminEmail = SiteSetting::get('bd_email');
            if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($adminEmail)->send(new ContactInquiryMail($message, true));
            }
            Mail::to($message->email)->send(new ContactInquiryMail($message, false));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', 'Thank you for reaching out to Bongo Tanbo Travels! Our tour specialist will contact you shortly.');
    }
}
