<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\ContactRequest;
use App\Models\ContactMessage;
use App\Models\Corporate;
use App\Models\Startup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home');
    }

    public function aboutUs(): View
    {
        return view('public.about-us');
    }

    public function clients(): View
    {
        $startups = Startup::query()
            ->orderBy('created_at', 'desc')
            ->get(['name', 'industry', 'funding_stage', 'description', 'status']);

        $corporates = Corporate::query()
            ->orderBy('created_at', 'desc')
            ->get(['company_name', 'industry', 'collaboration_interest', 'status']);

        return view('public.clients', [
            'startups' => $startups,
            'corporates' => $corporates,
        ]);
    }

    public function team(): View
    {
        return view('public.team', [
            'members' => [
                'Prashant Jha',
                'Prashant Chahar',
                'Atif Khan',
            ],
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function storeContact(ContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'company_type' => $validated['company_type'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('status', 'Thanks. Your message has been saved and the BridgeX team will respond soon.');
    }
}
