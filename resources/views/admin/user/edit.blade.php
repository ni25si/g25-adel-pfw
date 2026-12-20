@extends('layouts.admin.app')
@section('title', 'Laperin - Edit User')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Edit User</h2>
        <p class="mb-0">Form untuk memperbarui data user.</p>
    </div>
    <div>
        <a href="{{ route('user.index') }}" class="btn btn-sm btn-gray-800">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-12">
        <div class="card card-body border-0 shadow mb-4">
            {{-- Alert Flash Data Success / Error --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- enctype wajib ada supaya file bisa dikirim ke server --}}
            <form action="{{ route('user.update', $dataUser->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name">Nama</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" value="{{ old('name', $dataUser->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email">Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $dataUser->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password">Password (Opsional)</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Kosongkan jika tidak ingin diubah">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="role">Role</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">
                            <option value="Admin" {{ old('role', $dataUser->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Pelanggan" {{ old('role', $dataUser->role) == 'Pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Upload Single File: foto profil --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="photo">Foto Profil</label>
                        @if ($dataUser->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $dataUser->photo) }}" alt="Foto {{ $dataUser->name }}"
                                    class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                        <input class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" type="file" accept="image/png, image/jpeg">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Update</button>
                    <a href="{{ route('user.index') }}" class="btn btn-light mt-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection