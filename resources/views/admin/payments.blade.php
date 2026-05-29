@extends('layouts.admin')
@section('title', 'Payments | SkyNest Admin')
@section('topbar-title', 'Payments')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-payments.css') }}?v=2">
@endpush
@section('content')
<div class="mt-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Payments</h1>
 <p class="text-sm text-slate-500 mt-1">Manage transactions & add-on requests</p>
 </div>
 <!-- Tabs -->
 <div class="flex gap-2" id="mainTabs">
 <button class="pay-tab active" data-tab="payments"><i class="ph ph-credit-card"></i> Payments</button>
 <button class="pay-tab" data-tab="addons"><i class="ph ph-package"></i> Add-on Requests <span class="pay-tab-badge" id="pendingBadge"></span></button>
 </div>
</div>
<!-- ======================== PAYMENTS TAB ======================== -->
<div id="paymentsTab">
 <!-- Summary Cards -->
 <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6" id="summaryCards">
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Revenue</p>
 <p class="text-xl font-bold text-slate-800" id="totalRevenue">₱0</p>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Paid</p>
 <p class="text-xl font-bold text-emerald-600" id="totalPaid">₱0</p>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Pending</p>
 <p class="text-xl font-bold text-amber-600" id="totalPending">₱0</p>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Refunded</p>
 <p class="text-xl font-bold text-red-600" id="totalRefunded">₱0</p>
 </div>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
 <div class="relative w-full sm:w-72">
 <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
 <input type="text" placeholder="Search transaction, reference..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" id="searchInput">
 </div>
 <div class="flex items-center gap-3 flex-wrap">
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="statusFilter">
 <option value="">All Status</option>
 <option value="pending">Pending</option>
 <option value="paid">Paid</option>
 <option value="failed">Failed</option>
 <option value="refunded">Refunded</option>
 </select>
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="methodFilter">
 <option value="">All Methods</option>
 <option value="cash">Cash</option>
 <option value="card">Card</option>
 <option value="gcash">GCash</option>
 <option value="paypal">PayPal</option>
 </select>
 <span class="text-xs text-slate-400" id="totalCount">0 payments</span>
 </div>
 </div>
 <!-- Desktop Table -->
 <div class="hidden lg:block overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">ID</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Booking Ref</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Passenger</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Amount</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Discount</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Final</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Method</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Status</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Paid At</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Actions</th>
 </tr>
 </thead>
 <tbody id="paymentsTable">
 <tr><td colspan="10" class="px-6 py-12 text-center text-sm text-slate-400">Loading...</td></tr>
 </tbody>
 </table>
 </div>
 <!-- Mobile Cards -->
 <div class="lg:hidden p-4 space-y-3" id="paymentCards">
 <p class="text-center text-sm text-slate-400 py-8">Loading...</p>
 </div>
 <!-- Pagination -->
 <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
 <p class="text-xs text-slate-400" id="paginationInfo">Showing 0 of 0</p>
 <div class="flex items-center gap-2">
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-colors disabled:opacity-40 disabled:cursor-not-allowed" id="prevPage" disabled><i class="ph ph-caret-left text-sm"></i> Previous</button>
 <div class="flex items-center gap-1" id="pageNumbers"></div>
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-colors disabled:opacity-40 disabled:cursor-not-allowed" id="nextPage" disabled>Next <i class="ph ph-caret-right text-sm"></i></button>
 </div>
 </div>
 </div>
</div>
<!-- ======================== ADD-ON REQUESTS TAB ======================== -->
<div id="addonsTab" class="hidden">
 <!-- Addon Summary -->
 <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Pending Requests</p>
 <p class="text-xl font-bold text-amber-600" id="addonPendingCount">0</p>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Confirmed</p>
 <p class="text-xl font-bold text-emerald-600" id="addonConfirmedCount">0</p>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 p-4">
 <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Add-on Revenue</p>
 <p class="text-xl font-bold text-slate-800" id="addonRevenue">₱0</p>
 </div>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
 <h3 class="text-sm font-bold text-slate-800"><i class="ph ph-package text-primary"></i> Customer Add-on Requests</h3>
 <div class="flex items-center gap-3">
 <select class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:outline-none" id="addonStatusFilter">
 <option value="all">All Status</option>
 <option value="pending" selected>Pending</option>
 <option value="confirmed">Confirmed</option>
 <option value="rejected">Rejected</option>
 </select>
 <span class="text-xs text-slate-400" id="addonTotalCount">0 requests</span>
 </div>
 </div>
 <!-- Desktop -->
 <div class="hidden lg:block overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Customer</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Booking</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Flight</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Add-on</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Type</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Qty</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Price</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Total</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Status</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Requested</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Actions</th>
 </tr>
 </thead>
 <tbody id="addonTable">
 <tr><td colspan="11" class="px-6 py-12 text-center text-sm text-slate-400">Loading...</td></tr>
 </tbody>
 </table>
 </div>
 <!-- Mobile -->
 <div class="lg:hidden p-4 space-y-3" id="addonCards">
 <p class="text-center text-sm text-slate-400 py-8">Loading...</p>
 </div>
 </div>
