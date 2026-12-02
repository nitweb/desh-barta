@extends('frontend.dashboard')
@section('frontend_title', 'Weather – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Weather</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Weather</h1>
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        <section class="card rounded-2xl overflow-hidden shadow-sm" aria-label="Weather">
            <div class="weather-head text-white px-5 pt-5 pb-12 relative">
                <h3 class="font-serif text-2xl font-bold">Today's Weather</h3>
                <p class="text-sm text-white/80 mt-1">Updated 10:16 AM · Winter</p>
                <span class="absolute right-5 top-4 text-5xl">⛅</span>
            </div>
            <div class="mx-4 -mt-8 relative card rounded-xl grid grid-cols-3 text-center py-3 shadow">
                <div class="">
                    <p class="font-bold ">24°</p>
                    <p class="text-[11px] muted">Avg Temp</p>
                </div>
                <div class="border-x line">
                    <p class="font-bold text-rose-600">29°</p>
                    <p class="text-[11px] muted">Max Temp</p>
                </div>
                <div class="">
                    <p class="font-bold ">0%</p>
                    <p class="text-[11px] muted">Rain</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5 p-4">
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Dhaka</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">24°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Rajshahi</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">22°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Rangpur</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">20°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Mymensingh</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">22°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Sylhet</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">23°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Chattogram</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">26°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Khulna</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">24°C</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Barishal</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">25°C</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-between px-4 py-3 border-t line text-xs">
                <span class="muted">Source: BMD</span>
                <a href="{{ route('weather.details') }}" class="font-semibold">See All →</a>
            </div>
        </section>
        <section class="prayer-card rounded-2xl overflow-hidden text-white shadow-lg" aria-label="Prayer schedule">
            <div class="flex items-center justify-between px-5 py-4 bg-emerald-800/60">
                <h3 class="font-serif font-bold">Prayer Schedule</h3>
                <select id="prayerCity" class="bg-white/10 border border-white/20 rounded-full text-xs px-3 py-1.5 text-amber-100 outline-none">
                    <option class="text-black">Dhaka</option>
                    <option class="text-black">Chattogram</option>
                    <option class="text-black">Sylhet</option>
                    <option class="text-black">Rajshahi</option>
                    <option class="text-black">Khulna</option>
                    <option class="text-black">Barishal</option>
                    <option class="text-black">Rangpur</option>
                    <option class="text-black">Mymensingh</option>
                </select>
            </div>
            <ul>
                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌅</span>
                    <span class="flex-1 font-semibold">Fajr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="fajr">
                    </span>
                </li>
                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">☀️</span>
                    <span class="flex-1 font-semibold">Dhuhr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="dhuhr">
                    </span>
                </li>
                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌤</span>
                    <span class="flex-1 font-semibold">Asr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="asr">
                    </span>
                </li>
                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌇</span>
                    <span class="flex-1 font-semibold">Maghrib</span>
                    <span class="p-time text-sm text-gray-300" data-pt="maghrib">
                    </span>
                </li>
                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌙</span>
                    <span class="flex-1 font-semibold">Isha</span>
                    <span class="p-time text-sm text-gray-300" data-pt="isha">
                    </span>
                </li>
            </ul>
            <div class="grid grid-cols-2 divide-x divide-white/10 py-4 text-center bg-black/20">
                <div>
                    <p class="text-xs text-gray-400">Sahri End</p>
                    <p class="font-bold text-amber-300" data-pt="sahri">
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Iftar Start</p>
                    <p class="font-bold text-amber-300" data-pt="iftar">
                    </p>
                </div>
            </div>
        </section>
    </div>

@endsection
