<?php

namespace App\Http\Controllers;

use App\Models\{Fleet, Review, Yatra};
use App\Services\PublicFormMailer;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private PublicFormMailer $mailer) {}

    public function storeYatra(Request $request, string $slug)
    {
        $yatra = Yatra::active()->where('slug', $slug)->firstOrFail();

        return $this->store($request, ['yatra_id' => $yatra->id], 'Yatra review', $yatra->title);
    }

    public function storeFleet(Request $request, string $slug)
    {
        $fleet = Fleet::where('is_active', true)->where('slug', $slug)->firstOrFail();

        return $this->store($request, ['fleet_id' => $fleet->id], 'Transport review', $fleet->name);
    }

    private function store(Request $request, array $subject, string $formName, string $subjectName): \Illuminate\Http\RedirectResponse
    {
        if ($request->filled('website')) {
            return back();
        }

        $data = $request->validate([
            'reviewer_name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\p{L}\p{M}][\p{L}\p{M} .\'-]*$/u'],
            'email' => 'required|email:rfc|max:150',
            'title' => 'nullable|string|max:160',
            'rating' => 'required|integer|between:1,5',
            'body' => 'required|string|min:10|max:3000',
        ], [
            'reviewer_name.required' => 'Please enter your name.',
            'reviewer_name.min' => 'Name must contain at least 2 characters.',
            'reviewer_name.regex' => 'Please enter a valid name using letters only.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'rating.required' => 'Please choose a rating.',
            'rating.between' => 'Rating must be between 1 and 5.',
            'body.required' => 'Please write your review.',
            'body.min' => 'Review must contain at least 10 characters.',
            'body.max' => 'Review cannot exceed 3000 characters.',
        ]);
        $data['reviewer_name'] = trim(preg_replace('/\s+/u', ' ', $data['reviewer_name']));
        $data['email'] = strtolower(trim($data['email']));

        Review::create($data + $subject);
        $this->mailer->send(
            $formName,
            [
                'Name' => $data['reviewer_name'],
                'Email' => $data['email'],
                'Yatra / vehicle' => $subjectName,
                'Rating' => $data['rating'],
                'Title' => $data['title'] ?? '',
                'Review' => $data['body'],
            ],
            $data['email'],
            $data['reviewer_name'],
            'Thank you for sharing your experience. Your review is awaiting approval before it appears on the site.',
        );

        $message = 'Thank you. Your review has been sent for approval.';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('review_submitted', $message);
    }
}