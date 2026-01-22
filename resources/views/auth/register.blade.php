@extends('layout')

@section('content')
<div style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="white-card" style="max-width: 500px; width: 100%;">
        <h2 class="text-center" style="margin-bottom: 1.5rem;">Create Account</h2>
        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-4">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Name">
            </div>
            <div class="mb-4">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="Email">
            </div>
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Password">
            </div>
             <div class="mb-4">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirm Password">
            </div>
            <button type="submit" class="btn btn-primary w-full">Register</button>
        </form>
        <div class="auth-footer">
            Already have an account? <a href="{{ route('welcome') }}">Log In</a>
        </div>
    </div>
</div>
@endsection
