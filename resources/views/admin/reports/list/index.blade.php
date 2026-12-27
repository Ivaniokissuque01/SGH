@extends('layouts.main')

@section('title', 'Relatórios — Hotel Miradouro')
@section('page_title', 'Relatórios')

@section('content')
    <div class="mb-4">
        <h2 class="mb-1" style="font-size:1.35rem;font-weight:700;letter-spacing:-0.02em;">Centro de Relatórios</h2>
        <p class="mb-0" style="color:var(--lg-ink-secondary);">Acesso directo aos relatórios PDF operacionais e de gestão do Hotel Miradouro.</p>
    </div>

    <div class="row g-3">
        @php
            $modules = [
                ['title' => 'Relatório de Quartos (PDF)', 'desc' => 'Inventário por categoria, estado operacional e tarifa em Kz.', 'count' => $counts['rooms'], 'url' => route('admin.rooms.report')],
                ['title' => 'Relatório de Tipos de Quarto (PDF)', 'desc' => 'Resumo de categorias, capacidades e tarifas diárias.', 'count' => $counts['roomTypes'], 'url' => route('admin.room-types.report')],
                ['title' => 'Relatório de Hóspedes & Clientes (PDF)', 'desc' => 'Particulares e empresas, NIF, documentos e nacionalidade.', 'count' => $counts['guests'], 'url' => route('admin.guests.report')],
                ['title' => 'Relatório de Funcionários (PDF)', 'desc' => 'Equipa por código, cargo, data de admissão e estado.', 'count' => $counts['employees'], 'url' => route('admin.employees.report')],
                ['title' => 'Relatório de Serviços (PDF)', 'desc' => 'Catálogo de serviços adicionais, categorias e tarifas.', 'count' => $counts['services'], 'url' => route('admin.services.report')],
                ['title' => 'Relatório de Consumos (PDF)', 'desc' => 'Consumos lançados nas contas das reservas.', 'count' => $counts['consumptions'], 'url' => route('admin.consumptions.report')],
                ['title' => 'Relatório de Métodos de Pagamento (PDF)', 'desc' => 'Meios de pagamento activos e inactivos configurados.', 'count' => $counts['paymentMethods'], 'url' => route('admin.payment-methods.report')],
                ['title' => 'Relatório de Perfis de Acesso (PDF)', 'desc' => 'Perfis operacionais e permissões associadas.', 'count' => $counts['profiles'], 'url' => route('admin.profiles.report')],
            ];
        @endphp

        @foreach ($modules as $mod)
            <div class="col-md-6 col-xl-4">
                <article class="glass-card glass-card-interactive p-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h3 class="mb-0" style="font-size:0.98rem;font-weight:650;">{{ $mod['title'] }}</h3>
                            <span class="lg-pill lg-pill-gold lg-mono">{{ $mod['count'] }}</span>
                        </div>
                        <p class="mb-0" style="font-size:0.84rem;color:var(--lg-ink-secondary);">{{ $mod['desc'] }}</p>
                    </div>
                    <div>
                        <a href="{{ $mod['url'] }}" class="btn btn-primary btn-sm">Descarregar PDF</a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
