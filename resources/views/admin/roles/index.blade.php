@extends('layouts.admin')

@section('title', 'Role Permissions & Access Control — Morning-IT Admin')

@section('content')
<div class="space-y-8" x-data="{ activeTab: 'permissions' }">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Access Control</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">রোল ও পারমিশন কন্ট্রোল (Roles)</h1>
            <p class="text-xs sm:text-sm text-slate-500">ম্যানেজার, শিক্ষক ও স্টাফদের কাজের পরিধি ও পারমিশন টিক চিহ্ন দিয়ে নির্ধারণ করুন এবং ব্যবহারকারীদের রোল পরিবর্তন করুন।</p>
        </div>

        <!-- Role Summary Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3.5 py-1.5 rounded-xl bg-pink-100 text-pink-800 text-xs font-black flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Admin: {{ $roleCounts['admin'] }}</span>
            </span>
            <span class="px-3.5 py-1.5 rounded-xl bg-purple-100 text-purple-800 text-xs font-black flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Manager: {{ $roleCounts['manager'] }}</span>
            </span>
            <span class="px-3.5 py-1.5 rounded-xl bg-indigo-100 text-indigo-800 text-xs font-black flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                <span>Teacher: {{ $roleCounts['instructor'] }}</span>
            </span>
            <span class="px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-black flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Student: {{ $roleCounts['student'] }}</span>
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-3 border-b-2 border-slate-200/80 pb-2">
        <button type="button" @click="activeTab = 'permissions'"
                :class="activeTab === 'permissions' ? 'bg-[#0A1128] text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100'"
                class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <span>রোল অ্যাক্সেস ও পারমিশন ম্যাট্রিক্স</span>
        </button>

        <button type="button" @click="activeTab = 'users'"
                :class="activeTab === 'users' ? 'bg-[#0A1128] text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100'"
                class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span>ইউজারদের রোল পরিবর্তন ও ব্যবস্থাপনা</span>
        </button>
    </div>

    <!-- TAB 1: Role Permissions Matrix (টিক চিহ্ন দিয়ে পারমিশন কন্ট্রোল) -->
    <div x-show="activeTab === 'permissions'" class="space-y-6">
        
        <!-- Info Banner -->
        <div class="p-5 rounded-3xl bg-gradient-to-r from-pink-50 via-purple-50 to-indigo-50 border-2 border-pink-200/70 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-2xl bg-[#E11D74] text-white flex items-center justify-center shrink-0 shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-sm sm:text-base text-slate-900">কে কতটুকু দেখতে পারবে? টিক চিহ্ন দিয়ে নির্ধারণ করুন</h3>
                    <p class="text-xs text-slate-600">ম্যানেজার বা টিচার লগইন করলে কোন কোন মেনু ও ফিচার দেখতে পারবে তা টিক চিহ্ন দিয়ে নিয়ন্ত্রণ করুন। Super Admin সবসময় সবকিছুর সম্পূর্ণ অ্যাক্সেস পায়।</p>
                </div>
            </div>
        </div>

        <!-- Form for Permissions Matrix -->
        <form action="{{ route('admin.roles.update-permissions') }}" method="POST" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden p-6 sm:p-8 space-y-6">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b-2 border-slate-200/80 text-xs font-black text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6 rounded-l-2xl">মডিউল ও ফিচারের নাম</th>
                            <th class="py-4 px-6">ক্যাটাগরি</th>
                            <th class="py-4 px-6 text-center bg-purple-50/50 text-purple-900 border-x border-slate-200/60">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>Manager (ম্যানেজার)</span>
                                </span>
                            </th>
                            <th class="py-4 px-6 text-center bg-indigo-50/50 text-indigo-900 border-r border-slate-200/60">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                    <span>Teacher (শিক্ষক)</span>
                                </span>
                            </th>
                            <th class="py-4 px-6 text-center bg-pink-50/50 text-pink-900 rounded-r-2xl">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>Super Admin</span>
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium">
                        @foreach($modules as $mKey => $mod)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            
                            <!-- Module Info -->
                            <td class="py-4 px-6">
                                <p class="font-heading font-extrabold text-slate-950 text-sm">{{ $mod['label'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $mod['description'] }}</p>
                            </td>

                            <!-- Category -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[10px] font-extrabold">
                                    {{ $mod['category'] }}
                                </span>
                            </td>

                            <!-- Manager Checkbox -->
                            <td class="py-4 px-6 text-center bg-purple-50/20 border-x border-slate-200/60">
                                <label class="inline-flex items-center justify-center cursor-pointer p-2">
                                    <input type="checkbox" 
                                           name="permissions[manager][{{ $mod['key'] }}]" 
                                           value="1" 
                                           {{ !empty($permissions['manager'][$mod['key']]) ? 'checked' : '' }}
                                           class="w-5 h-5 text-purple-600 rounded-lg border-slate-300 focus:ring-purple-500 cursor-pointer">
                                </label>
                            </td>

                            <!-- Teacher Checkbox -->
                            <td class="py-4 px-6 text-center bg-indigo-50/20 border-r border-slate-200/60">
                                <label class="inline-flex items-center justify-center cursor-pointer p-2">
                                    <input type="checkbox" 
                                           name="permissions[instructor][{{ $mod['key'] }}]" 
                                           value="1" 
                                           {{ !empty($permissions['instructor'][$mod['key']]) ? 'checked' : '' }}
                                           class="w-5 h-5 text-indigo-600 rounded-lg border-slate-300 focus:ring-indigo-500 cursor-pointer">
                                </label>
                            </td>

                            <!-- Admin (Always Full Access) -->
                            <td class="py-4 px-6 text-center bg-pink-50/20">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-black bg-pink-100 text-pink-800">
                                    <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>সবসময় অ্যাক্সেস</span>
                                </span>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-500 font-medium">টিক চিহ্ন দিয়ে যেকোনো সময় রোল পারমিশন পরিবর্তন করা যাবে।</p>
                <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>পারমিশন সংরক্ষণ করুন (Save Permissions)</span>
                </button>
            </div>
        </form>

    </div>

    <!-- TAB 2: User Role Management (ইউজারদের রোল পরিবর্তন) -->
    <div x-show="activeTab === 'users'" class="space-y-6" style="display: none;">
        
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden p-6 sm:p-8 space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-xl text-slate-950">ব্যবহারকারীদের রোল পরিবর্তন</h3>
                    <p class="text-xs text-slate-500">যেকোনো শিক্ষার্থী বা সদস্যকে ম্যানেজার, শিক্ষক বা অ্যাডমিন হিসেবে রোল নির্ধারণ করুন।</p>
                </div>

                <!-- Filter & Search -->
                <form method="GET" action="{{ route('admin.roles.index') }}" class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:bg-white focus:border-pink-500 outline-none w-48 sm:w-64">
                    
                    <select name="role_filter" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                        <option value="all" {{ request('role_filter') === 'all' ? 'selected' : '' }}>সকল রোল</option>
                        <option value="admin" {{ request('role_filter') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ request('role_filter') === 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="instructor" {{ request('role_filter') === 'instructor' ? 'selected' : '' }}>Teacher</option>
                        <option value="student" {{ request('role_filter') === 'student' ? 'selected' : '' }}>Student</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs">
                        Search
                    </button>
                </form>
            </div>

            <!-- Users Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-black text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-5">ব্যবহারকারীর তথ্য</th>
                            <th class="py-3 px-5">যোগাযোগ</th>
                            <th class="py-3 px-5 text-center">বর্তমান রোল</th>
                            <th class="py-3 px-5 text-right">রোল পরিবর্তন করুন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($users as $u)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            
                            <!-- Name & Avatar -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#0A1128] text-white flex items-center justify-center font-black text-sm shrink-0">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-slate-900">{{ $u->name }}</p>
                                        <p class="text-[10px] text-slate-400">User ID: #{{ $u->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact -->
                            <td class="py-4 px-5 text-slate-600">
                                <p class="font-semibold text-slate-800">{{ $u->email }}</p>
                                <p class="text-[11px] text-slate-500">{{ $u->phone ?? 'No Phone' }}</p>
                            </td>

                            <!-- Current Role -->
                            <td class="py-4 px-5 text-center">
                                @if($u->role === 'admin')
                                    <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-pink-800 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>Super Admin</span>
                                    </span>
                                @elseif($u->role === 'manager')
                                    <span class="px-3 py-1 rounded-full text-xs font-black bg-purple-100 text-purple-800 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span>Manager</span>
                                    </span>
                                @elseif($u->role === 'instructor')
                                    <span class="px-3 py-1 rounded-full text-xs font-black bg-indigo-100 text-indigo-800 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                        <span>Teacher</span>
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-black bg-slate-100 text-slate-700 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        <span>Student</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Change Role Form -->
                            <td class="py-4 px-5 text-right">
                                @if($u->id === 1)
                                    <span class="text-xs font-bold text-slate-400">Master Founder (অপরিবর্তনীয়)</span>
                                @else
                                    <form action="{{ route('admin.roles.assign') }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                                        <select name="role" class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                                            <option value="student" {{ $u->role === 'student' ? 'selected' : '' }}>Student (শিক্ষার্থী)</option>
                                            <option value="instructor" {{ $u->role === 'instructor' ? 'selected' : '' }}>Teacher (শিক্ষক)</option>
                                            <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manager (ম্যানেজার)</option>
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin (অ্যাডমিন)</option>
                                        </select>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-extrabold text-xs transition-colors">
                                            Save Role
                                        </button>
                                    </form>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 text-slate-400 font-bold">কোনো ব্যবহারকারী পাওয়া যায়নি।</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</div>
@endsection
