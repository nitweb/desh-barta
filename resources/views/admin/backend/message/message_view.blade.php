@extends('admin.dashboard')
@section('admin_title', 'View Message · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>View Message</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">View Message</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.message.list') }}" class="btn btn-ghost">Back to Messages</a>
        </div>
    </div>
    <form data-demo="View Message saved successfully" data-redirect-after="{{ route('admin.message.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Advertising inquiry</h2>
                </div>
                <div class="p-5">
                    <div class="text-sm space-y-1 pb-4 border-b line">
                        <p>
                            <b>From:</b> Karim Uddin &lt;karim@company.com&gt;
                        </p>
                        <p>
                            <b>Phone:</b> +880 1711-000000
                        </p>
                        <p>
                            <b>Received:</b> 28 Nov 2026, 9:14 AM
                        </p>
                    </div>
                    <div class="py-5 text-sm leading-relaxed">Hello, we would like to run a homepage banner campaign for two weeks in December. Please share your rate card and available slots.<br>
                        <br>Thanks,<br>Karim
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Reply</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-3">
                        <textarea rows="5" class="inp" placeholder="Write a reply…"></textarea>
                        <button type="button" data-toast="Reply sent" class="btn btn-primary">Send Reply</button>
                    </div>
                </div>
            </section>
        </div>
        <div class="xl:col-span-4 space-y-6 xl:sticky xl:top-20 self-start">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Message</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Department</label>
                            <select class="inp">
                                <option>Advertise</option>
                                <option>Editorial</option>
                                <option>Correction</option>
                                <option>Tip</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Status</label>
                            <select class="inp">
                                <option>New</option>
                                <option>Replied</option>
                                <option>Closed</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Assign to</label>
                            <select class="inp">
                                <option>Staff Correspondent</option>
                                <option>Online Desk</option>
                                <option>Sports Desk</option>
                                <option>Business Desk</option>
                                <option>A. Rahman</option>
                            </select>
                        </div>
                        <button type="button" data-confirm="This message will be deleted." data-redirect="{{ route('admin.message.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete</button>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
