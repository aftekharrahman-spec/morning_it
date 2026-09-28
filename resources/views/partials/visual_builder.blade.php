@php
    $isVisualEditorActive = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && request()->has('editor');
@endphp
@if($isVisualEditorActive)
<!-- ========================================================================= -->
<!-- MORNING-IT ON-PAGE VISUAL BUILDER & SECTION MANAGER ENGINE                 -->
<!-- ========================================================================= -->
<div id="morningVisualBuilder" x-data="visualBuilderApp()" x-init="initBuilder()" class="relative z-[99999]" x-cloak>
    
    <!-- 1. TOP BUILDER TOOLBAR (FIXED TO TOP) -->
    <div class="fixed top-0 inset-x-0 bg-slate-950/95 backdrop-blur-md text-white border-b-2 border-pink-500/40 px-4 sm:px-6 py-2.5 shadow-2xl flex flex-wrap items-center justify-between gap-3 select-none">
        
        <!-- Left: Brand & Status -->
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.content.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 transition-all text-xs font-black text-white">
                <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>CMS Hub</span>
            </a>
            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-pink-500/20 border border-pink-500/40 text-[11px] font-black text-pink-300">
                <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                <span>Visual Editor Mode Active</span>
            </div>
        </div>

        <!-- Middle: Page Switcher & Mode Toggle -->
        <div class="flex items-center gap-2">
            
            <!-- Page Selector Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" type="button" class="px-3.5 py-1.5 rounded-xl bg-slate-900 border border-slate-700 hover:border-pink-500 text-xs font-extrabold text-slate-200 flex items-center gap-2 transition-all">
                    <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Page:</span>
                    <span class="text-pink-400 font-black" x-text="currentPageName"></span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute top-full mt-1.5 left-0 w-48 bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl p-1.5 space-y-1 z-50 text-xs font-bold">
                    <a href="{{ route('home') }}?editor=1" class="block px-3 py-2 rounded-xl hover:bg-pink-600 hover:text-white transition-all {{ request()->routeIs('home') ? 'bg-pink-600/30 text-pink-300' : 'text-slate-300' }}">Homepage</a>
                    <a href="{{ route('services') }}?editor=1" class="block px-3 py-2 rounded-xl hover:bg-pink-600 hover:text-white transition-all {{ request()->routeIs('services') ? 'bg-pink-600/30 text-pink-300' : 'text-slate-300' }}">Services Page</a>
                    <a href="{{ route('about') }}?editor=1" class="block px-3 py-2 rounded-xl hover:bg-pink-600 hover:text-white transition-all {{ request()->routeIs('about') ? 'bg-pink-600/30 text-pink-300' : 'text-slate-300' }}">About Us Page</a>
                    <a href="{{ route('contact') }}?editor=1" class="block px-3 py-2 rounded-xl hover:bg-pink-600 hover:text-white transition-all {{ request()->routeIs('contact') ? 'bg-pink-600/30 text-pink-300' : 'text-slate-300' }}">Contact Page</a>
                </div>
            </div>

            <!-- Section Drawer Button -->
            <button @click="showSectionsDrawer = !showSectionsDrawer" type="button" class="px-3.5 py-1.5 rounded-xl bg-slate-900 border border-slate-700 hover:border-pink-500 text-xs font-extrabold text-slate-200 flex items-center gap-1.5 transition-all">
                <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>Sections</span>
                <span class="px-1.5 py-0.2 rounded-full bg-pink-500 text-[10px] text-white font-black" x-text="sections.length"></span>
            </button>

            <!-- Edit / Preview Toggle -->
            <button @click="toggleEditMode()" type="button" 
                    :class="isEditMode ? 'bg-pink-600 text-white shadow-md shadow-pink-500/30' : 'bg-slate-800 text-slate-300'"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-black transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span x-text="isEditMode ? 'Edit Mode ON' : 'Visitor Preview'"></span>
            </button>

        </div>

        <!-- Right: Changes Counter, Save & Exit Action -->
        <div class="flex items-center gap-2">
            <span x-show="unsavedCount > 0" class="px-2.5 py-1 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-300 text-[11px] font-black animate-pulse">
                <span x-text="unsavedCount"></span> unsaved changes
            </span>
            <button @click="saveAllChanges()" type="button" 
                    :disabled="isSaving"
                    class="px-5 py-1.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white text-xs font-black shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 disabled:opacity-50">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span x-text="isSaving ? 'Saving...' : 'Save Changes'"></span>
            </button>
            <a href="{{ url()->current() }}" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white transition-all text-xs font-black flex items-center gap-1.5" title="Exit Visual Editor Mode">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>Exit Editor</span>
            </a>
        </div>

    </div>

    <!-- Space offset for fixed toolbar -->
    <div class="h-12 w-full"></div>

    <!-- 2. SLIDE-OUT SECTIONS MANAGER DRAWER -->
    <div x-show="showSectionsDrawer" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="fixed inset-y-0 left-0 top-12 z-50 w-80 sm:w-96 bg-slate-950 text-white border-r-2 border-slate-800 shadow-2xl p-6 overflow-y-auto space-y-6">
        
        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
            <div>
                <h3 class="font-heading font-black text-lg text-white">Page Sections</h3>
                <p class="text-xs text-slate-400 font-medium">1-Click Hide/Show any section</p>
            </div>
            <button @click="showSectionsDrawer = false" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-900 font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(sec, idx) in sections" :key="sec.id">
                <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 hover:border-slate-700 transition-all flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-xs text-white truncate" x-text="sec.name"></p>
                        <p class="text-[10px] text-slate-400 font-mono" x-text="'#' + sec.id"></p>
                    </div>
                    <button type="button" @click="toggleSectionState(sec.key, sec.id)" 
                            :class="sec.enabled ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40' : 'bg-rose-500/20 text-rose-400 border-rose-500/40'"
                            class="px-3 py-1.5 rounded-full text-xs font-black border flex items-center gap-1.5 shrink-0 transition-all">
                        <span class="w-2 h-2 rounded-full" :class="sec.enabled ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
                        <span x-text="sec.enabled ? 'Visible' : 'Hidden'"></span>
                    </button>
                </div>
            </template>
        </div>

        <div class="pt-4 border-t border-slate-800 text-center">
            <button @click="showSectionsDrawer = false" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-bold">
                Close Drawer
            </button>
        </div>
    </div>

    <!-- 3. MEDIA & CONTENT EDIT MODAL (Image / Video / Audio) -->
    <div x-show="showMediaModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white text-slate-900 rounded-3xl overflow-hidden max-w-xl w-full border-2 border-slate-200 shadow-2xl space-y-5 p-6 sm:p-8" @click.away="showMediaModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-pink-100 text-pink-700 flex items-center justify-center font-bold text-lg">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-black text-lg text-slate-950" x-text="mediaModalTitle"></h4>
                        <p class="text-xs text-slate-500 font-medium">Update media URL or upload new file</p>
                    </div>
                </div>
                <button @click="showMediaModal = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-900 hover:bg-slate-100 font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Media Preview Box -->
            <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 p-2 text-center">
                <template x-if="mediaModalType === 'image'">
                    <img :src="mediaCurrentValue" alt="Preview" class="max-h-48 w-auto mx-auto object-contain rounded-xl">
                </template>
                <template x-if="mediaModalType === 'video'">
                    <div class="p-4 text-xs font-mono text-slate-600 truncate" x-text="'Video Source: ' + mediaCurrentValue"></div>
                </template>
                <template x-if="mediaModalType === 'audio'">
                    <div class="p-4 text-xs font-mono text-slate-600 truncate" x-text="'Audio Source: ' + mediaCurrentValue"></div>
                </template>
            </div>

            <!-- Direct Input URL -->
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-800">Media URL / Path *</label>
                <input type="text" x-model="mediaCurrentValue" 
                       class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-2 border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
            </div>

            <!-- File Upload Option -->
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-800">Or Upload New File (Images, MP4, MP3)</label>
                <input type="file" @change="uploadMediaFile($event)" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                <p x-show="isUploading" class="text-xs text-pink-600 font-bold animate-pulse">Uploading media file...</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button @click="showMediaModal = false" type="button" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button @click="applyMediaChange()" type="button" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-black shadow-md">
                    Apply to Page
                </button>
            </div>

        </div>
    </div>

    <!-- 4. TOAST NOTIFICATION -->
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 right-6 z-50 px-5 py-3 rounded-2xl shadow-2xl text-xs font-extrabold flex items-center gap-3 border-2"
         :class="toast.type === 'success' ? 'bg-emerald-950 text-emerald-200 border-emerald-500/50' : 'bg-rose-950 text-rose-200 border-rose-500/50'">
        <span x-text="toast.message"></span>
    </div>

