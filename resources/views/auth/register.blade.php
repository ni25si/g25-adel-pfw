@extends('layouts.auth.app')

@section('content')
<div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
    <div class="text-center text-md-center mb-4 mt-md-0">
        <h1 class="mb-0 h3">Create an Account</h1>
        <p class="text-muted small mt-1">Daftar sebagai Pelanggan Laperin</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.process') }}" class="mt-4">
        @csrf
        <div class="form-group mb-3">
            <label for="name">Full Name</label>
            <input type="text" name="name" class="form-control" id="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group mb-3">
            <label for="email">Your Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="example@company.com" value="{{ old('email') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="password">Your Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Minimal 6 karakter" required>
        </div>

        <div class="form-group mb-4">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Ulangi Password" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-gray-800">Register</button>
        </div>
    </form>

    <div class="d-flex justify-content-center align-items-center mt-4">
        <span class="fw-normal">
            Already have an account?
            <a href="{{ route('auth.index') }}" class="fw-bold">Login here</a>
        </span>
    </div>
</div>
@endsection
