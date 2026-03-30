<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">ERP Projectes</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('clients.index') }}">Clients</a>
            <a class="nav-link" href="{{ route('projectes.index') }}">Projectes</a>
            <a class="nav-link" href="{{ route('profile.edit') }}">Perfil</a>
        </div>
    </div>
</nav>