</div>

<!-- Inline CSS for Editable Highlights & Section Floating Bars -->
<style>
    /* Visual Editor Highlights */
    body.cms-edit-mode [data-cms-text] {
        position: relative;
        cursor: text;
        outline: 2px dashed rgba(225, 29, 116, 0.4);
        outline-offset: 4px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }
    body.cms-edit-mode [data-cms-text]:hover {
        outline: 2px solid #E11D74;
        background-color: rgba(225, 29, 116, 0.05);
    }
    body.cms-edit-mode [data-cms-text]:focus {
        outline: 2px solid #E11D74;
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 0 15px rgba(225, 29, 116, 0.2);
    }

    /* Media Edit Hover Badges */
    body.cms-edit-mode [data-cms-image],
    body.cms-edit-mode [data-cms-video],
    body.cms-edit-mode [data-cms-audio] {
        position: relative;
        cursor: pointer;
    }
    body.cms-edit-mode [data-cms-image]:hover::after {
        content: "Click to Change Image";
        position: absolute;
        inset: 0;
        background: rgba(10, 17, 40, 0.75);
        color: white;
        font-size: 11px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: inherit;
        z-index: 40;
    }
    body.cms-edit-mode [data-cms-video]:hover::after {
        content: "Click to Change Video";
        position: absolute;
        inset: 0;
        background: rgba(10, 17, 40, 0.75);
        color: white;
        font-size: 11px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: inherit;
        z-index: 40;
    }

    /* Section Floating Controls in Edit Mode */
    .cms-section-floating-bar {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 40;
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(10, 17, 40, 0.95);
        backdrop-filter: blur(8px);
        padding: 6px 12px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        opacity: 0.85;
        transition: all 0.2s ease;
    }
    .cms-section-floating-bar:hover {
        opacity: 1;
        transform: scale(1.02);
    }
    .cms-section-hidden-overlay {
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            45deg,
            rgba(244, 63, 94, 0.08),
            rgba(244, 63, 94, 0.08) 10px,
            rgba(244, 63, 94, 0.15) 10px,
            rgba(244, 63, 94, 0.15) 20px
        );
        backdrop-filter: grayscale(80%) opacity(70%);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 30;
        pointer-events: none;
    }
