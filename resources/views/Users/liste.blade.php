@extends('layout')

@section('content')
<div class="container mt-4">
    <h3>Gestion des Utilistaeurs</h3>
    <form method="GET" action="{{ route('listeUsers') }}" class="mb-3">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Rechercher par nom..."
        >
        <button type="submit">Rechercher</button>
    </form>
    
    <table class="table" id="usersTable">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td class="user-name">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    {{ $user->getRoleNames()->first() ?? 'Aucun' }}
                </td>
                <td>
                    <a href="{{ route('editeUser', $user) }}" class="btn btn-sm btn-warning">
                        Modifier rôle
                    </a>

                    <form action="{{ route('destroyUser', $user) }}"
                          method="POST"
                          style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Supprimer cet utilisateur ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-3">
    {{ $users->links() }}
</div>
@endsection
