@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="card" style="max-width:420px;margin:60px auto">
    <h2>Administrator Login</h2>
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <label for="login">Email or Username</label>
        <input id="login" name="login" value="{{ old('login') }}" autofocus>
        @error('login')<div class="err">{{ $message }}</div>@enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password">
        @error('password')<div class="err">{{ $message }}</div>@enderror

        <label style="font-weight:normal"><input type="checkbox" name="remember" style="width:auto"> Remember me</label>
        <br><button class="btn" type="submit">Log in</button>
    </form>
</div>
@endsection