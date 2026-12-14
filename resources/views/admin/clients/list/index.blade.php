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
                        <div class="card">
                          <div class="card-body p-0">
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                  <tr>
                                    <th>Client Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  @foreach ($clients as $client)
                                  <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->phone }}</td>
                                    <td>
                                      <span class="badge {{ $client->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                        {{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}
                                      </span>
                                    </td>
                                    <td>
                                      <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">Editar</a>
                                      <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja eliminar este cliente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                      </form>
                                    </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="active" role="tabpanel" aria-labelledby="active-tab">
                        <div class="card">
                          <div class="card-body p-0">
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                  <tr>
                                    <th>Client Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  @foreach ($activeClients as $client)
                                  <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->phone }}</td>
                                    <td>
                                      <span class="badge {{ $client->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                        {{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}
                                      </span>
                                    </td>
                                    <td>
                                      <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">Editar</a>
                                      <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja eliminar este cliente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                      </form>
                                    </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="inactive" role="tabpanel" aria-labelledby="inactive-tab">
                        <div class="card">
                          <div class="card-body p-0">
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                  <tr>
                                    <th>Client Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  @foreach ($inactiveClients as $client)
                                  <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->phone }}</td>
                                    <td>
                                      <span class="badge {{ $client->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                        {{ $client->status === 'active' ? 'Ativo' : 'Inativo' }}
                                      </span>
                                    </td>
                                    <td>
                                      <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">Editar</a>
                                      <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja eliminar este cliente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                      </form>
                                    </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>
            </div>
        </div>
@endsection
