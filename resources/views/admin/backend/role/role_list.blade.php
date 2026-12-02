@extends('admin.dashboard')
@section('admin_title', 'Roles & Permissions · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Roles & Permissions</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Roles & Permissions</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.role.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Role</a>
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="scroll-x">
            <table class="tbl min-w-[820px]">
                <thead>
                    <tr>
                        <th>Permission</th>
                        <th class="text-center">Super Admin</th>
                        <th class="text-center">Editor</th>
                        <th class="text-center">Sub Editor</th>
                        <th class="text-center">Reporter</th>
                        <th class="text-center">Contributor</th>
                        <th class="text-center">Moderator</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-medium">View dashboard</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Create posts</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Edit own posts</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Edit others' posts</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Publish posts</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Delete posts</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage categories & tags</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage breaking news</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Moderate comments</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Upload media</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage homepage & menus</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage widgets</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" checked class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage ads</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage users</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                    <tr>
                        <td class="font-medium">Manage settings & SEO</td>
                        <td class="text-center">
                            <input type="checkbox" checked disabled class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="accent-[#9f1d2b] w-4 h-4">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-5 border-t line flex justify-end">
            <button data-toast="Permissions saved" class="btn btn-primary">Save Permissions</button>
        </div>
    </section>

@endsection
