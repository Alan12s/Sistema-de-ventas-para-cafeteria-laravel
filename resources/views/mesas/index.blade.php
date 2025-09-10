@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Gestión de Mesas</h2>
                <a href="{{ route('mesas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Mesa
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                @foreach($mesas as $mesa)
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card mesa-card h-100 
                            @if($mesa->estado == 'ocupada') border-warning 
                            @elseif($mesa->estado == 'libre') border-success
                            @else border-secondary @endif">
                            
                            <div class="card-header text-center 
                                @if($mesa->estado == 'ocupada') bg-warning text-dark
                                @elseif($mesa->estado == 'libre') bg-success text-white
                                @else bg-secondary text-white @endif">
                                <h5 class="mb-0">Mesa {{ $mesa->numero }}</h5>
                                <small>{{ ucfirst($mesa->estado) }}</small>
                            </div>
                            
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>Capacidad:</strong> {{ $mesa->capacidad }} personas
                                </div>
                                <div class="mb-2">
                                    <strong>Estado:</strong> 
                                    <span class="badge 
                                        @if($mesa->activa) bg-success @else bg-danger @endif">
                                        {{ $mesa->activa ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </div>
                                
                                @if($mesa->tickets->isNotEmpty())
                                    @php $ticket = $mesa->tickets->first() @endphp
                                    <div class="mb-2">
                                        <strong>Ticket:</strong> {{ $ticket->numero_ticket }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Total:</strong> ${{ number_format($ticket->total, 2) }}
                                    </div>
                                @endif
                            </div>
                            
                            <div class="card-footer">
                                <div class="d-grid gap-2">
                                    @if($mesa->activa)
                                        @if($mesa->estado == 'libre')
                                            <form action="{{ route('mesas.abrir-ticket', $mesa) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm w-100">
                                                    <i class="fas fa-play"></i> Abrir Mesa
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('mesas.show', $mesa) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-eye"></i> Ver Mesa
                                            </a>
                                        @endif
                                    @endif
                                    
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('mesas.edit', $mesa) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        @if($mesa->estado == 'libre')
                                            <form action="{{ route('mesas.destroy', $mesa) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        onclick="return confirm('¿Estás seguro?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($mesas->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-table fa-3x text-muted mb-3"></i>
                    <h4>No hay mesas registradas</h4>
                    <p class="text-muted">Comienza creando tu primera mesa</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.mesa-card {
    transition: transform 0.2s;
}
.mesa-card:hover {
    transform: translateY(-2px);
}
</style>
@endsection