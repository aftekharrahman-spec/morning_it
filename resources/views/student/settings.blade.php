<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Account & Profile Settings — Morning-IT</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-800" x-data="{ 
    sidebarOpen: false,
    activeTab: 'profile',
    avatarPreview: '{{ $user->avatar ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset($user->avatar)) : '' }}',
    selectedPreset: '',
    setPreset(url) {
        this.selectedPreset = url;
        this.avatarPreview = url;
    }
}">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">
    <!-- 1. Left Sidebar Navigation -->
    @include('student.partials.sidebar')

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-6 min-w-0">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Profile & Account Settings'])

        <!-- Header -->
        <header class="bg-white rounded-3xl px-6 py-5 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">Profile & Account Settings</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">ব্যক্তিগত তথ্য, প্রোফাইল ছবি এবং পাসওয়ার্ড পরিবর্তন করুন।</p>
            </div>
            <a href="{{ route('student.dashboard') }}" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-pink-50 hover:text-pink-700 text-slate-700 font-bold text-xs transition-colors shrink-0 flex items-center gap-1.5 self-start sm:self-auto">
                <span>← Back to Dashboard</span>
            </a>
        </header>

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
            <p>• {{ $err }}</p>
            @endforeach
        </div>
        @endif

        <!-- Tab Buttons -->
        <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
            <button @click="activeTab = 'profile'" 
                    :class="activeTab === 'profile' ? 'bg-[#0A1128] text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                    class="px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profile & Photo Studio (প্রোফাইল ও ছবি)</span>
            </button>
            <button @click="activeTab = 'security'" 
                    :class="activeTab === 'security' ? 'bg-[#0A1128] text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                    class="px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>Security & Password (পাসওয়ার্ড)</span>
            </button>
        </div>

        <!-- TAB 1: Profile & Avatar Studio -->
        <div x-show="activeTab === 'profile'" class="space-y-6">
            
            <!-- 1. Avatar & Photo Creation Studio Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                <div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Profile Photo & AI Avatar Studio</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload your own photo or choose a custom 3D AI avatar for your student profile.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Current Avatar Preview (4 Cols) -->
                    <div class="lg:col-span-4 flex flex-col items-center justify-center p-6 rounded-3xl bg-slate-50 border border-slate-200 text-center space-y-4">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-full ring-4 ring-pink-500/20 p-1 bg-white shadow-xl overflow-hidden flex items-center justify-center bg-gradient-to-tr from-pink-100 to-rose-50">
                                <template x-if="avatarPreview">
                                    <img :src="avatarPreview" alt="Avatar Preview" class="w-full h-full object-cover rounded-full">
                                </template>
                                <template x-if="!avatarPreview">
                                    <div class="w-full h-full rounded-full bg-gradient-to-tr from-[#E11D74] via-[#C51162] to-[#A00D50] flex items-center justify-center text-white font-black text-3xl">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                </template>
                            </div>
                            <span class="absolute bottom-1 right-1 w-6 h-6 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-white">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </div>
                        <div>
                            <p class="font-extrabold text-sm text-slate-900">{{ $user->name }}</p>
                            <span class="text-[11px] font-bold text-pink-600 uppercase tracking-wider">{{ $user->role }}</span>
                        </div>
                    </div>

                    <!-- Upload & Avatar Presets (8 Cols) -->
                    <div class="lg:col-span-8 space-y-6">
                        
                        <!-- A. Upload Own Photo Form -->
                        <form action="{{ route('student.settings.avatar') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <label class="text-xs font-extrabold text-slate-800 block">Option 1: Upload Your Custom Photo (PNG, JPG, WEBP)</label>
                            
                            <div class="flex flex-col sm:flex-row items-center gap-3">
                                <input type="file" name="avatar_file" accept="image/*" required
                                       @change="const file = $event.target.files[0]; if(file) { avatarPreview = URL.createObjectURL(file); }"
                                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer border border-slate-200 rounded-xl p-2 bg-slate-50">
                                
                                <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-extrabold text-xs shadow-md transition-all shrink-0">
                                    Upload Photo
                                </button>
                            </div>
                            <span class="text-[11px] text-slate-400 block">Recommended square ratio (500x500px), max file size 5MB.</span>
                        </form>

                        <div class="border-t border-slate-100 pt-4"></div>

                        <!-- B. Pick an AI Vector Avatar Preset -->
                        <form action="{{ route('student.settings.avatar') }}" method="POST" class="space-y-3">
                            @csrf
                            <label class="text-xs font-extrabold text-slate-800 block">Option 2: Choose an AI 3D Tech Avatar Preset</label>
                            
                            <input type="hidden" name="avatar_preset" :value="selectedPreset">

                            <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
                                @php
                                    $presets = [
                                        'https://api.dicebear.com/7.x/bottts/svg?seed=TechMaster&backgroundColor=ffdfbf',
                                        'https://api.dicebear.com/7.x/bottts/svg?seed=RocketDev&backgroundColor=c0aede',
                                        'https://api.dicebear.com/7.x/avataaars/svg?seed=Alex&backgroundColor=b6e3f4',
                                        'https://api.dicebear.com/7.x/avataaars/svg?seed=Sophia&backgroundColor=ffd5dc',
                                        'https://api.dicebear.com/7.x/avataaars/svg?seed=Felix&backgroundColor=d1d4f9',
                                        'https://api.dicebear.com/7.x/bottts/svg?seed=CyberNinja&backgroundColor=d1f4d9',
                                    ];
                                @endphp

                                @foreach($presets as $idx => $presetUrl)
                                <button type="button" 
                                        @click="setPreset('{{ $presetUrl }}')"
                                        :class="selectedPreset === '{{ $presetUrl }}' ? 'ring-4 ring-pink-500 border-pink-500 scale-105 shadow-lg' : 'border-slate-200 hover:border-pink-300 hover:scale-105'"
                                        class="aspect-square rounded-2xl border-2 p-1.5 bg-white transition-all overflow-hidden flex items-center justify-center group">
                                    <img src="{{ $presetUrl }}" alt="Preset {{ $idx + 1 }}" class="w-full h-full object-contain">
                                </button>
                                @endforeach
                            </div>

                            <button type="submit" x-show="selectedPreset" 
                                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-md shadow-pink-500/25 transition-all flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Apply Selected Avatar</span>
                            </button>
                        </form>

                    </div>

                </div>
            </div>

            <!-- 2. Personal Information Form Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                <div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-950">Personal Information (ব্যক্তিগত তথ্য)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">সার্টিফিকেট ও প্রোফাইলে প্রদর্শিত আপনার অফিশিয়াল তথ্য।</p>
                </div>

                <form action="{{ route('student.settings.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        
                        <!-- Full Name -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-extrabold text-slate-700 block">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                        </div>

                        <!-- WhatsApp & Phone Number -->
                        <div class="space-y-1.5" x-data="{
                            whatsappVal: '{{ old('whatsapp', old('phone', $user->whatsapp ?: $user->phone)) }}',
                            clean() {
                                this.whatsappVal = (this.whatsappVal || '').replace(/[\s\.\,\-_\(\)\/]/g, '').replace(/[^0-9+]/g, '');
                            }
                        }">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-extrabold text-slate-700 block">WhatsApp Number (হোয়াটসঅ্যাপ) *</label>
                                <span class="text-[10px] text-emerald-600 font-bold">Country Code সহ</span>
                            </div>
                            <input type="text" name="phone" x-model="whatsappVal" @input="clean()" @paste="setTimeout(() => clean(), 10)"
                                   @keydown.space.prevent
                                   @keydown="if($event.key === '.' || $event.key === ',') $event.preventDefault()"
                                   required 
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all font-mono">
                            <input type="hidden" name="whatsapp" :value="whatsappVal">
                            <p class="text-[10px] text-slate-400 font-medium">কোনো ডট বা স্পেস ছাড়া কান্ট্রি কোড সহ লিখুন (যেমন: +8801707240307)</p>
                        </div>

                        <!-- Email (Read-only) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-extrabold text-slate-700 block">Email Address (Registered)</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                   class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-slate-500 cursor-not-allowed">
                        </div>

                        <!-- Professional Headline / Track -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-extrabold text-slate-700 block">Professional Headline / Learning Track</label>
                            <input type="text" name="headline" value="{{ old('headline', $user->headline) }}" 
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                        </div>

                        <!-- Verified Smart NID Identity Info -->
                        @if($user->is_nid_verified || $user->nid_number)
                        <div class="md:col-span-2 p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 text-emerald-950 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 font-bold text-xs text-emerald-900">
                                    <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[10px]">✓</span>
                                    <span>ভেরিফাইড স্মার্ট এনআইডি পরিচিতি (Verified Identity)</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[9px] font-black uppercase">Verified</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-white p-3 rounded-xl border border-emerald-100">
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase">স্মার্ট আইডি নং</span>
                                    <strong class="text-pink-600 font-mono font-bold">{{ $user->nid_number ?: 'N/A' }}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase">জন্ম তারিখ (DOB)</span>
                                    <strong class="text-slate-800 font-mono font-bold">{{ $user->nid_dob ?: ($user->dob ?: 'N/A') }}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase">ভেরিফিকেশনের তারিখ</span>
                                    <strong class="text-slate-700 text-xs">{{ $user->nid_verified_at ? $user->nid_verified_at->format('d M, Y') : 'Verified' }}</strong>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Bio / About -->
                        <div class="md:col-span-2 space-y-1.5">
                            <label class="text-xs font-extrabold text-slate-700 block">Short Bio / About Me</label>
                            <textarea name="bio" rows="3" 
                                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">{{ old('bio', $user->bio) }}</textarea>
                        </div>

                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 hover:scale-[1.01] transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- TAB 2: Security & Password Change -->
        <div x-show="activeTab === 'security'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm max-w-xl space-y-6">
                <div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-950">Change Password (পাসওয়ার্ড পরিবর্তন)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">আপনার অ্যাকাউন্টের জন্য নতুন ও শক্তিশালী পাসওয়ার্ড সেট করুন।</p>
                </div>

                <form action="{{ route('student.settings.password') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Current Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 block">Current Password *</label>
                        <input type="password" name="current_password" required 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- New Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 block">New Password *</label>
                        <input type="password" name="password" required minlength="6" 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- Confirm New Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 block">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required minlength="6" 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-3.5 rounded-2xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-extrabold text-xs shadow-lg transition-all">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </main>

</div>

</body>
</html>
