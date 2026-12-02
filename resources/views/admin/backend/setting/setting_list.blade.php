@extends('admin.dashboard')
@section('admin_title', 'Settings · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Settings</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Settings</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <section class="card rounded-2xl" data-tabs>
        <div class="flex gap-5 px-5 border-b line text-sm overflow-x-auto" role="tablist">
            <button role="tab" aria-selected="true" aria-controls="sG" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">General</button>
            <button role="tab" aria-selected="false" aria-controls="sB" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Branding</button>
            <button role="tab" aria-selected="false" aria-controls="sC" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Contact & Footer</button>
            <button role="tab" aria-selected="false" aria-controls="sS" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Social</button>
            <button role="tab" aria-selected="false" aria-controls="sR" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Reading & Comments</button>
            <button role="tab" aria-selected="false" aria-controls="sE" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Email / SMTP</button>
            <button role="tab" aria-selected="false" aria-controls="sI" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Integrations</button>
            <button role="tab" aria-selected="false" aria-controls="sM" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Maintenance</button>
        </div>
        <form data-demo="Settings saved" class="p-5">
            <div id="sG" class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Site name</label>
                    <input type="text" class="inp" placeholder="" value="DeshBarta">
                </div>
                <div>
                    <label class="lbl">Tagline</label>
                    <input type="text" class="inp" placeholder="" value="Truth · Trust · Tomorrow">
                </div>
                <div>
                    <label class="lbl">Site URL</label>
                    <input type="text" class="inp" placeholder="" value="https://deshbarta.com">
                </div>
                <div>
                    <label class="lbl">Admin email</label>
                    <input type="text" class="inp" placeholder="" value="admin@deshbarta.com">
                </div>
                <div>
                    <label class="lbl">Timezone</label>
                    <select class="inp">
                        <option>Asia/Dhaka (GMT+6)</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Date format</label>
                    <select class="inp">
                        <option>28 November 2026</option>
                        <option>28/11/2026</option>
                        <option>Nov 28, 2026</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Default language</label>
                    <select class="inp">
                        <option>English</option>
                        <option>বাংলা</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Bangla edition URL</label>
                    <input type="text" class="inp" placeholder="https://bangla.deshbarta.com" value="">
                </div>
            </div>
            <div id="sB" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Logo (light)</label>
                    <input type="file" class="inp">
                </div>
                <div>
                    <label class="lbl">Logo (dark)</label>
                    <input type="file" class="inp">
                </div>
                <div>
                    <label class="lbl">Favicon</label>
                    <input type="file" class="inp">
                </div>
                <div>
                    <label class="lbl">Brand color</label>
                    <input type="color" value="#9f1d2b" class="inp !p-1 h-10">
                </div>
                <div>
                    <label class="lbl">Headline font</label>
                    <select class="inp">
                        <option>Merriweather</option>
                        <option>Playfair Display</option>
                        <option>Noto Serif</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Body font</label>
                    <select class="inp">
                        <option>Inter</option>
                        <option>Roboto</option>
                        <option>Hind Siliguri</option>
                    </select>
                </div>
                <div class="md:col-span-2 rounded-xl border line px-4">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Allow readers to switch dark mode</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Default to dark mode</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div id="sC" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Office address</label>
                    <textarea rows="2" class="inp" placeholder="">Level 7, 27 Kazi Nazrul Islam Ave, Karwan Bazar, Dhaka-1215</textarea>
                </div>
                <div>
                    <label class="lbl">About text (footer)</label>
                    <textarea rows="2" class="inp" placeholder=""></textarea>
                </div>
                <div>
                    <label class="lbl">News phone</label>
                    <input type="text" class="inp" placeholder="" value="+880 1700-000000">
                </div>
                <div>
                    <label class="lbl">Ads phone</label>
                    <input type="text" class="inp" placeholder="" value="+880 1800-000000">
                </div>
                <div>
                    <label class="lbl">News email</label>
                    <input type="text" class="inp" placeholder="" value="news@deshbarta.com">
                </div>
                <div>
                    <label class="lbl">Editor name</label>
                    <input type="text" class="inp" placeholder="" value="A. Rahman">
                </div>
                <div>
                    <label class="lbl">Publisher line</label>
                    <input type="text" class="inp" placeholder="" value="DeshBarta Media Ltd.">
                </div>
                <div>
                    <label class="lbl">Copyright text</label>
                    <input type="text" class="inp" placeholder="" value="© 2026 DeshBarta Media Ltd.">
                </div>
            </div>
            <div id="sS" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Facebook</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">X / Twitter</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">YouTube</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">LinkedIn</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">Instagram</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">WhatsApp Channel</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">Google Play app</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
                <div>
                    <label class="lbl">App Store app</label>
                    <input type="text" class="inp" placeholder="https://" value="">
                </div>
            </div>
            <div id="sR" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Posts per page</label>
                    <input type="number" class="inp" placeholder="" value="12">
                </div>
                <div>
                    <label class="lbl">Latest ticker items</label>
                    <input type="number" class="inp" placeholder="" value="8">
                </div>
                <div class="md:col-span-2 rounded-xl border line px-4">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Enable comments</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Hold all comments for moderation</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Require name & email</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Enable reCAPTCHA</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show reading time & word count</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show social share buttons</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div id="sE" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">SMTP host</label>
                    <input type="text" class="inp" placeholder="smtp.mailgun.org" value="">
                </div>
                <div>
                    <label class="lbl">Port</label>
                    <input type="text" class="inp" placeholder="" value="587">
                </div>
                <div>
                    <label class="lbl">Username</label>
                    <input type="text" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">Password</label>
                    <input type="password" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">From name</label>
                    <input type="text" class="inp" placeholder="" value="DeshBarta">
                </div>
                <div>
                    <label class="lbl">Encryption</label>
                    <select class="inp">
                        <option>TLS</option>
                        <option>SSL</option>
                        <option>None</option>
                    </select>
                </div>
                <div>
                    <button type="button" data-toast="Test email sent" class="btn btn-ghost">Send test email</button>
                </div>
            </div>
            <div id="sI" class="hidden grid md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">reCAPTCHA site key</label>
                    <input type="text" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">reCAPTCHA secret</label>
                    <input type="password" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">OneSignal / FCM push key</label>
                    <input type="text" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">Disqus shortname (optional)</label>
                    <input type="text" class="inp" placeholder="" value="">
                </div>
                <div>
                    <label class="lbl">CDN URL</label>
                    <input type="text" class="inp" placeholder="https://cdn.deshbarta.com" value="">
                </div>
                <div>
                    <label class="lbl">Cache driver</label>
                    <select class="inp">
                        <option>Redis</option>
                        <option>File</option>
                        <option>Memcached</option>
                    </select>
                </div>
                <div>
                    <button type="button" data-toast="Cache cleared" class="btn btn-ghost">Clear cache</button>
                </div>
            </div>
            <div id="sM" class="hidden space-y-4">
                <div class="rounded-xl border line px-4">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Maintenance mode</p>
                            <p class="text-xs muted">Visitors see a maintenance page; admins can still log in</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Daily automatic backup</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="lbl">Maintenance message</label>
                    <textarea rows="3" class="inp" placeholder="">We are upgrading our site. Back shortly.</textarea>
                </div>
                <div class="flex gap-2">
                    <button type="button" data-toast="Backup started" class="btn btn-ghost">Backup now</button>
                    <button type="button" data-toast="Download started" class="btn btn-ghost">Download last backup</button>
                </div>
            </div>
            <div class="mt-6 pt-5 border-t line">
                <button class="btn btn-primary !px-6">Save Settings</button>
            </div>
        </form>
    </section>

@endsection
