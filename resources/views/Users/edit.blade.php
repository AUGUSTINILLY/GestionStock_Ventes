@extends('layout')

@section('content')
<form method="POST" action="{{ route('updateUser', $user) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Rôle</label>
        <select name="role" class="form-control">
            @foreach ($roles as $role)
                <option value="{{ $role->name }}"
                    @selected($user->hasRole($role->name))>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
</form>
@endsection