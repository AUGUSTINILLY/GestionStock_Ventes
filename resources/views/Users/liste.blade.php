<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajout de Produit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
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

</div>
            </div>
        </div>
    </div>

    
</x-app-layout>