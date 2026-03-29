<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Models\Post;
use App\Models\Contact;
use App\Models\User;

class ActivityStreamComposer
{
    public function compose(View $view)
    {
        $activities = collect();

        // Get latest posts
        $posts = Post::with('user')->latest('published_at')->take(3)->get()->map(function($post) {
            return [
                'type' => 'post',
                'title' => 'Artikel Baru Dirilis',
                'description' => $post->user->name . ' menerbitkan artikel "' . $post->title . '"',
                'icon' => 'solar:document-text-bold-duotone',
                'color' => 'primary',
                'time' => $post->published_at ?? $post->created_at,
                'link' => route('admin.posts.edit', $post->id)
            ];
        });
        $activities = $activities->concat($posts);

        // Get latest contacts
        $contacts = Contact::latest()->take(3)->get()->map(function($contact) {
            return [
                'type' => 'contact',
                'title' => 'Pesan Baru Diterima',
                'description' => $contact->name . ' mengirim pesan: "' . \Illuminate\Support\Str::limit($contact->subject ?? $contact->message, 40) . '"',
                'icon' => 'solar:letter-bold-duotone',
                'color' => 'danger',
                'time' => $contact->created_at,
                'link' => route('admin.contacts.show', $contact->id)
            ];
        });
        $activities = $activities->concat($contacts);

        // Get latest users
        $users = User::latest()->take(2)->get()->map(function($user) {
            return [
                'type' => 'user',
                'title' => 'Pengguna Baru Terdaftar',
                'description' => $user->name . ' (' . $user->email . ') bergabung sebagai ' . $user->role,
                'icon' => 'solar:user-rounded-bold-duotone',
                'color' => 'success',
                'time' => $user->created_at,
                'link' => '#'
            ];
        });
        $activities = $activities->concat($users);

        // Sort by time descending and take top 6
        $stream = $activities->sortByDesc('time')->take(6);

        $view->with('activityStream', $stream);
    }
}
