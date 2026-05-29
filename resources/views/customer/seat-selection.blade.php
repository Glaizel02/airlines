@extends('layouts.customer')
@section('title', 'Seat Selection | SkyNest')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-seats.css') }}?v=7">
@endpush
@section('content')
<div class="ss-page">
 <!-- Page Header -->
 <div class="ss-hero">
 <div class="ss-hero-content">
 <h1 class="ss-hero-title">Seat Selection</h1>
 <p class="ss-hero-sub">Pick the perfect spot for your journey</p>
 </div>
 <div class="ss-hero-icon"><i class="ph-fill ph-armchair"></i></div>
 </div>
 <!-- Step 1: Select Booking -->
 <div id="stepSelectBooking">
 <div class="ss-card">
 <div class="ss-card-head">
 <div class="ss-card-head-left">
 <i class="ph-fill ph-ticket text-lg text-primary"></i>
 <span>Active Bookings</span>
 </div>
 <span class="ss-count-badge">{{ $bookings->count() }}</span>
 </div>
 <div class="ss-card-body">
 @if($bookings->isEmpty())
 <div class="ss-empty">
 <div class="ss-empty-circle"><i class="ph ph-airplane-tilt"></i></div>
 <h3>No Bookings Yet</h3>
 <p>Book a flight first, then come back to pick your seat.</p>
 <a href="{{ route('customer.flights') }}" class="ss-btn-primary"><i class="ph ph-magnifying-glass"></i> Find Flights</a>
 </div>
 @else
 <div class="ss-grid">
 @foreach($bookings as $b)
 <div class="ss-booking {{ $b->seat_id ? 'assigned' : '' }}"
 data-id="{{ $b->id }}"
 data-airplane="{{ $b->airplane_id }}"
 data-flight="{{ $b->flight_id }}"
 data-ref="{{ $b->booking_reference }}"
 data-class="{{ $b->class }}"
 data-origin="{{ $b->origin_code }}"
 data-dest="{{ $b->dest_code }}"
 data-flightnum="{{ $b->flight_number }}"
 data-model="{{ $b->airplane_model }}"
 data-passenger="{{ $b->passenger_name }}">
 <div class="ss-booking-top {{ $b->class }}">
 <div class="ss-booking-route">
 <div class="ss-port">
 <div class="ss-port-code">{{ $b->origin_code }}</div>
 <div class="ss-port-city">{{ $b->origin_city }}</div>
 </div>
 <div class="ss-route-mid">
 <div class="ss-route-line">
 <span class="ss-dot"></span>
 <span class="ss-dashes"></span>
 <i class="ph-fill ph-airplane-tilt ss-plane"></i>
 <span class="ss-dashes"></span>
 <span class="ss-dot"></span>
 </div>
 <span class="ss-flight-num">{{ $b->flight_number }}</span>
 </div>
 <div class="ss-port">
 <div class="ss-port-code">{{ $b->dest_code }}</div>
 <div class="ss-port-city">{{ $b->dest_city }}</div>
 </div>
 </div>
 </div>
 <div class="ss-booking-mid">
 <div class="ss-detail"><span class="ss-dl">Passenger</span><span class="ss-dv">{{ $b->passenger_name }}</span></div>
 <div class="ss-detail"><span class="ss-dl">Date</span><span class="ss-dv">{{ \Carbon\Carbon::parse($b->departure_at)->format('M d, Y') }}</span></div>
 <div class="ss-detail"><span class="ss-dl">Class</span><span class="ss-dv"><span class="ss-class-pill {{ $b->class }}">{{ ucfirst($b->class) }}</span></span></div>
 <div class="ss-detail"><span class="ss-dl">Aircraft</span><span class="ss-dv">{{ $b->airplane_model }}</span></div>
 </div>
 <div class="ss-booking-bottom">
 @if($b->seat_id)
 <div class="ss-current-seat"><i class="ph-fill ph-armchair"></i> <strong>{{ $b->current_seat }}</strong> <span>· {{ ucfirst($b->current_position) }}</span></div>
 <div class="ss-select-action change"><i class="ph ph-swap"></i> Change Seat</div>
 @else
 <div class="ss-no-seat"><i class="ph ph-warning-circle"></i> No seat yet</div>
 <div class="ss-select-action choose"><i class="ph ph-cursor-click"></i> Choose Seat</div>
 @endif
 </div>
 </div>
 @endforeach
 </div>
 @endif
 </div>
 </div>
 </div>
 <!-- Step 2: Seat Map -->
 <div id="stepSeatMap" class="hidden">
 <!-- Flight Info -->
 <div class="ss-card mb-4">
 <div class="ss-map-top">
 <button class="ss-back" id="backBtn"><i class="ph ph-arrow-left"></i></button>
 <div class="ss-map-meta">
 <h2 class="ss-map-title" id="mapTitle">—</h2>
 <p class="ss-map-sub" id="mapSubtitle">—</p>
 </div>
 <div class="ss-aircraft-badge" id="mapAircraft">—</div>
 </div>
 <div class="ss-legend">
 <div class="ss-legend-i"><span class="ss-ldot avail"></span>Available</div>
 <div class="ss-legend-i"><span class="ss-ldot taken"></span>Taken</div>
 <div class="ss-legend-i"><span class="ss-ldot selected"></span>Selected</div>
 <div class="ss-legend-i"><span class="ss-ldot biz"></span>Business</div>
 <div class="ss-legend-i"><span class="ss-ldot fst"></span>First</div>
 </div>
 </div>
 <!-- Cabin -->
 <div class="ss-card ss-cabin-card mb-4">
 <div class="ss-cabin-front"><i class="ph ph-airplane"></i> FRONT</div>
 <div class="ss-cabin-body">
 <div id="seatGrid" class="ss-seats"></div>
 </div>
 <div class="ss-cabin-rear">REAR <i class="ph ph-caret-right"></i></div>
 </div>
 <!-- Confirm Bar -->
 <div class="ss-card ss-confirm-card hidden" id="confirmSection">
 <div class="ss-confirm-wrap">
 <div class="ss-confirm-left">
 <div class="ss-confirm-icon"><i class="ph-fill ph-armchair"></i></div>
 <div>
 <p class="ss-confirm-label">Selected Seat</p>
 <p class="ss-confirm-number" id="selectedSeatLabel">—</p>
 <p class="ss-confirm-sub" id="selectedSeatInfo">—</p>
 </div>
 </div>
 <button class="ss-confirm-btn" id="confirmSeatBtn"><i class="ph ph-check-circle"></i> Confirm Seat</button>
 </div>
 </div>
 </div>
 <!-- Success Modal -->
 <div class="ss-modal-overlay hidden" id="successModal">
 <div class="ss-modal">
 <div class="ss-modal-top">
 <div class="ss-success-anim">
 <div class="ss-success-circle"><i class="ph-fill ph-check"></i></div>
 </div>
 <h2 class="ss-modal-title">Seat Confirmed!</h2>
 <p class="ss-modal-desc">Your seat has been successfully assigned.</p>
 </div>
 <div class="ss-modal-body">
 <div class="ss-modal-pass">
 <div class="ss-modal-pass-head">
 <span class="ss-modal-airline"><i class="ph ph-airplane-tilt"></i> SkyNest</span>
 <span class="ss-modal-ref" id="successRef">—</span>
 </div>
 <div class="ss-modal-pass-route">
 <span class="ss-modal-code" id="successOrigin">—</span>
 <i class="ph ph-arrow-right text-primary"></i>
 <span class="ss-modal-code" id="successDest">—</span>
 </div>
 <div class="ss-modal-pass-grid">
 <div><span class="ss-modal-gl">Passenger</span><span class="ss-modal-gv" id="successPassenger">—</span></div>
 <div><span class="ss-modal-gl">Flight</span><span class="ss-modal-gv" id="successFlight">—</span></div>
 <div><span class="ss-modal-gl">Seat</span><span class="ss-modal-gv ss-modal-seat-big" id="successSeat">—</span></div>
 <div><span class="ss-modal-gl">Class</span><span class="ss-modal-gv" id="successClass">—</span></div>
 <div><span class="ss-modal-gl">Position</span><span class="ss-modal-gv" id="successPosition">—</span></div>
 <div><span class="ss-modal-gl">Date</span><span class="ss-modal-gv" id="successDate">—</span></div>
 </div>
 </div>
 </div>
 <div class="ss-modal-footer">
 <a href="{{ route('customer.bookings') }}" class="ss-modal-btn secondary"><i class="ph ph-list-bullets"></i> My Bookings</a>
 <button class="ss-modal-btn primary" id="successDone"><i class="ph ph-check"></i> Done</button>
 </div>
 </div>
 </div>
</div>
<!-- Toast -->
<div class="fixed top-8 right-8 z-[300] hidden" id="toastNotif">
 <div class="bg-white rounded-lg shadow-[0_10px_40px_rgba(0,0,0,0.12)] border border-slate-100 px-5 py-3 flex items-center gap-3">
 <div class="w-8 h-8 rounded-full flex items-center justify-center" id="toastIcon"></div>
 <p class="text-sm font-medium text-slate-700" id="toastMsg"></p>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-seats.js') }}?v=7"></script>
@endpush