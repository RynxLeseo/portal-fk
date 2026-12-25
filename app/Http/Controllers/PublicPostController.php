<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicPostController extends Controller
{
    public function beritaIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->published()
            ->where('type', Post::TYPE_BERITA)
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'type' => Post::TYPE_BERITA,
            'heading' => 'Berita',
            'search' => $search,
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $post = $this->publishedPost(Post::TYPE_BERITA, $slug);

        return view('posts.show', [
            'post' => $post,
            'heading' => 'Berita',
            'backRoute' => route('berita.index'),
            'relatedPosts' => $this->relatedPosts(Post::TYPE_BERITA, $post),
        ]);
    }

    public function pengumumanIndex(): View
    {
        $posts = Post::query()
            ->published()
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('posts.index', [
            'posts' => $posts,
            'type' => Post::TYPE_PENGUMUMAN,
            'heading' => 'Pengumuman',
            'search' => '',
        ]);
    }

    public function pengumumanShow(string $slug): View
    {
        $post = $this->publishedPost(Post::TYPE_PENGUMUMAN, $slug);

        return view('posts.show', [
            'post' => $post,
            'heading' => 'Pengumuman',
            'backRoute' => route('pengumuman.index'),
            'relatedPosts' => $this->relatedPosts(Post::TYPE_PENGUMUMAN, $post),
        ]);
    }

    private function publishedPost(string $type, string $slug): Post
    {
        return Post::query()
            ->published()
            ->where('type', $type)
            ->where('slug', Str::lower($slug))
            ->with('user')
            ->firstOrFail();
    }

    private function relatedPosts(string $type, Post $post)
    {
        return Post::query()
            ->published()
            ->where('type', $type)
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();
    }
}
