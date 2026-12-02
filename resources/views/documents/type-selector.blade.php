@extends('layouts.app')

@section('title', 'Choose Document Type')

@push('head')
<style>
  .dashboard-shell {
    min-height: calc(100vh - 180px);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .dashboard-container.wide {
    width: 100%;
    max-width: 760px;
  }
  .document-type-card {
    min-height: 230px;
    padding: 2rem 1.5rem;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 22px;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #0f172a;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .document-type-card:hover,
  .document-type-card:focus {
    transform: translateY(-4px);
    border-color: rgba(234, 58, 20, 0.55);
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.10);
  }
  .document-type-card .dash-icon {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(234, 58, 20, 0.10);
    color: #ea3a14;
    font-size: 2.1rem;
  }
  .document-type-label {
    margin-top: 1rem;
    font-size: 1.25rem;
    font-weight: 800;
  }
  .document-type-count {
    margin-top: 0.25rem;
    color: #64748b;
    font-size: 0.9rem;
    font-weight: 600;
  }
  @media (max-width: 767.98px) {
    .dashboard-shell {
      min-height: auto;
      align-items: flex-start;
      padding: 2rem 0;
    }
    .document-type-card {
      min-height: 190px;
    }
  }
</style>
@endpush

@section('content')
<div class="dashboard-shell">
  <div class="dashboard-container wide">
    <div class="dashboard-header text-center">
      <h1 class="dashboard-title">Documents</h1>
      <p class="dashboard-subtitle">Choose which documents you want to view.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <a href="{{ route($listRoute, ['type' => 'incoming']) }}" class="d-block text-decoration-none">
          <div class="document-type-card">
            <span class="dash-icon" aria-hidden="true"><i class="bi bi-arrow-down-left"></i></span>
            <span class="document-type-label">Incoming</span>
            <span class="document-type-count">{{ number_format($incomingCount ?? 0) }} documents</span>
          </div>
        </a>
      </div>
      <div class="col-12 col-md-6 col-lg-5">
        <a href="{{ route($listRoute, ['type' => 'outgoing']) }}" class="d-block text-decoration-none">
          <div class="document-type-card">
            <span class="dash-icon" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            <span class="document-type-label">Outgoing</span>
            <span class="document-type-count">{{ number_format($outgoingCount ?? 0) }} documents</span>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
