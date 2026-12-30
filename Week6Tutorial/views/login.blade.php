
@extends('layout')

@section('title', 'Login')

@section('content')

<h2>Login</h2>

@if ($error)
    <p class="error">{{ $error }}</p>
@endif

<form method="post">
    <input type="text" name="username" placeholder="Username" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>
</form>

<p>No account? <a href="register.php">Register</a></p>

@endsection
