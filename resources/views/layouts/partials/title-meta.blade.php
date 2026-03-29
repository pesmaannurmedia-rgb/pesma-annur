<!-- Title Meta -->
<meta charset="utf-8" />
<title>{{ $title ?? 'Larkon' }} | Larkon - Responsive Admin Dashboard Template</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="A fully responsive premium admin dashboard template" />
<meta name="author" content="Techzaa" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />

<!-- App favicon -->
@php
    $favicon = \App\Models\Setting::getByKey('favicon');
@endphp
<link rel="shortcut icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('images/favicon.ico') }}">
