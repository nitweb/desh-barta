@extends('admin.dashboard')
@section('admin_title', 'Widgets · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Widgets</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Widgets</h1>
            <p class="text-sm muted mt-1">Manage the frontend sidebar widgets: prayer schedule, weather, live market and BDT exchange rates.</p>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <section class="card rounded-2xl" data-tabs>
        <div class="flex gap-5 px-5 border-b line text-sm overflow-x-auto" role="tablist">
            <button role="tab" aria-selected="true" aria-controls="wPr" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">🕌 Prayer Times</button>
            <button role="tab" aria-selected="false" aria-controls="wWe" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">⛅ Weather</button>
            <button role="tab" aria-selected="false" aria-controls="wMk" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">📈 Market Prices</button>
            <button role="tab" aria-selected="false" aria-controls="wFx" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">💱 Exchange Rates</button>
        </div>
        <form data-demo="Widget updated" id="wPr" class="p-5">
            <div class="grid md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="lbl">Source</label>
                    <select class="inp">
                        <option>Manual entry</option>
                        <option>API: Aladhan</option>
                        <option>API: Islamic Foundation BD</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Base city</label>
                    <select class="inp">
                        <option>Dhaka</option>
                        <option>Rajshahi</option>
                        <option>Rangpur</option>
                        <option>Mymensingh</option>
                        <option>Sylhet</option>
                        <option>Chattogram</option>
                        <option>Khulna</option>
                        <option>Barishal</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Calculation method</label>
                    <select class="inp">
                        <option>Karachi (Hanafi)</option>
                        <option>Muslim World League</option>
                    </select>
                </div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="lbl">Fajr</label>
                    <input type="time" class="inp" value="05:03">
                </div>
                <div>
                    <label class="lbl">Dhuhr</label>
                    <input type="time" class="inp" value="11:50">
                </div>
                <div>
                    <label class="lbl">Asr</label>
                    <input type="time" class="inp" value="15:35">
                </div>
                <div>
                    <label class="lbl">Maghrib</label>
                    <input type="time" class="inp" value="17:15">
                </div>
                <div>
                    <label class="lbl">Isha</label>
                    <input type="time" class="inp" value="18:33">
                </div>
                <div>
                    <label class="lbl">Sahri End</label>
                    <input type="time" class="inp" value="04:57">
                </div>
                <div>
                    <label class="lbl">Iftar</label>
                    <input type="time" class="inp" value="17:15">
                </div>
            </div>
            <p class="text-xs muted mt-3">City offsets (minutes from Dhaka) are applied automatically on the frontend.</p>
            <button class="btn btn-primary mt-5">Save Prayer Times</button>
        </form>
        <form data-demo="Weather updated" id="wWe" class="hidden p-5">
            <div class="grid md:grid-cols-4 gap-4 mb-5">
                <div>
                    <label class="lbl">Source</label>
                    <select class="inp">
                        <option>Manual</option>
                        <option>OpenWeather API</option>
                        <option>BMD feed</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Season label</label>
                    <input type="text" class="inp" placeholder="" value="Winter">
                </div>
                <div>
                    <label class="lbl">Rain chance %</label>
                    <input type="number" class="inp" placeholder="" value="0">
                </div>
                <div>
                    <label class="lbl">API key</label>
                    <input type="password" class="inp" placeholder="••••••••" value="">
                </div>
            </div>
            <div class="scroll-x">
                <table class="tbl min-w-[520px]">
                    <thead>
                        <tr>
                            <th>City</th>
                            <th>Current °C</th>
                            <th>Max °C</th>
                            <th>Condition</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-medium">Dhaka</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="24">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="29">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Rajshahi</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="22">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="27">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Rangpur</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="20">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="26">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Mymensingh</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="22">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="28">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Sylhet</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="23">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="28">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Chattogram</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="26">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="30">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Khulna</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="24">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="29">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-medium">Barishal</td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="25">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-20" value="29">
                            </td>
                            <td>
                                <select class="inp !py-1.5">
                                    <option>☁ Cloudy</option>
                                    <option>☀ Sunny</option>
                                    <option>🌧 Rain</option>
                                    <option>🌫 Fog</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary mt-5">Save Weather</button>
        </form>
        <form data-demo="Market prices updated" id="wMk" class="hidden p-5">
            <div class="grid md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="lbl">Source</label>
                    <select class="inp">
                        <option>Manual</option>
                        <option>TradingView widget</option>
                        <option>Custom API</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Auto refresh</label>
                    <select class="inp">
                        <option>Every 5 min</option>
                        <option>Every 15 min</option>
                        <option>Hourly</option>
                    </select>
                </div>
            </div>
            <div class="scroll-x">
                <table class="tbl min-w-[620px]">
                    <thead>
                        <tr>
                            <th>Symbol</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Change</th>
                            <th>Show</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input class="inp !py-1.5 !w-24 font-semibold" value="USOIL">
                            </td>
                            <td>
                                <input class="inp !py-1.5" value="Crude Oil ($/bbl)">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-28" value="83.32">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-24" value="-0.84">
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inp !py-1.5 !w-24 font-semibold" value="UKOIL">
                            </td>
                            <td>
                                <input class="inp !py-1.5" value="Brent Crude ($/bbl)">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-28" value="90.78">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-24" value="-0.91">
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inp !py-1.5 !w-24 font-semibold" value="GOLD">
                            </td>
                            <td>
                                <input class="inp !py-1.5" value="Gold ($/oz)">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-28" value="3653.55">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-24" value="+87.02">
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inp !py-1.5 !w-24 font-semibold" value="SILVER">
                            </td>
                            <td>
                                <input class="inp !py-1.5" value="Silver ($/oz)">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-28" value="43.73">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-24" value="+2.19">
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="inp !py-1.5 !w-24 font-semibold" value="DSEX">
                            </td>
                            <td>
                                <input class="inp !py-1.5" value="Dhaka Stock Exchange">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-28" value="5412.80">
                            </td>
                            <td>
                                <input class="inp !py-1.5 !w-24" value="+18.4">
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary mt-5">Save Prices</button>
        </form>
        <form data-demo="Exchange rates updated" id="wFx" class="hidden p-5">
            <div class="grid md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="lbl">Source</label>
                    <select class="inp">
                        <option>Manual</option>
                        <option>Bangladesh Bank feed</option>
                        <option>exchangerate API</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Last updated</label>
                    <input type="date" class="inp" value="2026-11-28">
                </div>
            </div>
            <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 text-[11px] font-semibold muted uppercase mb-2">
                <span>Flag</span>
                <span>Code</span>
                <span>Name</span>
                <span>1 = BDT</span>
                <span></span>
            </div>
            <div id="fxList" class="space-y-2">
                <div data-tpl class="hidden grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="">
                    <input class="inp" value="">
                    <input class="inp" value="">
                    <input class="inp" value="">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇺🇸">
                    <input class="inp" value="USD">
                    <input class="inp" value="US Dollar">
                    <input class="inp" value="125.34">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇪🇺">
                    <input class="inp" value="EUR">
                    <input class="inp" value="Euro">
                    <input class="inp" value="137.54">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇬🇧">
                    <input class="inp" value="GBP">
                    <input class="inp" value="British Pound">
                    <input class="inp" value="164.46">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇯🇵">
                    <input class="inp" value="JPY">
                    <input class="inp" value="Japanese Yen">
                    <input class="inp" value="0.79">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇨🇳">
                    <input class="inp" value="CNY">
                    <input class="inp" value="Chinese Yuan">
                    <input class="inp" value="18.83">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇮🇳">
                    <input class="inp" value="INR">
                    <input class="inp" value="Indian Rupee">
                    <input class="inp" value="1.35">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇦🇪">
                    <input class="inp" value="AED">
                    <input class="inp" value="UAE Dirham">
                    <input class="inp" value="34.13">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇸🇦">
                    <input class="inp" value="SAR">
                    <input class="inp" value="Saudi Riyal">
                    <input class="inp" value="33.42">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇸🇬">
                    <input class="inp" value="SGD">
                    <input class="inp" value="Singapore Dollar">
                    <input class="inp" value="97.23">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-[40px_1fr_1fr_1fr_32px] gap-2 items-center">
                    <input class="inp !px-1 text-center" value="🇲🇾">
                    <input class="inp" value="MYR">
                    <input class="inp" value="Malaysian Ringgit">
                    <input class="inp" value="30.42">
                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
            <div class="flex gap-2 mt-5">
                <button type="button" data-add-row="fxList" class="btn btn-ghost">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg> Add Currency</button>
                <button class="btn btn-primary">Save Rates</button>
            </div>
        </form>
    </section>

@endsection
