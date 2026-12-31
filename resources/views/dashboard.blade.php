@extends('layouts.app')

@section('content')
<div class="dashboard-hero">
  <div class="dashboard-hero-copy">
    <span class="dashboard-eyebrow">DawaZetu operations</span>
    <h1>Welcome back, {{ Auth::user()->name }}</h1>
    <p>Coordinate medicine supply, procurement and facility operations from a single clear workspace.</p>
  </div>
  <img src="{{ asset('images/dawazetu-dashboard.svg') }}" alt="DawaZetu medicine supply network" class="dashboard-hero-image">
</div>

<div class="dashboard-grid">
  <a href="{{ route('purchase-order.index') }}" class="dashboard-stat">
    <span class="dashboard-stat-icon">PO</span>
    <span>
      <strong>Purchase orders</strong>
      <small>Manage procurement workflows</small>
    </span>
  </a>
  <a href="{{ route('stock.index') }}" class="dashboard-stat">
    <span class="dashboard-stat-icon">ST</span>
    <span>
      <strong>Stock</strong>
      <small>Review available inventory</small>
    </span>
  </a>
  <a href="{{ route('facility.index') }}" class="dashboard-stat">
    <span class="dashboard-stat-icon">FC</span>
    <span>
      <strong>Facilities</strong>
      <small>Coordinate health facilities</small>
    </span>
  </a>
  <a href="{{ route('suppliers.index') }}" class="dashboard-stat">
    <span class="dashboard-stat-icon">SP</span>
    <span>
      <strong>Suppliers</strong>
      <small>Manage supplier relationships</small>
    </span>
  </a>
</div>

<div class="dashboard-bottom-grid">
  <div class="card dashboard-panel">
    <div class="card-body">
      <span class="dashboard-eyebrow">Operations overview</span>
      <h2>Everything important, in one place</h2>
      <p>Use the quick links above to move directly to procurement, inventory, facilities or suppliers.</p>
    </div>
  </div>
  <div class="card dashboard-panel dashboard-panel-accent">
    <div class="card-body">
      <span class="dashboard-eyebrow">Need help?</span>
      <h2>Keep work moving</h2>
      <p>Review stock levels and open purchase orders regularly to identify supply gaps early.</p>
    </div>
  </div>
</div>
@endsection
