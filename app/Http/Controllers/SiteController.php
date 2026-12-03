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
                'title' => 'Livestock Manager',
                'category' => 'Agriculture',
                'blurb' => 'Tag, Herd, Weight, Owner, Channel, Location',
                'body' => 'Cedarpost records Livestock Manager for Livestock Manager in Hanoi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Livestock Manager',
                'category' => 'Agriculture',
                'blurb' => 'Account, Contact, Credit ok, Location, Approved, Condition',
                'body' => 'Cedarpost records Accounts · Livestock Manager for Livestock Manager in Hanoi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Cedarpost',
                'category' => 'Agriculture',
                'blurb' => 'Money record, Payer, Tax, Currency, Late fee, Money note',
                'body' => 'Cedarpost records Money · Cedarpost for Livestock Manager in Hanoi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Hanoi',
                'category' => 'Agriculture',
                'blurb' => 'Person, Role title, Active, Review, Crew note, Language',
                'body' => 'Cedarpost records Crew · Hanoi for Livestock Manager in Hanoi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Livestock Manager',
                'category' => 'Agriculture',
                'blurb' => 'Supplier, Supplier SKU, Pack quantity, Last cost, Ships from, Supply note',
                'body' => 'Cedarpost records Suppliers · Livestock Manager for Livestock Manager in Hanoi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Cedarpost',
                'category' => 'Agriculture',
                'blurb' => 'Entry, Time, Owner, Severity, Cost impact, Next step',
                'body' => 'Cedarpost records Diary · Cedarpost for Livestock Manager in Hanoi.',
                'image' => '',
            ],
        ];
    }
}
