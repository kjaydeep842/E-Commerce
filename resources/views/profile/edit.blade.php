@extends('layouts.master')

@section('content')
    <div class="bg-slate-50 min-h-screen py-8 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs / Top Nav -->
            <nav class="flex mb-8 text-sm font-medium" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-slate-500">
                    <li><a href="/" class="hover:text-violet-600 transition-colors">Home</a></li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-900 font-bold">My Account</span>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <!-- Sidebar -->
                <aside class="w-full lg:w-80 flex-shrink-0 sticky top-24">
                    <div class="bg-white rounded-[2rem] border border-slate-200 p-4 shadow-sm">
                        <div class="px-4 py-6 text-center border-b border-slate-100 mb-4">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-violet-100 to-indigo-100 text-violet-700 rounded-full flex items-center justify-center text-3xl font-black mx-auto mb-4 shadow-inner">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">{{ auth()->user()->name }}</h3>
                            <p class="text-slate-500 text-sm font-medium">{{ auth()->user()->email }}</p>
                        </div>

                        <nav class="space-y-1">
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all {{ request()->routeIs('profile.edit') ? 'bg-violet-600 text-white font-bold shadow-lg shadow-violet-200' : 'text-slate-600 font-bold hover:bg-slate-50 hover:text-violet-600' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile Settings
                            </a>

                            <a href="{{ route('orders.index') }}"
                                class="flex items-center gap-3 px-5 py-3.5 rounded-xl text-slate-600 font-bold hover:bg-slate-50 hover:text-violet-600 transition-all group">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-violet-600 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                My Orders
                            </a>

                            <a href="{{ route('wishlist.index') }}"
                                class="flex items-center gap-3 px-5 py-3.5 rounded-xl text-slate-600 font-bold hover:bg-slate-50 hover:text-violet-600 transition-all group">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-violet-600 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                My Wishlist
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="flex items-center gap-3 px-5 py-3.5 rounded-xl text-indigo-600 font-bold hover:bg-slate-900 hover:text-white transition-all group">
                                    <svg class="w-5 h-5 text-indigo-400 group-hover:text-white transition-colors" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                    </svg>
                                    Admin Control
                                </a>
                            @endif

                            <div class="pt-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-5 py-3.5 rounded-xl text-rose-600 font-bold hover:bg-rose-50 transition-all group text-left">
                                        <svg class="w-5 h-5 text-rose-400 group-hover:text-rose-600 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </nav>
                    </div>
                </aside>

                <!-- Main Content Area -->
                <div class="flex-grow w-full min-w-0 space-y-8">
                    <!-- Profile Information Card -->
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden">
                        <div class="p-8 sm:p-12">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Update Password Card -->
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden">
                        <div class="p-8 sm:p-12">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Delete Account Card -->
                    <div class="bg-rose-50/30 border border-rose-100 rounded-[2.5rem] overflow-hidden">
                        <div class="p-8 sm:p-12">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection