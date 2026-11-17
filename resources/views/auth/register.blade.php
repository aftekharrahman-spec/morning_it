@extends('layouts.app')

@section('title', 'Register Student Account — Morning-IT')
@section('meta_description', 'Create your verified student account on Morning-IT with Smart NID verification to access live classes, practical assignments, and mentor support.')

@section('content')
<!-- Instant Client-Side PDF417 Barcode Decoder Library (Local asset with CDN fallback) -->
<script src="{{ asset('js/zxing.min.js') }}"></script>
<script>
    if (!window.ZXing) {
        document.write('<script src="https://cdn.jsdelivr.net/npm/@zxing/library@0.21.3/umd/index.min.js"><\/script>');
    }
</script>

<section class="py-12 md:py-16 bg-white" x-data="{ 
    countryCode: '+880', 
    whatsappRaw: '{{ old('whatsapp', old('phone', '')) }}',
    dob: '{{ old('dob', '') }}',
    verifiedIsoDob: '',
    showPass: false, 
    showConfirm: false,

    // Smart NID Verification Reactive State
    nidFrontPreview: null,
    nidBackPreview: null,
    nidVerifying: false,
    nidVerified: false,
    nidVerificationToken: '{{ old('nid_verification_token', '') }}',
    nidErrorMessage: '',
    nidExtracted: {
        name: '{{ old('name', '') }}',
        smart_nid_no: '',
        dob: '',
        dob_iso: '',
        birth_year: '',
        pin_no: ''
    },
    studentName: '{{ old('name', '') }}',

    get cleanWhatsapp() {
        let raw = (this.whatsappRaw || '').trim();
        let cleaned = raw.replace(/[\s\.\,\-_\(\)\/]/g, '').replace(/[^0-9+]/g, '');
        if (!cleaned) return '';
        if (cleaned.startsWith('+')) {
            return '+' + cleaned.substring(1).replace(/[^0-9]/g, '');
        }
        if (cleaned.startsWith('880')) {
            return '+' + cleaned;
        }
        if (cleaned.startsWith('01')) {
            return '+880' + cleaned.substring(1);
        }
        let dial = this.countryCode.replace(/[^0-9]/g, '');
        return '+' + dial + cleaned.replace(/^0+/, '');
    },

    sanitizeInput(e) {
        this.whatsappRaw = this.whatsappRaw.replace(/[\s\.\,\-_\(\)\/]/g, '').replace(/[^0-9+]/g, '');
    },

    parseNidDobToDateInput(dobStr) {
        if (!dobStr) return '';
        const s = dobStr.trim();
        if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
        const months = { jan: '01', feb: '02', mar: '03', apr: '04', may: '05', jun: '06', jul: '07', aug: '08', sep: '09', oct: '10', nov: '11', dec: '12' };
        const m = s.match(/(\d{1,2})\s+([A-Za-z]{3,9})\s+(\d{4})/);
        if (m) {
            const d = m[1].padStart(2, '0');
            const monKey = m[2].substring(0, 3).toLowerCase();
            const mon = months[monKey] || '01';
            const y = m[3];
            return `${y}-${mon}-${d}`;
        }
        const m2 = s.match(/^(\d{1,2})[-\/\.](\d{1,2})[-\/\.](\d{4})$/);
        if (m2) {
            const d = m2[1].padStart(2, '0');
            const mon = m2[2].padStart(2, '0');
            const y = m2[3];
            return `${y}-${mon}-${d}`;
        }
        return '';
    },

    parseDateParts(dStr) {
        if (!dStr) return null;
        const s = dStr.trim();
        const m1 = s.match(/^(\d{4})[-\/\.](\d{1,2})[-\/\.](\d{1,2})$/);
        if (m1) {
            return { year: parseInt(m1[1]), month: parseInt(m1[2]), day: parseInt(m1[3]) };
        }
        const m2 = s.match(/^(\d{1,2})[-\/\.](\d{1,2})[-\/\.](\d{4})$/);
        if (m2) {
            return { year: parseInt(m2[3]), month: parseInt(m2[2]), day: parseInt(m2[1]) };
        }
        return null;
    },

    datesMatch(d1, d2) {
        if (!d1 || !d2) return false;
        if (d1 === d2) return true;
        const c1 = this.parseDateParts(d1);
        const c2 = this.parseDateParts(d2);
        if (!c1 || !c2) return false;
        if (c1.year !== c2.year) return false;
        const direct = (c1.day === c2.day && c1.month === c2.month);
        const transposed = (c1.day === c2.month && c1.month === c2.day);
        return direct || transposed;
    },

    onDobChanged() {
        if (this.nidVerified && this.verifiedIsoDob) {
            if (!this.datesMatch(this.dob, this.verifiedIsoDob)) {
                this.nidVerified = false;
                this.nidVerificationToken = '';
                this.nidErrorMessage = '⚠️ জন্ম তারিখ পরিবর্তন করা হয়েছে। এনআইডি কার্ডের তথ্যের সাথে মিল না থাকায় ভেরিফিকেশন বাতিল হয়েছে। কার্ডের সঠিক জন্ম তারিখ দিন অথবা পুনরায় যাচাই করুন।';
            }
        }
    },

    onFrontSelected(e) {
        const file = e.target.files[0];
        if (file) {
            this.nidFrontPreview = URL.createObjectURL(file);
            this.nidVerified = false;
            this.nidVerificationToken = '';
            this.nidErrorMessage = '';
        }
    },

    onBackSelected(e) {
        const file = e.target.files[0];
        if (file) {
            this.nidBackPreview = URL.createObjectURL(file);
            this.nidVerified = false;
            this.nidVerificationToken = '';
            this.nidErrorMessage = '';

            // Client-side instant PDF417 barcode reader via ZXing JS
            if (window.ZXing) {
                try {
                    const reader = new ZXing.BrowserPDF417Reader();
                    reader.decodeFromImageUrl(this.nidBackPreview)
                        .then((result) => {
                            if (result && result.text) {
                                const clean = result.text.replace(/[\x00-\x1F\x7F]/g, '');
                                const nameM = clean.match(/<name>([^<]+)<\/name>/i);
                                const nidM = clean.match(/<nid>([^<]+)<\/nid>/i);
                                const dobM = clean.match(/<dob>([^<]+)<\/dob>/i);
                                const pinM = clean.match(/<pin>([^<]+)<\/pin>/i);
                                if (nameM && nameM[1]) {
                                    this.nidExtracted.name = nameM[1].trim();
                                    this.studentName = this.nidExtracted.name;
                                }
                                if (nidM && nidM[1]) {
                                    this.nidExtracted.smart_nid_no = nidM[1].trim();
                                }
                                if (pinM && pinM[1]) {
                                    this.nidExtracted.pin_no = pinM[1].trim();
                                }
                                if (dobM && dobM[1]) {
                                    this.nidExtracted.dob = dobM[1].trim();
                                    const iso = this.parseNidDobToDateInput(dobM[1].trim());
                                    if (iso) {
                                        this.dob = iso;
                                        this.verifiedIsoDob = iso;
                                    }
                                }
                            }
                        })
                        .catch(() => {
                            // Barcode will be inspected by Admin in Admin Panel
                        });
                } catch(err) {}
            }
        }
    },

    verifyNidCards() {
        const frontInput = this.$refs.frontFileInput;
        const backInput = this.$refs.backFileInput;

        if (!frontInput.files || !frontInput.files[0] || !backInput.files || !backInput.files[0]) {
            this.nidErrorMessage = 'অনুগ্রহ করে এনআইডি কার্ডের সামনের (Front) ও পেছনের (Back) উভয় অংশের ছবি সিলেক্ট করুন।';
            return;
        }

        this.nidVerifying = true;
        this.nidErrorMessage = '';

        const formData = new FormData();
        formData.append('nid_front', frontInput.files[0]);
        formData.append('nid_back', backInput.files[0]);
        if (this.dob) {
            formData.append('dob', this.dob);
        }
        if (this.nidExtracted.name) formData.append('client_name', this.nidExtracted.name);
        if (this.nidExtracted.smart_nid_no) formData.append('client_nid', this.nidExtracted.smart_nid_no);
        if (this.nidExtracted.pin_no) formData.append('client_pin', this.nidExtracted.pin_no);
        if (this.nidExtracted.dob) formData.append('client_dob', this.nidExtracted.dob);

        formData.append('_token', '{{ csrf_token() }}');

        fetch('{{ route('register.verify-nid') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(async (res) => {
            const data = await res.json();
            this.nidVerifying = false;
            if (res.ok && data.success) {
                this.nidVerified = true;
                this.nidVerificationToken = data.verification_token;
                
                if (data.extracted_data) {
                    if (data.extracted_data.name) {
                        this.nidExtracted.name = data.extracted_data.name;
                        this.studentName = data.extracted_data.name;
                    }
                    if (data.extracted_data.smart_nid_no) {
                        this.nidExtracted.smart_nid_no = data.extracted_data.smart_nid_no;
                    }
                    if (data.extracted_data.dob) {
                        this.nidExtracted.dob = data.extracted_data.dob;
                        const iso = data.extracted_data.dob_iso || this.parseNidDobToDateInput(data.extracted_data.dob);
                        if (iso) {
                            this.verifiedIsoDob = iso;
                            this.dob = iso;
                        }
                    }
                }
                this.nidErrorMessage = '';
            } else {
                this.nidVerified = false;
                this.nidVerificationToken = '';
                this.nidErrorMessage = data.message || (data.errors && data.errors[0]) || 'এনআইডি যাচাই সম্পন্ন করা যায়নি। অনুগ্রহ করে পরিষ্কার ছবি দিয়ে পুনরায় চেষ্টা করুন।';
            }
        })
        .catch((err) => {
            this.nidVerifying = false;
            this.nidVerified = false;
            this.nidErrorMessage = 'সার্ভারের সাথে সংযোগ স্থাপন করা সম্ভব হয়নি। পুনরায় চেষ্টা করুন।';
        });
    },

    submitRegistration(e) {
        if (!this.nidVerified || !this.nidVerificationToken) {
            e.preventDefault();
            this.nidErrorMessage = '⚠️ রেজিস্ট্রেশন সম্পন্ন করতে প্রথমে অবশ্যই আপনার স্মার্ট এনআইডি কার্ড আপলোড করে যাচাই (Verify) করুন।';
            if (this.$refs.nidSection) {
                this.$refs.nidSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }
        if (this.verifiedIsoDob && !this.datesMatch(this.dob, this.verifiedIsoDob)) {
            e.preventDefault();
            this.nidErrorMessage = '⚠️ আপনার প্রদানকৃত জন্ম তারিখ যাচাইকৃত এনআইডি কার্ডের সাথে মেলেনি।';
            if (this.$refs.nidSection) {
                this.$refs.nidSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }
        this.sanitizeInput(e);
    }
}">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            
            <!-- Left: Authentic Studio Students Banner (5 Cols) -->
            <div class="lg:col-span-5 relative space-y-6">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Students Learning" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <!-- Top Right Morning-IT Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-lg border border-white/40">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>

                    <!-- Bottom Smart Identity Badge -->
                    <div class="absolute bottom-5 inset-x-5 p-4 rounded-2xl bg-slate-950/80 backdrop-blur-md border border-white/10 text-white space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-xs font-black uppercase tracking-wider text-emerald-400">Verified Citizen Identity</span>
                        </div>
                        <p class="text-[11px] text-slate-300">
                            অটোমেটেড স্মার্ট এনআইডি ভেরিফিকেশনের মাধ্যমে জেনুইন শিক্ষার্থীরা নিরাপদ মাইক্রো-টাস্ক ও লাইভ ক্লাসের সুযোগ পান।
                        </p>
                    </div>
                </div>

                <!-- Security Trust Points -->
                <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <h4 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                        <span class="text-pink-600">🛡️</span> এনআইডি ভেরিফিকেশন সুবিধা
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>স্মার্ট কার্ডের ফ্রন্ট ও ব্যাক (PDF417) স্বয়ংক্রিয় এআই ম্যাচিং।</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>১০০% নিরাপদ ও জিরো থার্ড-পার্টি ডাটা লিকেজ প্রোটেকশন।</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>ভেরিফিকেশন সম্পন্ন হলেই তাৎক্ষণিক অ্যাকাউন্ট সক্রিয় ও সুরক্ষিত এক্সেস।</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right: Clean Registration Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl">
                
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span>🛡️ Smart NID Verified Account</span>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        Register Student Account
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        লাইভ ক্লাস, প্র্যাকটিক্যাল অ্যাসাইনমেন্ট ও পেমেন্ট ওয়ালেটের জন্য আপনার ভেরিফাইড শিক্ষার্থী অ্যাকাউন্ট তৈরি করুন।
                    </p>
                </div>

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('register.submit') }}" enctype="multipart/form-data" class="space-y-5"
                      @submit="submitRegistration($event)">
                    @csrf

                    <!-- Hidden Verification Token & Data -->
                    <input type="hidden" name="nid_verification_token" :value="nidVerificationToken">

                    <!-- ========================================== -->
                    <!-- STEP 1: SMART NID CARD UPLOAD & VERIFY    -->
                    <!-- ========================================== -->
                    <div x-ref="nidSection" class="p-5 sm:p-6 rounded-3xl bg-slate-50/90 border-2 border-slate-200/90 space-y-4 transition-all"
                         :class="nidVerified ? 'border-emerald-400 bg-emerald-50/30' : ''">
                        
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <label class="text-xs font-extrabold text-slate-900 block flex items-center gap-1.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-600 text-white flex items-center justify-center font-bold text-[10px]">১</span>
                                    <span>স্মার্ট এনআইডি কার্ড যাচাই (Smart NID Verification) <span class="text-pink-600">*</span></span>
                                </label>
                                <span class="text-[11px] text-slate-500">কার্ডের সামনের অংশ এবং পেছনের বারকোডের ছবি আপলোড করুন</span>
                            </div>

                            <template x-if="nidVerified">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black border border-emerald-300 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Verified</span>
                                </span>
                            </template>
                        </div>

                        <!-- Dual Card Upload Tiles -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            
                            <!-- Front Card Tile -->
                            <div class="space-y-1.5">
                                <span class="text-[11px] font-bold text-slate-700 block">ক. কার্ডের সামনের অংশ (Front)</span>
                                <div @click="$refs.frontFileInput.click()" 
                                     class="relative rounded-2xl border-2 border-dashed border-slate-300 hover:border-pink-500 bg-white p-3 cursor-pointer transition-all aspect-[16/10] flex flex-col items-center justify-center text-center overflow-hidden group">
                                    <template x-if="nidFrontPreview">
                                        <img :src="nidFrontPreview" class="absolute inset-0 w-full h-full object-cover">
                                    </template>
                                    <div x-show="!nidFrontPreview" class="space-y-1 text-slate-400 group-hover:text-pink-600 transition-colors">
                                        <svg class="w-7 h-7 mx-auto stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-[11px] font-bold block">Front Photo আপলোড</span>
                                    </div>
                                    <div x-show="nidFrontPreview" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[11px] font-bold">
                                        ছবি পরিবর্তন করুন
                                    </div>
                                </div>
                                <input type="file" x-ref="frontFileInput" name="nid_front" accept="image/*" class="hidden" @change="onFrontSelected($event)">
                            </div>

                            <!-- Back Card Tile (PDF417 Barcode) -->
                            <div class="space-y-1.5">
                                <span class="text-[11px] font-bold text-slate-700 block">খ. পেছনের অংশ (PDF417 Barcode)</span>
                                <div @click="$refs.backFileInput.click()" 
                                     class="relative rounded-2xl border-2 border-dashed border-slate-300 hover:border-pink-500 bg-white p-3 cursor-pointer transition-all aspect-[16/10] flex flex-col items-center justify-center text-center overflow-hidden group">
                                    <template x-if="nidBackPreview">
                                        <img :src="nidBackPreview" class="absolute inset-0 w-full h-full object-cover">
                                    </template>
                                    <div x-show="!nidBackPreview" class="space-y-1 text-slate-400 group-hover:text-pink-600 transition-colors">
                                        <svg class="w-7 h-7 mx-auto stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                        <span class="text-[11px] font-bold block">Back Barcode আপলোড</span>
                                    </div>
                                    <div x-show="nidBackPreview" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[11px] font-bold">
                                        ছবি পরিবর্তন করুন
                                    </div>
                                </div>
                                <input type="file" x-ref="backFileInput" name="nid_back" accept="image/*" class="hidden" @change="onBackSelected($event)">
                            </div>

                        </div>

                        <!-- Verification Action Button -->
                        <div x-show="!nidVerified" class="pt-1">
                            <button type="button" @click="verifyNidCards()" :disabled="nidVerifying || !nidFrontPreview || !nidBackPreview"
                                    class="w-full py-3 px-4 rounded-xl bg-slate-900 hover:bg-pink-600 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-2">
                                <svg x-show="nidVerifying" class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="nidVerifying ? 'স্বয়ংক্রিয় ভেরিফিকেশন চলছে, অনুগ্রহ করে অপেক্ষা করুন...' : '🔍 এনআইডি কার্ড যাচাই করুন (Verify Smart NID)'"></span>
                            </button>
                        </div>

                        <!-- Error Feedback Box -->
                        <div x-show="nidErrorMessage" x-cloak class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span x-text="nidErrorMessage"></span>
                            </div>
                        </div>

                        <!-- Verified Success Card -->
                        <div x-show="nidVerified" x-cloak class="p-4 sm:p-5 rounded-2xl bg-emerald-50/90 border-2 border-emerald-500 text-emerald-950 space-y-3.5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 font-bold text-emerald-900 text-xs sm:text-sm">
                                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>স্মার্ট জাতীয় পরিচয়পত্র সফলভাবে যাচাই করা হয়েছে!</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-black tracking-wider uppercase flex items-center gap-1 shadow-sm">
                                    <span>✓</span> <span>VERIFIED</span>
                                </span>
                            </div>

                            <!-- Extracted Verified Card Data -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs bg-white p-3.5 rounded-xl border border-emerald-200/80 shadow-xs">
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">নাম (Full Name)</span>
                                    <strong class="text-slate-900 block truncate font-bold text-xs" x-text="nidExtracted.name || studentName || 'কার্ড অনুযায়ী লিখুন'"></strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">স্মার্ট আইডি নং</span>
                                    <strong class="text-pink-600 font-mono block font-bold text-xs" x-text="nidExtracted.smart_nid_no || 'অ্যাডমিন রিভিউ'"></strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">জন্ম তারিখ (DOB)</span>
                                    <strong class="text-slate-800 font-mono block font-bold text-xs" x-text="nidExtracted.dob || dob || 'কার্ড অনুযায়ী দিন'"></strong>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ========================================== -->
                    <!-- STEP 2: USER PROFILE & CREDENTIALS         -->
                    <!-- ========================================== -->

                    <!-- Full Name (Auto-filled & Locked to NID) -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 block">
                                Full Name (শিক্ষার্থীর পুরো নাম) <span class="text-pink-600">*</span>
                            </label>
                            <template x-if="nidVerified && nidExtracted.name">
                                <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Locked to Official NID</span>
                                </span>
                            </template>
                            <template x-if="nidVerified && !nidExtracted.name">
                                <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                    কার্ড অনুযায়ী পুরো নাম লিখুন
                                </span>
                            </template>
                        </div>
                        <input type="text" name="name" x-model="studentName" required 
                               :readonly="nidVerified && Boolean(nidExtracted.name)"
                               :class="(nidVerified && nidExtracted.name) ? 'bg-emerald-50/60 font-bold text-slate-900 border-emerald-300 cursor-not-allowed' : 'bg-slate-50/70 border-slate-200 text-slate-900'"
                               placeholder=""
                               class="w-full px-4 py-3 rounded-xl border text-sm focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- Mandatory Field: Date of Birth -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 block flex items-center gap-1.5">
                                <span class="text-pink-600">📅</span>
                                <span>Date of Birth (জন্ম তারিখ) <span class="text-pink-600">*</span></span>
                            </label>
                            <template x-if="nidVerified && nidExtracted.dob && verifiedIsoDob">
                                <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Locked to Official NID</span>
                                </span>
                            </template>
                            <template x-if="nidVerified && (!nidExtracted.dob || !verifiedIsoDob)">
                                <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                    কার্ড অনুযায়ী জন্ম তারিখ দিন
                                </span>
                            </template>
                            <span x-show="!nidVerified" class="text-[10px] text-slate-400 font-mono">
                                YYYY-MM-DD
                            </span>
                        </div>
                        <input type="date" 
                               name="dob" 
                               x-model="dob" 
                               :readonly="nidVerified && Boolean(nidExtracted.dob && verifiedIsoDob)"
                               @input="onDobChanged()"
                               @change="onDobChanged()"
                               required 
                               max="{{ date('Y-m-d') }}"
                               :class="(nidVerified && nidExtracted.dob && verifiedIsoDob) ? 'bg-emerald-50/60 font-bold text-slate-900 border-emerald-300 cursor-not-allowed' : 'bg-slate-50/70 border-slate-200 text-slate-900'"
                               class="w-full px-4 py-3 rounded-xl border text-sm focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                        <template x-if="nidVerified && nidExtracted.dob">
                            <div class="text-[11px] text-emerald-700 font-bold flex items-center gap-1.5 pt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>কার্ড অনুযায়ী যাচাইকৃত জন্ম তারিখ:</span>
                                <span class="font-mono text-xs px-2 py-0.5 rounded bg-emerald-100 text-emerald-900" x-text="nidExtracted.dob"></span>
                            </div>
                        </template>
                        <p x-show="!nidVerified" class="text-[11px] text-slate-500">
                            স্মার্ট এনআইডি কার্ডে উল্লিখিত জন্ম তারিখের (দিন, মাস ও বছর) সাথে মিল থাকতে হবে।
                        </p>
                    </div>

                    <!-- WhatsApp Number with Country Code Module (Strict No Dot / No Space) -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 block flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>WhatsApp Number (হোয়াটসঅ্যাপ নাম্বার) <span class="text-pink-600">*</span></span>
                            </label>
                            <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">
                                Country Code সহ আবশ্যক
                            </span>
                        </div>

                        <!-- Hidden normalized input for submission -->
                        <input type="hidden" name="whatsapp" :value="cleanWhatsapp">
                        <input type="hidden" name="phone" :value="cleanWhatsapp">
                        <input type="hidden" name="country_code" :value="countryCode">

                        <div class="flex items-stretch rounded-xl bg-slate-50/70 border border-slate-200 focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all overflow-hidden">
                            <!-- Country Dial Code Selector -->
                            <select x-model="countryCode" 
                                    class="px-3 py-3 bg-slate-100/90 text-xs font-black text-slate-800 border-r border-slate-200 outline-none cursor-pointer hover:bg-slate-200/80 transition-colors shrink-0">
                                <option value="+880">+880 (BD)</option>
                                <option value="+91">+91 (IN)</option>
                                <option value="+1">+1 (US/CA)</option>
                                <option value="+44">+44 (UK)</option>
                                <option value="+966">+966 (KSA)</option>
                                <option value="+971">+971 (UAE)</option>
                                <option value="+60">+60 (MY)</option>
                                <option value="+974">+974 (QA)</option>
                                <option value="+965">+965 (KW)</option>
                                <option value="+968">+968 (OM)</option>
                                <option value="+39">+39 (IT)</option>
                                <option value="+65">+65 (SG)</option>
                                <option value="+92">+92 (PK)</option>
                                <option value="+977">+977 (NP)</option>
                                <option value="+">Other (+)</option>
                            </select>

                            <!-- Direct WhatsApp Number Input with Instant Sanitization -->
                            <input type="text" 
                                   x-model="whatsappRaw" 
                                   @input="sanitizeInput($event)" 
                                   @paste="setTimeout(() => sanitizeInput($event), 10)"
                                   @keydown.space.prevent
                                   @keydown="if($event.key === '.' || $event.key === ',' || $event.key === '-' || $event.key === '_') $event.preventDefault()"
                                   required 
                                   autocomplete="tel"
                                   placeholder="017XXXXXXXX"
                                   class="w-full px-4 py-3 bg-transparent text-sm font-bold text-slate-900 focus:outline-none">
                        </div>

                        <!-- Live Format Verification Badge -->
                        <div class="flex items-center justify-between text-[11px] pt-0.5">
                            <template x-if="cleanWhatsapp">
                                <span class="text-emerald-700 font-mono font-bold flex items-center gap-1.5 bg-emerald-50/80 px-2 py-0.5 rounded-lg border border-emerald-200/60">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>WhatsApp: <strong x-text="cleanWhatsapp"></strong></span>
                                </span>
                            </template>
                            <template x-if="!cleanWhatsapp">
                                <span class="text-slate-400 font-medium">কোনো ডট (.) বা স্পেস ছাড়া শুধু নাম্বার লিখুন</span>
                            </template>
                            <span class="text-slate-400 text-[10px]">No Spaces • No Dots</span>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Email Address <span class="text-pink-600">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="your.name@gmail.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- Password with Show/Hide Eye Toggle -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Password (লগইন পাসওয়ার্ড) <span class="text-pink-600">*</span></label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" name="password" required 
                                   class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password with Show/Hide Eye Toggle -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Confirm Password (পাসওয়ার্ড নিশ্চিত করুন) <span class="text-pink-600">*</span></label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required 
                                   class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Terms & Privacy Checkbox -->
                    <div class="flex items-start gap-2.5 pt-1">
                        <input type="checkbox" required id="terms" checked
                               class="mt-1 w-4 h-4 rounded text-pink-600 focus:ring-pink-500 border-slate-300">
                        <label for="terms" class="text-xs text-slate-600 leading-normal">
                            I have read and agree to the <a href="{{ route('terms') }}" class="text-pink-600 hover:underline font-semibold">Terms &amp; Rules</a>, <a href="{{ route('privacy') }}" class="text-pink-600 hover:underline font-semibold">Privacy Policy</a>, and <a href="{{ route('terms') }}" class="text-pink-600 hover:underline font-semibold">Return &amp; Refund Policy</a>.
                        </label>
                    </div>

                    <!-- Verification Requirement Notice before submit -->
                    <div x-show="!nidVerified" class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>রেজিস্ট্রেশন সম্পন্ন করতে প্রথমে অবশ্যই উপরে আপনার স্মার্ট এনআইডি কার্ড যাচাই (Verify) করুন।</span>
                    </div>

                    <div x-show="nidVerified" x-cloak class="p-3 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>আপনার স্মার্ট এনআইডি কার্ড সফলভাবে যাচাই করা হয়েছে। এখন অ্যাকাউন্ট তৈরি করতে নিচের বাটনে ক্লিক করুন।</span>
                    </div>

                    <!-- Full Width Hot Pink Sign Up Button -->
                    <button type="submit" 
                            @click="if(!nidVerified) { $event.preventDefault(); nidErrorMessage = '⚠️ রেজিস্ট্রেশন সম্পন্ন করতে প্রথমে অবশ্যই আপনার স্মার্ট এনআইডি কার্ড যাচাই (Verify) করুন।'; if($refs.nidSection) { $refs.nidSection.scrollIntoView({ behavior: 'smooth', block: 'center' }); } }"
                            class="w-full py-4 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm sm:text-base shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Sign Up (অ্যাকাউন্ট তৈরি করুন)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Already have an account? Log in -->
                <div class="text-center pt-2 space-y-1.5">
                    <p class="text-xs text-slate-600">
                        Already have an account? <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline">Log in</a>
                    </p>
                    <p class="text-xs text-slate-500">
                        ইন্সট্রাক্টর বা শিক্ষক হিসেবে যুক্ত হতে চান? <a href="{{ route('instructor.register') }}" class="text-purple-600 font-bold hover:underline">👨‍🏫 Instructor Sign Up</a>
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- "Subscribe Our Newsletter" (Golden Banner matching whole site) -->
<section class="py-12 bg-white border-t border-slate-100">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#FFB800] rounded-3xl p-8 sm:p-12 text-slate-950 shadow-xl text-center space-y-4">
            <div class="w-12 h-12 rounded-full bg-black/10 text-slate-950 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">
                Subscribe Our Newsletter
            </h3>
            <p class="text-xs sm:text-sm text-slate-900 max-w-md mx-auto">
                Stay updated with new course circulars, free weekly webinars, and scholarship announcements.
            </p>
            <div class="pt-2 max-w-md mx-auto" x-data="{ email: '', loading: false, message: '', success: false }">
                <form @submit.prevent="
                    if(!email) return;
                    loading = true;
                    fetch('{{ route('newsletter.subscribe') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ email: email })
                    })
                    .then(res => res.json())
                    .then(data => {
                        loading = false;
                        message = data.message;
                        success = data.success;
                        if(data.success && !data.already) email = '';
                    })
                    .catch(() => {
                        loading = false;
                        message = 'সাবস্ক্রিপশন সম্পন্ন করতে ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।';
                        success = false;
                    })
                " class="flex items-center bg-white rounded-full p-1.5 shadow-md">
                    <input type="email" x-model="email" required 
                           class="w-full pl-5 pr-2 py-2 text-xs sm:text-sm text-slate-800 bg-transparent outline-none">
                    <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs shrink-0 transition-colors flex items-center gap-1.5">
                        <svg x-show="loading" class="w-3.5 h-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="loading ? 'অপেক্ষা করুন...' : 'Subscribe'">Subscribe</span>
                    </button>
                </form>
                <div x-show="message" x-cloak class="mt-2.5 text-xs font-bold transition-all" :class="success ? 'text-slate-900 bg-white/60 py-1.5 px-3 rounded-full' : 'text-red-700 bg-red-100/80 py-1.5 px-3 rounded-full'" x-text="message"></div>
            </div>
        </div>
    </div>
</section>
@endsection
