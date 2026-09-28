@extends('layouts.app')

@section('title', 'সার্ভিস অর্ডার ও প্রজেক্ট রিকোয়েস্ট — Morning-IT Agency')
@section('meta_description', 'মর্নিং-আইটি থেকে সরাসরি এজেন্সি সার্ভিস অর্ডার করুন। ফোন নম্বর দিয়ে সহজ রেজিস্ট্রেশন এবং লাইভ প্রজেক্ট ট্র্যাকিং ড্যাশবোর্ড।')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 via-white to-slate-50 py-12 sm:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb & Back -->
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-pink-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>সকল সার্ভিসে ফিরে যান</span>
            </a>
            @auth
            <a href="{{ route('client.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-xs font-bold text-pink-700 hover:bg-pink-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>আপনার ক্লায়েন্ট ড্যাশবোর্ড</span>
            </a>
            @endauth
        </div>

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto space-y-3 mb-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-extrabold uppercase tracking-wider shadow-sm">
                <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                <span>অর্ডার ও ইনস্ট্যান্ট ক্লায়েন্ট পোর্টাল</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-950 tracking-tight">
                সার্ভিস অর্ডার ও প্রজেক্ট রিকোয়েস্ট
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                সহজেই আপনার সার্ভিস রিকোয়েস্ট জমা দিন। স্বয়ংক্রিয়ভাবে আপনার অ্যাকাউন্ট ও লাইভ কাস্টমার ড্যাশবোর্ড তৈরি হয়ে যাবে, যেখান থেকে সরাসরি অ্যাডমিনের সাথে মেসেজ ও লাইভ স্ট্যাটাস দেখতে পারবেন।
            </p>
        </div>

        @if(isset($errors) && $errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold space-y-1">
            <div class="font-bold">ফর্ম পূরণে কিছু ত্রুটি রয়েছে:</div>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Main Form Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xl shadow-slate-200/40 relative overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500"></div>

            <form action="{{ route('services.order.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 1: Service Selection -->
                <div class="space-y-2">
                    <label for="service_name" class="block text-xs font-extrabold text-slate-800 uppercase tracking-wide">
                        কাঙ্ক্ষিত সার্ভিস নির্বাচন করুন <span class="text-pink-600">*</span>
                    </label>
                    <div class="relative">
                        <select name="service_name" id="service_name" required
                                class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 outline-none transition-all appearance-none cursor-pointer">
                            @if(isset($servicesList))
                                @foreach($servicesList as $srvTitle => $srvEng)
                                    <option value="{{ $srvTitle }}" {{ old('service_name', $selectedService) == $srvTitle ? 'selected' : '' }}>
                                        {{ $srvTitle }} ({{ $srvEng }})
                                    </option>
                                @endforeach
                            @endif
                            <option value="অন্যান্য কাস্টম আইটি ও সফটওয়্যার সলিউশন" {{ old('service_name', $selectedService) == 'অন্যান্য কাস্টম আইটি ও সফটওয়্যার সলিউশন' ? 'selected' : '' }}>
                                অন্যান্য কাস্টম আইটি ও সফটওয়্যার সলিউশন (Custom Solutions)
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Contact Information (Phone is primary ID) -->
                <div class="p-5 rounded-2xl bg-pink-50/50 border border-pink-100/80 space-y-4">
                    <div class="flex items-center gap-2 text-xs font-bold text-pink-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>আপনার যোগাযোগের তথ্য (ফোন নম্বর দিয়ে সরাসরি আপনার ড্যাশবোর্ড তৈরি হবে)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-bold text-slate-700">আপনার নাম (Full Name) <span class="text-pink-600">*</span></label>
                            <input type="text" name="name" id="name" required
                                   value="{{ old('name', auth()->user()->name ?? '') }}"
                                   placeholder="যেমন: মোঃ সাকিব হাসান"
                                   class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none transition-all">
                        </div>

                        <div class="space-y-1.5">
                            <label for="phone" class="block text-xs font-bold text-slate-700">
                                মোবাইল / WhatsApp নম্বর <span class="text-pink-600">*</span>
                                <span class="text-[10px] text-pink-600 font-normal">(অ্যাকাউন্ট আইডি)</span>
                            </label>
                            <input type="tel" name="phone" id="phone" required
                                   value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                   placeholder="01XXXXXXXXX"
                                   class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none transition-all font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold text-slate-700">
                                ইমেইল এড্রেস <span class="text-[10px] text-slate-400 font-normal">(ঐচ্ছিক, নোটিফিকেশনের জন্য)</span>
                            </label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   placeholder="name@example.com"
                                   class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none transition-all">
                        </div>

                        <div class="space-y-1.5">
                            <label for="company_name" class="block text-xs font-bold text-slate-700">
                                প্রতিষ্ঠান / ব্র্যান্ডের নাম <span class="text-[10px] text-slate-400 font-normal">(যদি থাকে)</span>
                            </label>
                            <input type="text" name="company_name" id="company_name"
                                   value="{{ old('company_name') }}"
                                   placeholder="যেমন: এশিয়া ফ্যাশন"
                                   class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none transition-all">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Project Requirements -->
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="requirements" class="block text-xs font-extrabold text-slate-800 uppercase tracking-wide">
                            কাজের বিস্তারিত বিবরণ ও প্রয়োজনীয়তা <span class="text-pink-600">*</span>
                        </label>
                        <textarea name="requirements" id="requirements" rows="5" required
                                  placeholder="আপনার কী ধরণের প্রজেক্ট বা সার্ভিস প্রয়োজন, বিস্তারিত লিখুন (যেমন: কী ধরণের লোগো বা ওয়েবসাইট চান, কোনো পছন্দের রেফারেন্স বা সময়সীমা ইত্যাদি)..."
                                  class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 outline-none transition-all">{{ old('requirements') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="budget" class="block text-xs font-bold text-slate-700">
                                আনুমানিক বাজেট (টাকা / ডলারে) <span class="text-[10px] text-slate-400 font-normal">(ঐচ্ছিক)</span>
                            </label>
                            <input type="text" name="budget" id="budget"
                                   value="{{ old('budget') }}"
                                   placeholder="যেমন: ৫০০০ টাকা বা ১০০ ডলার"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-1.5" x-data="{ fileName: '', fileSize: '', isImage: false, imagePreview: null }">
                            <label for="attachment" class="block text-xs font-bold text-slate-700 flex items-center justify-between">
                                <span>রেফারেন্স ফাইল / ছবি / ডক <span class="text-[10px] text-slate-400 font-normal">(সর্বোচ্চ ২০MB)</span></span>
                                <span class="text-[10px] text-pink-600 font-semibold" x-show="fileName" x-text="'নির্বাচিত: ' + fileName"></span>
                            </label>
                            <input type="file" name="attachment" id="attachment"
                                   accept="image/*,.pdf,.doc,.docx,.zip,.rar,.txt"
                                   @change="
                                       const f = $event.target.files[0];
                                       if (f) {
                                           fileName = f.name;
                                           fileSize = (f.size / 1024 / 1024).toFixed(2) + ' MB';
                                           isImage = f.type.startsWith('image/');
                                           if (isImage) {
                                               const reader = new FileReader();
                                               reader.onload = (e) => imagePreview = e.target.result;
                                               reader.readAsDataURL(f);
                                           } else {
                                               imagePreview = null;
                                           }
                                       } else {
                                           fileName = '';
                                           imagePreview = null;
                                       }
                                   "
                                   class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 cursor-pointer">
                            
                            <!-- Live interactive preview container -->
                            <div x-show="fileName" class="p-2.5 rounded-xl bg-pink-50/70 border border-pink-200 flex items-center gap-3 transition-all" style="display: none;">
                                <template x-if="imagePreview">
                                    <img :src="imagePreview" class="w-12 h-12 object-cover rounded-lg border border-pink-300 shrink-0" alt="Preview">
                                </template>
                                <template x-if="!imagePreview">
                                    <div class="w-10 h-10 rounded-lg bg-pink-200 text-pink-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        DOC
                                    </div>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate" x-text="fileName"></p>
                                    <p class="text-[10px] text-pink-600 font-semibold" x-text="'সাইজ: ' + fileSize + ' • ফাইল সংযুক্ত হয়েছে'"></p>
                                </div>
                                <button type="button" @click="document.getElementById('attachment').value = ''; fileName = ''; imagePreview = null;" title="ফাইল মুছুন" class="text-slate-400 hover:text-red-600 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Privacy & Perks Notice -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="text-xs text-slate-600 leading-relaxed">
                        <span class="font-bold text-slate-900">গোপনীয়তা ও তাৎক্ষণিক অ্যাক্সেস:</span> 
                        অর্ডার সাবমিট করলেই আপনি স্বয়ংক্রিয়ভাবে আপনার কাস্টমার ড্যাশবোর্ডে প্রবেশ করবেন। সেখান থেকে সরাসরি অ্যাডমিনের সাথে মেসেজিং, কাজের লাইভ অগ্রগতি ও ডেলিভারি ফাইল সংগ্রহ করতে পারবেন।
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full py-4 px-6 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm sm:text-base shadow-xl shadow-pink-500/25 hover:shadow-pink-500/40 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-3 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>অর্ডার কনফার্ম করুন ও ড্যাশবোর্ডে প্রবেশ করুন →</span>
                </button>

            </form>
        </div>

        <!-- Help / Direct WhatsApp contact -->
        <div class="mt-8 text-center space-y-2">
            <p class="text-xs text-slate-500">
                জরুরি প্রয়োজনে বা কোনো জিজ্ঞাসা থাকলে সরাসরি আমাদের সাথে কথা বলুন:
            </p>
            <div class="inline-flex items-center gap-3">
                <a href="https://wa.me/8801707240307?text={{ urlencode('Hello Morning-IT, I want to discuss a service order.') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-3.5 py-1.5 rounded-full border border-emerald-200">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp: 01707-240307</span>
                </a>
                <a href="tel:01707240307" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-pink-600 bg-slate-100 px-3.5 py-1.5 rounded-full border border-slate-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>কল করুন: 01707-240307</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
