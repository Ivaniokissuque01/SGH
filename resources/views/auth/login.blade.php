<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sessão — {{ $hotelSettings['name'] }}</title>
    <link href="{{ asset('assest/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/css/liquid-glass.css') }}?v={{ filemtime(public_path('assest/css/liquid-glass.css')) }}" rel="stylesheet">
</head>
<body class="lg-body">
    <main class="container py-5" style="max-width: 520px;">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title h4 mb-0">Iniciar sessão</h1>
                <p class="text-muted mb-0">{{ $hotelSettings['name'] }} · Gestão Hoteleira</p>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="username" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Palavra-passe</label>
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-3">
                        <input id="remember" name="remember" type="checkbox" value="1" class="form-check-input" @checked(old('remember'))>
                        <label for="remember" class="form-check-label">Manter sessão iniciada</label>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Entrar</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