</div>
<!-- Status Update Modal -->
<div class="fixed inset-0 z-[200] hidden" id="statusModal">
 <div class="absolute inset-0 bg-black/50" id="statusOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
 <h3 class="text-base font-bold text-slate-800">Update Payment Status</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeStatus"><i class="ph ph-x text-lg"></i></button>
 </div>
 <div class="p-6">
 <input type="hidden" id="statusPaymentId">
 <div class="mb-4">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">New Status</label>
 <select id="newStatus" class="form-input">
 <option value="pending">Pending</option>
 <option value="paid">Paid</option>
 <option value="failed">Failed</option>
 <option value="refunded">Refunded</option>
 </select>
 </div>
 <div class="mb-5">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Transaction ID (optional)</label>
 <input type="text" id="transactionId" class="form-input" placeholder="e.g. TXN-12345678">
 </div>
 <div class="flex items-center justify-end gap-3">
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" id="cancelStatus">Cancel</button>
 <button class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-rose-700 transition-colors shadow-sm" id="confirmStatus">Update</button>
 </div>
 </div>
 </div>
 </div>
</div>
<!-- Addon Confirm Modal -->
<div class="fixed inset-0 z-[200] hidden" id="addonModal">
 <div class="absolute inset-0 bg-black/50" id="addonOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
 <h3 class="text-base font-bold text-slate-800" id="addonModalTitle">Confirm Add-on</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeAddonModal"><i class="ph ph-x text-lg"></i></button>
 </div>
 <div class="p-6">
 <div class="mb-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
 <div class="grid grid-cols-2 gap-3 text-xs">
 <div><span class="text-slate-400 block text-[10px] uppercase font-semibold">Add-on</span><span class="font-bold text-slate-800" id="addonModalName">—</span></div>
 <div><span class="text-slate-400 block text-[10px] uppercase font-semibold">Customer</span><span class="font-bold text-slate-800" id="addonModalCustomer">—</span></div>
 <div><span class="text-slate-400 block text-[10px] uppercase font-semibold">Booking</span><span class="font-bold text-slate-800" id="addonModalRef">—</span></div>
 <div><span class="text-slate-400 block text-[10px] uppercase font-semibold">Amount</span><span class="font-bold text-emerald-600" id="addonModalAmount">—</span></div>
 </div>
 </div>
 <div class="mb-5 p-3 bg-amber-50 border border-amber-200 rounded-lg">
 <p class="text-xs text-amber-800"><i class="ph ph-info font-bold"></i> <span id="addonModalMsg">Confirming will add this amount to the booking payment.</span></p>
 </div>
 <input type="hidden" id="addonModalId">
 <input type="hidden" id="addonModalAction">
 <div class="flex items-center justify-end gap-3">
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" id="cancelAddonModal">Cancel</button>
 <button class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white transition-colors shadow-sm" id="confirmAddonModal">Confirm</button>
 </div>
 </div>
 </div>
 </div>
</div>
<!-- View Detail Modal -->
<div class="fixed inset-0 z-[200] hidden" id="detailModal">
 <div class="absolute inset-0 bg-black/50" id="detailOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative max-h-[90vh] overflow-y-auto">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
 <h3 class="text-base font-bold text-slate-800">Payment Details</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeDetail"><i class="ph ph-x text-lg"></i></button>
 </div>
 <div class="p-6" id="detailContent"></div>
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
<script src="{{ asset('assets/js/admin-payments.js') }}?v=2"></script>
@endpush