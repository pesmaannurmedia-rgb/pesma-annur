<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArticleSubmission;
use Illuminate\Http\Request;

class ArticleSubmissionController extends Controller
{
    public function create()
    {
        return view('frontend.pages.kirim-tulisan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
            'author_phone' => 'nullable|string|max:20',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        $submission = new ArticleSubmission();
        $submission->author_name = $request->author_name;
        $submission->author_email = $request->author_email;
        $submission->author_phone = $request->author_phone;
        $submission->title = $request->title;
        $submission->content = $request->content;

        if ($request->hasFile('attachment')) {
            $submission->attachment_path = $request->file('attachment')->store('submissions', 'public');
        }

        $submission->save();

        try {
            \Illuminate\Support\Facades\Mail::to($submission->author_email)
                ->send(new \App\Mail\ArticleSubmissionReceived($submission));
                
            $adminEmail = \App\Models\Setting::where('key', 'contact_email')->value('value') ?? 'admin@pesan.com';
            if ($adminEmail) {
                \Illuminate\Support\Facades\Mail::to($adminEmail)
                    ->send(new \App\Mail\ArticleSubmissionAdminNotification($submission));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail error: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Terima kasih! Tulisan Anda berhasil dikirim dan akan direview oleh admin kami.');
    }
}
