@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card" style="max-width:400px;margin:60px auto">
  <h1>SLMS Login</h1>
  <form method="post" action="{{ url('/login') }}">@csrf
    <label>Username</label><input name="username" value="{{ old('username') }}" required>
    <label>Password</label><input type="password" name="password" required>
    <p style="font-size:12px;color:#64748b">Default: admin / Admin@12345</p>
    <button type="submit">Login</button>
  </form>
  <p style="text-align:center;margin-top:20px">
    Don't have an account? <a href="{{ url('/register') }}">Create one here</a>
  </p>
</div>
@endsection