<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    use InteractsWithImages;

    public function beritaIndex(): View
    {
        return $this->index(Post::TYPE_BERITA);
    }

    public function beritaCreate(): View
    {
        return $this->create(Post::TYPE_BERITA);
    }

    public function beritaStore(PostRequest $request): RedirectResponse
    {
        return $this->store($request, Post::TYPE_BERITA);
    }

    public function beritaEdit(Post $post): View
    {
        return $this->edit(Post::TYPE_BERITA, $post);
    }

    public function beritaUpdate(PostRequest $request, Post $post): RedirectResponse
    {
        return $this->update($request, Post::TYPE_BERITA, $post);
    }

    public function beritaDestroy(Post $post): RedirectResponse
    {
        return $this->destroy(Post::TYPE_BERITA, $post);
    }

    public function pengumumanIndex(): View
    {
        return $this->index(Post::TYPE_PENGUMUMAN);
    }

    public function pengumumanCreate(): View
    {
        return $this->create(Post::TYPE_PENGUMUMAN);
    }

    public function pengumumanStore(PostRequest $request): RedirectResponse
    {
        return $this->store($request, Post::TYPE_PENGUMUMAN);
    }

    public function pengumumanEdit(Post $post): View
    {
        return $this->edit(Post::TYPE_PENGUMUMAN, $post);
    }

    public function pengumumanUpdate(PostRequest $request, Post $post): RedirectResponse
    {
        return $this->update($request, Post::TYPE_PENGUMUMAN, $post);
    }

    public function pengumumanDestroy(Post $post): RedirectResponse
    {
        return $this->destroy(Post::TYPE_PENGUMUMAN, $post);
    }

    private function index(string $type): View
    {
        $posts = Post::query()
            ->with('user')
            ->where('type', $type)
            ->latest('updated_at')
            ->latest('id')
            ->paginate(10);

        return view('admin.posts.index', [
            'posts' => $posts,
            'type' => $type,
            'heading' => Post::TYPES[$type],
        ]);
    }

    private function create(string $type): View
    {
        return view('admin.posts.create', [
            'post' => new Post(['type' => $type]),
            'type' => $type,
            'heading' => Post::TYPES[$type],
        ]);
    }

    private function store(PostRequest $request, string $type): RedirectResponse
    {
        $data = $this->postData($request);

        $post = new Post($data);
        $post->type = $type;
        $post->user_id = $request->user()->id;
        $post->slug = UniqueSlug::make($post->title, 'posts');

        if ($request->hasFile('image')) {
            $post->image = $this->storeUploadedImage($request->file('image'), 'posts');
        }

        $post->save();

        return redirect()->route($this->routeName($type, 'index'))
            ->with('status', Post::TYPES[$type].' berhasil dibuat.');
    }

    private function edit(string $type, Post $post): View
    {
        abort_unless($post->type === $type, 404);

        return view('admin.posts.edit', [
            'post' => $post,
            'type' => $type,
            'heading' => Post::TYPES[$type],
        ]);
    }

    private function update(PostRequest $request, string $type, Post $post): RedirectResponse
    {
        abort_unless($post->type === $type, 404);

        $data = $this->postData($request);
        $data['slug'] = UniqueSlug::make($data['title'], 'posts', $post->id);
        $data['user_id'] = $post->user_id;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'posts');
            $oldImage = $post->image;
        }

        $post->fill($data);
        $post->save();

        if (isset($oldImage)) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()->route($this->routeName($type, 'index'))
            ->with('status', Post::TYPES[$type].' berhasil diperbarui.');
    }

    private function destroy(string $type, Post $post): RedirectResponse
    {
        abort_unless($post->type === $type, 404);

        $this->deleteStoredImage($post->image);
        $post->delete();

        return redirect()->route($this->routeName($type, 'index'))
            ->with('status', Post::TYPES[$type].' berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function postData(PostRequest $request): array
    {
        $isPublished = $request->boolean('is_published');
        $publishedAt = $request->input('published_at');

        return [
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($publishedAt ?: now()) : null,
        ];
    }

    private function routeName(string $type, string $action): string
    {
        return ($type === Post::TYPE_BERITA ? 'admin.berita.' : 'admin.pengumuman.').$action;
    }
}
