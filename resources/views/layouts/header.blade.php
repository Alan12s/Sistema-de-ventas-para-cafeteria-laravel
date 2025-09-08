<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid">
        <button class="btn btn-primary" id="menu-toggle">☰</button>
        <span class="navbar-brand ms-3">Bienvenido, {{ auth()->user()->name ?? 'Invitado' }}</span>
    </div>
</nav>
