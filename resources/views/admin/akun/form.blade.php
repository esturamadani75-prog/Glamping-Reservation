{{-- [Anggota 4] Form tambah / edit akun --}}
@extends('layouts.panel')
@section('title', $user->exists ? 'Edit Akun' : 'Tambah Akun')

@section('content')
<a href="{{ route('admin.akun.index') }}" class="text-sm font-semibold text-paddy hover:underline">← Daftar akun</a>

<form method="POST" action="{{ $user->exists ? route('admin.akun.update', $user) : route('admin.akun.store') }}" class="card mt-4 grid max-w-3xl gap-5 p-6 sm:grid-cols-2">
    @csrf
    @if ($user->exists) @method('PUT') @endif

    <div class="sm:col-span-2">
        <label class="label">Nama lengkap</label>
        <input name="name" value="{{ old('name', $user->name) }}" class="input @error('name') input-error @enderror" required>
        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email') input-error @enderror" required>
        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Telepon</label>
        <input name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label class="label">Role</label>
        <div class="grid grid-cols-3 gap-3">
            @foreach (\App\Models\User::ROLES as $r)
                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm has-[:checked]:border-paddy has-[:checked]:bg-paddy-50">
                    <input type="radio" name="role" value="{{ $r }}" @checked(old('role', $user->role) === $r) class="text-paddy focus:ring-paddy"> {{ ucfirst($r) }}
                </label>
            @endforeach
        </div>
        @error('role')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Kata sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="password" class="input @error('password') input-error @enderror" @required(! $user->exists)>
        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Ulangi kata sandi</label>
        <input type="password" name="password_confirmation" class="input">
    </div>
    <div class="sm:col-span-2">
        <button class="btn-primary">{{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
    </div>
</form>
@endsection
