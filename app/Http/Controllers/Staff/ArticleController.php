<?php

// [Anggota 4] CRUD artikel

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ArticleRequest;
use App\Models\Article;
use App\Models\StaffAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::with('author')
            ->when($request->q, fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('staff.artikel.index', compact('articles'));
    }

    public function create(): View
    {
        return view('staff.artikel.form', ['article' => new Article(['category' => 'Tips', 'published_at' => now()])]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = Article::create($this->payload($request) + [
            'slug' => Article::uniqueSlug($request->title),
            'author_id' => $request->user()->id,
        ]);

        StaffAuditLog::record('article.create', "Menambahkan artikel \"{$article->title}\".");

        return redirect()->route('staff.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $artikel): View
    {
        return view('staff.artikel.form', ['article' => $artikel]);
    }

    public function update(ArticleRequest $request, Article $artikel): RedirectResponse
    {
        $artikel->update($this->payload($request, $artikel) + [
            'slug' => $artikel->title === $request->title ? $artikel->slug : Article::uniqueSlug($request->title, $artikel->id),
        ]);

        StaffAuditLog::record('article.update', "Mengubah artikel \"{$artikel->title}\".");

        return redirect()->route('staff.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $artikel): RedirectResponse
    {
        $title = $artikel->title;
        $artikel->delete();

        StaffAuditLog::record('article.delete', "Menghapus artikel \"{$title}\".");

        return back()->with('success', 'Artikel dihapus.');
    }

    private function payload(ArticleRequest $request, ?Article $existing = null): array
    {
        $data = $request->safe()->only(['title', 'category', 'excerpt', 'content', 'cover_image']);
        $data['published_at'] = $request->is_published ? ($existing?->published_at ?? now()) : null;

        return $data;
    }
}
