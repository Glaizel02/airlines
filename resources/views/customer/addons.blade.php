@extends('layouts.customer')
@section('title', 'Add-ons | SkyNest')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-addons.css') }}?v=3">
@endpush
@section('content')
<div class="ao-page">
 <div class="ao-hero">
 <div>
 <h1 class="ao-hero-title">Flight Add-ons</h1>
 <p class="ao-hero-sub">Request extras for your flight — admin will confirm</p>
 </div>
 <div class="ao-hero-icon"><i class="ph-fill ph-package"></i></div>
 </div>
 <script>var ADDONS_DATA = @json($addons);</script>
 <!-- Step 1 -->
 <div id="stepBooking">
 <div class="ao-card">
 <div class="ao-card-head">
 <div class="ao-card-hl"><i class="ph-fill ph-ticket text-primary"></i> Select Booking</div>
 <span class="ao-badge">{{ $bookings->count() }}</span>
 </div>
 <div class="ao-card-body">
 @if($bookings->isEmpty())
 <div class="ao-empty">
 <div class="ao-empty-icon"><i class="ph ph-package"></i></div>
 <h3>No Bookings</h3>
 <p>Book a flight to start adding extras.</p>
 <a href="{{ route('customer.flights') }}" class="ao-btn-primary"><i class="ph ph-airplane-takeoff"></i> Find Flights</a>
 </div>
 @else
 <div class="ao-bk-grid">
 @foreach($bookings as $b)
 <div class="ao-bk" data-id="{{ $b->id }}" data-ref="{{ $b->booking_reference }}" data-origin="{{ $b->origin_code }}" data-dest="{{ $b->dest_code }}" data-flight="{{ $b->flight_number }}" data-passenger="{{ $b->passenger_name }}" data-class="{{ $b->class }}">
 <div class="ao-bk-top {{ $b->class }}">
 <span class="ao-bk-code">{{ $b->origin_code }}</span>
 <div class="ao-bk-plane"><i class="ph-fill ph-airplane-tilt"></i></div>
 <span class="ao-bk-code">{{ $b->dest_code }}</span>
 </div>
 <div class="ao-bk-mid">
 <div><span class="ao-lbl">Flight</span><span class="ao-val">{{ $b->flight_number }}</span></div>
 <div><span class="ao-lbl">Ref</span><span class="ao-val ao-mono">{{ $b->booking_reference }}</span></div>
 <div><span class="ao-lbl">Date</span><span class="ao-val">{{ \Carbon\Carbon::parse($b->departure_at)->format('M d, Y') }}</span></div>
 </div>
 <div class="ao-bk-bot">
 <span class="ao-pill {{ $b->class }}">{{ ucfirst($b->class) }}</span>
 <span class="ao-action"><i class="ph ph-plus-circle"></i> Add-ons</span>
 </div>
 </div>
 @endforeach
 </div>
 @endif
 </div>
 </div>
 </div>
 <!-- Step 2 -->
 <div id="stepShop" class="hidden">
 <div class="ao-card ao-mb">
 <div class="ao-shop-top">
 <button class="ao-back" id="backBtn"><i class="ph ph-arrow-left"></i></button>
 <div>
 <h2 class="ao-shop-title" id="shopTitle">—</h2>
 <p class="ao-shop-sub" id="shopSub">—</p>
 </div>
 </div>
 </div>
 <!-- My Addons with Status -->
 <div class="ao-card ao-mb">
 <div class="ao-card-head">
 <div class="ao-card-hl"><i class="ph-fill ph-shopping-bag" style="color:#10b981;"></i> My Requests</div>
 <span class="ao-total" id="myTotal">₱0</span>
 </div>
 <div class="ao-card-body" id="myAddonsList">
 <p class="ao-muted">No add-ons requested yet.</p>
 </div>
 </div>
 <!-- Available -->
 <div class="ao-card">
 <div class="ao-card-head">
 <div class="ao-card-hl"><i class="ph-fill ph-storefront text-primary"></i> Available</div>
 <div class="ao-filters" id="catFilters"></div>
 </div>
 <div class="ao-card-body">
 <div class="ao-shop-grid" id="shopGrid"></div>
 </div>
 </div>
 </div>
 <!-- Confirm Modal -->
 <div class="ao-overlay hidden" id="confirmModal">
 <div class="ao-modal">
 <div class="ao-modal-head">
 <div class="ao-modal-icon"><i class="ph-fill ph-question"></i></div>
 <h3>Confirm Add-on Request</h3>
 <p>This will be sent to admin for approval.</p>
 </div>
 <div class="ao-modal-body">
 <div class="ao-modal-detail">
 <div class="ao-modal-item"><span class="ao-modal-l">Add-on</span><span class="ao-modal-v" id="confirmName">—</span></div>
 <div class="ao-modal-item"><span class="ao-modal-l">Type</span><span class="ao-modal-v" id="confirmType">—</span></div>
 <div class="ao-modal-item"><span class="ao-modal-l">Price</span><span class="ao-modal-v" id="confirmPrice">—</span></div>
 <div class="ao-modal-item"><span class="ao-modal-l">Booking</span><span class="ao-modal-v" id="confirmRef">—</span></div>
 </div>
 <div class="ao-modal-note">
 <i class="ph ph-info"></i> Your request will be <strong>pending</strong> until confirmed by an admin.
 </div>
 </div>
 <div class="ao-modal-foot">
 <button class="ao-modal-btn cancel" id="confirmCancel">Cancel</button>
 <button class="ao-modal-btn submit" id="confirmSubmit"><i class="ph ph-paper-plane-tilt"></i> Send Request</button>
 </div>
 </div>
 </div>
 <!-- Toast -->
 <div class="ao-toast hidden" id="toastNotif">
 <div class="ao-toast-box">
 <div id="toastIcon"></div>
 <p id="toastMsg"></p>
 </div>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-addons.js') }}?v=3"></script>
@endpush