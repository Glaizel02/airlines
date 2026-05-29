@extends('layouts.customer')
@section('title', 'Boarding Passes | SkyNest')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-boarding.css') }}?v=6">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Boarding Passes</h1>
 <p class="text-sm text-slate-500 mt-1">Your issued boarding passes</p>
</div>
<script>var PASSES_DATA = @json($passes);</script>
<div id="passesContainer"></div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-boarding.js') }}?v=6"></script>
@endpush