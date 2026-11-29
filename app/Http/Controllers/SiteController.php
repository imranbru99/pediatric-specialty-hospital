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

        return back()->with('success', 'Thanks! Sparrowglen will follow up within one business day.');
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
            'pediatric-surgery' => [
                'title' => 'Pediatric Surgery',
                'summary' => 'Age-appropriate OR pathways with child-life prep.',
                'body' => 'Surgery jobs store weight, preference cards, and child-life notes before wheels-in.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80',
            ],
            'acute-inpatient-care' => [
                'title' => 'Acute Inpatient Care',
                'summary' => 'Pediatric med-surg admissions with family lodging notes.',
                'body' => 'Floor boards show census, anticipated discharges, and sibling visitation plans.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'developmental-clinic' => [
                'title' => 'Developmental Clinic',
                'summary' => 'Developmental and specialty outpatient evaluations.',
                'body' => 'Clinic encounters attach screening packets so therapists and physicians share context.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'pediatric-imaging' => [
                'title' => 'Pediatric Imaging',
                'summary' => 'Child-friendly imaging with sedation flags when needed.',
                'body' => 'Imaging orders note prior studies and comfort strategies for technologists.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'child-life-support' => [
                'title' => 'Child-Life Support',
                'summary' => 'Procedure prep and coping plans for kids.',
                'body' => 'Child-life visits update the same case board as surgery and clinics.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-resource-coord' => [
                'title' => 'Family Resource Coord',
                'summary' => 'Lodging, sibling, and discharge resource planning.',
                'body' => 'Family notes travel with the inpatient encounter so discharge is not a scramble.',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
