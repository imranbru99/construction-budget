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
                'title' => 'Construction Budget',
                'category' => 'Construction',
                'blurb' => 'Budget name, Period, Planned, Reference, Amount, Window end',
                'body' => 'Orchardforge records Construction Budget for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Construction Budget',
                'category' => 'Construction',
                'blurb' => 'Account, Contact, City, Window start, Window end, Sequence',
                'body' => 'Orchardforge records Accounts · Construction Budget for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Orchardforge',
                'category' => 'Construction',
                'blurb' => 'Payer, Net, Paid, Method, Reference, Currency',
                'body' => 'Orchardforge records Money · Orchardforge for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Buenos Aires',
                'category' => 'Construction',
                'blurb' => 'Role title, Phone, Station, Skill, Review, Overtime ok',
                'body' => 'Orchardforge records Crew · Buenos Aires for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Construction Budget',
                'category' => 'Construction',
                'blurb' => 'Item, Lead days, Next delivery, Minimum order, Supply note, Tax number',
                'body' => 'Orchardforge records Suppliers · Construction Budget for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Orchardforge',
                'category' => 'Construction',
                'blurb' => 'Witness, Cost impact, Visible to the team, Extra note, Happened, Follow up',
                'body' => 'Orchardforge records Diary · Orchardforge for Construction Budget in Buenos Aires.',
                'image' => '',
            ],
        ];
    }
}
