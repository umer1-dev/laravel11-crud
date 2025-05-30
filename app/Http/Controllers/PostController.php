<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Services\PostService;
use App\Models\Post;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PostController extends Controller
{
    public function __construct(private PostService $postService)
    {
        // $this->middleware('auth');
        // $this->authorizeResource(Post::class, 'post');
    }

    public function index()
    {
        return view('posts.index');
    }

    public function data(Request $request)
    {
        $query = $this->postService->getAll();

        return DataTables::of($query)
            ->editColumn('status', function($post) {
                return $post->status ? 'Published' : 'Draft';
            })
            ->filter(function ($query) use ($request) {
                if ($search = $request->get('search')['value']) {
                    $query->where('title', 'like', "%{$search}%")
                          ->orWhere('body', 'like', "%{$search}%");
                }
            })
            ->make(true);
    }

    public function create()
    {
        $users = $this->postService->getUsers(); // Assuming this method exists in PostService
        return view('posts.create', compact('users'));
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id(); // Assume logged-in user
        $this->postService->create($data);
        return redirect()->route('posts.index')->with('success', 'Post created');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(StorePostRequest $request, Post $post)
    {
        $this->postService->update($post->id, $request->validated());
        return redirect()->route('posts.index')->with('success', 'Post updated');
    }

    public function destroy(Post $post)
    {
        $this->postService->delete($post->id);
        return response()->json(['success' => true]);
    }
}