</style>

<!-- Visual Builder Reactivity Script -->
<script>
function visualBuilderApp() {
    return {
        isEditMode: true,
        showSectionsDrawer: false,
        showMediaModal: false,
        isSaving: false,
        isUploading: false,
        currentPageName: 'Homepage',
        unsavedCount: 0,
        modifiedData: {},
        sections: [],
        
        mediaModalTitle: 'Edit Media',
        mediaModalType: 'image',
        mediaCurrentKey: '',
        mediaCurrentValue: '',
        mediaTargetElement: null,

        toast: { show: false, message: '', type: 'success' },

        showToast(msg, type = 'success') {
            this.toast.message = msg;
            this.toast.type = type;
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 4000);
        },

        initBuilder() {
            document.body.classList.add('cms-edit-mode');
            
            // Detect page name
            const path = window.location.pathname;
            if (path.includes('services')) this.currentPageName = 'Services Page';
            else if (path.includes('about')) this.currentPageName = 'About Us Page';
            else if (path.includes('courses')) this.currentPageName = 'Courses Catalog';
            else if (path.includes('contact')) this.currentPageName = 'Contact Page';
            else if (path.includes('students')) this.currentPageName = 'Our Students Hub';
            else this.currentPageName = 'Homepage';

            // Discover all sections on page
            this.discoverSections();

            // Bind inline editable elements
            this.bindEditableElements();
        },

        toggleEditMode() {
            this.isEditMode = !this.isEditMode;
            if (this.isEditMode) {
                document.body.classList.add('cms-edit-mode');
                document.querySelectorAll('[data-cms-text]').forEach(el => el.setAttribute('contenteditable', 'true'));
            } else {
                document.body.classList.remove('cms-edit-mode');
                document.querySelectorAll('[data-cms-text]').forEach(el => el.removeAttribute('contenteditable'));
            }
        },

        discoverSections() {
            this.sections = [];
            document.querySelectorAll('section[data-section-id]').forEach(sec => {
                const id = sec.getAttribute('data-section-id');
                const name = sec.getAttribute('data-section-name') || id;
                const key = sec.getAttribute('data-section-key') || ('section_' + id + '_enabled');
                const isHidden = sec.classList.contains('cms-hidden');

                this.sections.push({
                    id: id,
                    name: name,
                    key: key,
                    enabled: !isHidden
                });

                // Attach on-page floating toolbar if not already present
                if (!sec.querySelector('.cms-section-floating-bar')) {
                    sec.style.position = 'relative';
                    const bar = document.createElement('div');
                    bar.className = 'cms-section-floating-bar';
                    bar.innerHTML = `
                        <span style="font-size: 11px; font-weight: 800; color: #E11D74;">${name}</span>
                        <button type="button" class="cms-sec-toggle-btn" style="font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 999px; background: ${!isHidden ? '#10B981' : '#F43F5E'}; color: white; border: none; cursor: pointer;">
                            ${!isHidden ? 'Visible' : 'Hidden'}
                        </button>
                    `;
                    bar.querySelector('.cms-sec-toggle-btn').addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.toggleSectionState(key, id);
                    });
                    sec.insertBefore(bar, sec.firstChild);
                }
            });
        },

        bindEditableElements() {
            // Text Elements
            document.querySelectorAll('[data-cms-text]').forEach(el => {
                el.setAttribute('contenteditable', 'true');
                el.addEventListener('input', (e) => {
                    const key = el.getAttribute('data-cms-text');
                    this.modifiedData[key] = el.innerText.trim();
                    this.unsavedCount = Object.keys(this.modifiedData).length;
                });
            });

            // Image Elements
            document.querySelectorAll('[data-cms-image]').forEach(el => {
                el.addEventListener('click', (e) => {
                    if (!this.isEditMode) return;
                    e.preventDefault();
                    e.stopPropagation();
                    const key = el.getAttribute('data-cms-image');
                    this.mediaModalTitle = 'Edit Image (' + key + ')';
                    this.mediaModalType = 'image';
                    this.mediaCurrentKey = key;
                    this.mediaCurrentValue = el.getAttribute('src') || el.style.backgroundImage || '';
                    this.mediaTargetElement = el;
                    this.showMediaModal = true;
                });
            });

            // Video Elements
            document.querySelectorAll('[data-cms-video]').forEach(el => {
                el.addEventListener('click', (e) => {
                    if (!this.isEditMode) return;
                    e.preventDefault();
                    e.stopPropagation();
                    const key = el.getAttribute('data-cms-video');
                    this.mediaModalTitle = 'Edit Video URL (' + key + ')';
                    this.mediaModalType = 'video';
                    this.mediaCurrentKey = key;
                    this.mediaCurrentValue = el.getAttribute('data-video-src') || el.getAttribute('src') || '';
                    this.mediaTargetElement = el;
                    this.showMediaModal = true;
                });
            });
        },

        async toggleSectionState(key, id) {
            try {
                const res = await fetch('{{ route('admin.content.toggle-section') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ section_key: key, group: 'sections' })
                });
                const data = await res.json();
                if (data.success) {
                    const sec = this.sections.find(s => s.id === id || s.key === key);
                    if (sec) {
                        sec.enabled = data.status === '1';
                    }
                    // Visual feedback on the section itself
                    const domSec = document.querySelector(`section[data-section-id="${id}"]`);
                    if (domSec) {
                        const btn = domSec.querySelector('.cms-sec-toggle-btn');
                        if (data.status === '1') {
                            domSec.classList.remove('cms-hidden');
                            if (btn) {
                                btn.style.background = '#10B981';
                                btn.innerText = 'Visible';
                            }
                            const overlay = domSec.querySelector('.cms-section-hidden-overlay');
                            if (overlay) overlay.remove();
                        } else {
                            domSec.classList.add('cms-hidden');
                            if (btn) {
                                btn.style.background = '#F43F5E';
                                btn.innerText = 'Hidden';
                            }
                            if (!domSec.querySelector('.cms-section-hidden-overlay')) {
                                const overlay = document.createElement('div');
                                overlay.className = 'cms-section-hidden-overlay';
                                overlay.innerHTML = '<span style="background: #991B1B; color: white; padding: 6px 16px; border-radius: 999px; font-weight: 800; font-size: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">This Section is Hidden from Public Visitors</span>';
                                domSec.appendChild(overlay);
                            }
                        }
                    }
                    this.showToast(data.message, 'success');
                }
            } catch (e) {
                console.error(e);
                this.showToast('Failed to toggle section', 'error');
            }
        },

        async uploadMediaFile(e) {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);

            this.isUploading = true;
            try {
                const res = await fetch('{{ route('admin.content.upload-media') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.mediaCurrentValue = data.url;
                    this.showToast('Media uploaded successfully!', 'success');
                } else {
                    this.showToast(data.message || 'Upload failed', 'error');
                }
            } catch (err) {
                this.showToast('Upload error', 'error');
            } finally {
                this.isUploading = false;
            }
        },

        applyMediaChange() {
            if (this.mediaCurrentKey && this.mediaCurrentValue) {
                this.modifiedData[this.mediaCurrentKey] = this.mediaCurrentValue;
                this.unsavedCount = Object.keys(this.modifiedData).length;

                // Update DOM immediately
                if (this.mediaTargetElement) {
                    if (this.mediaModalType === 'image') {
                        if (this.mediaTargetElement.tagName === 'IMG') {
                            this.mediaTargetElement.src = this.mediaCurrentValue;
                        } else {
                            this.mediaTargetElement.style.backgroundImage = `url('${this.mediaCurrentValue}')`;
                        }
                    } else if (this.mediaModalType === 'video') {
                        this.mediaTargetElement.setAttribute('data-video-src', this.mediaCurrentValue);
                    }
                }

                this.showToast('Media updated! Click "Save Changes" to publish.', 'success');
            }
            this.showMediaModal = false;
        },

        async saveAllChanges() {
            if (Object.keys(this.modifiedData).length === 0) {
                this.showToast('No modifications to save.', 'info');
                return;
            }

            this.isSaving = true;
            try {
                const res = await fetch('{{ route('admin.content.visual-save') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        data: this.modifiedData,
                        group: 'visual_builder'
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.modifiedData = {};
                    this.unsavedCount = 0;
                    this.showToast(data.message || 'All changes saved live to website!', 'success');
                } else {
                    this.showToast(data.message || 'Save failed', 'error');
                }
            } catch (err) {
                this.showToast('Network error while saving', 'error');
            } finally {
                this.isSaving = false;
            }
        }
    };
}
</script>
@endif
