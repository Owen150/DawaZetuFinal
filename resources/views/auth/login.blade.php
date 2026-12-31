@extends('layouts.master2')

@section('content')
<main class="auth-shell">
  <section class="auth-panel">
    <a href="{{ url('/') }}" class="auth-brand">
      <span class="auth-brand-mark">D</span>
      DawaZetu
    </a>
    <div class="auth-hero">
      <div class="auth-kicker">Secure supply management</div>
      <h1>Better medicine access starts with better coordination.</h1>
      <p>Manage procurement, inventory, facilities and county supply operations from one clear, secure workspace.</p>
    </div>
    <div class="auth-footer">DawaZetu Supply Chain Management Platform</div>
  </section>

  <section class="auth-form-side">
    <div class="auth-card">
      <h2>Welcome back</h2>
      <p>Sign in to continue to your DawaZetu workspace.</p>

      @if (Session::has('unsuccess'))
        <div class="auth-alert">{{ Session::get('unsuccess') }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
          <label for="userEmail" class="form-label">Email address</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="userEmail" placeholder="name@example.com" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="userPassword" class="form-label">Password</label>
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="userPassword" name="password" required autocomplete="current-password" placeholder="Enter your password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="auth-help">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="authCheck" name="remember">
            <label class="form-check-label" for="authCheck">Remember me</label>
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Sign in securely</button>
      </form>
    </div>
  </section>
</main>
@endsection
