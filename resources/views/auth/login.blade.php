@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="card">
        <h2>Login</h2>

        {{-- FORM LOGIN --}}
        <form method="POST" action="{{ url('/login') }}" novalidate>
            @csrf

            {{-- Menampilkan pesan error validasi (jika ada) --}}
            @error('email')
                <div class="flash error">{{ $message }}</div>
            @enderror
            @error('error')
                <div class="flash error">{{ $message }}</div>
            @enderror
            
            <label for="email">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                value="{{ old('email') }}" 
                required 
                autocomplete="email" 
                autofocus
            >

            <label for="password">Password</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                required 
                autocomplete="current-password"
            >

            {{-- Checkbox Remember Me --}}
            <label style="display:flex; gap:.5rem; align-items:center;">
                <input type="checkbox" name="remember" id="remember"> Remember me
            </label>

            <button type="submit">Masuk</button>
        </form>

        <p class="muted">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </p>
    </section>
@endsection