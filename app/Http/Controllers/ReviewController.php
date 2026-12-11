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
            'reviewer_name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'title' => 'nullable|string|max:160',
            'rating' => 'required|integer|between:1,5',
            'body' => 'required|string|min:10|max:3000',
        ]);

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

        return back()->with('review_submitted', 'Thank you. Your review has been sent for approval.');
    }
}