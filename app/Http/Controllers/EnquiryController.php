<?php

namespace App\Http\Controllers;

use App\Models\{Enquiry, Fleet, Subscriber, Yatra};
use App\Services\PublicFormMailer;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function __construct(private PublicFormMailer $mailer) {}

    public function create()
    {
        return view('contact', ['yatraOptions' => Yatra::active()->orderBy('title')->pluck('title', 'id')]);
    }

    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field
        if ($request->filled('website')) {
            return back();
        }

        $countryCode = trim((string) $request->input('country_code', ''));
        if ($countryCode !== '' && $request->filled('phone')) {
            $countryCode = '+'.preg_replace('/\D+/', '', $countryCode);
            $nationalPhone = trim(preg_replace('/\D+/', '', $request->input('phone')));
            if ($nationalPhone !== '' && ! str_starts_with($request->input('phone'), '+')) {
                $request->merge(['phone' => $countryCode.' '.$nationalPhone]);
            }
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\p{L}\p{M}][\p{L}\p{M} .\'-]*$/u'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{6,29}$/'],
            'email' => 'required|email:rfc|max:150',
            'yatra_id' => 'nullable|exists:yatras,id',
            'fleet_id' => 'nullable|exists:fleets,id',
            'travellers' => 'nullable|integer|min:1|max:500',
            'travel_date' => 'nullable|date|after_or_equal:today',
            'pickup_location' => 'nullable|string|max:255',
            'dropoff_location' => 'nullable|string|max:255',
            'message' => 'nullable|max:2000',
            'source_form' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:8',
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must contain at least 2 characters.',
            'name.max' => 'Name cannot exceed 120 characters.',
            'name.regex' => 'Please enter a valid name using letters only.',
            'phone.required' => 'Please enter your phone or WhatsApp number.',
            'phone.min' => 'Phone number is too short.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'yatra_id.exists' => 'Please select a valid yatra.',
            'fleet_id.exists' => 'Please select a valid vehicle.',
            'travellers.integer' => 'Traveller count must be a number.',
            'travellers.min' => 'Traveller count must be at least 1.',
            'travellers.max' => 'Traveller count cannot exceed 500.',
            'travel_date.date' => 'Please select a valid travel date.',
            'travel_date.after_or_equal' => 'Travel date cannot be in the past.',
            'message.max' => 'Your message cannot exceed 2000 characters.',
        ]);

        $data['source_form'] = $request->filled('source_form')
            ? mb_substr(trim($request->input('source_form')), 0, 100)
            : 'Enquiry form';
        $referer = $request->headers->get('referer');
        $data['source_page'] = $referer
            ? mb_substr(parse_url($referer, PHP_URL_PATH) ?: '/', 0, 255)
            : '/';
        $data['name'] = trim(preg_replace('/\s+/u', ' ', $data['name']));
        $data['phone'] = trim(preg_replace('/\s+/u', ' ', $data['phone']));
        $data['email'] = strtolower(trim($data['email']));

        unset($data['country_code']);
        Enquiry::create($data);

        $details = [
            'Name' => $data['name'],
            'Phone' => $data['phone'],
            'Email' => $data['email'],
            'Yatra' => isset($data['yatra_id']) ? Yatra::whereKey($data['yatra_id'])->value('title') : null,
            'Transport vehicle' => isset($data['fleet_id']) ? Fleet::whereKey($data['fleet_id'])->value('name') : null,
            'Travellers' => $data['travellers'] ?? null,
            'Travel date' => $data['travel_date'] ?? null,
            'Pickup location' => $data['pickup_location'] ?? null,
            'Drop-off location' => $data['dropoff_location'] ?? null,
            'Message' => $data['message'] ?? null,
        ];
        $this->mailer->send(
            'Enquiry',
            array_filter($details, fn ($value) => $value !== null && $value !== ''),
            $data['email'],
            $data['name'],
            'Thank you for your enquiry. Our yatra expert will contact you shortly.',
        );

        $message = 'Thank you! Our yatra expert will contact you shortly.';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function subscribe(Request $request)
    {
        $countryCode = trim((string) $request->input('country_code', ''));
        if ($countryCode !== '' && $request->filled('phone')
            && ! str_starts_with($request->input('phone'), '+')) {
            $countryCode = '+'.preg_replace('/\D+/', '', $countryCode);
            $request->merge([
                'phone' => $countryCode.' '.preg_replace('/\D+/', '', $request->input('phone')),
            ]);
        }
        $data = $request->validate([
            'name' => ['nullable', 'string', 'min:2', 'max:120', 'regex:/^[\p{L}\p{M}][\p{L}\p{M} .\'-]*$/u'],
            'phone' => ['nullable', 'string', 'min:7', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{6,29}$/'],
            'email' => 'required|email:rfc|max:150',
        ], [
            'name.min' => 'Name must contain at least 2 characters.',
            'name.regex' => 'Please enter a valid name using letters only.',
            'phone.min' => 'Phone number is too short.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);
        $data['email'] = strtolower(trim($data['email']));
        if (! empty($data['name'])) {
            $data['name'] = trim(preg_replace('/\s+/u', ' ', $data['name']));
        }
        if (! empty($data['phone']) && ! str_starts_with(trim($data['phone']), '+')) {
            $data['phone'] = '+91 '.trim($data['phone']);
        }

        Subscriber::updateOrCreate(
            ['email' => $data['email']],
            array_filter([
                'name' => $data['name'] ?? null,
                'phone' => $data['phone'] ?? null,
            ], fn ($value) => $value !== null && $value !== ''),
        );
        $details = array_filter([
            'Name' => $data['name'] ?? null,
            'Phone' => $data['phone'] ?? null,
            'Email' => $data['email'],
        ], fn ($value) => $value !== null && $value !== '');

        $this->mailer->send(
            'Newsletter subscription',
            $details,
            $data['email'],
            $data['name'] ?? '',
            'You are subscribed to our newsletter. We look forward to sharing yatra updates and offers with you.',
        );

        $message = 'Thanks for subscribing to our newsletter!';
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'popup_subscribed' => true,
            ]);
        }

        return back()->with('success', $message)->with('popup_subscribed', true);
    }
}
