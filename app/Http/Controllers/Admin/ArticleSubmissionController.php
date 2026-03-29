<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleSubmission;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleSubmissionController extends Controller
{
    public function index()
    {
        $submissions = ArticleSubmission::latest()->paginate(15);
        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(ArticleSubmission $submission)
    {
        return view('admin.submissions.show', compact('submission'));
    }

    public function update(Request $request, ArticleSubmission $submission)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string',
            'category_id' => 'required_if:status,approved|exists:categories,id',
        ]);

        $submission->status = $request->status;
        $submission->admin_notes = $request->admin_notes;
        $submission->save();

        try {
            \Illuminate\Support\Facades\Mail::to($submission->author_email)
                ->send(new \App\Mail\ArticleSubmissionStatusUpdated($submission));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail status error: ' . $e->getMessage());
        }

        if ($request->status === 'approved') {
            // Check if it's already a post to avoid duplicates
            // Alternatively just create one if approved
            
            $post = new Post();
            $post->title = $submission->title;
            // Generate unique slug
            $slug = Str::slug($submission->title);
            $count = Post::where('slug', 'LIKE', "{$slug}%")->count();
            $post->slug = $count > 0 ? "{$slug}-{$count}" : $slug;
            
            $post->body_content = $submission->content;
            $post->excerpt = Str::limit(strip_tags($submission->content), 150);
            $post->category_id = $request->category_id;
            $post->user_id = auth()->id(); // Publisher is admin, but we can note the real author in content
            
            // Add a note about the original author
            $authorNote = "<hr><p><em>Ditulis oleh: {$submission->author_name}</em></p>";
            $post->body_content .= $authorNote;

            $post->published_at = now();
            $post->save();

            return redirect()->route('admin.submissions.index')->with('success', 'Tulisan disetujui dan berhasil dipublikasikan sebagai Artikel!');
        }

        return redirect()->route('admin.submissions.index')->with('success', 'Status tulisan berhasil diperbarui.');
    }

    public function destroy(ArticleSubmission $submission)
    {
        if ($submission->attachment_path && Storage::disk('public')->exists($submission->attachment_path)) {
            Storage::disk('public')->delete($submission->attachment_path);
        }
        $submission->delete();
        return redirect()->route('admin.submissions.index')->with('success', 'Data kiriman tulisan berhasil dihapus.');
    }
}
