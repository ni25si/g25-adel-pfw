@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <!-- 1. Breadcrumb / Penanda Atas dengan Logo Rumah -->
    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
        <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent mb-0 align-items-center">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}" style="color: #9ca3af !important;" class="me-1">
                    <i class="fas fa-home fs-6"></i>
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('pelanggan.index') }}" style="color: #9ca3af !important;">Pelanggan</a>
            </li>
            <li class="breadcrumb-item active" style="color: #6b7280 !important;" aria-current="page">
                Edit Data
            </li>
        </ol>
    </nav>

    <!-- 2. Judul, Sub-judul, dan Tombol Kembali -->
    <div class="d-flex justify-content-between align-items-center w-100 flex-wrap mt-2">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4 text-white fw-bold mb-1">Edit Pelanggan</h1>
            <p class="mb-0 text-gray-300">Form untuk memperbaharui data pelanggan.</p>
        </div>
        <div>
            <a href="{{ route('pelanggan.index') }}"
                class="btn btn-outline-warning d-inline-flex align-items-center">Kembali</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow components-section p-4" style="background-color: #262f3d !important;">
            <form action="{{ route('pelanggan.update', $dataPelanggan->pelanggan_id ?? $dataPelanggan->id) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Kolom 1: First Name & Last Name -->
                    <div class="col-lg-4 col-sm-6">
                        <div class="mb-3">
                            <label for="first_name" class="form-label text-white">First name</label>
                            <input type="text" name="first_name" id="first_name"
                                class="form-control bg-dark text-white border-secondary"
                                value="{{ old('first_name', $dataPelanggan->first_name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="form-label text-white">Last name</label>
                            <input type="text" name="last_name" id="last_name"
                                class="form-control bg-dark text-white border-secondary"
                                value="{{ old('last_name', $dataPelanggan->last_name) }}" required>
                        </div>
                    </div>

                    <!-- Kolom 2: Birthday & Gender -->
                    <div class="col-lg-4 col-sm-6">
                        <div class="mb-3">
                            <label for="birthday" class="form-label text-white">Birthday</label>
                            <input type="date" name="birthday" id="birthday"
                                class="form-control bg-dark text-white border-secondary"
                                style="color-scheme: dark;"
                                value="{{ old('birthday', $dataPelanggan->birthday) }}">
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label text-white">Gender</label>
                            <select name="gender" class="form-select bg-dark text-white border-secondary" id="gender">
                                <option value="">-- Pilih --</option>
                                <option value="Male" {{ old('gender', $dataPelanggan->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $dataPelanggan->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kolom 3: Email, Phone & Buttons -->
                    <div class="col-lg-4 col-sm-12">
                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control bg-dark text-white border-secondary"
                                value="{{ old('email', $dataPelanggan->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label text-white">Phone</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control bg-dark text-white border-secondary"
                                value="{{ old('phone', $dataPelanggan->phone) }}" required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-info text-white me-2">Simpan Perubahan</button>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-light">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection