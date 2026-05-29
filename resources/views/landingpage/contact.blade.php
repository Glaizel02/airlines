@extends('layouts.landingpage')
@section('title', 'Contact Us | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
@endpush
@section('content')
 <!-- Header -->
 <header class="pt-48 pb-16 px-6 bg-gray-900 relative overflow-hidden text-center">
 <div class="absolute inset-0 opacity-20">
 <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=1600" alt="Contact Background" class="w-full h-full object-cover">
 </div>
 <div class="max-w-4xl mx-auto relative z-10">
 <h1 class="heading-font text-4xl md:text-6xl font-bold mb-4 text-white uppercase tracking-wider">Connect With Us</h1>
 <div class="w-24 h-1 bg-rose-600 mx-auto mb-6"></div>
 <p class="text-gray-300 text-base max-w-md mx-auto">Have a question or special request? We're here to ensure your journey is perfect.</p>
 </div>
 </header>
 <!-- Contact Content -->
 <main class="max-w-7xl mx-auto px-6 py-20">
 <div class="grid grid-cols-1 lg:grid-cols-5 gap-16 items-start">
 <!-- Contact Information Side -->
 <div class="lg:col-span-2 space-y-12">
 <div>
 <h2 class="heading-font text-3xl font-bold mb-6 text-gray-900">Get in Touch</h2>
 <p class="text-gray-500 mb-8 leading-relaxed">Whether you're planning a trip, need booking assistance, or have feedback about our service, our team is ready to help.</p>
 </div>
 <div class="space-y-8">
 <div class="flex gap-6 items-start">
 <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
 <i class="fa-solid fa-location-dot text-xl"></i>
 </div>
 <div>
 <h4 class="font-bold text-gray-900 text-lg">Main Office</h4>
 <p class="text-gray-500 text-sm mt-1">J.P. Laurel Avenue, Bajada, Davao City, 8000 Philippines</p>
 </div>
 </div>
 <div class="flex gap-6 items-start">
 <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
 <i class="fa-solid fa-phone text-xl"></i>
 </div>
 <div>
 <h4 class="font-bold text-gray-900 text-lg">Call Us</h4>
 <p class="text-gray-500 text-sm mt-1">+63 82 123 4567</p>
 <p class="text-gray-500 text-sm italic mt-1">Available 24/7</p>
 </div>
 </div>
 <div class="flex gap-6 items-start">
 <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
 <i class="fa-solid fa-envelope text-xl"></i>
 </div>
 <div>
 <h4 class="font-bold text-gray-900 text-lg">Email Us</h4>
 <p class="text-gray-500 text-sm mt-1">fly@skynest.com</p>
 <p class="text-gray-500 text-sm mt-1">support@skynest.com</p>
 </div>
 </div>
 </div>
 <!-- Map Placeholder -->
 <div class="rounded-3xl overflow-hidden grayscale h-48 bg-gray-200 relative border border-gray-100">
 <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?w=800" alt="Map" class="w-full h-full object-cover opacity-50">
 <div class="absolute inset-0 flex items-center justify-center">
 <button class="bg-white/90 backdrop-blur shadow-xl px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest text-gray-900">View on Google Maps</button>
 </div>
 </div>
 </div>
 <!-- Form Side -->
 <div class="lg:col-span-3 bg-white p-8 md:p-12 rounded-[2.5rem] border border-gray-100 shadow-sm">
 <form id="contactForm" class="space-y-6">
 @csrf
 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
 <div class="space-y-2">
 <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">First Name</label>
 <input type="text" name="first_name" placeholder="John" required class="contact-input w-full px-5 py-4 rounded-2xl bg-gray-50 text-sm">
 </div>
 <div class="space-y-2">
 <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">Last Name</label>
 <input type="text" name="last_name" placeholder="Doe" required class="contact-input w-full px-5 py-4 rounded-2xl bg-gray-50 text-sm">
 </div>
 </div>
 <div class="space-y-2">
 <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">Email Address</label>
 <input type="email" name="email" placeholder="john.doe@email.com" required class="contact-input w-full px-5 py-4 rounded-2xl bg-gray-50 text-sm">
 </div>
 <div class="space-y-2">
 <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">Reason for Contact</label>
 <select name="reason" required class="contact-input w-full px-5 py-4 rounded-2xl bg-gray-50 text-sm appearance-none cursor-pointer">
 <option value="">Select a reason...</option>
 <option value="booking">Booking Inquiry</option>
 <option value="flight">Flight Information</option>
 <option value="refund">Refund Request</option>
 <option value="baggage">Baggage Claim</option>
 <option value="feedback">Feedback</option>
 <option value="other">Other</option>
 </select>
 </div>
 <div class="space-y-2">
 <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">Your Message</label>
 <textarea rows="5" name="message" placeholder="How can we help you?" required class="contact-input w-full px-5 py-4 rounded-2xl bg-gray-50 text-sm resize-none"></textarea>
 </div>
 <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-5 rounded-2xl text-xs uppercase tracking-widest transition duration-300 shadow-lg shadow-rose-900/10">
 Send Message
 </button>
 <p class="text-[10px] text-gray-400 text-center leading-relaxed italic">
 By submitting this form, you agree to our <a href="{{ route('terms') }}" class="underline hover:text-rose-600">Terms & Conditions</a> regarding your personal data.
 </p>
 </form>
 </div>
 </div>
 </main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/contact.js') }}"></script>
@endpush