<?php

namespace App\Http\Controllers;

use App\Mail\EnquirySubmitted;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function enrol(): View
    {
        return view('pages.enrol', [
            'school' => config('school'),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'school' => config('school'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot check: bots filling the hidden `website` field are rejected before saving.
        if ($request->filled('website')) {
            abort(422, 'Unable to process enquiry.');
        }

        // Minimum-time check (at least 2 seconds between render and submission).
        $startedAt = (int) $request->input('_form_started_at', 0);
        if ($startedAt <= 0 || (time() - $startedAt) < 2) {
            return back()
                ->withErrors(['form' => 'Please take a moment to review your details before submitting.'])
                ->withInput();
        }

        $isShort = $request->boolean('short_form');

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'course_class' => [$isShort ? 'nullable' : 'required', 'in:Class A,Class B,Class C,Class D,Endorsement,Not sure'],
            'preferred_start' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Please confirm that Shujaa Driving School may contact you about your enquiry.',
        ]);

        $enquiry = Enquiry::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'course_class' => $validated['course_class'] ?? 'General enquiry',
            'preferred_start' => $validated['preferred_start'] ?? null,
            'message' => $validated['message'] ?? null,
            'consent' => true,
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('school.email'))->send(new EnquirySubmitted($enquiry));
        } catch (\Throwable $e) {
            Log::warning('Enquiry notification email failed', [
                'enquiry_id' => $enquiry->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('enrol.thank-you')
            ->with('enquiry_summary', [
                'full_name' => $enquiry->full_name,
                'phone' => $enquiry->phone,
                'course_class' => $enquiry->course_class,
                'preferred_start' => $enquiry->preferred_start?->format('Y-m-d'),
            ]);
    }

    public function thankYou(): View
    {
        return view('pages.thank-you', [
            'school' => config('school'),
            'summary' => session('enquiry_summary'),
        ]);
    }
}
