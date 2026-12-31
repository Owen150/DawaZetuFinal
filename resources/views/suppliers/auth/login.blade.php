@extends('layouts.master2')

@section('content')
<main class="auth-shell">
  <section class="auth-panel">
    <a href="{{ url('/') }}" class="auth-brand">
      <span class="auth-brand-mark">D</span>
      DawaZetu
    </a>
    <div class="auth-hero">
      <div class="auth-kicker">Supplier portal</div>
      <h1>Keep essential medicines moving.</h1>
      <p>Access supplier catalogues, orders and fulfilment information in one secure workspace.</p>
    </div>
    <div class="auth-footer">DawaZetu Supplier Portal</div>
  </section>

  <section class="auth-form-side">
    <div class="auth-card">
      <h2>Supplier sign in</h2>
      <p>Sign in with your supplier account.</p>

      @if (Session::has('unsuccess'))
        <div class="auth-alert">{{ Session::get('unsuccess') }}</div>
      @endif

      <form method="POST" action="{{ route('supplier.login.submit') }}">
        @csrf
        <div class="mb-3">
          <label for="name" class="form-label">Email or name</label>
          <input type="text" class="form-control" id="name" placeholder="Enter your email or name" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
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
