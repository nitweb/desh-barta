@extends('frontend.dashboard')
@section('frontend_title', 'Markets – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Markets</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Markets</h1>
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        <section class="card rounded-2xl p-5" aria-label="Market">
            <div class="flex justify-between items-center mb-2">
                <h3 class="font-bold flex items-center gap-2">📈 Live Market Prices</h3>
                <a href="{{ route('markets.details') }}" class="text-xs font-semibold">All →</a>
            </div>
            <ul>
                <li class="flex items-center gap-3 py-3 border-b line last:border-0">
                    <span class="w-10 h-10 rounded-full grid place-items-center text-white text-xs font-bold" style="background:#111">US</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">USOIL</p>
                        <p class="text-xs muted">Crude Oil ($/bbl)</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-sm tabular-nums">83.32</p>
                        <p class="text-xs tabular-nums text-rose-600">-0.84 -1.00%</p>
                    </div>
                </li>
                <li class="flex items-center gap-3 py-3 border-b line last:border-0">
                    <span class="w-10 h-10 rounded-full grid place-items-center text-white text-xs font-bold" style="background:#111">UK</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">UKOIL</p>
                        <p class="text-xs muted">Brent Crude ($/bbl)</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-sm tabular-nums">90.78</p>
                        <p class="text-xs tabular-nums text-rose-600">-0.91 -0.99%</p>
                    </div>
                </li>
                <li class="flex items-center gap-3 py-3 border-b line last:border-0">
                    <span class="w-10 h-10 rounded-full grid place-items-center text-white text-xs font-bold" style="background:#d4a017">GO</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">GOLD</p>
                        <p class="text-xs muted">Gold ($/oz)</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-sm tabular-nums">3,653.55</p>
                        <p class="text-xs tabular-nums text-emerald-600">+87.02 +2.44%</p>
                    </div>
                </li>
                <li class="flex items-center gap-3 py-3 border-b line last:border-0">
                    <span class="w-10 h-10 rounded-full grid place-items-center text-white text-xs font-bold" style="background:#9ca3af">SI</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">SILVER</p>
                        <p class="text-xs muted">Silver ($/oz)</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-sm tabular-nums">43.73</p>
                        <p class="text-xs tabular-nums text-emerald-600">+2.19 +5.28%</p>
                    </div>
                </li>
                <li class="flex items-center gap-3 py-3 border-b line last:border-0">
                    <span class="w-10 h-10 rounded-full grid place-items-center text-white text-xs font-bold" style="background:#9f1d2b">DS</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">DSEX</p>
                        <p class="text-xs muted">Dhaka Stock Exchange</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-sm tabular-nums">5,412.80</p>
                        <p class="text-xs tabular-nums text-emerald-600">+18.4 +0.34%</p>
                    </div>
                </li>
            </ul>
        </section>
        <section class="card rounded-2xl p-5" aria-label="Exchange rates">
            <div class="flex justify-between items-baseline mb-3 pb-3 border-b line">
                <h3 class="font-bold">BDT Exchange Rates</h3>
                <span class="text-[11px] muted">Updated today</span>
            </div>
            <ul class="space-y-1.5 max-h-[380px] overflow-y-auto pr-1">
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇺🇸</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">USD</p>
                        <p class="text-[11px] muted">US Dollar</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 125.34</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇪🇺</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">EUR</p>
                        <p class="text-[11px] muted">Euro</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 137.54</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇬🇧</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">GBP</p>
                        <p class="text-[11px] muted">British Pound</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 164.46</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇯🇵</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">JPY</p>
                        <p class="text-[11px] muted">Japanese Yen</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 0.79</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇨🇳</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">CNY</p>
                        <p class="text-[11px] muted">Chinese Yuan</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 18.83</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇮🇳</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">INR</p>
                        <p class="text-[11px] muted">Indian Rupee</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 1.35</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇦🇪</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">AED</p>
                        <p class="text-[11px] muted">UAE Dirham</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 34.13</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇸🇦</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">SAR</p>
                        <p class="text-[11px] muted">Saudi Riyal</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 33.42</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇸🇬</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">SGD</p>
                        <p class="text-[11px] muted">Singapore Dollar</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 97.23</p>
                </li>
                <li class="flex items-center gap-3 rounded-lg px-3 py-2 bg-black/[.025] dark:bg-white/5">
                    <span class="text-2xl leading-none">🇲🇾</span>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">MYR</p>
                        <p class="text-[11px] muted">Malaysian Ringgit</p>
                    </div>
                    <p class="text-sm font-semibold tabular-nums">৳ 30.42</p>
                </li>
            </ul>
        </section>
    </div>

@endsection
