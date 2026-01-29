<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use App\Models\Post;
use App\Models\UserSubscription;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostGenerationController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function create()
    {
        $user = Auth::user();
        $subscription = $user->activeSubscription;
        $plan = $subscription->plan;
        $availablePlatforms = $plan->platforms()->where('is_active', true)->get();

        return view('posts.create', compact('availablePlatforms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'platform_id' => 'required|exists:platforms,id',
            'user_request' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        $subscription = $user->activeSubscription;

        // Check if user can generate post
        if (!$subscription->canGeneratePost()) {
            return back()->with('error', __('You have reached your post generation limit.'));
        }

        // Check if platform is available for user's plan
        $platform = Platform::findOrFail($request->platform_id);
        if (!$subscription->plan->platforms->contains($platform)) {
            return back()->with('error', __('This platform is not available in your subscription plan.'));
        }

        // Detect language from user request
        $language = $this->openAIService->detectLanguage($request->user_request);
        // Override with user's preferred language if set
        if ($user->language) {
            $language = $user->language;
        }

        try {
            DB::beginTransaction();

            $generated = $this->openAIService->generateConsultantResponse(
                $request->user_request,
                $platform->name,
                $language
            );

            $data = [
                'user_id' => $user->id,
                'platform_id' => $platform->id,
                'type' => 'consultant', // Default type now
                'user_request' => $request->user_request,
                'language' => $language,
                'content' => $generated['content'],
                'suggestions' => $generated['suggestions'],
                'topic_suggestions' => $generated['topic_suggestions'],
                'keywords' => $generated['keywords'],
                'tags' => $generated['tags'],
            ];

            $post = Post::create($data);

            // Increment posts generated
            $subscription->increment('posts_generated');

            DB::commit();

            return redirect()->route('posts.show', $post->id)
                ->with('success', __('Content generated successfully by our platform consultant!'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('Failed to generate content. Please try again. ' . $e->getMessage()));
        }
    }

    public function show(Post $post)
    {
        $user = Auth::user();

        // Check if user owns the post or is super admin
        if ($post->user_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403);
        }

        $post->load('platform');

        return view('posts.show', compact('post'));
    }

    public function index()
    {
        $user = Auth::user();
        $posts = $user->posts()->with('platform')->latest()->paginate(15);

        return view('posts.index', compact('posts'));
    }
}
