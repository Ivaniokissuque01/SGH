<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alterar palavra-passe — {{ $hotelSettings['name'] }}</title>
    <link href="{{ asset('assest/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/css/liquid-glass.css') }}?v={{ filemtime(public_path('assest/css/liquid-glass.css')) }}" rel="stylesheet">
</head>
<body class="lg-body">
    <main class="container py-5" style="max-width: 560px;">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title h4 mb-0">Defina uma nova palavra-passe</h1>
                <p class="text-muted mb-0">A senha temporária só pode ser usada uma vez.</p>
            </div>
            <div class="card-body">
                <form action="{{ route('password.first-login.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Senha temporária</label>
                        <input id="current_password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Nova palavra-passe</label>
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="12" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar nova palavra-passe</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" minlength="12" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Alterar e continuar</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
