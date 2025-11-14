@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="card">
        <h2>Register</h2>

        {{-- FORM REGISTER --}}
        <form method="POST" action="{{ url('/register') }}" novalidate>
            @csrf

            {{-- Pesan error (jika ada) --}}
            @if ($errors->any())
                <div class="flash error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label for="name">Nama</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                value="{{ old('name') }}" 
                required 
                autocomplete="name" 
                autofocus
            >

            <label for="email">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                value="{{ old('email') }}" 
                required 
                autocomplete="email"
            >

            <label for="password">Password</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                required 
                autocomplete="new-password"
            >

            <label for="password_confirmation">Ulangi Password</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation"
                required 
                autocomplete="new-password"
            >

            <button type="submit">Daftar</button>
        </form>

        <p class="muted">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>
    </section>
