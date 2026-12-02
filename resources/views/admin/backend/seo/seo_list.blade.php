@extends('admin.dashboard')
@section('admin_title', 'SEO · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>SEO</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">SEO</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <form data-demo="SEO settings saved" class="xl:col-span-2 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Global Meta</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Site title</label>
                            <input type="text" class="inp" placeholder="" value="DeshBarta – Latest Bangladesh & World News">
                        </div>
                        <div>
                            <label class="lbl">Title separator / format</label>
                            <select class="inp">
                                <option>%post_title% – %site_name%</option>
                                <option>%post_title% | %site_name%</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Default meta description</label>
                            <textarea rows="3" class="inp" placeholder="">DeshBarta – Bangladesh&#39;s trusted English news portal: latest news, politics, business, sports, opinion and more.</textarea>
                        </div>
                        <div>
                            <label class="lbl">Default OG image</label>
                            <input type="file" class="inp">
                            <p class="text-[11px] muted mt-1">1200×630</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Schema & Google News</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Organization type</label>
                                <select class="inp">
                                    <option>NewsMediaOrganization</option>
                                    <option>Organization</option>
                                </select>
                            </div>
                            <div>
                                <label class="lbl">Publisher logo (600×60)</label>
                                <input type="file" class="inp">
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">NewsArticle schema on posts</p>
                                <p class="text-xs muted">Includes author, datePublished, dateModified, image</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">BreadcrumbList schema</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Google News sitemap (last 48h)</p>
                                <p class="text-xs muted">/news-sitemap.xml</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">AMP pages</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span></span>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Verification & Analytics</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Google Search Console</label>
                            <input type="text" class="inp" placeholder="google-site-verification=…" value="">
                        </div>
                        <div>
                            <label class="lbl">Bing Webmaster</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Google Analytics 4 ID</label>
                            <input type="text" class="inp" placeholder="G-XXXXXXX" value="">
                        </div>
                        <div>
                            <label class="lbl">Google Tag Manager</label>
                            <input type="text" class="inp" placeholder="GTM-XXXX" value="">
                        </div>
                        <div>
                            <label class="lbl">Facebook Pixel</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Facebook App ID</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">robots.txt</h2>
                </div>
                <div class="p-5">
                    <textarea rows="6" class="inp" placeholder="">User-agent: *
    Disallow: /admin/
    Disallow: /search
    Sitemap: https://deshbarta.com/sitemap.xml
    Sitemap: https://deshbarta.com/news-sitemap.xml</textarea>
                </div>
            </section>
            <button class="btn btn-primary !py-3">Save SEO Settings</button>
        </form>
        <div class="space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Sitemaps</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                        <code class="text-xs">/sitemap.xml</code>
                        <span class="badge b-green">OK</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                        <code class="text-xs">/news-sitemap.xml</code>
                        <span class="badge b-green">OK</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                        <code class="text-xs">/sitemap-posts.xml</code>
                        <span class="badge b-green">OK</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                        <code class="text-xs">/sitemap-categories.xml</code>
                        <span class="badge b-green">OK</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                        <code class="text-xs">/sitemap-tags.xml</code>
                        <span class="badge b-green">OK</span>
                    </div>
                    <button data-toast="Sitemaps regenerated" class="btn btn-ghost w-full mt-4">Regenerate</button>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Redirects (301)</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center gap-2 border line rounded-lg p-2">
                            <code class="flex-1 truncate">/old-news/123</code>→<code class="flex-1 truncate">/news/agri-plan</code>
                        </div>
                        <div class="flex items-center gap-2 border line rounded-lg p-2">
                            <code class="flex-1 truncate">/sports-news</code>→<code class="flex-1 truncate">/sports</code>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mt-3">
                        <input type="text" class="inp" placeholder="/from" value="">
                        <input type="text" class="inp" placeholder="/to" value="">
                    </div>
                    <a href="{{ route('admin.redirect.add') }}" class="btn btn-ghost w-full mt-2">Add Redirect</a>
                    <a href="{{ route('admin.redirect.edit') }}" class="block text-center text-xs brand mt-2">Edit existing →</a>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">SEO Health</h2>
                </div>
                <div class="p-5">
                    <div class="flex justify-between py-2 text-sm">
                        <span>Posts missing meta desc</span>
                        <b class="text-amber-600">42</b>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span>Images missing alt</span>
                        <b class="text-rose-600">118</b>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span>Broken links</span>
                        <b class="text-rose-600">3</b>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span>Core Web Vitals</span>
                        <b class="text-emerald-600">Good</b>
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection
