@extends('admin.layouts.app')
@section('title', 'Site Settings')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Site Settings</h1>
            <p class="text-slate-500 text-sm">Manage your company branding and identity.</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-6">
                {{-- Site Name --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        General Identity
                    </h2>

                    <div>
                        <label for="site_name" class="block text-sm font-bold text-slate-700 mb-1">Company Name</label>
                        <input type="text" name="site_name" id="site_name"
                            value="{{ $settings['site_name'] ?? config('app.name') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition-all"
                            placeholder="e.g. ShopLaravel">
                        <p class="mt-1.5 text-xs text-slate-400">This name appears in the header, footer, and browser tabs.
                        </p>
                    </div>
                </div>

                {{-- Site Logo --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Brand Logo
                    </h2>

                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <div class="flex-shrink-0">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Current Logo</p>
                            <div
                                class="w-24 h-24 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-100 flex items-center justify-center overflow-hidden">
                                @if(isset($settings['site_logo']))
                                    <img src="{{ Storage::url($settings['site_logo']) }}" alt="Logo"
                                        class="max-w-full max-h-full object-contain">
                                @else
                                    <div class="text-slate-200">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex-1">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Upload New Logo</label>
                            <input type="file" name="site_logo" id="site_logo"
                                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 transition-all cursor-pointer">
                            <ul class="mt-2 space-y-1">
                                <li class="text-xs text-slate-400">• Recommended size: 500x500px</li>
                                <li class="text-xs text-slate-400">• Format: PNG, JPG or SVG (max 2MB)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Action --}}
                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-violet-200 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                        Save Identity Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection