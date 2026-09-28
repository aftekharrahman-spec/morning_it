@extends('layouts.admin')

@section('title', 'Database Connection & 1-Click Migration — Morning-IT Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    dbDriver: '{{ old('db_connection', $envValues['DB_CONNECTION'] ?? 'mysql') }}',
    dbHost: '{{ old('db_host', $envValues['DB_HOST'] ?? '127.0.0.1') }}',
    dbPort: '{{ old('db_port', $envValues['DB_PORT'] ?? '3306') }}',
    dbDatabase: '{{ old('db_database', $envValues['DB_DATABASE'] ?? '') }}',
    dbUsername: '{{ old('db_username', $envValues['DB_USERNAME'] ?? '') }}',
    dbPassword: '{{ old('db_password', $envValues['DB_PASSWORD'] ?? '') }}',
    showPassword: false,
    
    // Testing Connection State
    testing: false,
    testResult: null, // { success: bool, message: string }

    // Migration State
    migrating: false,
    importing: false,
    terminalLogs: '{{ session('migration_output') ? addslashes(session('migration_output')) : '' }}',

    async testConnection() {
        this.testing = true;
        this.testResult = null;
        try {
            const res = await fetch('{{ route('admin.database.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    db_connection: this.dbDriver,
                    db_host: this.dbHost,
                    db_port: this.dbPort,
                    db_database: this.dbDatabase,
                    db_username: this.dbUsername,
                    db_password: this.dbPassword
                })
            });
            const data = await res.json();
            this.testResult = {
                success: data.success,
                message: data.message
            };
        } catch (e) {
            this.testResult = {
                success: false,
                message: 'Connection failed. Please check network/host reachability: ' + e.message
            };
        } finally {
            this.testing = false;
        }
    },

    async runMigration() {
        if (!confirm('আপনি কি নিশ্চিত যে আপনি ডাটাবেজ মাইগ্রেশন রান করতে চান? এতে নতুন সকল টেবিল স্বয়ংক্রিয়ভাবে তৈরি হবে।')) {
            return;
        }
        this.migrating = true;
        this.terminalLogs = '> php artisan migrate --force\nRunning migrations in production environment...\n';
        try {
            const res = await fetch('{{ route('admin.database.migrate') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            this.terminalLogs += (data.output || data.message) + '\n[Process finished with exit code ' + (data.success ? '0' : '1') + ']';
            if (data.success) {
                setTimeout(() => { window.location.reload(); }, 2500);
            }
        } catch (e) {
            this.terminalLogs += 'Error executing migration: ' + e.message;
        } finally {
            this.migrating = false;
        }
    },

    async importSqlDump() {
        if (!confirm('সতর্কতা: আপনি কি নিশ্চিত যে morning_it_database.sql ফাইলটি ইমপোর্ট করতে চান? এতে পূর্বনির্ধারিত টেবিল ও ডেটা লোড হবে।')) {
            return;
        }
        this.importing = true;
        this.terminalLogs = '> Importing morning_it_database.sql...\nExecuting SQL statements...\n';
        try {
            const res = await fetch('{{ route('admin.database.import-sql') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            this.terminalLogs += (data.output || data.message) + '\n[Import complete]';
            if (data.success) {
                setTimeout(() => { window.location.reload(); }, 2500);
            }
        } catch (e) {
            this.terminalLogs += 'Error importing SQL: ' + e.message;
        } finally {
            this.importing = false;
        }
    }
}">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>System & Settings</span>
                <span>/</span>
                <span class="text-pink-600">Database & Migration</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">
                Database Connection & 1-Click Migration
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                ম্যানুয়ালি .env এডিট না করে সরাসরি অ্যাডমিন প্যানেল থেকে প্রোডাকশন MySQL ডাটাবেজের সাথে সাইট কানেক্ট করুন এবং ১ ক্লিকে মাইগ্রেশন রান করুন।
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" @click="testConnection()" :disabled="testing"
                    class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold text-xs transition-all flex items-center gap-2 cursor-pointer shadow-sm">
                <svg x-show="!testing" class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <svg x-show="testing" class="w-4 h-4 animate-spin text-pink-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span x-text="testing ? 'Testing Connection...' : 'Test DB Connection'"></span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="font-bold">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div class="font-bold">{{ session('error') }}</div>
    </div>
    @endif

    <!-- Live Active Status Banner -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl {{ $currentStatus['connected'] ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Active Database Connection:</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $currentStatus['connected'] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $currentStatus['connected'] ? 'Online & Connected' : 'Disconnected / Error' }}
                        </span>
                    </div>
                    <div class="font-heading font-black text-lg text-slate-900 mt-0.5">
                        {{ strtoupper($currentStatus['driver']) }}: {{ $currentStatus['database'] }}
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-xs font-mono">
                <div class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-slate-400 block text-[10px] font-sans font-bold">Server Version</span>
                    <span class="font-bold text-slate-700">{{ $currentStatus['server_version'] }}</span>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-slate-400 block text-[10px] font-sans font-bold">Tables Count</span>
                    <span class="font-black text-pink-600 font-mono">{{ $currentStatus['tables_count'] }} Tables</span>
                </div>
            </div>
        </div>

        @if(!$currentStatus['connected'] && $currentStatus['error_message'])
        <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-mono">
            <strong>Connection Error:</strong> {{ $currentStatus['error_message'] }}
        </div>
        @endif
    </div>

    <!-- Live Test Connection Feedback Toast -->
    <template x-if="testResult">
        <div class="p-4 rounded-2xl border text-sm flex items-start gap-3 transition-all"
             :class="testResult.success ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'">
            <div class="w-5 h-5 shrink-0 mt-0.5"
                 :class="testResult.success ? 'text-emerald-600' : 'text-rose-600'">
                <template x-if="testResult.success">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="!testResult.success">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
            </div>
            <div class="flex-1">
                <span class="font-bold block" x-text="testResult.success ? 'Database Connection Passed!' : 'Connection Test Failed'"></span>
                <span class="text-xs font-mono leading-relaxed mt-0.5 block" x-text="testResult.message"></span>
            </div>
            <button type="button" @click="testResult = null" class="text-slate-400 hover:text-slate-600 text-xs font-bold">✕</button>
        </div>
    </template>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Connection Configuration Form (7 Columns) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">Database Credentials (.env)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">প্রোডাকশন ডেটাবেজ নেম, ইউজারনেম ও পাসওয়ার্ড দিয়ে এক ক্লিকে কানেক্ট করুন।</p>
                </div>

                <!-- Driver Switch Pills -->
                <div class="flex items-center p-1 bg-slate-100 rounded-xl">
                    <button type="button" @click="dbDriver = 'mysql'"
                            :class="dbDriver === 'mysql' ? 'bg-[#E11D74] text-white shadow-sm font-bold' : 'text-slate-600 font-medium'"
                            class="px-3 py-1.5 text-xs rounded-lg transition-all">
                        MySQL (Production)
                    </button>
                    <button type="button" @click="dbDriver = 'sqlite'"
                            :class="dbDriver === 'sqlite' ? 'bg-[#0A1128] text-white shadow-sm font-bold' : 'text-slate-600 font-medium'"
                            class="px-3 py-1.5 text-xs rounded-lg transition-all">
                        SQLite (Local)
                    </button>
                </div>
            </div>

            <form action="{{ route('admin.database.save') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="db_connection" :value="dbDriver">

                <!-- MySQL Fields -->
                <div x-show="dbDriver === 'mysql'" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Database Host <span class="text-pink-600">*</span>
                            </label>
                            <input type="text" name="db_host" x-model="dbHost" required
                                   placeholder="127.0.0.1 or localhost"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                            <p class="text-[10px] text-slate-400 mt-1">হোস্টিং বা cPanel-এ সাধারণত <code class="font-bold text-slate-600">127.0.0.1</code> অথবা <code class="font-bold text-slate-600">localhost</code> থাকে।</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Port <span class="text-pink-600">*</span>
                            </label>
                            <input type="number" name="db_port" x-model="dbPort" required
                                   placeholder="3306"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Database Name (ডাটাবেজ নাম) <span class="text-pink-600">*</span>
                        </label>
                        <input type="text" name="db_database" x-model="dbDatabase" required
                               placeholder="e.g. u388444897_morning"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                        <p class="text-[10px] text-slate-400 mt-1">আপনার cPanel / hPanel-এ তৈরি করা MySQL ডাটাবেজের সম্পূর্ণ নাম দিন।</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Database Username (ইউজারনেম) <span class="text-pink-600">*</span>
                            </label>
                            <input type="text" name="db_username" x-model="dbUsername" required
                                   placeholder="e.g. u388444897_morning"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Password (পাসওয়ার্ড)
                                </label>
                                <button type="button" @click="showPassword = !showPassword" class="text-[10px] font-bold text-pink-600 hover:text-pink-700">
                                    <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                                </button>
                            </div>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" name="db_password" x-model="dbPassword"
                                       placeholder="Database user password"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SQLite Field -->
                <div x-show="dbDriver === 'sqlite'" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            SQLite Database Path
                        </label>
                        <input type="text" name="db_database" x-model="dbDatabase"
                               placeholder="database/database.sqlite"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 outline-none">
                        <p class="text-[10px] text-slate-400 mt-1">লোকাল মেশিনে টেস্ট করার জন্য সাধারণত <code class="font-bold text-slate-600">database/database.sqlite</code> ব্যবহৃত হয়।</p>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <button type="button" @click="testConnection()" :disabled="testing"
                            class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Test Before Saving</span>
                    </button>

                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-md shadow-pink-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Save & Apply (.env)</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: 1-Click Operations & Terminal Window (5 Columns) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- 1-Click Action Cards -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>1-Click Database Operations</span>
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    সার্ভার টার্মিনাল বা SSH কমান্ড চালানো ছাড়াই নিচের বাটন দিয়ে ১ ক্লিকে মাইগ্রেশন রান করুন।
                </p>

                <div class="space-y-3 pt-1">
                    <!-- 1-Click Migrate Button -->
                    <button type="button" @click="runMigration()" :disabled="migrating"
                            class="w-full p-4 rounded-2xl bg-gradient-to-r from-[#0A1128] to-[#1E1B4B] hover:from-black hover:to-[#0A1128] text-white font-extrabold text-xs transition-all flex items-center justify-between group shadow-md cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-pink-500 text-white flex items-center justify-center shrink-0">
                                <svg x-show="!migrating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <svg x-show="migrating" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                            <div class="text-left">
                                <span class="block font-black text-sm" x-text="migrating ? 'Running Migrations...' : '১ ক্লিকে মাইগ্রেশন রান করুন'"></span>
                                <span class="text-[10px] text-slate-300 font-mono">php artisan migrate --force</span>
                            </div>
                        </div>
                        <span class="text-pink-400 group-hover:translate-x-1 transition-transform font-bold text-xs">Run →</span>
                    </button>

                    <!-- Import SQL Dump Button -->
                    @if($sqlDumpExists)
                    <button type="button" @click="importSqlDump()" :disabled="importing"
                            class="w-full p-4 rounded-2xl bg-slate-50 hover:bg-pink-50/50 border border-slate-200 text-slate-800 font-extrabold text-xs transition-all flex items-center justify-between group cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg x-show="!importing" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <svg x-show="importing" class="w-4 h-4 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                            <div class="text-left">
                                <span class="block font-bold text-xs text-slate-900" x-text="importing ? 'Importing SQL...' : 'morning_it_database.sql ইমপোর্ট করুন'"></span>
                                <span class="text-[10px] text-slate-400 font-mono">Size: {{ $sqlDumpSize }}</span>
                            </div>
                        </div>
                        <span class="text-slate-400 group-hover:text-pink-600 transition-colors font-bold text-xs">Import →</span>
                    </button>
                    @endif
                </div>
            </div>

            <!-- Terminal Output Console Window -->
            <div class="bg-slate-950 rounded-3xl p-5 border border-slate-800 shadow-xl space-y-3">
                <div class="flex items-center justify-between border-b border-slate-800 pb-2.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-[11px] font-mono text-slate-400 font-bold ml-1.5">Console Output</span>
                    </div>
                    <button type="button" @click="terminalLogs = ''" class="text-[10px] font-mono text-slate-500 hover:text-slate-300">
                        Clear
                    </button>
                </div>

                <div class="h-44 overflow-y-auto font-mono text-xs text-emerald-400 whitespace-pre-wrap leading-relaxed select-text p-1">
                    <template x-if="!terminalLogs">
                        <span class="text-slate-600">Console ready. Click "১ ক্লিকে মাইগ্রেশন রান করুন" to execute migrations and view real-time log.</span>
                    </template>
                    <span x-text="terminalLogs"></span>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
