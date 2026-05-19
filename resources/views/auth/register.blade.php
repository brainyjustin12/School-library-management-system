@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="card" style="max-width:400px;margin:60px auto">
    <h1>Create Account</h1>
    <form method="post" action="{{ url('/register') }}">@csrf
        <label>Username</label>
        <input name="username" value="{{ old('username') }}" required>
        @if($errors->has('username'))
        <p style="color:red;font-size:12px">{{ $errors->first('username') }}</p>
        @endif

        <label>Password</label>
        <input type="password" name="password" required>
        @if($errors->has('password'))
        <p style="color:red;font-size:12px">{{ $errors->first('password') }}</p>
        @endif

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <p style="font-size:12px;color:#64748b">Password must be at least 8 characters with uppercase, lowercase, numbers and symbols</p>
        <button type="submit">Create Account</button>
    </form>
    <p style="text-align:center;margin-top:20px">
        Already have an account? <a href="{{ url('/login') }}">Login here</a>
    </p>
</div>
@endsection