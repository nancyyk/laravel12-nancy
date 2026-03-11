@extends('layouts.app')

@section('title','Home')

@section('content')

<!-- HERO -->
<section id="home" class="bg-gray-900 text-white pt-32 pb-40">

<div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

<div>

<h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-8">
Building Modern<br>Digital Products
</h1>

<p class="text-lg text-gray-300 mb-10 max-w-xl">
We are a digital development studio focused on creating high quality web,
mobile applications and user centered design experiences.
</p>

<a href="#services"
class="bg-teal-500 hover:bg-teal-400 px-8 py-4 rounded-xl font-medium transition">
Our Services
</a>

</div>

<div class="hidden lg:flex justify-center">
<div class="bg-gray-800 border border-gray-700 rounded-3xl p-16">
<!-- simple svg illustration -->
<svg xmlns="http://www.w3.org/2000/svg"
class="w-40 h-40 text-teal-400"
fill="none"
viewBox="0 0 24 24"
stroke="currentColor">

<path stroke-linecap="round"
stroke-linejoin="round"
stroke-width="1.5"
d="M9 8L5 12L9 16M15 8L19 12L15 16M13 5L11 19"/>

</svg>
</div>
</div>

</div>

</section>



<!-- ABOUT -->
<section id="about" class="py-32 bg-gray-900">

<div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-20 items-center">

<div class="bg-gray-800 border border-gray-700 h-80 rounded-3xl flex items-center justify-center">

<svg xmlns="http://www.w3.org/2000/svg" class="w-28 h-28 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>
</svg>

</div>

<div>

<h2 class="text-4xl font-bold text-white mb-8">
Digital Development Studio
</h2>

<p class="text-gray-300 leading-relaxed mb-6">
We are a technology company that focuses on building modern digital
products. Our team specializes in user interface design, web development,
and mobile application development.
</p>

<p class="text-gray-300 leading-relaxed mb-10">
Our mission is to help businesses transform their ideas into scalable
and high-quality digital products.
</p>

<div class="grid grid-cols-2 gap-10">

<div>
<div class="text-4xl font-bold text-teal-400">120+</div>
<div class="text-gray-400">Projects</div>
</div>

<div>
<div class="text-4xl font-bold text-teal-400">80+</div>
<div class="text-gray-400">Clients</div>
</div>

</div>

</div>

</div>

</section>



<!-- SERVICES -->
<section id="services" class="py-32 bg-gray-950">

<div class="max-w-7xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center text-white mb-20">
Our Services
</h2>

<div class="grid md:grid-cols-3 gap-10">


<!-- UI UX -->
<div class="bg-gray-900 border border-gray-800 p-10 rounded-2xl hover:border-teal-400 transition">

<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-teal-400 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
d="M9.75 3v6h6V3m-6 18v-6h6v6"/>
</svg>

<h3 class="text-xl font-semibold text-white mb-3">
UI / UX Design
</h3>

<p class="text-gray-400">
Designing modern, intuitive and user-friendly digital experiences.
</p>

</div>



<!-- WEB DEV -->
<div class="bg-gray-900 border border-gray-800 p-10 rounded-2xl hover:border-teal-400 transition">

<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-teal-400 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>
</svg>

<h3 class="text-xl font-semibold text-white mb-3">
Web Development
</h3>

<p class="text-gray-400">
Building scalable, fast and modern web applications using the latest technologies.
</p>

</div>



<!-- MOBILE DEV -->
<div class="bg-gray-900 border border-gray-800 p-10 rounded-2xl hover:border-teal-400 transition">

<svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-teal-400 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<rect x="7" y="2" width="10" height="20" rx="2" stroke-width="1.5"/>
<circle cx="12" cy="18" r="1"/>
</svg>

<h3 class="text-xl font-semibold text-white mb-3">
Mobile Development
</h3>

<p class="text-gray-400">
Creating cross-platform mobile applications for Android and iOS.
</p>

</div>

</div>

</div>

</section>



<!-- STATS -->
<section class="py-32 bg-gray-900 text-white">

<div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-center">

<div class="bg-gray-800 border border-gray-700 rounded-2xl py-14">
<div class="text-5xl font-bold mb-3">120+</div>
<div class="text-gray-400">Projects Completed</div>
</div>

<div class="bg-gray-800 border border-gray-700 rounded-2xl py-14">
<div class="text-5xl font-bold mb-3">80+</div>
<div class="text-gray-400">Clients</div>
</div>

<div class="bg-gray-800 border border-gray-700 rounded-2xl py-14">
<div class="text-5xl font-bold mb-3">5+</div>
<div class="text-gray-400">Years Experience</div>
</div>

</div>

</section>



<!-- CONTACT -->
<section id="contact" class="py-32 bg-gray-100">

<div class="max-w-3xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center text-gray-900 mb-16">
Contact Us
</h2>

<form class="space-y-6 bg-white border border-gray-200 p-12 rounded-3xl shadow-sm">

<input
type="text"
placeholder="Full Name"
class="w-full border border-gray-300 px-5 py-4 rounded-xl focus:border-teal-500 outline-none"
/>

<input
type="email"
placeholder="Email Address"
class="w-full border border-gray-300 px-5 py-4 rounded-xl focus:border-teal-500 outline-none"
/>

<textarea
rows="5"
placeholder="Your message..."
class="w-full border border-gray-300 px-5 py-4 rounded-xl focus:border-teal-500 outline-none resize-none"
></textarea>

<button
class="w-full bg-teal-500 hover:bg-teal-400 text-white py-4 rounded-xl font-medium transition">
Send Message
</button>

</form>

</div>

</section>

@endsection
