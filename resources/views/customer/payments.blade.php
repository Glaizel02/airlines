@extends('layouts.customer')
@section('title', 'Payment History | SkyNest Airlines')
@section('topbar-title', 'Payment History')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/customer-payments.css') }}?v=3">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Payment History</h1>
 <p class="text-sm text-slate-500 mt-1">Track all your transactions and receipts</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
 <div class="bg-white rounded-xl p-4 border border-slate-100 shadow-sm flex items-center gap-3">
 <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center">
 <i class="ph ph-receipt text-lg text-slate-500"></i>
 </div>
 <div>
 <p class="text-lg font-bold text-slate-800" id="statAll">0</p>
 <span class="text-[11px] text-slate-400">All Transactions</span>
 </div>
 </div>
 <div class="bg-white rounded-xl p-4 border border-slate-100 shadow-sm flex items-center gap-3">
 <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center">
 <i class="ph ph-check-circle text-lg text-emerald-500"></i>
 </div>
 <div>
 <p class="text-lg font-bold text-slate-800" id="statPaid">₱0</p>
 <span class="text-[11px] text-slate-400">Total Paid</span>
 </div>
 </div>
 <div class="bg-white rounded-xl p-4 border border-slate-100 shadow-sm flex items-center gap-3">
 <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
 <i class="ph ph-clock text-lg text-amber-500"></i>
 </div>
 <div>
 <p class="text-lg font-bold text-slate-800" id="statPending">₱0</p>
 <span class="text-[11px] text-slate-400">Pending</span>
 </div>
 </div>
 <div class="bg-white rounded-xl p-4 border border-slate-100 shadow-sm flex items-center gap-3">
 <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
 <i class="ph ph-arrow-counter-clockwise text-lg text-blue-500"></i>
 </div>
 <div>
 <p class="text-lg font-bold text-slate-800" id="statRefunded">₱0</p>
 <span class="text-[11px] text-slate-400">Refunded</span>
 </div>
 </div>
</div>
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
 <h3 class="text-sm font-semibold text-slate-800">All Transactions</h3>
 <div class="flex items-center gap-3">
 <div class="relative">
 <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
 <input type="text" id="searchPayments" placeholder="Search transactions..." class="pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 outline-none w-[200px] focus:border-primary focus:ring-2 focus:ring-primary/10">
 </div>
 <select id="filterStatus" class="text-xs font-medium text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 outline-none cursor-pointer">
 <option value="">All Status</option>
 <option value="Paid">Paid</option>
 <option value="Unpaid">Unpaid</option>
 <option value="Refunded">Refunded</option>
 <option value="Failed">Failed</option>
 </select>
 </div>
 </div>
 <div class="p-6">
 <table id="paymentsTable" class="display w-full" style="width:100%">
 <thead>
 <tr>
 <th>Transaction ID</th>
 <th>Booking</th>
 <th>Amount</th>
 <th>Method</th>
 <th>Date</th>
 <th>Status</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody id="paymentsBody">
 </tbody>
 </table>
 </div>
</div>
<!-- ===================== ADD-ON RECEIPTS CONTAINER ===================== -->
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden mt-6">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
 <div class="flex items-center gap-2">
 <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
 <i class="ph-fill ph-package text-base text-blue-500"></i>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-slate-800">Add-on Receipts</h3>
 <p class="text-[10px] text-slate-400">Your purchased add-ons & request history</p>
 </div>
 </div>
 <div class="flex items-center gap-3">
 <select id="filterAddonStatus" class="text-xs font-medium text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 outline-none cursor-pointer">
 <option value="">All Status</option>
 <option value="confirmed">Confirmed</option>
 <option value="pending">Pending</option>
 <option value="rejected">Rejected</option>
 </select>
 <span class="text-[10px] font-bold bg-blue-50 text-blue-600 px-2.5 py-1 rounded-full" id="addonCount">0 items</span>
 </div>
 </div>
 <!-- Add-on Stats Row -->
 <div class="px-6 py-3 bg-slate-50/50 border-b border-slate-100 flex flex-wrap gap-6">
 <div class="flex items-center gap-2">
 <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
 <span class="text-[10px] text-slate-500">Confirmed: <strong class="text-slate-700" id="addonConfirmedAmt">₱0</strong></span>
 </div>
 <div class="flex items-center gap-2">
 <span class="w-2 h-2 rounded-full bg-amber-400"></span>
 <span class="text-[10px] text-slate-500">Pending: <strong class="text-slate-700" id="addonPendingAmt">₱0</strong></span>
 </div>
 <div class="flex items-center gap-2">
 <span class="w-2 h-2 rounded-full bg-red-400"></span>
 <span class="text-[10px] text-slate-500">Rejected: <strong class="text-slate-700" id="addonRejectedAmt">₱0</strong></span>
 </div>
 </div>
 <div class="p-6" id="addonReceiptsList">
 <div class="text-center py-10">
 <div class="w-7 h-7 border-2 border-blue-200 border-t-blue-500 rounded-full animate-spin mx-auto mb-3"></div>
 <p class="text-xs text-slate-400">Loading add-on receipts...</p>
 </div>
 </div>
</div>
<!-- Payment Detail Modal -->
<div class="fixed inset-0 bg-black/50 z-[200] hidden items-center justify-center" id="paymentModal">
 <div class="bg-white rounded-xl w-full max-w-md mx-4 overflow-hidden shadow-2xl max-h-[90vh] overflow-y-auto">
 <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
 <h3 class="text-base font-bold text-slate-800">Transaction Details</h3>
 <button class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors" id="closePaymentModal">
 <i class="ph ph-x text-lg"></i>
 </button>
 </div>
 <div class="p-6" id="paymentContent"></div>
 </div>
</div>
<!-- Pay Now Modal -->
<div class="fixed inset-0 bg-black/50 z-[200] hidden items-center justify-center" id="payNowModal">
 <div class="bg-white rounded-xl w-full max-w-sm mx-4 overflow-hidden shadow-2xl">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
 <h3 class="text-base font-bold text-slate-800">Complete Payment</h3>
 <button class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors" id="closePayNowModal">
 <i class="ph ph-x text-lg"></i>
 </button>
 </div>
 <div class="p-6">
 <div class="bg-slate-50 rounded-lg px-4 py-3 flex items-center justify-between mb-5">
 <span class="text-xs text-slate-500">Amount Due</span>
 <span class="text-xl font-bold text-primary" id="payAmount">₱0</span>
 </div>
 <input type="hidden" id="payPaymentId">
 <div class="mb-5">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Payment Method</label>
 <select id="payMethod" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
 <option value="credit_card">Credit Card</option>
 <option value="debit_card">Debit Card</option>
 <option value="gcash">GCash</option>
 <option value="maya">Maya</option>
 <option value="bank_transfer">Bank Transfer</option>
 </select>
 </div>
 <button class="w-full bg-primary text-white py-3 rounded-lg text-sm font-semibold hover:bg-rose-700 transition-colors flex items-center justify-center gap-2" id="confirmPayBtn">
 <i class="ph ph-credit-card text-lg"></i>
 Pay Now
 </button>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/js/customer-payments.js') }}?v=3"></script>
@endpush