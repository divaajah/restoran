@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
    <div class="mx-auto max-w-lg rounded-xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @include('users._form', ['user' => $user, 'isEdit' => true])
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Simpan</button>
                <a href="{{ route('users.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
