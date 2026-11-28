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

        return back()->with('success', 'Thanks! Feathercroft will follow up within one business day.');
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
            'adoption-match' => [
                'title' => 'Adoption Match',
                'summary' => 'Guided matching with temperament notes and home-setup review.',
                'body' => 'Feathercroft walks through noise tolerance, time available, and cage footprint before introducing a bird.',
                'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1600&q=80',
            ],
            'nutrition-coaching' => [
                'title' => 'Nutrition Coaching',
                'summary' => 'Pellet transitions and fresh-food plans with follow-up check-ins.',
                'body' => 'We document current diet, allergies, and transition pace so staff and clients share one plan.',
                'image' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80',
            ],
            'flight-setup' => [
                'title' => 'Flight Setup',
                'summary' => 'Cage and play-stand layouts that prioritize wing space and safety.',
                'body' => 'Flight setups include perch maps and window/kitchen hazard notes for Portland apartments and houses.',
                'image' => 'https://images.unsplash.com/photo-1522926193344-a0083e07f395?auto=format&fit=crop&w=1600&q=80',
            ],
            'grooming-visit' => [
                'title' => 'Wing & Nail Grooming',
                'summary' => 'Scheduled grooming with handling notes for anxious birds.',
                'body' => 'Grooming appointments store prior stress notes so visits stay calmer over time.',
                'image' => 'https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=1600&q=80',
            ],
            'bird-boarding' => [
                'title' => 'Bird Boarding',
                'summary' => 'Short-term boarding with diet sheets and enrichment logs.',
                'body' => 'Boarders keep the same food brands when possible — notes live on the ERP record for every shift.',
                'image' => 'https://images.unsplash.com/photo-1544928147-79a2dbc1f389?auto=format&fit=crop&w=1600&q=80',
            ],
            'enrichment-workshop' => [
                'title' => 'Enrichment Workshop',
                'summary' => 'Small-group classes on foraging toys and training basics.',
                'body' => 'Workshops teach foraging setups keepers can rebuild at home without expensive one-off toys.',
                'image' => 'https://images.unsplash.com/photo-1480044965905-02098d419e00?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
