
@extends('layout')

@section('title', 'Register')

@section('content')

<h2>Register</h2>

@if ($error)
    <p class="error">{{ $error }}</p>
@endif

@if ($success)
    <p class="success">{{ $success }}</p>
@endif

<form method="post" action="register.php">

    <input
        type="text"name="username"placeholder="Username"required>

    <input
        type="email"name="email"placeholder="Email"required
    >

    <input
        type="password"name="password"placeholder="Password"required
    >

    <button type="submit">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>

@endsection
