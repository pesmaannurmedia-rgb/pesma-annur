<x-mail::message>
# Halo {{ $submission->author_name }},

Terdapat pembaruan status pada karya Anda yang berjudul **"{{ $submission->title }}"**.

@if($submission->status === 'approved')
**Selamat! Kiriman Anda telah disetujui dan diterbitkan di website kami.**

Anda dapat melihat tulisan Anda beserta karya lainnya di halaman artikel kami.
<x-mail::button :url="url('/artikel')">
Lihat Artikel
</x-mail::button>
@else
**Mohon maaf, kiriman Anda saat ini ditolak atau belum dapat kami terbitkan.**
@endif

@if($submission->admin_notes)
**Catatan Editor / Redaksi:**
> {{ $submission->admin_notes }}
@endif

Teruslah berkarya dan menulis!<br>
Tim Redaksi {{ config('app.name') }}
</x-mail::message>
