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

        return back()->with('success', 'Thanks! Clickridge will follow up within one business day.');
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
            'paid-search' => [
                'title' => 'Paid Search',
                'summary' => 'Google and Bing campaigns with query mining and landing alignment.',
                'body' => 'Clickridge structures accounts for learning speed — negatives, match types, and creative tests logged on the job.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
            'paid-social' => [
                'title' => 'Paid Social',
                'summary' => 'Meta and LinkedIn programs with creative testing frameworks.',
                'body' => 'Social buys include hypothesis cards and stop rules so spend does not wander.',
                'image' => 'https://images.unsplash.com/photo-1432888498266-38ffec0b36e5?auto=format&fit=crop&w=1600&q=80',
            ],
            'seo-program' => [
                'title' => 'SEO Program',
                'summary' => 'Technical fixes, content clusters, and measurement for organic growth.',
                'body' => 'SEO retainers prioritize pages that can convert — not random keyword lists.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
            'landing-conversion' => [
                'title' => 'Landing Conversion',
                'summary' => 'Landing audits, test plans, and copy/structure experiments.',
                'body' => 'CRO work ties to analytics events so wins are measurable, not anecdotal.',
                'image' => 'https://images.unsplash.com/photo-1533750516457-a7f992034fec?auto=format&fit=crop&w=1600&q=80',
            ],
            'analytics-audit' => [
                'title' => 'Analytics Audit',
                'summary' => 'Event taxonomy, attribution checks, and dashboard cleanup.',
                'body' => 'We fix broken tracking before recommending more budget.',
                'image' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b67b8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'growth-retainer' => [
                'title' => 'Growth Retainer',
                'summary' => 'Cross-channel ops with monthly experiment capacity.',
                'body' => 'Retainers track hours, tests, and invoices in one ERP view.',
                'image' => 'https://images.unsplash.com/photo-1611926653458-09294b3142bf?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
