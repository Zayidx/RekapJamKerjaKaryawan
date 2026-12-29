@extends('layouts.app')
@section('content')
<h1>Login</h1>
<form method="POST" action="{{ route('login.submit') }}">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <label><input type="checkbox" name="remember" value="1"> Ingat saya</label><br>
    <button type="submit">Masuk</button>
</form>
@endsection
