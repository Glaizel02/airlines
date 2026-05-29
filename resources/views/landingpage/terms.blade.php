@extends('layouts.landingpage')
@section('title', 'Terms & Conditions | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/terms.css') }}">
@endpush
@section('content')
 <!-- Header -->
 <header class="pt-48 pb-16 px-6 bg-gray-900 relative overflow-hidden text-center">
 <div class="absolute inset-0 opacity-40">
 <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=1600" alt="Terms Hero" class="w-full h-full object-cover">
 </div>
 <div class="max-w-4xl mx-auto relative z-10">
 <h1 class="heading-font text-4xl md:text-6xl font-bold mb-4 text-white uppercase tracking-wider">Terms & Conditions</h1>
 <div class="w-24 h-1 bg-rose-600 mx-auto mb-6"></div>
 <p class="text-gray-300 text-base max-w-md mx-auto">Please read these terms carefully before using SkyNest Airlines services.</p>
 </div>
 </header>
 <!-- Main Content -->
 <main class="max-w-7xl mx-auto px-6 py-20">
 <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
 <!-- Sidebar Navigation -->
 <aside class="lg:col-span-1">
 <div class="sticky top-32 bg-white rounded-3xl border border-gray-100 p-8">
 <h3 class="text-xs font-bold uppercase tracking-widest text-rose-600 mb-6">TERMS & CONDITIONS</h3>
 <nav class="space-y-4">
 <a onclick="scrollToSection('general')" class="terms-nav-item active block text-sm text-gray-600 cursor-pointer" data-section="general">General Terms</a>
 <a onclick="scrollToSection('booking')" class="terms-nav-item block text-sm text-gray-600 cursor-pointer" data-section="booking">Booking Policy</a>
 <a onclick="scrollToSection('cancellation')" class="terms-nav-item block text-sm text-gray-600 cursor-pointer" data-section="cancellation">Cancellation & Refund</a>
 <a onclick="scrollToSection('baggage')" class="terms-nav-item block text-sm text-gray-600 cursor-pointer" data-section="baggage">Baggage Policy</a>
 <a onclick="scrollToSection('privacy')" class="terms-nav-item block text-sm text-gray-600 cursor-pointer" data-section="privacy">Privacy Policy</a>
 <a onclick="scrollToSection('liability')" class="terms-nav-item block text-sm text-gray-600 cursor-pointer" data-section="liability">Liability</a>
 </nav>
 <div class="mt-8 pt-6 border-t border-gray-100">
 <p class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Last Updated</p>
 <p class="text-sm text-gray-600 font-medium mt-1">{{ date('F d, Y') }}</p>
 </div>
 </div>
 </aside>
 <!-- Content Sections -->
 <div class="lg:col-span-3 space-y-8">
 <!-- Section 1: General Terms -->
 <section id="general" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-scale-balanced text-rose-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">1. General Terms</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>By accessing and using the SkyNest Airlines website and services, you agree to be bound by these Terms and Conditions. These terms apply to all passengers, visitors, and users of our platform.</p>
 <p>SkyNest Airlines reserves the right to modify these terms at any time without prior notice. Continued use of our services after any changes constitutes acceptance of the updated terms.</p>
 <p>Users must be at least 18 years of age to book flights independently. Minors must be accompanied by a legal guardian or have parental consent for travel.</p>
 <p>All prices displayed on the website are in Philippine Pesos (₱) and are subject to change without prior notice until a booking is confirmed and paid.</p>
 </div>
 </section>
 <!-- Section 2: Booking Policy -->
 <section id="booking" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-ticket text-amber-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">2. Booking Policy</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>All bookings are subject to seat availability. A booking is only confirmed once full payment has been received and a booking reference number has been issued.</p>
 <p><strong>Passenger Information:</strong> It is the passenger's responsibility to ensure that all personal details (name, passport number, contact information) are accurate at the time of booking. SkyNest Airlines is not liable for errors made by the passenger during the booking process.</p>
 <p><strong>Seat Selection:</strong> Seat assignments are subject to availability. SkyNest Airlines reserves the right to reassign seats for operational or safety reasons without prior notice.</p>
 <p><strong>Payment Methods:</strong> We accept major credit cards, debit cards, GCash, Maya, and bank transfers. All transactions are processed securely with industry-standard encryption.</p>
 <p><strong>Booking Confirmation:</strong> A confirmation email with your booking reference will be sent to the registered email address within 5 minutes of successful payment.</p>
 </div>
 </section>
 <!-- Section 3: Cancellation & Refund -->
 <section id="cancellation" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-rotate-left text-red-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">3. Cancellation & Refund</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>Cancellation policies vary depending on the fare type purchased:</p>
 <div class="bg-gray-50 rounded-2xl p-6 space-y-3">
 <div class="flex justify-between items-center py-2 border-b border-gray-100">
 <span class="font-medium text-gray-800">More than 72 hours before departure</span>
 <span class="text-emerald-600 font-bold">Full refund (less ₱500 admin fee)</span>
 </div>
 <div class="flex justify-between items-center py-2 border-b border-gray-100">
 <span class="font-medium text-gray-800">24–72 hours before departure</span>
 <span class="text-amber-600 font-bold">50% refund</span>
 </div>
 <div class="flex justify-between items-center py-2">
 <span class="font-medium text-gray-800">Less than 24 hours before departure</span>
 <span class="text-red-600 font-bold">No refund</span>
 </div>
 </div>
 <p>Refunds will be processed to the original payment method within 7–14 business days. Promotional and discounted fares are non-refundable unless the flight is cancelled by SkyNest Airlines.</p>
 <p><strong>Flight Cancellation by Airline:</strong> In the event SkyNest Airlines cancels a flight, passengers will be offered a full refund or rebooking on the next available flight at no extra cost.</p>
 </div>
 </section>
 <!-- Section 4: Baggage Policy -->
 <section id="baggage" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-suitcase-rolling text-blue-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">4. Baggage Policy</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>Each passenger is entitled to the following baggage allowances based on their seat class:</p>
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div class="bg-gray-50 rounded-2xl p-5 text-center">
 <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Economy</p>
 <p class="text-2xl font-black text-gray-900">20kg</p>
 <p class="text-xs text-gray-500 mt-1">Checked + 7kg Cabin</p>
 </div>
 <div class="bg-gray-50 rounded-2xl p-5 text-center">
 <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Business</p>
 <p class="text-2xl font-black text-gray-900">35kg</p>
 <p class="text-xs text-gray-500 mt-1">Checked + 10kg Cabin</p>
 </div>
 <div class="bg-gray-50 rounded-2xl p-5 text-center">
 <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">First Class</p>
 <p class="text-2xl font-black text-gray-900">50kg</p>
 <p class="text-xs text-gray-500 mt-1">Checked + 15kg Cabin</p>
 </div>
 </div>
 <p>Excess baggage will be charged at ₱300 per additional kilogram. Oversized or overweight items may be subject to additional handling fees.</p>
 <p><strong>Prohibited Items:</strong> Flammable materials, explosives, sharp objects, and other dangerous goods are strictly prohibited in both checked and cabin baggage.</p>
 </div>
 </section>
 <!-- Section 5: Privacy Policy -->
 <section id="privacy" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-shield-halved text-emerald-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">5. Privacy Policy</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>SkyNest Airlines is committed to protecting your personal information. We collect and process data in accordance with Philippine Data Privacy Act (RA 10173).</p>
 <p><strong>Data We Collect:</strong> Name, email address, phone number, passport details, payment information, and travel preferences necessary for booking and service delivery.</p>
 <p><strong>How We Use Your Data:</strong> To process bookings, send flight updates, provide customer support, improve our services, and comply with legal obligations.</p>
 <p><strong>Data Security:</strong> All personal data is encrypted using industry-standard SSL/TLS protocols. We never sell or share your information with unauthorized third parties.</p>
 <p><strong>Your Rights:</strong> You may request access to, correction of, or deletion of your personal data at any time by contacting our Data Protection Officer at privacy@skynest.com.</p>
 </div>
 </section>
 <!-- Section 6: Liability -->
 <section id="liability" class="terms-section bg-white rounded-3xl border border-gray-100 p-10">
 <div class="flex items-center gap-4 mb-6">
 <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center">
 <i class="fa-solid fa-gavel text-purple-600"></i>
 </div>
 <h2 class="heading-font text-2xl font-bold text-gray-900">6. Limitation of Liability</h2>
 </div>
 <div class="space-y-4 text-gray-600 text-sm leading-relaxed">
 <p>SkyNest Airlines shall not be held liable for delays, cancellations, or disruptions caused by force majeure events including but not limited to: natural disasters, severe weather, government actions, strikes, or security threats.</p>
 <p>Our liability for lost or damaged baggage is limited to the amounts specified under the Montreal Convention or applicable Philippine aviation regulations.</p>
 <p>SkyNest Airlines is not responsible for any consequential damages, including but not limited to: missed connections with other carriers, loss of business, or additional accommodation costs arising from flight disruptions.</p>
 <p><strong>Governing Law:</strong> These terms are governed by and construed in accordance with the laws of the Republic of the Philippines. Any disputes shall be subject to the exclusive jurisdiction of the courts in Davao City.</p>
 </div>
 </section>
 <!-- Agreement Banner -->
 <div class="bg-rose-50 border border-rose-100 rounded-3xl p-10 text-center">
 <i class="fa-solid fa-circle-check text-rose-600 text-3xl mb-4"></i>
 <h3 class="heading-font text-xl font-bold text-gray-900 mb-3">Agreement</h3>
 <p class="text-gray-600 text-sm max-w-lg mx-auto">By booking a flight or using any SkyNest Airlines services, you acknowledge that you have read, understood, and agreed to these Terms and Conditions.</p>
 <p class="text-xs text-gray-400 mt-4">For questions, contact us at <a href="mailto:legal@skynest.com" class="text-rose-600 hover:underline">legal@skynest.com</a></p>
 </div>
 </div>
 </div>
 </main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/terms.js') }}"></script>
@endpush