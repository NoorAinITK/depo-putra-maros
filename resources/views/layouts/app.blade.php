<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('depo.nama'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/depo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/depo-desktop.css') }}?v={{ filemtime(public_path('css/depo-desktop.css')) }}">
</head>
<body>
<div class="app">
    @hasSection('heading')
        <header class="topbar">
            @hasSection('back')<a class="back" href="@yield('back')">&larr;</a>@endif
            <h1>@yield('heading')</h1>
        </header>
    @endif

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
        @include('partials.nav')
    @endauth
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/depo.js') }}"></script>
</body>
</html>