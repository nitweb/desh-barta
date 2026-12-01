@extends('frontend.dashboard')
@section('frontend_title', 'Contact Us – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="index.html">Home</a> / <span>Contact Us</span>
    </nav>

    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Contact Us</h1>

    <div class="grid md:grid-cols-2 gap-8 mt-6">

        <form class="space-y-3">

            <input placeholder="Name" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent">

            <input type="email" placeholder="Email" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent">

            <input placeholder="Subject" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent">
            <textarea rows="5" placeholder="Message" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent"></textarea>

            <button class="bg-brand text-white rounded-lg px-6 py-2.5 font-semibold">Send Message</button>

        </form>

        <div class="card rounded-2xl p-6 space-y-2 text-sm">

            <p class="font-bold">DeshBarta Media Ltd.</p>

            <p>Level 7, 27 Kazi Nazrul Islam Ave, Karwan Bazar, Dhaka-1215</p>

            <p>+880 1700-000000</p>

            <p>news@deshbarta.com</p>

        </div>

    </div>

@endsection
