@extends('layouts.main')

@section('title', 'Clientes')
@section('page_title', 'Clientes')
@section('body_class', 'client-theme')

@section('content')
			<div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
				<div class="row">
					<div class="coin-tabs mb-5 mt-3 mt-sm-0 d-block d-md-flex align-items-center justify-content-between">
						<div class="coin-tabs">
							<ul class="nav nav-tabs" id="myTab" role="tablist">
							  <li class="nav-item" role="presentation">
								<button class="nav-link active" id="all-status-tab" data-bs-toggle="tab" data-bs-target="#all-status" type="button" role="tab" aria-controls="all-status" aria-selected="true">Todos</button>
							  </li>
							  <li class="nav-item" role="presentation">
								<button class="nav-link" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab" aria-controls="active" aria-selected="false">Ativos</button>
							  </li>
							  <li class="nav-item" role="presentation">
								<button class="nav-link" id="inactive-tab" data-bs-toggle="tab" data-bs-target="#inactive" type="button" role="tab" aria-controls="inactive" aria-selected="false">Inativos</button>
							  </li>
							</ul>
						</div>
                        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary mt-3 mt-md-0">Adicionar cliente</a>
                   </div>
                   <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="all-status" role="tabpanel" aria-labelledby="all-status-tab">
                            @include('admin.clients.table', ['clients' => $clients])
                        </div>
                        <div class="tab-pane fade" id="active" role="tabpanel" aria-labelledby="active-tab">
                            @include('admin.clients.table', ['clients' => $activeClients])
                        </div>
                        <div class="tab-pane fade" id="inactive" role="tabpanel" aria-labelledby="inactive-tab">
                            @include('admin.clients.table', ['clients' => $inactiveClients])
                        </div>
                </div>
            </div>
        </div>
@endsection
