<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Garage Marketing',
                'category' => 'Automotive',
                'blurb' => 'Job card, Plate, Due, Handler, Condition, Source',
                'body' => 'Boldbarn records Garage Marketing for Garage Marketing in Nairobi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Garage Marketing',
                'category' => 'Automotive',
                'blurb' => 'Account, Contact, Priority, Channel, Location, Balance',
                'body' => 'Boldbarn records Accounts · Garage Marketing for Garage Marketing in Nairobi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Boldbarn',
                'category' => 'Automotive',
                'blurb' => 'Reference, Chase on, Money note, Issued, Due, Tax',
                'body' => 'Boldbarn records Money · Boldbarn for Garage Marketing in Nairobi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Nairobi',
                'category' => 'Automotive',
                'blurb' => 'Station, Badge, Emergency contact, Shift, Hourly rate, Active',
                'body' => 'Boldbarn records Crew · Nairobi for Garage Marketing in Nairobi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Garage Marketing',
                'category' => 'Automotive',
                'blurb' => 'Supplier SKU, Last cost, Lead days, Next delivery, Contract until, Quality ok',
                'body' => 'Boldbarn records Suppliers · Garage Marketing for Garage Marketing in Nairobi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Boldbarn',
                'category' => 'Automotive',
                'blurb' => 'Location, Closed, Severity, Witness, Next step, Time',
                'body' => 'Boldbarn records Diary · Boldbarn for Garage Marketing in Nairobi.',
                'image' => '',
            ],
        ];
    }
}
