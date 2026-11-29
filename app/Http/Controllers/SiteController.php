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

        return back()->with('success', 'Thanks! Embryora will follow up within one business day.');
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
            'retrieval-embryology' => [
                'title' => 'Retrieval Embryology',
                'summary' => 'Oocyte handling with lot clocks.',
                'body' => 'Embryora logs media lots on the retrieval job.',
                'image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80',
            ],
            'icsi' => [
                'title' => 'ICSI',
                'summary' => 'Intracytoplasmic injection pathways.',
                'body' => 'ICSI jobs attach dish and pipette lots.',
                'image' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80',
            ],
            'embryo-culture' => [
                'title' => 'Embryo Culture',
                'summary' => 'Day-board culture with grade notes.',
                'body' => 'Culture slots publish grade clocks.',
                'image' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80',
            ],
            'cryopreservation' => [
                'title' => 'Cryopreservation',
                'summary' => 'Vitrification with tank inventory.',
                'body' => 'Cryo jobs decrement tank capacity.',
                'image' => 'https://images.unsplash.com/photo-1487412720507-55c9ab81afcc?auto=format&fit=crop&w=1600&q=80',
            ],
            'thaw-transfer-support' => [
                'title' => 'Thaw / Transfer Support',
                'summary' => 'Thaw readiness for transfer day.',
                'body' => 'Thaw slots verify tank location notes.',
                'image' => 'https://images.unsplash.com/photo-1505576391880-b3f9d713dc28?auto=format&fit=crop&w=1600&q=80',
            ],
            'lab-quality-audit' => [
                'title' => 'Lab Quality Audit',
                'summary' => 'Weekly QA and cryo audits.',
                'body' => 'QA visits publish checklist next to invoices.',
                'image' => 'https://images.unsplash.com/photo-1584820927498-cfe50432d73d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
