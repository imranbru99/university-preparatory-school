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

        return back()->with('success', 'Thanks! Uniprep will follow up within one business day.');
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
            'university-prep-tour' => [
                'title' => 'University Prep Tour',
                'summary' => 'University Prep Tour desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep university prep tour logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1531482616434-38a4e91cbd37?auto=format&fit=crop&w=1600&q=80',
            ],
            'university-track-pathways' => [
                'title' => 'University Track Pathways',
                'summary' => 'University Track Pathways desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep university track pathways logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'research-capstone-block' => [
                'title' => 'Research Capstone Block',
                'summary' => 'Research Capstone Block desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep research capstone block logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'interview-prep-desk' => [
                'title' => 'Interview Prep Desk',
                'summary' => 'Interview Prep Desk desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep interview prep desk logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80',
            ],
            'university-fit-counseling' => [
                'title' => 'University Fit Counseling',
                'summary' => 'University Fit Counseling desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep university fit counseling logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'transcript-uc-csu-packet' => [
                'title' => 'Transcript & UC/CSU Packet',
                'summary' => 'Transcript desk with pathway and eligibility Q&A.',
                'body' => 'Uniprep transcript & uc/csu packet logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
