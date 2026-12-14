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

        $data = $request->validate([
            'name' => 'required|max:120',
            'phone' => 'required|max:30',
            'email' => 'required|email|max:150',
            'yatra_id' => 'nullable|exists:yatras,id',
            'fleet_id' => 'nullable|exists:fleets,id',
            'travellers' => 'nullable|integer|min:1|max:500',
            'travel_date' => 'nullable|date',
            'pickup_location' => 'nullable|string|max:255',
            'dropoff_location' => 'nullable|string|max:255',
            'message' => 'nullable|max:2000',
        ]);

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

        return back()->with('success', 'Thank you! Our yatra expert will contact you shortly.');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|max:150',
        ]);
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

        return back()->with('success', 'Thanks for subscribing to our newsletter!')->with('popup_subscribed', true);
    }
}
