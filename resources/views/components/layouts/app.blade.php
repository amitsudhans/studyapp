<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function () {
            try {
                if (localStorage.getItem('study_app_theme') === 'light') {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            } catch (e) {}
        })();
    </script>

    <title>{{ $title ?? config('app.name', 'Laravel Study App') }}</title>

    <!-- Google Fonts / Instrument Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- PWA Metadata & Mobile App Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4f46e5">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Study App">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="shortcut icon" href="/icons/icon-192x192.png">
    <script src="/pwa-init.js" defer></script>

    <!-- KaTeX Mathematical Typography -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">

    <!-- Standalone CSS fallback for instant styling -->
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>
<body class="h-full flex flex-col antialiased bg-slate-950 text-slate-100">
    <!-- Top Navigation Bar -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 font-bold text-xl tracking-tight text-white hover:text-indigo-400 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span>Study App</span>
                    </a>

                    @auth
                        <div class="hidden md:flex items-center space-x-1 pl-4 border-l border-slate-800">
                            <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('dashboard') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('multimedia.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('multimedia.*') ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30' : 'text-slate-400 hover:text-slate-200' }} flex items-center space-x-1.5 transition-colors" title="Textbook Multimedia Curriculum Tree">
                                <span>📚</span>
                                <span>Curriculum Tree</span>
                            </a>
                            <a href="{{ route('admin-exams.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('admin-exams.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} flex items-center space-x-1.5 transition-colors" title="Admin Exams Standard Tree">
                                <span>🏛️</span>
                                <span>Admin Exams</span>
                            </a>
                            @if(Auth::user()->isStudent())
                                <a href="{{ route('dashboard') }}#my-assigned-exams" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-sky-300 flex items-center space-x-1.5 transition-colors" title="My Assigned Exams">
                                    <span>📝</span>
                                    <span>My Assigned Exams</span>
                                </a>
                            @endif
                            @if(!Auth::user()->isStudent())
                                <a href="{{ route('standards.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('standards.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                    Standards
                                </a>
                                <a href="{{ route('exams.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('exams.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                    Exams & Reports
                                </a>
                                <a href="{{ route('questions.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('questions.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                    Question Bank
                                </a>
                                <a href="{{ route('students.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('students.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                    My Students
                                </a>
                            @endif
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('schools.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ Route::is('schools.*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                                    Schools
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>

                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- Dark / Light Theme Toggle -->
                    <button type="button" id="themeToggleBtn" onclick="toggleAppTheme()" class="px-2.5 py-2 text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-xl border border-slate-700 transition-all cursor-pointer flex items-center space-x-1.5" title="Switch Dark / Light Theme" aria-label="Toggle Dark or Light Theme">
                        <svg id="themeIconSun" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg id="themeIconMoon" class="hidden w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <span id="themeToggleLabel" class="hidden sm:inline">Light</span>
                    </button>

                    @auth
                        <!-- Chat & Notifications Bell Button -->
                        <button type="button" onclick="openChatModal()" class="relative p-2 text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-xl border border-slate-700 transition-all cursor-pointer flex items-center justify-center" title="Open Chat & Notifications">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <span id="nav_chat_unread_badge" class="hidden absolute -top-1 -right-1 px-1.5 py-0.5 text-[10px] font-black bg-rose-600 text-white rounded-full border border-slate-900 shadow-md">0</span>
                        </button>

                        <div class="hidden sm:flex items-center space-x-3 mr-2">
                            <div class="w-8 h-8 rounded-full bg-indigo-500/20 border border-indigo-500/40 text-indigo-300 font-semibold flex items-center justify-center text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium text-slate-300">{{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg border border-slate-700 transition-all duration-150 shadow-sm flex items-center space-x-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        @if(!Route::is('login'))
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition-colors">Log in</a>
                        @endif
                        @if(!Route::is('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg shadow-md shadow-indigo-600/30 transition-all duration-150">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-1 pb-16 sm:pb-0">
        @if (session('status'))
            <div class="w-full px-4 sm:px-6 lg:px-8 mt-4">
                <div class="p-4 rounded-xl bg-indigo-950/80 border border-indigo-500/30 text-indigo-200 text-sm flex items-center justify-between shadow-lg">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="w-full px-4 sm:px-6 lg:px-8 mt-4">
                <div class="p-4 rounded-xl bg-rose-950/80 border border-rose-500/30 text-rose-200 text-sm flex items-center justify-between shadow-lg">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @auth
        <!-- Mobile Bottom Navigation Bar (PWA / Touch Optimized) -->
        <nav id="mobileBottomNav" class="sm:hidden fixed bottom-0 left-0 right-0 z-40 bg-slate-900/95 border-t border-slate-800/80 backdrop-blur-xl flex justify-around items-center gap-1 py-2 px-2 shadow-2xl overflow-x-auto">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 px-3 rounded-xl transition-colors {{ Route::is('dashboard') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[10px]">Dashboard</span>
            </a>
            <a href="{{ route('multimedia.index') }}" class="flex flex-col items-center py-1 px-3 rounded-xl transition-colors {{ Route::is('multimedia.*') ? 'text-emerald-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                <span class="text-base leading-none mb-0.5">📚</span>
                <span class="text-[10px]">Curriculum</span>
            </a>
            <a href="{{ route('admin-exams.index') }}" class="flex flex-col items-center py-1 px-3 rounded-xl transition-colors {{ Route::is('admin-exams.*') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                <span class="text-base leading-none mb-0.5">🏛️</span>
                <span class="text-[10px]">Admin Exams</span>
            </a>
            @if(Auth::user()->isStudent())
                <a href="{{ route('dashboard') }}#my-assigned-exams" class="flex flex-col items-center py-1 px-3 rounded-xl transition-colors text-slate-400 hover:text-sky-300">
                    <span class="text-base leading-none mb-0.5">📝</span>
                    <span class="text-[10px]">My Exams</span>
                </a>
            @endif
            <button type="button" onclick="openChatModal()" class="relative flex flex-col items-center py-1 px-3 rounded-xl text-slate-400 hover:text-slate-200 transition-colors">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <span class="text-[10px]">Chat</span>
                <span id="mobile_chat_unread_badge" class="hidden absolute top-0 right-2 px-1 py-0.2 text-[9px] font-black bg-rose-600 text-white rounded-full">0</span>
            </button>
            @if(!Auth::user()->isStudent())
                <a href="{{ route('standards.index') }}" class="flex flex-col items-center py-1 px-2 rounded-xl transition-colors {{ Route::is('standards.*') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span class="text-[10px]">Standards</span>
                </a>
                <a href="{{ route('exams.index') }}" class="flex flex-col items-center py-1 px-2 rounded-xl transition-colors {{ Route::is('exams.*') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="text-[10px]">Exams</span>
                </a>
                <a href="{{ route('questions.index') }}" class="flex flex-col items-center py-1 px-2 rounded-xl transition-colors {{ Route::is('questions.*') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-[10px]">Questions</span>
                </a>
                <a href="{{ route('students.index') }}" class="flex flex-col items-center py-1 px-2 rounded-xl transition-colors {{ Route::is('students.*') ? 'text-indigo-400 font-semibold' : 'text-slate-400 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <span class="text-[10px]">Students</span>
                </a>
            @endif
        </nav>

        <!-- CHAT & NOTIFICATION MODAL -->
        <div id="chatModal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-2 sm:p-4 overflow-hidden">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-4xl h-[85vh] flex flex-col shadow-2xl overflow-hidden">
                
                <!-- Modal Header -->
                <div class="px-5 py-3.5 bg-slate-950 border-b border-slate-800 flex items-center justify-between shrink-0">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-500/40 text-indigo-400 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-white">Study App Chat & Notifications</h3>
                            <p class="text-xs text-slate-400">Direct messaging between Teachers & Students</p>
                        </div>
                    </div>

                    <button type="button" onclick="closeChatModal()" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Chat Body: Grid of Contacts + Chat Room -->
                <div class="flex-1 grid grid-cols-1 md:grid-cols-3 overflow-hidden bg-slate-950/60">
                    <!-- Contact List (Left Panel) -->
                    <div class="border-r border-slate-800/80 flex flex-col bg-slate-950/40 h-full overflow-hidden">
                        <div class="p-3 border-b border-slate-800/80">
                            <input type="text" id="chat_contact_search" oninput="filterChatContacts()" placeholder="Search contacts..." class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-200 placeholder-slate-500 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div id="chat_contacts_list" class="flex-1 overflow-y-auto divide-y divide-slate-900">
                            <div class="p-4 text-center text-slate-500 text-xs">Loading contacts...</div>
                        </div>
                        <!-- Contacts Pagination Bar (10 per page) -->
                        <div id="chat_contacts_pagination" class="p-2.5 border-t border-slate-800/80 bg-slate-950 flex items-center justify-between shrink-0 text-xs text-slate-400">
                            <button type="button" id="chat_contacts_prev" onclick="changeChatContactsPage(-1)" class="px-2.5 py-1 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-lg hover:bg-slate-800 transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer flex items-center space-x-1 text-[11px]">
                                <span>&larr; Prev</span>
                            </button>
                            <span id="chat_contacts_page_info" class="text-[11px] font-bold text-slate-300 font-mono">Page 1 of 1</span>
                            <button type="button" id="chat_contacts_next" onclick="changeChatContactsPage(1)" class="px-2.5 py-1 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-lg hover:bg-slate-800 transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer flex items-center space-x-1 text-[11px]">
                                <span>Next &rarr;</span>
                            </button>
                        </div>
                    </div>

                    <!-- Chat Window (Right Panel) -->
                    <div class="md:col-span-2 flex flex-col h-full bg-slate-900/50 overflow-hidden">
                        <!-- Selected Contact Header -->
                        <div id="chat_active_header" class="px-5 py-3 border-b border-slate-800/80 bg-slate-950/80 flex items-center justify-between shrink-0">
                            <div class="flex items-center space-x-3">
                                <div id="active_contact_avatar" class="w-8 h-8 rounded-full bg-indigo-600/30 border border-indigo-500/40 text-indigo-300 font-bold text-xs flex items-center justify-center">?</div>
                                <div>
                                    <h4 id="active_contact_name" class="text-sm font-bold text-white">Select a contact to start chatting</h4>
                                    <span id="active_contact_role" class="text-[11px] text-slate-400 block">No user selected</span>
                                </div>
                            </div>
                        </div>

                        <!-- Messages Stream -->
                        <div id="chat_messages_container" class="flex-1 p-4 overflow-y-auto space-y-3">
                            <div class="text-center py-12 text-slate-500 text-xs">
                                Select a contact on the left to start a conversation or reply to messages.
                            </div>
                        </div>

                        <!-- Message Input Box -->
                        <form id="chat_send_form" onsubmit="handleSendChatMessage(event)" class="p-3 border-t border-slate-800/80 bg-slate-950/90 flex items-center space-x-2 shrink-0">
                            <input type="hidden" id="chat_receiver_id" value="">
                            <input type="text" id="chat_message_input" placeholder="Type a message..." disabled class="flex-1 px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 disabled:opacity-50">
                            <button type="submit" id="chat_send_btn" disabled class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 transition-all disabled:opacity-40 cursor-pointer flex items-center space-x-1">
                                <span>Send</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9-7-7-7-7 7 9 7z"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let chatContactsData = [];
            let filteredContactsData = [];
            let activeChatUserId = null;
            let chatPollInterval = null;
            let chatContactsCurrentPage = 1;
            const chatContactsPerPage = 10;

            function openChatModal(targetUserId = null) {
                document.getElementById('chatModal').classList.remove('hidden');
                loadChatContacts(targetUserId);
                if (!chatPollInterval) {
                    chatPollInterval = setInterval(refreshChatState, 4000);
                }
            }

            function closeChatModal() {
                document.getElementById('chatModal').classList.add('hidden');
            }

            function loadChatContacts(autoSelectUserId = null) {
                fetch('/chat/contacts')
                    .then(res => res.json())
                    .then(data => {
                        chatContactsData = data.contacts || [];
                        const query = document.getElementById('chat_contact_search')?.value.toLowerCase() || '';
                        if (query) {
                            filteredContactsData = chatContactsData.filter(c => c.name.toLowerCase().includes(query) || c.role.toLowerCase().includes(query));
                        } else {
                            filteredContactsData = [...chatContactsData];
                        }

                        if (autoSelectUserId) {
                            const targetIdx = filteredContactsData.findIndex(c => c.id == autoSelectUserId);
                            if (targetIdx !== -1) {
                                chatContactsCurrentPage = Math.floor(targetIdx / chatContactsPerPage) + 1;
                            }
                        }

                        renderChatContacts();

                        if (autoSelectUserId) {
                            selectChatContact(autoSelectUserId);
                        } else if (!activeChatUserId && filteredContactsData.length > 0) {
                            selectChatContact(filteredContactsData[0].id);
                        }
                    })
                    .catch(err => console.error('Error loading contacts:', err));
            }

            function renderChatContacts() {
                const container = document.getElementById('chat_contacts_list');
                const pageInfo = document.getElementById('chat_contacts_page_info');
                const prevBtn = document.getElementById('chat_contacts_prev');
                const nextBtn = document.getElementById('chat_contacts_next');

                if (!filteredContactsData || filteredContactsData.length === 0) {
                    container.innerHTML = `<div class="p-4 text-center text-slate-500 text-xs">No contacts available.</div>`;
                    if (pageInfo) pageInfo.textContent = 'Page 1 of 1';
                    if (prevBtn) prevBtn.disabled = true;
                    if (nextBtn) nextBtn.disabled = true;
                    return;
                }

                const totalPages = Math.ceil(filteredContactsData.length / chatContactsPerPage) || 1;
                if (chatContactsCurrentPage > totalPages) {
                    chatContactsCurrentPage = totalPages;
                }
                if (chatContactsCurrentPage < 1) {
                    chatContactsCurrentPage = 1;
                }

                const startIdx = (chatContactsCurrentPage - 1) * chatContactsPerPage;
                const endIdx = startIdx + chatContactsPerPage;
                const pageContacts = filteredContactsData.slice(startIdx, endIdx);

                let html = '';
                pageContacts.forEach(c => {
                    const isSelected = activeChatUserId == c.id;
                    const bgClass = isSelected ? 'bg-indigo-950/50 border-l-4 border-indigo-500' : 'hover:bg-slate-900/60';
                    const initial = c.name ? c.name.charAt(0).toUpperCase() : '?';

                    html += `
                        <div onclick="selectChatContact(${c.id})" class="p-3 cursor-pointer transition-colors ${bgClass} flex items-center justify-between">
                            <div class="flex items-center space-x-3 overflow-hidden">
                                <div class="w-8 h-8 rounded-full bg-slate-800 text-indigo-300 border border-slate-700 flex items-center justify-center font-bold text-xs shrink-0">
                                    ${initial}
                                </div>
                                <div class="overflow-hidden">
                                    <h5 class="text-xs font-bold text-slate-200 truncate">${c.name}</h5>
                                    <span class="text-[10px] text-slate-400 block truncate">${c.role} ${c.last_message ? '• ' + c.last_message : ''}</span>
                                </div>
                            </div>
                            ${c.unread_count > 0 ? `<span class="px-2 py-0.5 text-[10px] font-extrabold bg-rose-500 text-white rounded-full shrink-0 shadow-sm">${c.unread_count}</span>` : ''}
                        </div>
                    `;
                });
                container.innerHTML = html;

                if (pageInfo) pageInfo.textContent = `Page ${chatContactsCurrentPage} of ${totalPages}`;
                if (prevBtn) prevBtn.disabled = chatContactsCurrentPage <= 1;
                if (nextBtn) nextBtn.disabled = chatContactsCurrentPage >= totalPages;
            }

            function filterChatContacts() {
                const q = document.getElementById('chat_contact_search').value.toLowerCase();
                filteredContactsData = chatContactsData.filter(c => c.name.toLowerCase().includes(q) || c.role.toLowerCase().includes(q));
                chatContactsCurrentPage = 1;
                renderChatContacts();
            }

            function changeChatContactsPage(direction) {
                const totalPages = Math.ceil(filteredContactsData.length / chatContactsPerPage) || 1;
                chatContactsCurrentPage += direction;
                if (chatContactsCurrentPage < 1) chatContactsCurrentPage = 1;
                if (chatContactsCurrentPage > totalPages) chatContactsCurrentPage = totalPages;
                renderChatContacts();
            }

            function selectChatContact(userId) {
                activeChatUserId = userId;
                renderChatContacts();

                const contact = chatContactsData.find(c => c.id == userId);
                if (contact) {
                    document.getElementById('active_contact_name').textContent = contact.name;
                    document.getElementById('active_contact_role').textContent = contact.role;
                    document.getElementById('active_contact_avatar').textContent = contact.name.charAt(0).toUpperCase();
                }

                document.getElementById('chat_receiver_id').value = userId;
                document.getElementById('chat_message_input').disabled = false;
                document.getElementById('chat_send_btn').disabled = false;

                loadChatMessages(userId);
            }

            function loadChatMessages(userId) {
                fetch(`/chat/messages/${userId}`)
                    .then(res => res.json())
                    .then(data => {
                        renderChatStream(data.messages);
                        fetchChatNotifications();
                    })
                    .catch(err => console.error('Error fetching messages:', err));
            }

            function renderChatStream(messages) {
                const container = document.getElementById('chat_messages_container');
                if (!messages || messages.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-12 text-slate-500 text-xs">
                            No messages yet. Send a message below to start chatting!
                        </div>
                    `;
                    return;
                }

                let html = '';
                messages.forEach(m => {
                    if (m.is_me) {
                        html += `
                            <div class="flex flex-col items-end">
                                <div class="max-w-[75%] px-4 py-2 rounded-2xl rounded-tr-none bg-indigo-600 text-white text-xs shadow-md">
                                    ${escapeHtml(m.message)}
                                </div>
                                <span class="text-[9px] text-slate-500 mt-1">${m.created_at}</span>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="flex flex-col items-start">
                                <div class="max-w-[75%] px-4 py-2 rounded-2xl rounded-tl-none bg-slate-800 text-slate-200 border border-slate-700 text-xs shadow-md">
                                    ${escapeHtml(m.message)}
                                </div>
                                <span class="text-[9px] text-slate-500 mt-1">${m.created_at}</span>
                            </div>
                        `;
                    }
                });

                container.innerHTML = html;
                container.scrollTop = container.scrollHeight;
            }

            function handleSendChatMessage(e) {
                e.preventDefault();
                const receiverId = document.getElementById('chat_receiver_id').value;
                const messageInput = document.getElementById('chat_message_input');
                const message = messageInput.value.trim();

                if (!receiverId || !message) return;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        receiver_id: receiverId,
                        message: message
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        messageInput.value = '';
                        loadChatMessages(receiverId);
                        loadChatContacts();
                    } else if (data.error) {
                        alert(data.error);
                    }
                })
                .catch(err => console.error('Error sending message:', err));
            }

            function refreshChatState() {
                fetchChatNotifications();
                if (!document.getElementById('chatModal').classList.contains('hidden') && activeChatUserId) {
                    loadChatMessages(activeChatUserId);
                }
            }

            function fetchChatNotifications() {
                fetch('/chat/notifications')
                    .then(res => res.json())
                    .then(data => {
                        const badge = document.getElementById('nav_chat_unread_badge');
                        const mobileBadge = document.getElementById('mobile_chat_unread_badge');
                        if (badge) {
                            if (data.unread_count > 0) {
                                badge.textContent = data.unread_count;
                                badge.classList.remove('hidden');
                            } else {
                                badge.classList.add('hidden');
                            }
                        }
                        if (mobileBadge) {
                            if (data.unread_count > 0) {
                                mobileBadge.textContent = data.unread_count;
                                mobileBadge.classList.remove('hidden');
                            } else {
                                mobileBadge.classList.add('hidden');
                            }
                        }
                    })
                    .catch(err => console.error('Error fetching notifications:', err));
            }

            function escapeHtml(text) {
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, m => map[m]);
            }

            document.addEventListener('DOMContentLoaded', () => {
                fetchChatNotifications();
                setInterval(fetchChatNotifications, 5000);
            });
        </script>
    @endauth
    <!-- Footer -->
    <footer class="border-t border-slate-800/60 py-6 text-center text-xs text-slate-500 mb-12 sm:mb-0">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Study App') }}. All rights reserved.</p>
    </footer>

    <!-- GLOBAL MULTIMEDIA ANIMATION LAB MODAL (Accessible by Students, Teachers & Admin) -->
    <div id="studentAnimationModal" style="z-index: 9999999 !important; display: none;" class="hidden fixed inset-0 bg-black/90 backdrop-blur-md p-2 sm:p-4 flex flex-col items-center justify-center">
        <div style="height: 92vh; max-height: 95vh; min-height: 540px; display: flex; flex-direction: column;" class="bg-slate-900 border border-slate-700/80 rounded-2xl w-full max-w-6xl overflow-hidden shadow-2xl">
            <!-- Modal Header -->
            <div style="flex-shrink: 0;" class="px-4 py-3 bg-slate-950 border-b border-slate-800 flex items-center justify-between gap-3">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="text-xl">🎬</span>
                    <span id="studentAnimationTitle" class="font-bold text-white text-sm truncate">NCERT Chapter 1 — Real Numbers</span>
                    <span id="studentAnimationBadge" class="hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0">NCERT Reprint 2026-27</span>
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-2 shrink-0">
                    <a id="studentAnimationFullscreenLink" href="{{ asset('animations/real-numbers.html') }}" target="_blank" class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs border border-slate-700 flex items-center space-x-1 transition-all" title="Open in dedicated tab">
                        <span>Fullscreen ↗</span>
                    </a>
                    <button type="button" onclick="closeStudentAnimationModal()" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-rose-900/60 text-slate-400 hover:text-rose-200 border border-slate-700 flex items-center justify-center cursor-pointer transition-colors" title="Close">✕</button>
                </div>
            </div>

            <!-- Modal Iframe Body (Bulletproof relative + absolute container) -->
            <div style="flex: 1 1 0%; min-height: 0; position: relative; width: 100%; height: 100%;" class="bg-slate-950 overflow-hidden">
                <iframe id="studentAnimationIframe" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" class="block" allow="autoplay; speech"></iframe>
            </div>
        </div>
    </div>

    <script>
        function openStudentAnimationModal(type = 'real-numbers') {
            const modal = document.getElementById('studentAnimationModal');
            const iframe = document.getElementById('studentAnimationIframe');
            const title = document.getElementById('studentAnimationTitle');
            const badge = document.getElementById('studentAnimationBadge');
            const fullLink = document.getElementById('studentAnimationFullscreenLink');

            if (modal && iframe) {
                let fileUrl = "{{ asset('animations/real-numbers.html') }}";
                let titleText = "NCERT Class 10 Maths — Chapter 1: Real Numbers Master Lab";
                let badgeText = "NCERT Reprint 2026-27 • Class 10";
                let badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";

                if (type === 'probability') {
                    fileUrl = "{{ asset('animations/probability.html') }}";
                    titleText = "NCERT Chapter 14 — Probability Lab (20 Slides, 16 Simulators & 40 Quizzes)";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'statistics') {
                    fileUrl = "{{ asset('animations/statistics.html') }}";
                    titleText = "NCERT Chapter 13 — Statistics Lab (20 Slides, 16 Simulators & 40 Quizzes)";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'surface-areas-and-volumes') {
                    fileUrl = "{{ asset('animations/surface-areas-and-volumes.html') }}";
                    titleText = "NCERT Chapter 12 — Surface Areas and Volumes Lab (20 Slides, 16 Simulators & 40 Quizzes)";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'areas-related-to-circles') {
                    fileUrl = "{{ asset('animations/areas-related-to-circles.html') }}";
                    titleText = "NCERT Chapter 11 — Areas Related to Circles Lab (20 Slides, 16 Simulators & 40 Quizzes)";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'circles') {
                    fileUrl = "{{ asset('animations/circles.html') }}";
                    titleText = "NCERT Chapter 10 — Circles Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30 shrink-0";
                } else if (type === 'applications-of-trigonometry') {
                    fileUrl = "{{ asset('animations/applications-of-trigonometry.html') }}";
                    titleText = "NCERT Chapter 9 — Some Applications of Trigonometry Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 9";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'trigonometry') {
                    fileUrl = "{{ asset('animations/trigonometry.html') }}";
                    titleText = "NCERT Chapter 8 — Introduction to Trigonometry Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 8";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'coordinate-geometry') {
                    fileUrl = "{{ asset('animations/coordinate-geometry.html') }}";
                    titleText = "NCERT Chapter 7 — Coordinate Geometry Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 7";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'triangles') {
                    fileUrl = "{{ asset('animations/triangles.html') }}";
                    titleText = "NCERT Chapter 6 — Triangles Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 6";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'arithmetic-progressions') {
                    fileUrl = "{{ asset('animations/arithmetic-progressions.html') }}";
                    titleText = "NCERT Chapter 5 — Arithmetic Progressions Lab (20 Slides • Voice Lecture, Simulators & 40 Quizzes)";
                    badgeText = "NCERT Class 10 • Chapter 5";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'quadratic-equations') {
                    fileUrl = "{{ asset('animations/quadratic-equations.html') }}";
                    titleText = "NCERT Class 10 Maths — Chapter 4: Quadratic Equations Master Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'linear-equations') {
                    fileUrl = "{{ asset('animations/linear-equations.html') }}";
                    titleText = "NCERT Class 10 Maths — Chapter 3: Pair of Linear Equations Master Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'polynomials') {
                    fileUrl = "{{ asset('animations/polynomials.html') }}";
                    titleText = "NCERT Class 10 Maths — Chapter 2: Polynomials Master Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 10";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'relations-and-functions') {
                    fileUrl = "{{ asset('animations/relations-and-functions.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 1: Relations and Functions Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'inverse-trigonometric-functions') {
                    fileUrl = "{{ asset('animations/inverse-trigonometric-functions.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 2: Inverse Trigonometric Functions Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'matrices') {
                    fileUrl = "{{ asset('animations/matrices.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 3: Matrices Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'determinants') {
                    fileUrl = "{{ asset('animations/determinants.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 4: Determinants Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 shrink-0";
                } else if (type === 'continuity-and-differentiability') {
                    fileUrl = "{{ asset('animations/continuity-and-differentiability.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 5: Continuity and Differentiability Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-fuchsia-500/20 text-fuchsia-300 border border-fuchsia-500/30 shrink-0";
                } else if (type === 'application-of-derivatives') {
                    fileUrl = "{{ asset('animations/application-of-derivatives.html') }}";
                    titleText = "NCERT Class 12 Part - 1 — Chapter 6: Application of Derivatives Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30 shrink-0";
                } else if (type === 'integrals') {
                    fileUrl = "{{ asset('animations/integrals.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 7: Integrals Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'application-of-integrals') {
                    fileUrl = "{{ asset('animations/application-of-integrals.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 8: Application of Integrals Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'differential-equations') {
                    fileUrl = "{{ asset('animations/differential-equations.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 9: Differential Equations Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'vector-algebra') {
                    fileUrl = "{{ asset('animations/vector-algebra.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 10: Vector Algebra Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30 shrink-0";
                } else if (type === 'three-dimensional-geometry') {
                    fileUrl = "{{ asset('animations/three-dimensional-geometry.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 11: Three Dimensional Geometry Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'linear-programming') {
                    fileUrl = "{{ asset('animations/linear-programming.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 12: Linear Programming Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'probability-class12') {
                    fileUrl = "{{ asset('animations/probability-class12.html') }}";
                    titleText = "NCERT Class 12 Part - 2 — Chapter 13: Probability Lab";
                    badgeText = "NCERT Reprint 2026-27 • Class 12 Part - 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class10-english-a-letter-to-god' || type === 'chapter1-english-class10' || type === 'a-letter-to-god') {
                    fileUrl = "{{ asset('animations/class10-english-a-letter-to-god.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 1: Lencho's Faith Letter, Dust of Snow & Fire and Ice";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class10-english-nelson-mandela' || type === 'chapter2-english-class10' || type === 'nelson-mandela') {
                    fileUrl = "{{ asset('animations/class10-english-nelson-mandela.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 2: Nelson Mandela & A Tiger in the Zoo";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class10-english-two-stories-about-flying' || type === 'chapter3-english-class10' || type === 'two-stories-about-flying') {
                    fileUrl = "{{ asset('animations/class10-english-two-stories-about-flying.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 3: Two Stories about Flying, Wild Animals & The Ball Poem";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class10-english-anne-frank' || type === 'chapter4-english-class10' || type === 'anne-frank') {
                    fileUrl = "{{ asset('animations/class10-english-anne-frank.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 4: From the Diary of Anne Frank & Amanda!";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class10-english-glimpses-of-india' || type === 'chapter5-english-class10' || type === 'glimpses-of-india') {
                    fileUrl = "{{ asset('animations/class10-english-glimpses-of-india.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 5: Glimpses of India & The Trees";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class10-english-mijbil-the-otter' || type === 'chapter6-english-class10' || type === 'mijbil-the-otter') {
                    fileUrl = "{{ asset('animations/class10-english-mijbil-the-otter.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 6: Mijbil the Otter & Fog";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class10-english-madam-rides-the-bus' || type === 'chapter7-english-class10' || type === 'madam-rides-the-bus') {
                    fileUrl = "{{ asset('animations/class10-english-madam-rides-the-bus.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 7: Madam Rides the Bus & Custard the Dragon";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class10-english-sermon-at-benares' || type === 'chapter8-english-class10' || type === 'sermon-at-benares') {
                    fileUrl = "{{ asset('animations/class10-english-sermon-at-benares.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 8: The Sermon at Benares & For Anne Gregory";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class10-english-the-proposal' || type === 'chapter9-english-class10' || type === 'the-proposal') {
                    fileUrl = "{{ asset('animations/class10-english-the-proposal.html') }}";
                    titleText = "NCERT Class 10 English — Chapter 9: The Proposal (Anton Chekhov)";
                    badgeText = "Class 10 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class10-chemical-reactions' || type === 'class10-chemical-reactions-lab1' || type === 'chapter1-science-class10') {
                    fileUrl = "{{ asset('animations/class10-chemical-reactions.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 1: Chemical Reactions and Equations Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'chemical-reactions-and-equations' || type === 'class10-chemical-reactions-lab2') {
                    fileUrl = "{{ asset('animations/chemical-reactions-and-equations.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 1: Chemical Reactions and Equations Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-acids-bases-salts' || type === 'class10-acids-bases-salts-lab1' || type === 'chapter2-science-class10') {
                    fileUrl = "{{ asset('animations/class10-acids-bases-salts.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 2: Acids, Bases and Salts Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'acids-bases-and-salts' || type === 'class10-acids-bases-salts-lab2') {
                    fileUrl = "{{ asset('animations/acids-bases-and-salts.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 2: Acids, Bases and Salts Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-metals-non-metals' || type === 'class10-metals-non-metals-lab1' || type === 'chapter3-science-class10') {
                    fileUrl = "{{ asset('animations/class10-metals-non-metals.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 3: Metals and Non-metals Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'metals-and-non-metals' || type === 'class10-metals-non-metals-lab2') {
                    fileUrl = "{{ asset('animations/metals-and-non-metals.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 3: Metals and Non-metals Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-carbon-compounds' || type === 'class10-carbon-compounds-lab1' || type === 'chapter4-science-class10') {
                    fileUrl = "{{ asset('animations/class10-carbon-compounds.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 4: Carbon and its Compounds Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'carbon-and-its-compounds' || type === 'class10-carbon-compounds-lab2') {
                    fileUrl = "{{ asset('animations/carbon-and-its-compounds.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 4: Carbon and its Compounds Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-life-processes' || type === 'class10-life-processes-lab1' || type === 'chapter5-science-class10') {
                    fileUrl = "{{ asset('animations/class10-life-processes.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 5: Life Processes Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'life-processes' || type === 'class10-life-processes-lab2') {
                    fileUrl = "{{ asset('animations/life-processes.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 5: Life Processes Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-control-coordination' || type === 'class10-control-coordination-lab1' || type === 'chapter6-science-class10') {
                    fileUrl = "{{ asset('animations/class10-control-coordination.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 6: Control and Coordination Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'control-and-coordination' || type === 'class10-control-coordination-lab2') {
                    fileUrl = "{{ asset('animations/control-and-coordination.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 6: Control and Coordination Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-how-do-organisms-reproduce' || type === 'class10-how-do-organisms-reproduce-lab1' || type === 'chapter7-science-class10') {
                    fileUrl = "{{ asset('animations/class10-how-do-organisms-reproduce.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 7: How do Organisms Reproduce? Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'how-do-organisms-reproduce' || type === 'class10-how-do-organisms-reproduce-lab2') {
                    fileUrl = "{{ asset('animations/how-do-organisms-reproduce.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 7: How do Organisms Reproduce? Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-heredity' || type === 'class10-heredity-lab1' || type === 'chapter8-science-class10') {
                    fileUrl = "{{ asset('animations/class10-heredity.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 8: Heredity Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'heredity' || type === 'class10-heredity-lab2') {
                    fileUrl = "{{ asset('animations/heredity.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 8: Heredity Lab 2";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-light-reflection-refraction' || type === 'class10-light-lab1' || type === 'chapter9-science-class10') {
                    fileUrl = "{{ asset('animations/class10-light-reflection-refraction.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 9: Light - Reflection and Refraction Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'light-reflection-and-refraction' || type === 'class10-light-lab2' || type === 'chapter09' || type === 'chapter-09' || type === 'chapter9' || type === 'chapter-9') {
                    fileUrl = "{{ asset('animations/light-reflection-and-refraction.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 9: Light - Reflection and Refraction Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-human-eye-colourful-world' || type === 'class10-eye-lab1' || type === 'chapter10-science-class10') {
                    fileUrl = "{{ asset('animations/class10-human-eye-colourful-world.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 10: The Human Eye and the Colourful World Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'the-human-eye-and-the-colourful-world' || type === 'class10-eye-lab2' || type === 'chapter10' || type === 'chapter-10') {
                    fileUrl = "{{ asset('animations/the-human-eye-and-the-colourful-world.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 10: The Human Eye and the Colourful World Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-electricity' || type === 'class10-electricity-lab1' || type === 'chapter11-science-class10') {
                    fileUrl = "{{ asset('animations/class10-electricity.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 11: Electricity Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'electricity' || type === 'class10-electricity-lab2' || type === 'chapter11' || type === 'chapter-11') {
                    fileUrl = "{{ asset('animations/electricity.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 11: Electricity Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-magnetic-effects' || type === 'class10-magnetic-effects-lab1' || type === 'chapter12-science-class10') {
                    fileUrl = "{{ asset('animations/class10-magnetic-effects.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 12: Magnetic Effects of Electric Current Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'magnetic-effects-of-electric-current' || type === 'class10-magnetic-effects-lab2' || type === 'chapter12' || type === 'chapter-12') {
                    fileUrl = "{{ asset('animations/magnetic-effects-of-electric-current.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 12: Magnetic Effects of Electric Current Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class10-our-environment' || type === 'class10-our-environment-lab1' || type === 'chapter13-science-class10') {
                    fileUrl = "{{ asset('animations/class10-our-environment.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 13: Our Environment Lab 1";
                    badgeText = "NCERT Class 10 Science • Lab 1";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'our-environment' || type === 'class10-our-environment-lab2' || type === 'chapter13' || type === 'chapter-13') {
                    fileUrl = "{{ asset('animations/our-environment.html') }}";
                    titleText = "NCERT Class 10 Science — Chapter 13: Our Environment Lab 2 (Classic)";
                    badgeText = "NCERT Class 10 Science • Lab 2";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'surdas-ke-pad' || type === 'chapter1-hindi' || type === 'hindi-class10-chapter-1') {
                    fileUrl = "{{ asset('animations/surdas-ke-pad.html') }}";
                    titleText = "NCERT Class 10 Hindi (क्षितिज भाग-2) — पाठ 1: सूरदास के पद";
                    badgeText = "NCERT Class 10 Hindi";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'ram-lakshman-parashuram-samvad' || type === 'chapter2-hindi' || type === 'hindi-class10-chapter-2') {
                    fileUrl = "{{ asset('animations/ram-lakshman-parashuram-samvad.html') }}";
                    titleText = "NCERT Class 10 Hindi (क्षितिज भाग-2) — पाठ 2: राम-लक्ष्मण-परशुराम संवाद";
                    badgeText = "NCERT Class 10 Hindi";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-math-orienting-coordinates' || type === 'chapter1-math-class9' || type === 'number-system') {
                    fileUrl = "{{ asset('animations/class9-math-orienting-coordinates.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 1: Orienting Yourself: The Use of Coordinates Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-polynomials' || type === 'chapter2-maths-class9' || type === 'algebra-linear-polynomials') {
                    fileUrl = "{{ asset('animations/class9-polynomials.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 2: Introduction to Linear Polynomials Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-sequences-progressions' || type === 'chapter3-maths-class9' || type === 'sequences-and-progressions') {
                    fileUrl = "{{ asset('animations/class9-sequences-progressions.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 3: The World of Numbers Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-algebraic-identities' || type === 'chapter4-maths-class9' || type === 'algebraic-identities') {
                    fileUrl = "{{ asset('animations/class9-algebraic-identities.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 4: Exploring Algebraic Identities Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-linear-equations' || type === 'chapter5-maths-class9' || type === 'linear-equations-in-two-variables') {
                    fileUrl = "{{ asset('animations/class9-linear-equations.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 5: I'm Up and Down, and Round and Round Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-coordinate-geometry' || type === 'chapter6-maths-class9' || type === 'class9-coord-geom') {
                    fileUrl = "{{ asset('animations/class9-coordinate-geometry.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 6: Measuring Space: Perimeter and Area Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-euclids-geometry' || type === 'chapter7-maths-class9' || type === 'euclids-geometry') {
                    fileUrl = "{{ asset('animations/class9-euclids-geometry.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 7: The Mathematics of Maybe: Introduction to Probability Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-lines-and-angles' || type === 'chapter8-maths-class9' || type === 'lines-and-angles') {
                    fileUrl = "{{ asset('animations/class9-lines-and-angles.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-triangles-congruence' || type === 'chapter9-maths-class9' || type === 'triangles-congruence') {
                    fileUrl = "{{ asset('animations/class9-triangles-congruence.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 9: Propositions and their Converses Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-quadrilaterals' || type === 'chapter10-maths-class9' || type === 'quadrilaterals-4gons') {
                    fileUrl = "{{ asset('animations/class9-quadrilaterals.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 10: How Quantities Combine: Understanding Data Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-circles' || type === 'chapter11-maths-class9' || type === 'circles-geometry') {
                    fileUrl = "{{ asset('animations/class9-circles.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 11: The World of Algorithms Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-mensuration' || type === 'chapter12-maths-class9' || type === 'mensuration-area-perimeter') {
                    fileUrl = "{{ asset('animations/class9-mensuration.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 12: Quadrilaterals Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-surface-areas-volumes' || type === 'chapter13-maths-class9' || type === 'surface-areas-volumes-3d') {
                    fileUrl = "{{ asset('animations/class9-surface-areas-volumes.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 13: Two Variables, One Line Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-statistics' || type === 'chapter14-maths-class9' || type === 'statistics-data-analysis') {
                    fileUrl = "{{ asset('animations/class9-statistics.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 14: Math of Space: Surface Area and Volume Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-probability' || type === 'chapter15-maths-class9' || type === 'probability-intro') {
                    fileUrl = "{{ asset('animations/class9-probability.html') }}";
                    titleText = "NCERT Class 9 Mathematics — Chapter 15: Introduction to Probability Lab";
                    badgeText = "Class 9 • NCERT / CBSE";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-cell-fundamental-unit' || type === 'chapter1-science-class9' || type === 'the-fundamental-unit-of-life' || type === 'cell-structure-and-function') {
                    fileUrl = "{{ asset('animations/class9-cell-fundamental-unit.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 1: Exploration: Entering the World of Secondary Science Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class9-tissues' || type === 'chapter2-science-class9' || type === 'tissues' || type === 'plant-and-animal-tissues') {
                    fileUrl = "{{ asset('animations/class9-tissues.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 2: Cell: The Building Block of Life Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class9-reproduction' || type === 'chapter3-science-class9' || type === 'class9-sexual-asexual-reproduction' || type === 'reproduction-modes-and-health') {
                    fileUrl = "{{ asset('animations/class9-reproduction.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 3: Tissues in Action Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class9-diversity-in-living-organisms' || type === 'chapter4-science-class9' || type === 'diversity-in-living-organisms' || type === 'biological-diversity-and-classification') {
                    fileUrl = "{{ asset('animations/class9-diversity-in-living-organisms.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 4: Describing Motion Around Us Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class9-exploring-mixtures-and-separation' || type === 'chapter5-science-class9' || type === 'exploring-mixtures-and-their-separation' || type === 'mixtures-and-separation-techniques') {
                    fileUrl = "{{ asset('animations/class9-exploring-mixtures-and-separation.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 5: Exploring Mixtures & Separation Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-structure-of-atom' || type === 'chapter6-science-class9' || type === 'structure-of-an-atom' || type === 'atomic-structure-and-models') {
                    fileUrl = "{{ asset('animations/class9-structure-of-atom.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 6: How Forces Affect Motion Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class9-atoms-and-molecules' || type === 'chapter7-science-class9' || type === 'atoms-and-molecules' || type === 'chemical-formulae-and-molecular-mass') {
                    fileUrl = "{{ asset('animations/class9-atoms-and-molecules.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 7: Work, Energy, and Simple Machines Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30 shrink-0";
                } else if (type === 'class9-earth-as-a-system' || type === 'chapter8-science-class9' || type === 'earth-as-a-system' || type === 'energy-matter-and-life') {
                    fileUrl = "{{ asset('animations/class9-earth-as-a-system.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 8: Journey Inside the Atom Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class9-motion' || type === 'chapter9-science-class9' || type === 'motion' || type === 'kinematics-and-motion') {
                    fileUrl = "{{ asset('animations/class9-motion.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 9: Atomic Foundations of Matter Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class9-force-and-laws-of-motion' || type === 'chapter10-science-class9' || type === 'force-and-laws-of-motion' || type === 'laws-of-motion') {
                    fileUrl = "{{ asset('animations/class9-force-and-laws-of-motion.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 10: Sound Waves: Characteristics and Applications Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class9-work-energy-simple-machines' || type === 'chapter11-science-class9' || type === 'work-energy-and-simple-machines' || type === 'work-and-energy') {
                    fileUrl = "{{ asset('animations/class9-work-energy-simple-machines.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 11: Reproduction: How Life Continues Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-sound' || type === 'chapter12-science-class9' || type === 'sound' || type === 'sound-waves-and-acoustics') {
                    fileUrl = "{{ asset('animations/class9-sound.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 12: Patterns in Life: Diversity and Classification Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class9-earth-system' || type === 'chapter13-science-class9' || type === 'earth-system' || type === 'earth-as-a-system-energy-matter-and-life') {
                    fileUrl = "{{ asset('animations/class9-earth-system.html') }}";
                    titleText = "NCERT Class 9 Science — Chapter 13: Earth as a System: Energy, Matter, and Life Lab";
                    badgeText = "Class 9 • NCERT / CBSE Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class9-english-grandmother-read' || type === 'chapter1-english-class9' || type === 'how-i-taught-my-grandmother-to-read') {
                    fileUrl = "{{ asset('animations/class9-english-grandmother-read.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 1: How I Taught My Grandmother to Read & Bharat Our Land";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-english-the-pot-maker' || type === 'chapter2-english-class9' || type === 'the-pot-maker') {
                    fileUrl = "{{ asset('animations/class9-english-the-pot-maker.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 2: The Pot Maker, Quality & Gifts of Grace";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500/20 text-orange-300 border border-orange-500/30 shrink-0";
                } else if (type === 'class9-english-winds-of-change' || type === 'chapter3-english-class9' || type === 'winds-of-change') {
                    fileUrl = "{{ asset('animations/class9-english-winds-of-change.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 3: Winds of Change, The Last Leaf & Canvas of Soil";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class9-english-vitamin-m' || type === 'chapter4-english-class9' || type === 'vitamin-m') {
                    fileUrl = "{{ asset('animations/class9-english-vitamin-m.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 4: Vitamin-M, The Lost Child & I Cannot Remember My Mother";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 shrink-0";
                } else if (type === 'class9-english-limitless-possibilities' || type === 'chapter5-english-class9' || type === 'limitless-possibilities') {
                    fileUrl = "{{ asset('animations/class9-english-limitless-possibilities.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 5: Limitless Possibilities & Nine Gold Medals";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-english-twin-melodies' || type === 'chapter6-english-class9' || type === 'twin-melodies') {
                    fileUrl = "{{ asset('animations/class9-english-twin-melodies.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 6: Twin Melodies & A Friend Found in Music";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-fuchsia-500/20 text-fuchsia-300 border border-fuchsia-500/30 shrink-0";
                } else if (type === 'class9-english-carrier-of-words' || type === 'chapter7-english-class9' || type === 'carrier-of-words') {
                    fileUrl = "{{ asset('animations/class9-english-carrier-of-words.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 7: Carrier of Words & Words";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class9-english-follow-that-dream' || type === 'chapter8-english-class9' || type === 'follow-that-dream') {
                    fileUrl = "{{ asset('animations/class9-english-follow-that-dream.html') }}";
                    titleText = "NCERT Class 9 English — Chapter 8: Follow That Dream & Believe in Yourself";
                    badgeText = "Class 9 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class9-english-communication-writing' || type === 'chapter9-english-class9' || type === 'class9-english-writing' || type === 'effective-communication-writing') {
                    fileUrl = "{{ asset('animations/class9-english-communication-writing.html') }}";
                    titleText = "NCERT Class 9 English — General Topic: Effective Communication & Writing in Diverse Forms";
                    badgeText = "Class 9 • NCERT / CBSE English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                                } else if (type === 'class3-english-ch1-colours' || type === 'ch1-english-class3' || type === 'colours') {
                    fileUrl = "{{ asset('animations/class3-english-ch1-colours.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 1: Colours";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-pink-500/20 text-pink-300 border border-pink-500/30 shrink-0";
                } else if (type === 'class3-english-ch2-badal-and-moti' || type === 'ch2-english-class3' || type === 'badal-and-moti') {
                    fileUrl = "{{ asset('animations/class3-english-ch2-badal-and-moti.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 2: Badal and Moti";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-english-ch3-outdoor-play' || type === 'ch3-english-class3' || type === 'outdoor-play') {
                    fileUrl = "{{ asset('animations/class3-english-ch3-outdoor-play.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 3: Outdoor Play";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-english-ch4-garden-games' || type === 'ch4-english-class3' || type === 'garden-games') {
                    fileUrl = "{{ asset('animations/class3-english-ch4-garden-games.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 4: Garden Games";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class3-english-ch5-talking-toys' || type === 'ch5-english-class3' || type === 'talking-toys') {
                    fileUrl = "{{ asset('animations/class3-english-ch5-talking-toys.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 5: Talking Toys";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'class3-english-ch6-paper-boats' || type === 'ch6-english-class3' || type === 'paper-boats') {
                    fileUrl = "{{ asset('animations/class3-english-ch6-paper-boats.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 6: Paper Boats";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-english-ch7-the-big-laddoo' || type === 'ch7-english-class3' || type === 'the-big-laddoo') {
                    fileUrl = "{{ asset('animations/class3-english-ch7-the-big-laddoo.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 7: The Big Laddoo";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-english-ch8-thank-god' || type === 'ch8-english-class3' || type === 'thank-god') {
                    fileUrl = "{{ asset('animations/class3-english-ch8-thank-god.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 8: Thank God";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-english-ch9-madhus-wish' || type === 'ch9-english-class3' || type === 'madhus-wish') {
                    fileUrl = "{{ asset('animations/class3-english-ch9-madhus-wish.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 9: Madhu's Wish";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class3-english-ch10-day-and-night' || type === 'ch10-english-class3' || type === 'day-and-night') {
                    fileUrl = "{{ asset('animations/class3-english-ch10-day-and-night.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 10: Day and Night";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-english-ch11-chanda-mama' || type === 'ch11-english-class3' || type === 'chanda-mama') {
                    fileUrl = "{{ asset('animations/class3-english-ch11-chanda-mama.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 11: Chanda Mama Counts the Stars";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class3-english-ch12-chandrayaan' || type === 'ch12-english-class3' || type === 'chandrayaan') {
                    fileUrl = "{{ asset('animations/class3-english-ch12-chandrayaan.html') }}";
                    titleText = "NCERT Class 3 English — Chapter 12: Chandrayaan";
                    badgeText = "Class 3 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class4-english-unit1-together-we-can' || type === 'unit1-english-class4' || type === 'together-we-can') {
                    fileUrl = "{{ asset('animations/class4-english-unit1-together-we-can.html') }}";
                    titleText = "NCERT Class 4 English — Unit 1: Together We Can";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-english-unit2-the-tinkling-bells' || type === 'unit2-english-class4' || type === 'the-tinkling-bells') {
                    fileUrl = "{{ asset('animations/class4-english-unit2-the-tinkling-bells.html') }}";
                    titleText = "NCERT Class 4 English — Unit 2: The Tinkling Bells";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-english-unit3-road-safety' || type === 'unit3-english-class4' || type === 'road-safety') {
                    fileUrl = "{{ asset('animations/class4-english-unit3-road-safety.html') }}";
                    titleText = "NCERT Class 4 English — Unit 3: Road Safety";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-english-unit4-work-and-play' || type === 'unit4-english-class4' || type === 'work-and-play') {
                    fileUrl = "{{ asset('animations/class4-english-unit4-work-and-play.html') }}";
                    titleText = "NCERT Class 4 English — Unit 4: Work and Play";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class4-english-unit5-the-old-stag' || type === 'unit5-english-class4' || type === 'the-old-stag') {
                    fileUrl = "{{ asset('animations/class4-english-unit5-the-old-stag.html') }}";
                    titleText = "NCERT Class 4 English — Unit 5: The Old Stag";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-english-unit6-louis-braille' || type === 'unit6-english-class4' || type === 'louis-braille') {
                    fileUrl = "{{ asset('animations/class4-english-unit6-louis-braille.html') }}";
                    titleText = "NCERT Class 4 English — Unit 6: Louis Braille";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class4-english-unit7-talents-and-games' || type === 'unit7-english-class4' || type === 'talents-and-games') {
                    fileUrl = "{{ asset('animations/class4-english-unit7-talents-and-games.html') }}";
                    titleText = "NCERT Class 4 English — Unit 7: Talents and Games";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-english-unit8-lagori-and-teamwork' || type === 'unit8-english-class4' || type === 'lagori-and-teamwork') {
                    fileUrl = "{{ asset('animations/class4-english-unit8-lagori-and-teamwork.html') }}";
                    titleText = "NCERT Class 4 English — Unit 8: Lagori and Teamwork";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500/20 text-orange-300 border border-orange-500/30 shrink-0";
                } else if (type === 'class4-english-unit9-hekko-and-games' || type === 'unit9-english-class4' || type === 'hekko-and-games') {
                    fileUrl = "{{ asset('animations/class4-english-unit9-hekko-and-games.html') }}";
                    titleText = "NCERT Class 4 English — Unit 9: Hekko and Naga Games";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class4-english-unit10-the-swing' || type === 'unit10-english-class4' || type === 'the-swing') {
                    fileUrl = "{{ asset('animations/class4-english-unit10-the-swing.html') }}";
                    titleText = "NCERT Class 4 English — Unit 10: The Swing";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class4-english-unit11-mountains-and-mentors' || type === 'unit11-english-class4' || type === 'mountains-and-mentors') {
                    fileUrl = "{{ asset('animations/class4-english-unit11-mountains-and-mentors.html') }}";
                    titleText = "NCERT Class 4 English — Unit 11: Mountains and Mentors";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class4-english-unit12-maheshwar-fort' || type === 'unit12-english-class4' || type === 'maheshwar-fort') {
                    fileUrl = "{{ asset('animations/class4-english-unit12-maheshwar-fort.html') }}";
                    titleText = "NCERT Class 4 English — Unit 12: Maheshwar Fort";
                    badgeText = "Class 4 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-english-unit1-papas-spectacles' || type === 'unit1-english-class5' || type === 'papas-spectacles') {
                    fileUrl = "{{ asset('animations/class5-english-unit1-papas-spectacles.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 1: Papa's Spectacles";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-english-unit2-gone-with-the-scooter' || type === 'unit2-english-class5' || type === 'gone-with-the-scooter') {
                    fileUrl = "{{ asset('animations/class5-english-unit2-gone-with-the-scooter.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 2: Gone with the Scooter";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class5-english-unit3-the-rainbow' || type === 'unit3-english-class5' || type === 'the-rainbow') {
                    fileUrl = "{{ asset('animations/class5-english-unit3-the-rainbow.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 3: The Rainbow";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 shrink-0";
                } else if (type === 'class5-english-unit4-the-wise-parrot' || type === 'unit4-english-class5' || type === 'the-wise-parrot') {
                    fileUrl = "{{ asset('animations/class5-english-unit4-the-wise-parrot.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 4: The Wise Parrot";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class5-english-unit5-the-frog' || type === 'unit5-english-class5' || type === 'the-frog') {
                    fileUrl = "{{ asset('animations/class5-english-unit5-the-frog.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 5: The Frog";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-lime-500/20 text-lime-300 border border-lime-500/30 shrink-0";
                } else if (type === 'class5-english-unit6-what-a-tank' || type === 'unit6-english-class5' || type === 'what-a-tank') {
                    fileUrl = "{{ asset('animations/class5-english-unit6-what-a-tank.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 6: What a Tank!";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class5-english-unit7-gilli-danda' || type === 'unit7-english-class5' || type === 'gilli-danda') {
                    fileUrl = "{{ asset('animations/class5-english-unit7-gilli-danda.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 7: Gilli Danda";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-english-unit8-panchayat-decision' || type === 'unit8-english-class5' || type === 'panchayat-decision') {
                    fileUrl = "{{ asset('animations/class5-english-unit8-panchayat-decision.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 8: The Decision of the Panchayat";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class5-english-unit9-vocations' || type === 'unit9-english-class5' || type === 'vocations') {
                    fileUrl = "{{ asset('animations/class5-english-unit9-vocations.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 9: Vocations & Community Helpers";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class5-english-unit10-glass-bangles' || type === 'unit10-english-class5' || type === 'glass-bangles') {
                    fileUrl = "{{ asset('animations/class5-english-unit10-glass-bangles.html') }}";
                    titleText = "NCERT Class 5 English (Santoor) — Unit 10: Glass Bangles";
                    badgeText = "Class 5 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class6-english-unit1-fables-folktales' || type === 'unit1-english-class6' || type === 'a-bottle-of-dew') {
                    fileUrl = "{{ asset('animations/class6-english-unit1-fables-folktales.html') }}";
                    titleText = "NCERT Class 6 English — Unit 1: A Bottle of Dew, The Raven and the Fox & Rama to the Rescue";
                    badgeText = "Class 6 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class6-english-unit2-friendship-bond' || type === 'unit2-english-class6' || type === 'unlikely-best-friends') {
                    fileUrl = "{{ asset('animations/class6-english-unit2-friendship-bond.html') }}";
                    titleText = "NCERT Class 6 English — Unit 2: The Unlikely Best Friends, A Friend's Prayer, The Chair & Save Water";
                    badgeText = "Class 6 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-pink-500/20 text-pink-300 border border-pink-500/30 shrink-0";
                } else if (type === 'class6-english-unit3-nurturing-nature' || type === 'unit3-english-class6' || type === 'neem-baba') {
                    fileUrl = "{{ asset('animations/class6-english-unit3-nurturing-nature.html') }}";
                    titleText = "NCERT Class 6 English — Unit 3: Neem Baba, What a Bird Thought & Spices That Heal Us";
                    badgeText = "Class 6 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class6-english-unit4-sports-wellness' || type === 'unit4-english-class6' || type === 'change-of-heart' || type === 'yoga-a-way-of-life') {
                    fileUrl = "{{ asset('animations/class6-english-unit4-sports-wellness.html') }}";
                    titleText = "NCERT Class 6 English — Unit 4: Change of Heart, The Winner, Yoga–A Way of Life & Riddles";
                    badgeText = "Class 6 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class6-english-unit5-culture-tradition' || type === 'unit5-english-class6' || type === 'kalakritiyon-ka-bharat' || type === 'ila-sachani') {
                    fileUrl = "{{ asset('animations/class6-english-unit5-culture-tradition.html') }}";
                    titleText = "NCERT Class 6 English — Unit 5: Kalakritiyon ka Bharat, The Kites, Ila Sachani & National War Memorial";
                    badgeText = "Class 6 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500/20 text-orange-300 border border-orange-500/30 shrink-0";
                } else if (type === 'class7-english-unit1-learning-together' || type === 'unit1-english-class7' || type === 'the-day-the-river-spoke') {
                    fileUrl = "{{ asset('animations/class7-english-unit1-learning-together.html') }}";
                    titleText = "NCERT Class 7 English — Unit 1: The Day the River Spoke, Try Again & Three Days to See";
                    badgeText = "Class 7 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class7-english-unit2-wit-kindness' || type === 'unit2-english-class7' || type === 'dr-dolittle') {
                    fileUrl = "{{ asset('animations/class7-english-unit2-wit-kindness.html') }}";
                    titleText = "NCERT Class 7 English — Unit 2: Animals, Birds, and Dr. Dolittle, A Funny Man & Say the Right Thing";
                    badgeText = "Class 7 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class7-english-unit3-dreams-discoveries' || type === 'unit3-english-class7' || type === 'my-brothers-great-invention') {
                    fileUrl = "{{ asset('animations/class7-english-unit3-dreams-discoveries.html') }}";
                    titleText = "NCERT Class 7 English — Unit 3: My Brother's Great Invention, Paper Boats & North, South, East, West";
                    badgeText = "Class 7 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 shrink-0";
                } else if (type === 'class7-english-unit4-adventure-tracks' || type === 'unit4-english-class7' || type === 'the-tunnel') {
                    fileUrl = "{{ asset('animations/class7-english-unit4-adventure-tracks.html') }}";
                    titleText = "NCERT Class 7 English — Unit 4: The Tunnel, Travel & Conquering the Summit";
                    badgeText = "Class 7 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500/20 text-orange-300 border border-orange-500/30 shrink-0";
                } else if (type === 'class7-english-unit5-bravehearts-freedom' || type === 'unit5-english-class7' || type === 'brave-soldiers' || type === 'rani-abbakka') {
                    fileUrl = "{{ asset('animations/class7-english-unit5-bravehearts-freedom.html') }}";
                    titleText = "NCERT Class 7 English — Unit 5: A Homage to Our Brave Soldiers, My Dear Soldiers & Rani Abbakka";
                    badgeText = "Class 7 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-english-unit1-wit-wisdom' || type === 'unit1-english-class8' || type === 'the-wit-that-won-hearts') {
                    fileUrl = "{{ asset('animations/class8-english-unit1-wit-wisdom.html') }}";
                    titleText = "NCERT Class 8 English — Unit 1: Wit That Won Hearts, A Concrete Example & Wisdom Paves the Way";
                    badgeText = "Class 8 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-english-unit2-valour-values' || type === 'unit2-english-class8' || type === 'tale-of-valour') {
                    fileUrl = "{{ asset('animations/class8-english-unit2-valour-values.html') }}";
                    titleText = "NCERT Class 8 English — Unit 2: Tale of Valour, Somebody's Mother & Verghese Kurien";
                    badgeText = "Class 8 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-english-unit3-mystery-wonders' || type === 'unit3-english-class8' || type === 'case-of-the-fifth-word') {
                    fileUrl = "{{ asset('animations/class8-english-unit3-mystery-wonders.html') }}";
                    titleText = "NCERT Class 8 English — Unit 3: Fifth Word, Magic Brush of Dreams & Spectacular Wonders";
                    badgeText = "Class 8 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class8-english-unit4-nature-harvest' || type === 'unit4-english-class8' || type === 'the-cherry-tree') {
                    fileUrl = "{{ asset('animations/class8-english-unit4-nature-harvest.html') }}";
                    titleText = "NCERT Class 8 English — Unit 4: The Cherry Tree, Harvest Hymn & Waiting for the Rain";
                    badgeText = "Class 8 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-english-unit5-science-curiosity' || type === 'unit5-english-class8' || type === 'feathered-friend') {
                    fileUrl = "{{ asset('animations/class8-english-unit5-science-curiosity.html') }}";
                    titleText = "NCERT Class 8 English — Unit 5: Feathered Friend, Magnifying Glass & Bibha Chowdhuri";
                    badgeText = "Class 8 • NCERT English";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class8-math-square-and-cube' || type === 'chapter1-math-class8' || type === 'a-square-and-a-cube' || type === 'square-and-cube') {
                    fileUrl = "{{ asset('animations/class8-math-square-and-cube.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 1: A Square and A Cube Lab (20 Slides + 40 Quizzes)";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-math-linear-polynomials' || type === 'chapter2-math-class8' || type === 'introduction-to-linear-polynomials' || type === 'linear-polynomials-class8' || type === 'power-play' || type === 'power-play-class8') {
                    fileUrl = "{{ asset('animations/class8-math-linear-polynomials.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 2: Power Play Interactive Master Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class8-math-story-of-numbers' || type === 'chapter3-math-class8' || type === 'a-story-of-numbers' || type === 'story-of-numbers-class8') {
                    fileUrl = "{{ asset('animations/class8-math-story-of-numbers.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 3: A Story of Numbers Interactive Master Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-math-quadrilaterals' || type === 'chapter4-math-class8' || type === 'quadrilaterals-class8' || type === 'class8-quadrilaterals') {
                    fileUrl = "{{ asset('animations/class8-math-quadrilaterals.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 4: Quadrilaterals Interactive Master Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class8-math-number-play' || type === 'chapter5-math-class8' || type === 'number-play-class8' || type === 'class8-number-play') {
                    fileUrl = "{{ asset('animations/class8-math-number-play.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 5: Number Play Interactive Master Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-math-distributive-property' || type === 'chapter6-math-class8' || type === 'distributive-property-class8' || type === 'class8-distributive-property') {
                    fileUrl = "{{ asset('animations/class8-math-distributive-property.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 6: We Distribute, Yet Things Multiply Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-math-proportional-reasoning' || type === 'chapter7-math-class8' || type === 'proportional-reasoning-class8' || type === 'class8-proportional-reasoning') {
                    fileUrl = "{{ asset('animations/class8-math-proportional-reasoning.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 7: Proportional Reasoning-1 Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class8-math-percentages-applications' || type === 'chapter8-math-class8' || type === 'percentages-applications-class8' || type === 'class8-percentages-applications' || type === 'class8-math-percentages' || type === 'percentages-and-applications') {
                    fileUrl = "{{ asset('animations/class8-math-percentages-applications.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 8: Fractions in Disguise Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-math-baudhayana-pythagoras' || type === 'chapter9-math-class8' || type === 'baudhayana-pythagoras-class8' || type === 'class8-baudhayana-pythagoras' || type === 'class8-math-pythagoras' || type === 'baudhayana-pythagoras-theorem' || type === 'the-baudhayana-pythagoras-theorem') {
                    fileUrl = "{{ asset('animations/class8-math-baudhayana-pythagoras.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 9: The Baudhāyana-Pythagoras Theorem Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class8-math-proportional-reasoning-2' || type === 'chapter10-math-class8' || type === 'proportional-reasoning-2-class8' || type === 'class8-proportional-reasoning-2' || type === 'class8-math-inverse-proportions' || type === 'inverse-proportions-class8' || type === 'class8-inverse-proportions' || type === 'proportional-reasoning-2') {
                    fileUrl = "{{ asset('animations/class8-math-proportional-reasoning-2.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 10: Proportional Reasoning-2 Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class8-math-geometric-themes-solids' || type === 'chapter11-math-class8' || type === 'geometric-themes-solids-class8' || type === 'class8-geometric-themes-solids' || type === 'class8-math-visualising-solids' || type === 'visualising-solids-class8' || type === 'class8-visualising-solids' || type === 'geometric-themes-class8' || type === 'visualising-solids' || type === 'exploring-geometric-themes') {
                    fileUrl = "{{ asset('animations/class8-math-geometric-themes-solids.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 11: Exploring Some Geometric Themes Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class8-math-data-handling-dots-lines' || type === 'chapter12-math-class8' || type === 'data-handling-dots-lines-class8' || type === 'class8-data-handling-dots-lines' || type === 'class8-math-data-handling' || type === 'data-handling-class8' || type === 'class8-data-handling' || type === 'tales-by-dots-and-lines' || type === 'data-handling') {
                    fileUrl = "{{ asset('animations/class8-math-data-handling-dots-lines.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 12: Tales by Dots and Lines Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class8-math-algebra-play' || type === 'chapter13-math-class8' || type === 'algebra-play-class8' || type === 'class8-algebra-play' || type === 'class8-math-algebra' || type === 'algebra-play') {
                    fileUrl = "{{ asset('animations/class8-math-algebra-play.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 13: Algebra Play Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-math-area-polygons' || type === 'chapter14-math-class8' || type === 'area-polygons-class8' || type === 'class8-area-polygons' || type === 'class8-math-area' || type === 'area-class8' || type === 'area-polygons' || type === 'area') {
                    fileUrl = "{{ asset('animations/class8-math-area-polygons.html') }}";
                    titleText = "NCERT Class 8 Mathematics — Chapter 14: Area Interactive Lab";
                    badgeText = "Class 8 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-science-microbes-health' || type === 'chapter1-science-class8' || type === 'microbes-and-health-class8' || type === 'class8-microbes-and-health' || type === 'class8-science-microbes' || type === 'microbes-and-health' || type === 'microbes') {
                    fileUrl = "{{ asset('animations/class8-science-microbes-health.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 1: Microbes and Health Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class8-science-cells-microbes' || type === 'chapter2-science-class8' || type === 'cell-structure-and-functions-class8' || type === 'class8-cell-structure' || type === 'cell-structure-and-functions' || type === 'cells-and-microorganisms-class8' || type === 'class8-cells-microbes' || type === 'cell-structure' || type === 'cells') {
                    fileUrl = "{{ asset('animations/class8-science-cells-microbes.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 2: Cell Structure & Microorganisms Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-science-health-disease' || type === 'chapter3-science-class8' || type === 'health-and-disease-class8' || type === 'class8-health-disease' || type === 'class8-science-health' || type === 'health-and-disease' || type === 'health-disease-prevention-class8') {
                    fileUrl = "{{ asset('animations/class8-science-health-disease.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 3: Health, Diseases and Prevention Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class8-science-electric-current' || type === 'chapter4-science-class8' || type === 'electric-current-and-effects-class8' || type === 'class8-electric-current' || type === 'class8-science-electricity' || type === 'electric-current-class8' || type === 'electric-current-and-its-effects') {
                    fileUrl = "{{ asset('animations/class8-science-electric-current.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 4: Electric Current, Magnetism & Cells Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-science-force-buoyancy' || type === 'chapter5-science-class8' || type === 'force-and-buoyancy-class8' || type === 'class8-force-buoyancy' || type === 'class8-science-force' || type === 'forces-and-pressure-class8' || type === 'force-and-its-effects') {
                    fileUrl = "{{ asset('animations/class8-science-force-buoyancy.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 5: Force, Types of Forces & Buoyancy Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class8-science-pressure-winds' || type === 'chapter6-science-class8' || type === 'pressure-and-winds-class8' || type === 'class8-pressure-winds' || type === 'class8-science-pressure' || type === 'winds-storms-cyclones-class8' || type === 'pressure-winds-and-cyclones') {
                    fileUrl = "{{ asset('animations/class8-science-pressure-winds.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 6: Pressure, Winds, Storms & Cyclones Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class8-science-particles-matter' || type === 'chapter7-science-class8' || type === 'particles-and-matter-class8' || type === 'class8-particles-matter' || type === 'class8-science-particles' || type === 'particulate-nature-matter-class8' || type === 'particles-matter-class8') {
                    fileUrl = "{{ asset('animations/class8-science-particles-matter.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 7: Particles and Matter Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class8-science-elements-compounds' || type === 'chapter8-science-class8' || type === 'elements-compounds-and-mixtures' || type === 'class8-elements-compounds' || type === 'class8-science-elements' || type === 'pure-substances-and-mixtures' || type === 'elements-compounds-mixtures-class8') {
                    fileUrl = "{{ asset('animations/class8-science-elements-compounds.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 8: Elements, Compounds, and Mixtures Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class8-science-solutions-density' || type === 'chapter9-science-class8' || type === 'solutions-solubility-and-density' || type === 'class8-solutions-density' || type === 'class8-science-solutions' || type === 'nature-of-solutions-and-density' || type === 'solutions-and-density-class8') {
                    fileUrl = "{{ asset('animations/class8-science-solutions-density.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 9: Solutions, Solubility, and Density Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class8-science-light-optics' || type === 'chapter10-science-class8' || type === 'light-and-optics-class8' || type === 'class8-light-optics' || type === 'class8-science-light' || type === 'reflection-and-refraction-class8' || type === 'spherical-mirrors-and-lenses') {
                    fileUrl = "{{ asset('animations/class8-science-light-optics.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 10: Light and Optics Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class8-science-astronomy-calendars' || type === 'chapter11-science-class8' || type === 'astronomy-and-calendars-class8' || type === 'class8-astronomy-calendars' || type === 'class8-science-astronomy' || type === 'phases-of-the-moon-and-calendars' || type === 'moon-phases-and-satellites') {
                    fileUrl = "{{ asset('animations/class8-science-astronomy-calendars.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 11: Astronomy and Calendars Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class8-science-nature-harmony' || type === 'chapter12-science-class8' || type === 'how-nature-works-in-harmony' || type === 'class8-nature-harmony' || type === 'class8-science-ecosystems' || type === 'nature-works-in-harmony-class8' || type === 'ecosystems-and-communities') {
                    fileUrl = "{{ asset('animations/class8-science-nature-harmony.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 12: How Nature Works in Harmony Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class8-science-earth-life-planet' || type === 'chapter13-science-class8' || type === 'earth-unique-life-sustaining-planet' || type === 'class8-earth-life-planet' || type === 'class8-science-earth-planet' || type === 'our-home-earth-unique-planet' || type === 'earth-life-sustaining-planet') {
                    fileUrl = "{{ asset('animations/class8-science-earth-life-planet.html') }}";
                    titleText = "NCERT Class 8 Science — Chapter 13: Our Home: Earth, a Unique Life Sustaining Planet Master Lab";
                    badgeText = "Class 8 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class6-math-patterns-in-mathematics' || type === 'chapter1-math-class6' || type === 'class6-math-chapter1' || type === 'class6-patterns-in-mathematics' || type === 'class6-math-patterns' || type === 'patterns-in-mathematics-class6' || type === 'patterns-in-mathematics' || type === 'patterns-math-class6' || type === 'patterns-class6' || type === 'patterns' || type === 'class6-patterns') {
                    fileUrl = "{{ asset('animations/class6-math-patterns-in-mathematics.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 1: Patterns Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-lines-and-angles' || type === 'chapter2-math-class6' || type === 'class6-math-chapter2' || type === 'class6-lines-and-angles' || type === 'class6-math-lines-angles' || type === 'lines-and-angles-class6' || type === 'lines-angles-class6' || type === 'lines-angles' || type === 'lines-class6' || type === 'angles-class6' || type === 'class6-lines') {
                    fileUrl = "{{ asset('animations/class6-math-lines-and-angles.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 2: Lines and Angles Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-number-play' || type === 'chapter3-math-class6' || type === 'class6-math-chapter3' || type === 'class6-number-play' || type === 'number-play-class6' || type === 'class6-math-numbers' || type === 'numbers-play-class6' || type === 'playing-with-numbers-class6' || type === 'class6-playing-with-numbers' || type === 'numberplay-class6' || type === 'class6-math-play') {
                    fileUrl = "{{ asset('animations/class6-math-number-play.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 3: Numbers Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-data-handling-and-presentation' || type === 'chapter4-math-class6' || type === 'class6-math-chapter4' || type === 'class6-data-handling-and-presentation' || type === 'class6-math-data-handling' || type === 'data-handling-and-presentation-class6' || type === 'data-handling-and-presentation' || type === 'data-handling-class6' || type === 'data-presentation-class6' || type === 'class6-data-handling' || type === 'class6-data') {
                    fileUrl = "{{ asset('animations/class6-math-data-handling-and-presentation.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 4: Data Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-prime-time' || type === 'chapter5-math-class6' || type === 'class6-math-chapter5' || type === 'class6-prime-time' || type === 'class6-math-primes' || type === 'prime-time-class6' || type === 'prime-time' || type === 'primes-class6' || type === 'class6-primes' || type === 'factors-multiples-class6' || type === 'class6-factors-multiples') {
                    fileUrl = "{{ asset('animations/class6-math-prime-time.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 5: Primes Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-perimeter-and-area' || type === 'chapter6-math-class6' || type === 'class6-math-chapter6' || type === 'class6-perimeter-and-area' || type === 'class6-math-perimeter-area' || type === 'perimeter-and-area-class6' || type === 'perimeter-and-area' || type === 'perimeter-area-class6' || type === 'perimeter-class6' || type === 'area-class6' || type === 'class6-perimeter') {
                    fileUrl = "{{ asset('animations/class6-math-perimeter-and-area.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 6: Perimeter & Area Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-fractions' || type === 'chapter7-math-class6' || type === 'class6-math-chapter7' || type === 'class6-fractions' || type === 'fractions-class6' || type === 'fractions' || type === 'class6-math-fractions-lab' || type === 'fraction-units-class6' || type === 'class6-math-fraction' || type === 'fractions-math-class6' || type === 'class6-fraction') {
                    fileUrl = "{{ asset('animations/class6-math-fractions.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 7: Fractions Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-constructions' || type === 'chapter8-math-class6' || type === 'class6-math-chapter8' || type === 'class6-constructions' || type === 'constructions-class6' || type === 'constructions' || type === 'class6-math-playing-with-constructions' || type === 'playing-with-constructions-class6' || type === 'geometric-constructions-class6' || type === 'class6-math-geometric-constructions' || type === 'class6-construction') {
                    fileUrl = "{{ asset('animations/class6-math-constructions.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 8: Constructions Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-symmetry' || type === 'chapter9-math-class6' || type === 'class6-math-chapter9' || type === 'class6-symmetry' || type === 'symmetry-class6' || type === 'symmetry' || type === 'class6-math-symmetry-lab' || type === 'reflection-symmetry-class6' || type === 'rotational-symmetry-class6' || type === 'class6-math-lines-of-symmetry' || type === 'class6-symmetry-lab') {
                    fileUrl = "{{ asset('animations/class6-math-symmetry.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 9: Symmetry Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-math-integers' || type === 'chapter10-math-class6' || type === 'class6-math-chapter10' || type === 'class6-integers' || type === 'integers-class6' || type === 'integers' || type === 'class6-math-integers-lab' || type === 'the-other-side-of-zero-class6' || type === 'class6-the-other-side-of-zero' || type === 'class6-math-the-other-side-of-zero' || type === 'class6-integers-lab') {
                    fileUrl = "{{ asset('animations/class6-math-integers.html') }}";
                    titleText = "NCERT Class 6 Mathematics — Chapter 10: The Other Side of Zero (Integers) Master Lab";
                    badgeText = "Class 6 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-large-numbers' || type === 'chapter1-math-class7' || type === 'large-numbers-around-us' || type === 'class7-large-numbers' || type === 'class7-math-large-numbers-around-us' || type === 'numbers-around-us-class7' || type === 'large-numbers-class7') {
                    fileUrl = "{{ asset('animations/class7-math-large-numbers.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 1: Large Numbers Around Us Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class7-math-arithmetic-expressions' || type === 'chapter2-math-class7' || type === 'arithmetic-expressions' || type === 'class7-arithmetic-expressions' || type === 'class7-math-expressions' || type === 'expressions-class7' || type === 'arithmetic-expressions-class7') {
                    fileUrl = "{{ asset('animations/class7-math-arithmetic-expressions.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 2: Arithmetic Expressions Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class7-math-decimals' || type === 'chapter3-math-class7' || type === 'a-peek-beyond-the-point' || type === 'class7-a-peek-beyond-the-point' || type === 'class7-math-peek-beyond-the-point' || type === 'decimals-class7' || type === 'class7-decimals') {
                    fileUrl = "{{ asset('animations/class7-math-decimals.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 3: A Peek Beyond the Point (Decimals) Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class7-math-expressions-letter-numbers' || type === 'chapter4-math-class7' || type === 'expressions-using-letter-numbers' || type === 'class7-expressions-letter-numbers' || type === 'letter-numbers-class7' || type === 'class7-math-algebraic-expressions' || type === 'using-letter-numbers-class7') {
                    fileUrl = "{{ asset('animations/class7-math-expressions-letter-numbers.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 4: Expressions Using Letter-Numbers Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-parallel-intersecting-lines' || type === 'chapter5-math-class7' || type === 'parallel-and-intersecting-lines' || type === 'class7-parallel-intersecting-lines' || type === 'parallel-lines-class7' || type === 'class7-math-lines-angles' || type === 'intersecting-lines-class7') {
                    fileUrl = "{{ asset('animations/class7-math-parallel-intersecting-lines.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 5: Parallel and Intersecting Lines Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class7-math-number-play' || type === 'chapter6-math-class7' || type === 'number-play' || type === 'class7-number-play' || type === 'number-play-class7' || type === 'class7-math-playing-with-numbers' || type === 'playing-with-numbers-class7') {
                    fileUrl = "{{ asset('animations/class7-math-number-play.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 6: Number Play Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'class7-math-tale-of-three-intersecting-lines' || type === 'chapter7-math-class7' || type === 'tale-of-three-intersecting-lines' || type === 'class7-tale-of-three-intersecting-lines' || type === 'tale-of-three-lines-class7' || type === 'class7-math-triangles' || type === 'triangles-class7' || type === 'class7-triangles') {
                    fileUrl = "{{ asset('animations/class7-math-tale-of-three-intersecting-lines.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 7: A Tale of Three Intersecting Lines Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-working-with-fractions' || type === 'chapter8-math-class7' || type === 'working-with-fractions' || type === 'class7-working-with-fractions' || type === 'working-with-fractions-class7' || type === 'class7-math-fractions' || type === 'fractions-class7' || type === 'class7-fractions') {
                    fileUrl = "{{ asset('animations/class7-math-working-with-fractions.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 8: Working with Fractions Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-geometric-twins' || type === 'chapter9-math-class7' || type === 'geometric-twins' || type === 'class7-geometric-twins' || type === 'geometric-twins-class7' || type === 'class7-math-congruence' || type === 'congruence-class7' || type === 'class7-congruence') {
                    fileUrl = "{{ asset('animations/class7-math-geometric-twins.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 9: Geometric Twins (Congruence) Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class7-math-operations-with-integers' || type === 'chapter10-math-class7' || type === 'operations-with-integers' || type === 'class7-operations-with-integers' || type === 'operations-with-integers-class7' || type === 'class7-math-integers' || type === 'integers-class7' || type === 'class7-integers') {
                    fileUrl = "{{ asset('animations/class7-math-operations-with-integers.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 10: Operations with Integers Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class7-math-finding-common-ground' || type === 'chapter11-math-class7' || type === 'finding-common-ground' || type === 'class7-finding-common-ground' || type === 'finding-common-ground-class7' || type === 'class7-math-hcf-lcm' || type === 'hcf-lcm-class7' || type === 'class7-hcf-lcm') {
                    fileUrl = "{{ asset('animations/class7-math-finding-common-ground.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 11: Finding Common Ground (HCF & LCM) Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class7-math-another-peek-beyond-the-point' || type === 'chapter12-math-class7' || type === 'another-peek-beyond-the-point' || type === 'class7-another-peek-beyond-the-point' || type === 'another-peek-beyond-the-point-class7' || type === 'class7-math-decimal-operations' || type === 'decimal-operations-class7' || type === 'class7-decimal-operations') {
                    fileUrl = "{{ asset('animations/class7-math-another-peek-beyond-the-point.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 12: Another Peek Beyond the Point (Decimals) Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-connecting-the-dots' || type === 'chapter13-math-class7' || type === 'chapter5-connecting-the-dots' || type === 'connecting-the-dots' || type === 'connecting-the-dots-class7' || type === 'class7-connecting-the-dots' || type === 'class7-math-data-handling' || type === 'data-handling-class7' || type === 'class7-data-handling') {
                    fileUrl = "{{ asset('animations/class7-math-connecting-the-dots.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 13: Connecting the Dots... (Data Handling) Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class7-math-constructions-and-tilings' || type === 'chapter14-math-class7' || type === 'chapter6-constructions-and-tilings' || type === 'constructions-and-tilings' || type === 'constructions-and-tilings-class7' || type === 'class7-constructions-and-tilings' || type === 'class7-math-constructions' || type === 'constructions-class7' || type === 'tilings-class7') {
                    fileUrl = "{{ asset('animations/class7-math-constructions-and-tilings.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 6: Constructions and Tilings Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-math-finding-the-unknown' || type === 'chapter15-math-class7' || type === 'chapter7-finding-the-unknown' || type === 'finding-the-unknown' || type === 'finding-the-unknown-class7' || type === 'class7-finding-the-unknown' || type === 'class7-math-equations' || type === 'simple-equations-class7' || type === 'class7-simple-equations') {
                    fileUrl = "{{ asset('animations/class7-math-finding-the-unknown.html') }}";
                    titleText = "NCERT Class 7 Mathematics — Chapter 7: Finding the Unknown Master Lab";
                    badgeText = "Class 7 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-we-the-travellers-1' || type === 'chapter1-maths-class5' || type === 'class5-maths-chapter1' || type === 'class5-we-the-travellers-1' || type === 'we-the-travellers-1-class5' || type === 'class5-maths-travellers' || type === 'class5-maths-travellers-lab' || type === 'class5-travellers') {
                    fileUrl = "{{ asset('animations/class5-maths-we-the-travellers-1.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 1: We the Travellers - I Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-fractions' || type === 'chapter2-maths-class5' || type === 'class5-maths-chapter2' || type === 'class5-fractions' || type === 'fractions-class5' || type === 'class5-maths-fractions-lab' || type === 'class5-math-fractions' || type === 'class5-fractions-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-fractions.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 2: Fractions Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-angles-as-turns' || type === 'chapter3-maths-class5' || type === 'class5-maths-chapter3' || type === 'class5-angles-as-turns' || type === 'angles-as-turns-class5' || type === 'class5-maths-angles-lab' || type === 'class5-math-angles' || type === 'class5-angles-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-angles-as-turns.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 3: Angles as Turns Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-we-the-travellers-2' || type === 'chapter4-maths-class5' || type === 'class5-maths-chapter4' || type === 'class5-we-the-travellers-2' || type === 'we-the-travellers-2-class5' || type === 'class5-maths-travellers-2-lab' || type === 'class5-math-travellers-2' || type === 'class5-travellers-2-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-we-the-travellers-2.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 4: We the Travellers - II Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-far-and-near' || type === 'chapter5-maths-class5' || type === 'class5-maths-chapter5' || type === 'class5-far-and-near' || type === 'far-and-near-class5' || type === 'class5-maths-far-and-near-lab' || type === 'class5-math-far-and-near' || type === 'class5-far-and-near-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-far-and-near.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 5: Far and Near Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-the-dairy-farm' || type === 'chapter6-maths-class5' || type === 'class5-maths-chapter6' || type === 'class5-the-dairy-farm' || type === 'the-dairy-farm-class5' || type === 'class5-maths-dairy-farm-lab' || type === 'class5-math-dairy-farm' || type === 'class5-dairy-farm-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-the-dairy-farm.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 6: The Dairy Farm Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-shapes-and-patterns' || type === 'chapter7-maths-class5' || type === 'class5-maths-chapter7' || type === 'class5-shapes-and-patterns' || type === 'shapes-and-patterns-class5' || type === 'class5-maths-shapes-lab' || type === 'class5-math-shapes-and-patterns' || type === 'class5-shapes-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-shapes-and-patterns.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 7: Shapes and Patterns Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class5-maths-weight-and-capacity' || type === 'chapter8-maths-class5' || type === 'class5-maths-chapter8' || type === 'class5-weight-and-capacity' || type === 'weight-and-capacity-class5' || type === 'class5-maths-weight-capacity-lab' || type === 'class5-math-weight-and-capacity' || type === 'class5-weight-capacity-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-weight-and-capacity.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 8: Weight and Capacity Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-coconut-farm' || type === 'chapter9-maths-class5' || type === 'class5-maths-chapter9' || type === 'class5-coconut-farm' || type === 'coconut-farm-class5' || type === 'class5-maths-coconut-farm-lab' || type === 'class5-math-coconut-farm' || type === 'class5-coconut-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-coconut-farm.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 9: Coconut Farm Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-symmetrical-designs' || type === 'chapter10-maths-class5' || type === 'class5-maths-chapter10' || type === 'class5-symmetrical-designs' || type === 'symmetrical-designs-class5' || type === 'class5-maths-symmetrical-designs-lab' || type === 'class5-math-symmetrical-designs' || type === 'class5-symmetry-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-symmetrical-designs.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 10: Symmetrical Designs Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-grandmothers-quilt' || type === 'chapter11-maths-class5' || type === 'class5-maths-chapter11' || type === 'class5-grandmothers-quilt' || type === 'grandmothers-quilt-class5' || type === 'class5-maths-grandmothers-quilt-lab' || type === 'class5-math-grandmothers-quilt' || type === 'class5-quilt-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-grandmothers-quilt.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 11: Grandmother's Quilt Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-racing-seconds' || type === 'chapter12-maths-class5' || type === 'class5-maths-chapter12' || type === 'class5-racing-seconds' || type === 'racing-seconds-class5' || type === 'class5-maths-racing-seconds-lab' || type === 'class5-math-racing-seconds' || type === 'class5-seconds-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-racing-seconds.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 12: Racing Seconds Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-animal-jumps' || type === 'chapter13-maths-class5' || type === 'class5-maths-chapter13' || type === 'class5-animal-jumps' || type === 'animal-jumps-class5' || type === 'class5-maths-animal-jumps-lab' || type === 'class5-math-animal-jumps' || type === 'class5-jumps-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-animal-jumps.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 13: Animal Jumps Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-maths-maps-and-locations' || type === 'chapter14-maths-class5' || type === 'class5-maths-chapter14' || type === 'class5-maps-and-locations' || type === 'maps-and-locations-class5' || type === 'class5-maths-maps-and-locations-lab' || type === 'class5-math-maps-and-locations' || type === 'class5-maps-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-maps-and-locations.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 14: Maps and Locations Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-whats-in-a-name' || type === 'chapter1-maths-class3' || type === 'class3-maths-chapter1' || type === 'class3-whats-in-a-name' || type === 'whats-in-a-name-class3' || type === 'class3-maths-whats-in-a-name-lab' || type === 'class3-math-whats-in-a-name' || type === 'class3-whats-in-a-name-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-whats-in-a-name.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 1: What's in a Name? Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-toy-joy' || type === 'chapter2-maths-class3' || type === 'class3-maths-chapter2' || type === 'class3-toy-joy' || type === 'toy-joy-class3' || type === 'class3-maths-toy-joy-lab' || type === 'class3-math-toy-joy' || type === 'class3-toy-joy-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-toy-joy.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 2: Toy Joy Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-double-century' || type === 'chapter3-maths-class3' || type === 'class3-maths-chapter3' || type === 'class3-double-century' || type === 'double-century-class3' || type === 'class3-maths-double-century-lab' || type === 'class3-math-double-century' || type === 'class3-double-century-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-double-century.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 3: Double Century Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-vacation-with-my-nani-maa' || type === 'chapter4-maths-class3' || type === 'class3-maths-chapter4' || type === 'class3-vacation-with-my-nani-maa' || type === 'vacation-with-my-nani-maa-class3' || type === 'class3-maths-vacation-with-my-nani-maa-lab' || type === 'class3-math-vacation-with-my-nani-maa' || type === 'class3-vacation-with-my-nani-maa-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-vacation-with-my-nani-maa.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 4: Vacation with My Nani Maa Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-fun-with-shapes' || type === 'chapter5-maths-class3' || type === 'class3-maths-chapter5' || type === 'class3-fun-with-shapes' || type === 'fun-with-shapes-class3' || type === 'class3-maths-fun-with-shapes-lab' || type === 'class3-math-fun-with-shapes' || type === 'class3-fun-with-shapes-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-fun-with-shapes.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 5: Fun with Shapes Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-house-of-hundreds-1' || type === 'chapter6-maths-class3' || type === 'class3-maths-chapter6' || type === 'class3-house-of-hundreds-1' || type === 'house-of-hundreds-1-class3' || type === 'class3-maths-house-of-hundreds-1-lab' || type === 'class3-math-house-of-hundreds-1' || type === 'class3-house-of-hundreds-1-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-house-of-hundreds-1.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 6: House of Hundreds - 1 Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-raksha-bandhan' || type === 'chapter7-maths-class3' || type === 'class3-maths-chapter7' || type === 'class3-raksha-bandhan' || type === 'raksha-bandhan-class3' || type === 'class3-maths-raksha-bandhan-lab' || type === 'class3-math-raksha-bandhan' || type === 'class3-raksha-bandhan-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-raksha-bandhan.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 7: Raksha Bandhan Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-fair-share' || type === 'chapter8-maths-class3' || type === 'class3-maths-chapter8' || type === 'class3-fair-share' || type === 'fair-share-class3' || type === 'class3-maths-fair-share-lab' || type === 'class3-math-fair-share' || type === 'class3-fair-share-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-fair-share.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 8: Fair Share Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-house-of-hundreds-2' || type === 'chapter9-maths-class3' || type === 'class3-maths-chapter9' || type === 'class3-house-of-hundreds-2' || type === 'house-of-hundreds-2-class3' || type === 'class3-maths-house-of-hundreds-2-lab' || type === 'class3-math-house-of-hundreds-2' || type === 'class3-house-of-hundreds-2-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-house-of-hundreds-2.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 9: House of Hundreds - II Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-fun-at-class-party' || type === 'chapter10-maths-class3' || type === 'class3-maths-chapter10' || type === 'class3-fun-at-class-party' || type === 'fun-at-class-party-class3' || type === 'class3-maths-fun-at-class-party-lab' || type === 'class3-math-fun-at-class-party' || type === 'class3-fun-at-class-party-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-fun-at-class-party.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 10: Fun at Class Party! Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-filling-and-lifting' || type === 'chapter11-maths-class3' || type === 'class3-maths-chapter11' || type === 'class3-filling-and-lifting' || type === 'filling-and-lifting-class3' || type === 'class3-maths-filling-and-lifting-lab' || type === 'class3-math-filling-and-lifting' || type === 'class3-filling-and-lifting-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-filling-and-lifting.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 11: Filling and Lifting Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-give-and-take' || type === 'chapter12-maths-class3' || type === 'class3-maths-chapter12' || type === 'class3-give-and-take' || type === 'give-and-take-class3' || type === 'class3-maths-give-and-take-lab' || type === 'class3-math-give-and-take' || type === 'class3-give-and-take-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-give-and-take.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 12: Give and Take Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-time-goes-on' || type === 'chapter13-maths-class3' || type === 'class3-maths-chapter13' || type === 'class3-time-goes-on' || type === 'time-goes-on-class3' || type === 'class3-maths-time-goes-on-lab' || type === 'class3-math-time-goes-on' || type === 'class3-time-goes-on-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-time-goes-on.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 13: Time Goes On Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-maths-the-surajkund-fair' || type === 'chapter14-maths-class3' || type === 'class3-maths-chapter14' || type === 'class3-the-surajkund-fair' || type === 'the-surajkund-fair-class3' || type === 'class3-maths-the-surajkund-fair-lab' || type === 'class3-math-the-surajkund-fair' || type === 'class3-the-surajkund-fair-lab') {
                    fileUrl = "{{ asset('animations/class3-maths-the-surajkund-fair.html') }}";
                    titleText = "NCERT Class 3 Mathematics — Chapter 14: The Surajkund Fair Master Lab";
                    badgeText = "Class 3 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-shapes-around-us' || type === 'chapter1-maths-class4' || type === 'class4-maths-chapter1' || type === 'class4-shapes-around-us' || type === 'shapes-around-us-class4' || type === 'class4-maths-shapes-around-us-lab' || type === 'class4-math-shapes-around-us' || type === 'class4-shapes-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-shapes-around-us.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 1: Shapes Around Us Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-hide-and-seek' || type === 'chapter2-maths-class4' || type === 'class4-maths-chapter2' || type === 'class4-hide-and-seek' || type === 'hide-and-seek-class4' || type === 'class4-maths-hide-and-seek-lab' || type === 'class4-math-hide-and-seek' || type === 'class4-hide-seek-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-hide-and-seek.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 2: Hide and Seek Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-patterns-around-us' || type === 'chapter3-maths-class4' || type === 'class4-maths-chapter3' || type === 'class4-patterns-around-us' || type === 'patterns-around-us-class4' || type === 'class4-maths-patterns-around-us-lab' || type === 'class4-math-patterns-around-us' || type === 'class4-patterns-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-patterns-around-us.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 3: Patterns Around Us Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-thousands-around-us' || type === 'chapter4-maths-class4' || type === 'class4-maths-chapter4' || type === 'class4-thousands-around-us' || type === 'thousands-around-us-class4' || type === 'class4-maths-thousands-around-us-lab' || type === 'class4-math-thousands-around-us' || type === 'class4-thousands-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-thousands-around-us.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 4: Thousands Around Us Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-sharing-and-measuring' || type === 'chapter5-maths-class4' || type === 'class4-maths-chapter5' || type === 'class4-sharing-and-measuring' || type === 'sharing-and-measuring-class4' || type === 'class4-maths-sharing-and-measuring-lab' || type === 'class4-math-sharing-and-measuring' || type === 'class4-sharing-measuring-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-sharing-and-measuring.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 5: Sharing and Measuring Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-measuring-length' || type === 'chapter6-maths-class4' || type === 'class4-maths-chapter6' || type === 'class4-measuring-length' || type === 'measuring-length-class4' || type === 'class4-maths-measuring-length-lab' || type === 'class4-math-measuring-length' || type === 'class4-measuring-length-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-measuring-length.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 6: Measuring Length Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-the-cleanest-village' || type === 'chapter7-maths-class4' || type === 'class4-maths-chapter7' || type === 'class4-the-cleanest-village' || type === 'the-cleanest-village-class4' || type === 'class4-maths-the-cleanest-village-lab' || type === 'class4-math-the-cleanest-village' || type === 'class4-cleanest-village-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-the-cleanest-village.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 7: The Cleanest Village Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-weigh-it-pour-it' || type === 'chapter8-maths-class4' || type === 'class4-maths-chapter8' || type === 'class4-weigh-it-pour-it' || type === 'weigh-it-pour-it-class4' || type === 'class4-maths-weigh-it-pour-it-lab' || type === 'class4-math-weigh-it-pour-it' || type === 'class4-weigh-pour-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-weigh-it-pour-it.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 8: Weigh It, Pour It Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-equal-groups' || type === 'chapter9-maths-class4' || type === 'class4-maths-chapter9' || type === 'class4-equal-groups' || type === 'equal-groups-class4' || type === 'class4-maths-equal-groups-lab' || type === 'class4-math-equal-groups' || type === 'class4-equal-groups-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-equal-groups.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 9: Equal Groups Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-elephants-tigers-leopards' || type === 'chapter10-maths-class4' || type === 'class4-maths-chapter10' || type === 'class4-elephants-tigers-leopards' || type === 'elephants-tigers-leopards-class4' || type === 'class4-maths-elephants-tigers-leopards-lab' || type === 'class4-math-elephants-tigers-leopards' || type === 'class4-wildlife-census-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-elephants-tigers-leopards.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 10: Elephants, Tigers, and Leopards Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class4-maths-fun-with-symmetry' || type === 'chapter11-maths-class4' || type === 'class4-maths-chapter11' || type === 'class4-fun-with-symmetry' || type === 'fun-with-symmetry-class4' || type === 'class4-maths-fun-with-symmetry-lab' || type === 'class4-math-fun-with-symmetry' || type === 'class4-symmetry-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-fun-with-symmetry.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 11: Fun with Symmetry Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-pink-500/20 text-pink-300 border border-pink-500/30 shrink-0";
                } else if (type === 'class4-maths-ticking-clocks-turning-calendar' || type === 'chapter12-maths-class4' || type === 'class4-maths-chapter12' || type === 'class4-ticking-clocks-turning-calendar' || type === 'ticking-clocks-turning-calendar-class4' || type === 'class4-maths-ticking-clocks-turning-calendar-lab' || type === 'class4-math-ticking-clocks-turning-calendar' || type === 'class4-clocks-calendar-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-ticking-clocks-turning-calendar.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 12: Ticking Clocks and Turning Calendar Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class4-maths-the-transport-museum' || type === 'chapter13-maths-class4' || type === 'class4-maths-chapter13' || type === 'class4-the-transport-museum' || type === 'the-transport-museum-class4' || type === 'class4-maths-the-transport-museum-lab' || type === 'class4-math-the-transport-museum' || type === 'class4-transport-museum-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-the-transport-museum.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 13: The Transport Museum Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class4-maths-data-handling' || type === 'chapter14-maths-class4' || type === 'class4-maths-chapter14' || type === 'class4-data-handling' || type === 'data-handling-class4' || type === 'class4-maths-data-handling-lab' || type === 'class4-math-data-handling' || type === 'class4-data-handling-lab') {
                    fileUrl = "{{ asset('animations/class4-maths-data-handling.html') }}";
                    titleText = "NCERT Class 4 Mathematics — Chapter 14: Data Handling Master Lab";
                    badgeText = "Class 4 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class5-maths-data-through-pictures' || type === 'chapter15-maths-class5' || type === 'class5-maths-chapter15' || type === 'class5-data-through-pictures' || type === 'data-through-pictures-class5' || type === 'class5-maths-data-through-pictures-lab' || type === 'class5-math-data-through-pictures' || type === 'class5-data-lab') {
                    fileUrl = "{{ asset('animations/class5-maths-data-through-pictures.html') }}";
                    titleText = "NCERT Class 5 Mathematics — Chapter 15: Data Through Pictures Master Lab";
                    badgeText = "Class 5 • NCERT Mathematics";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-science-family-and-friends' || type === 'chapter1-science-class3' || type === 'class3-science-chapter1' || type === 'class3-family-and-friends' || type === 'family-and-friends-class3' || type === 'class3-science-family-and-friends-lab' || type === 'class3-sci-family-and-friends' || type === 'class3-family-and-friends-lab') {
                    fileUrl = "{{ asset('animations/class3-science-family-and-friends.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 1: Family and Friends Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-science-going-to-the-mela' || type === 'chapter2-science-class3' || type === 'class3-science-chapter2' || type === 'class3-going-to-the-mela' || type === 'going-to-the-mela-class3' || type === 'class3-science-going-to-the-mela-lab' || type === 'class3-sci-going-to-the-mela' || type === 'class3-going-to-the-mela-lab') {
                    fileUrl = "{{ asset('animations/class3-science-going-to-the-mela.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 2: Going to the Mela Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-science-celebrating-festivals' || type === 'chapter3-science-class3' || type === 'class3-science-chapter3' || type === 'class3-celebrating-festivals' || type === 'celebrating-festivals-class3' || type === 'class3-science-celebrating-festivals-lab' || type === 'class3-sci-celebrating-festivals' || type === 'class3-celebrating-festivals-lab') {
                    fileUrl = "{{ asset('animations/class3-science-celebrating-festivals.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 3: Celebrating Festivals Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-science-getting-to-know-plants' || type === 'chapter4-science-class3' || type === 'class3-science-chapter4' || type === 'class3-getting-to-know-plants' || type === 'getting-to-know-plants-class3' || type === 'class3-science-getting-to-know-plants-lab' || type === 'class3-sci-getting-to-know-plants' || type === 'class3-getting-to-know-plants-lab') {
                    fileUrl = "{{ asset('animations/class3-science-getting-to-know-plants.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 4: Getting to Know Plants Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-science-plants-and-animals-live-together' || type === 'chapter5-science-class3' || type === 'class3-science-chapter5' || type === 'class3-plants-and-animals-live-together' || type === 'plants-and-animals-live-together-class3' || type === 'class3-science-plants-and-animals-live-together-lab' || type === 'class3-sci-plants-and-animals-live-together' || type === 'class3-plants-and-animals-live-together-lab') {
                    fileUrl = "{{ asset('animations/class3-science-plants-and-animals-live-together.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 5: Plants and Animals Live Together Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-science-living-in-harmony' || type === 'chapter6-science-class3' || type === 'class3-science-chapter6' || type === 'class3-living-in-harmony' || type === 'living-in-harmony-class3' || type === 'class3-science-living-in-harmony-lab' || type === 'class3-sci-living-in-harmony' || type === 'class3-living-in-harmony-lab') {
                    fileUrl = "{{ asset('animations/class3-science-living-in-harmony.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 6: Living in Harmony Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-science-water-a-precious-gift' || type === 'chapter7-science-class3' || type === 'class3-science-chapter7' || type === 'class3-water-a-precious-gift' || type === 'water-a-precious-gift-class3' || type === 'class3-science-water-a-precious-gift-lab' || type === 'class3-sci-water-a-precious-gift' || type === 'class3-water-a-precious-gift-lab') {
                    fileUrl = "{{ asset('animations/class3-science-water-a-precious-gift.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 7: Water - A Precious Gift Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-science-food-we-eat' || type === 'chapter8-science-class3' || type === 'class3-science-chapter8' || type === 'class3-food-we-eat' || type === 'food-we-eat-class3' || type === 'class3-science-food-we-eat-lab' || type === 'class3-sci-food-we-eat' || type === 'class3-food-we-eat-lab') {
                    fileUrl = "{{ asset('animations/class3-science-food-we-eat.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 8: Food We Eat Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-science-staying-healthy-and-happy' || type === 'chapter9-science-class3' || type === 'class3-science-chapter9' || type === 'class3-staying-healthy-and-happy' || type === 'staying-healthy-and-happy-class3' || type === 'class3-science-staying-healthy-and-happy-lab' || type === 'class3-sci-staying-healthy-and-happy' || type === 'class3-staying-healthy-and-happy-lab') {
                    fileUrl = "{{ asset('animations/class3-science-staying-healthy-and-happy.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 9: Staying Healthy and Happy Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class3-science-this-world-of-things' || type === 'chapter10-science-class3' || type === 'class3-science-chapter10' || type === 'class3-this-world-of-things' || type === 'this-world-of-things-class3' || type === 'class3-science-this-world-of-things-lab' || type === 'class3-sci-this-world-of-things' || type === 'class3-this-world-of-things-lab') {
                    fileUrl = "{{ asset('animations/class3-science-this-world-of-things.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 10: This World of Things Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class3-science-making-things' || type === 'chapter11-science-class3' || type === 'class3-science-chapter11' || type === 'class3-making-things' || type === 'making-things-class3' || type === 'class3-science-making-things-lab' || type === 'class3-sci-making-things' || type === 'class3-making-things-lab') {
                    fileUrl = "{{ asset('animations/class3-science-making-things.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 11: Making Things Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class3-science-taking-charge-of-waste' || type === 'chapter12-science-class3' || type === 'class3-science-chapter12' || type === 'class3-taking-charge-of-waste' || type === 'taking-charge-of-waste-class3' || type === 'class3-science-taking-charge-of-waste-lab' || type === 'class3-sci-taking-charge-of-waste' || type === 'class3-taking-charge-of-waste-lab') {
                    fileUrl = "{{ asset('animations/class3-science-taking-charge-of-waste.html') }}";
                    titleText = "NCERT Class 3 Science — Chapter 12: Taking Charge of Waste Master Lab";
                    badgeText = "Class 3 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-living-together' || type === 'chapter1-science-class4' || type === 'class4-science-chapter1' || type === 'class4-living-together' || type === 'living-together-class4' || type === 'class4-science-living-together-lab' || type === 'class4-sc-living-together' || type === 'class4-living-together-lab') {
                    fileUrl = "{{ asset('animations/class4-science-living-together.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 1: Living Together Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-exploring-our-neighbourhood' || type === 'chapter2-science-class4' || type === 'class4-science-chapter2' || type === 'class4-exploring-our-neighbourhood' || type === 'exploring-our-neighbourhood-class4' || type === 'class4-science-exploring-our-neighbourhood-lab' || type === 'class4-sc-exploring-our-neighbourhood' || type === 'class4-exploring-neighbourhood-lab') {
                    fileUrl = "{{ asset('animations/class4-science-exploring-our-neighbourhood.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 2: Exploring Our Neighbourhood Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-nature-trail' || type === 'chapter3-science-class4' || type === 'class4-science-chapter3' || type === 'class4-nature-trail' || type === 'nature-trail-class4' || type === 'class4-science-nature-trail-lab' || type === 'class4-sc-nature-trail' || type === 'class4-nature-trail-lab') {
                    fileUrl = "{{ asset('animations/class4-science-nature-trail.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 3: Nature Trail Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-growing-up-with-nature' || type === 'chapter4-science-class4' || type === 'class4-science-chapter4' || type === 'class4-growing-up-with-nature' || type === 'growing-up-with-nature-class4' || type === 'class4-science-growing-up-with-nature-lab' || type === 'class4-sc-growing-up-with-nature' || type === 'class4-growing-nature-lab') {
                    fileUrl = "{{ asset('animations/class4-science-growing-up-with-nature.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 4: Growing up with Nature Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-food-for-health' || type === 'chapter5-science-class4' || type === 'class4-science-chapter5' || type === 'class4-food-for-health' || type === 'food-for-health-class4' || type === 'class4-science-food-for-health-lab' || type === 'class4-sc-food-for-health' || type === 'class4-food-health-lab') {
                    fileUrl = "{{ asset('animations/class4-science-food-for-health.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 5: Food for Health Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-happy-and-healthy-living' || type === 'chapter6-science-class4' || type === 'class4-science-chapter6' || type === 'class4-happy-and-healthy-living' || type === 'happy-and-healthy-living-class4' || type === 'class4-science-happy-and-healthy-living-lab' || type === 'class4-sc-happy-and-healthy-living' || type === 'class4-happy-healthy-living-lab') {
                    fileUrl = "{{ asset('animations/class4-science-happy-and-healthy-living.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 6: Happy and Healthy Living Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class4-science-how-things-work' || type === 'chapter7-science-class4' || type === 'class4-science-chapter7' || type === 'class4-how-things-work' || type === 'how-things-work-class4' || type === 'class4-science-how-things-work-lab' || type === 'class4-sc-how-things-work' || type === 'class4-how-things-work-lab') {
                    fileUrl = "{{ asset('animations/class4-science-how-things-work.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 7: How Things Work Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class4-science-how-things-are-made' || type === 'chapter8-science-class4' || type === 'class4-science-chapter8' || type === 'class4-how-things-are-made' || type === 'how-things-are-made-class4' || type === 'class4-science-how-things-are-made-lab' || type === 'class4-sc-how-things-are-made' || type === 'class4-how-things-made-lab') {
                    fileUrl = "{{ asset('animations/class4-science-how-things-are-made.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 8: How Things are Made Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class4-science-different-lands-different-lives' || type === 'chapter9-science-class4' || type === 'class4-science-chapter9' || type === 'class4-different-lands-different-lives' || type === 'different-lands-different-lives-class4' || type === 'class4-science-different-lands-different-lives-lab' || type === 'class4-sc-different-lands-different-lives' || type === 'class4-different-lands-lives-lab') {
                    fileUrl = "{{ asset('animations/class4-science-different-lands-different-lives.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 9: Different Lands, Different Lives Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class4-science-our-sky' || type === 'chapter10-science-class4' || type === 'class4-science-chapter10' || type === 'class4-our-sky' || type === 'our-sky-class4' || type === 'class4-science-our-sky-lab' || type === 'class4-sc-our-sky' || type === 'class4-our-sky-lab') {
                    fileUrl = "{{ asset('animations/class4-science-our-sky.html') }}";
                    titleText = "NCERT Class 4 Science — Chapter 10: Our Sky Master Lab";
                    badgeText = "Class 4 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class5-science-water-essence-of-life' || type === 'chapter1-science-class5' || type === 'class5-science-chapter1' || type === 'class5-water-essence-of-life' || type === 'water-essence-of-life-class5' || type === 'class5-science-water-lab' || type === 'class5-science-water-cycle' || type === 'class5-water-cycle') {
                    fileUrl = "{{ asset('animations/class5-science-water-essence-of-life.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 1: Water - The Essence of Life Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class5-science-journey-of-a-river' || type === 'chapter2-science-class5' || type === 'class5-science-chapter2' || type === 'class5-journey-of-a-river' || type === 'journey-of-a-river-class5' || type === 'class5-science-river-lab' || type === 'class5-science-godavari-river' || type === 'class5-godavari-river') {
                    fileUrl = "{{ asset('animations/class5-science-journey-of-a-river.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 2: Journey of a River Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class5-science-mystery-of-food' || type === 'chapter3-science-class5' || type === 'class5-science-chapter3' || type === 'class5-mystery-of-food' || type === 'mystery-of-food-class5' || type === 'class5-science-food-lab' || type === 'class5-science-food-spoilage' || type === 'class5-food-spoilage') {
                    fileUrl = "{{ asset('animations/class5-science-mystery-of-food.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 3: The Mystery of Food Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-science-our-school-happy-place' || type === 'chapter4-science-class5' || type === 'class5-science-chapter4' || type === 'class5-our-school-happy-place' || type === 'our-school-happy-place-class5' || type === 'class5-science-school-lab' || type === 'class5-science-green-school' || type === 'class5-green-school') {
                    fileUrl = "{{ asset('animations/class5-science-our-school-happy-place.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 4: Our School - A Happy Place Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class5-science-our-vibrant-country' || type === 'chapter5-science-class5' || type === 'class5-science-chapter5' || type === 'class5-our-vibrant-country' || type === 'our-vibrant-country-class5' || type === 'class5-science-vibrant-country' || type === 'class5-science-india-lab' || type === 'class5-vibrant-country') {
                    fileUrl = "{{ asset('animations/class5-science-our-vibrant-country.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 5: Our Vibrant Country Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500/20 text-orange-300 border border-orange-500/30 shrink-0";
                } else if (type === 'class5-science-some-unique-places' || type === 'chapter6-science-class5' || type === 'class5-science-chapter6' || type === 'class5-some-unique-places' || type === 'some-unique-places-class5' || type === 'class5-science-unique-places' || type === 'class5-science-places-lab' || type === 'class5-unique-places') {
                    fileUrl = "{{ asset('animations/class5-science-some-unique-places.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 6: Some Unique Places Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class5-science-energy-how-things-work' || type === 'chapter7-science-class5' || type === 'class5-science-chapter7' || type === 'class5-energy-how-things-work' || type === 'energy-how-things-work-class5' || type === 'class5-science-energy' || type === 'class5-science-energy-lab' || type === 'class5-energy') {
                    fileUrl = "{{ asset('animations/class5-science-energy-how-things-work.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 7: Energy - How Things Work Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-science-clothes-how-things-are-made' || type === 'chapter8-science-class5' || type === 'class5-science-chapter8' || type === 'class5-clothes-how-things-are-made' || type === 'clothes-how-things-are-made-class5' || type === 'class5-science-clothes' || type === 'class5-science-clothes-lab' || type === 'class5-clothes') {
                    fileUrl = "{{ asset('animations/class5-science-clothes-how-things-are-made.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 8: Clothes - How Things are Made Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class5-science-rhythms-of-nature' || type === 'chapter9-science-class5' || type === 'class5-science-chapter9' || type === 'class5-rhythms-of-nature' || type === 'rhythms-of-nature-class5' || type === 'class5-science-rhythms' || type === 'class5-science-seasons-lab' || type === 'class5-seasons') {
                    fileUrl = "{{ asset('animations/class5-science-rhythms-of-nature.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 9: Rhythms of Nature Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class5-science-earth-our-shared-home' || type === 'chapter10-science-class5' || type === 'class5-science-chapter10' || type === 'class5-earth-our-shared-home' || type === 'earth-our-shared-home-class5' || type === 'class5-science-shared-home' || type === 'class5-science-earth-lab' || type === 'class5-shared-home') {
                    fileUrl = "{{ asset('animations/class5-science-earth-our-shared-home.html') }}";
                    titleText = "NCERT Class 5 Science — Chapter 10: Earth - Our Shared Home Master Lab";
                    badgeText = "Class 5 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class6-science-wonderful-world' || type === 'chapter1-science-class6' || type === 'class6-science-chapter1' || type === 'class6-science-wonderful-world-of-science' || type === 'wonderful-world-of-science-class6' || type === 'class6-science-world-of-science' || type === 'class6-science-intro' || type === 'science-class6-chapter1' || type === 'class6-science-nature-of-science' || type === 'scientific-method-class6' || type === 'class6-science-lab') {
                    fileUrl = "{{ asset('animations/class6-science-wonderful-world.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 1: The Wonderful World of Science Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class6-science-diversity-living-world' || type === 'chapter2-science-class6' || type === 'class6-science-chapter2' || type === 'class6-diversity-in-the-living-world' || type === 'diversity-in-the-living-world-class6' || type === 'diversity-living-world-class6' || type === 'class6-science-diversity' || type === 'class6-living-world' || type === 'living-world-class6' || type === 'class6-science-living-diversity' || type === 'class6-science-diversity-lab') {
                    fileUrl = "{{ asset('animations/class6-science-diversity-living-world.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 2: Diversity in the Living World Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class6-science-mindful-eating' || type === 'chapter3-science-class6' || type === 'class6-science-chapter3' || type === 'class6-mindful-eating' || type === 'mindful-eating-class6' || type === 'mindful-eating-healthy-body-class6' || type === 'class6-science-mindful-eating-lab' || type === 'class6-science-food-nutrition' || type === 'class6-science-components-of-food' || type === 'class6-components-of-food' || type === 'components-of-food-class6') {
                    fileUrl = "{{ asset('animations/class6-science-mindful-eating.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 3: Mindful Eating: A Path to a Healthy Body Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-science-exploring-magnets' || type === 'chapter4-science-class6' || type === 'class6-science-chapter4' || type === 'class6-exploring-magnets' || type === 'exploring-magnets-class6' || type === 'class6-science-magnets' || type === 'magnets-class6' || type === 'class6-magnets' || type === 'class6-science-magnetism' || type === 'class6-science-exploring-magnets-lab' || type === 'class6-science-fun-with-magnets') {
                    fileUrl = "{{ asset('animations/class6-science-exploring-magnets.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 4: Exploring Magnets Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class6-science-length-and-motion' || type === 'chapter5-science-class6' || type === 'class6-science-chapter5' || type === 'class6-measurement-of-length-and-motion' || type === 'measurement-of-length-and-motion-class6' || type === 'class6-science-measurement' || type === 'measurement-class6' || type === 'class6-measurement' || type === 'class6-science-motion' || type === 'class6-science-length-and-motion-lab' || type === 'class6-science-motion-and-measurement') {
                    fileUrl = "{{ asset('animations/class6-science-length-and-motion.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 5: Measurement of Length and Motion Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class6-science-materials-around-us' || type === 'chapter6-science-class6' || type === 'class6-science-chapter6' || type === 'class6-materials-around-us' || type === 'materials-around-us-class6' || type === 'class6-science-materials' || type === 'materials-class6' || type === 'class6-materials' || type === 'class6-science-materials-around-us-lab' || type === 'class6-science-sorting-materials' || type === 'sorting-materials-into-groups-class6') {
                    fileUrl = "{{ asset('animations/class6-science-materials-around-us.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 6: Materials Around Us Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class6-science-temperature-measurement' || type === 'chapter7-science-class6' || type === 'class6-science-chapter7' || type === 'class6-temperature-and-its-measurement' || type === 'temperature-and-its-measurement-class6' || type === 'class6-science-temperature-and-measurement' || type === 'temperature-and-measurement-class6' || type === 'class6-temperature-and-measurement' || type === 'class6-science-temperature' || type === 'temperature-class6' || type === 'temperature-measurement-class6' || type === 'class6-temperature' || type === 'class6-science-temperature-measurement-lab' || type === 'class6-science-temperature-and-measurement-lab' || type === 'class6-science-temperature-lab' || type === 'class6-science-heat-and-temperature' || type === 'heat-and-temperature-class6') {
                    fileUrl = "{{ asset('animations/class6-science-temperature-measurement.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 7: Temperature and its Measurement Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-science-states-of-water' || type === 'chapter8-science-class6' || type === 'class6-science-chapter8' || type === 'class6-science-journey-through-states-of-water' || type === 'class6-science-states-of-water-lab' || type === 'class6-science-water-cycle' || type === 'class6-science-water-states' || type === 'class6-science-water-states-lab' || type === 'class6-states-of-water' || type === 'class6-water-states' || type === 'states-of-water-class6' || type === 'water-states-class6') {
                    fileUrl = "{{ asset('animations/class6-science-states-of-water.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 8: A Journey through States of Water Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shrink-0";
                } else if (type === 'class6-science-methods-of-separation' || type === 'chapter9-science-class6' || type === 'class6-science-chapter9' || type === 'class6-methods-of-separation' || type === 'methods-of-separation-class6' || type === 'class6-separation-methods' || type === 'separation-methods-class6' || type === 'class6-science-separation-methods' || type === 'class6-science-separation' || type === 'class6-science-separation-techniques' || type === 'class6-science-methods-of-separation-lab') {
                    fileUrl = "{{ asset('animations/class6-science-methods-of-separation.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 9: Methods of Separation in Everyday Life Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0";
                } else if (type === 'class6-science-living-creatures' || type === 'chapter10-science-class6' || type === 'class6-science-chapter10' || type === 'class6-living-creatures' || type === 'living-creatures-class6' || type === 'class6-living-creatures-characteristics' || type === 'class6-science-living-creatures-characteristics' || type === 'class6-science-living-creatures-lab') {
                    fileUrl = "{{ asset('animations/class6-science-living-creatures.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 10: Living Creatures: Exploring their Characteristics Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0";
                } else if (type === 'class6-science-natures-treasures' || type === 'chapter11-science-class6' || type === 'class6-science-chapter11' || type === 'class6-natures-treasures' || type === 'natures-treasures-class6' || type === 'class6-science-natures-treasures-lab' || type === 'class6-science-natural-resources' || type === 'class6-natural-resources') {
                    fileUrl = "{{ asset('animations/class6-science-natures-treasures.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 11: Nature's Treasures Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class6-science-beyond-earth' || type === 'chapter12-science-class6' || type === 'class6-science-chapter12' || type === 'class6-beyond-earth' || type === 'beyond-earth-class6' || type === 'class6-science-beyond-earth-lab' || type === 'class6-science-solar-system' || type === 'class6-solar-system') {
                    fileUrl = "{{ asset('animations/class6-science-beyond-earth.html') }}";
                    titleText = "NCERT Class 6 Science — Chapter 12: Beyond Earth Master Lab";
                    badgeText = "Class 6 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0";
                } else if (type === 'class7-science-ever-evolving-world' || type === 'chapter1-science-class7' || type === 'class7-science-chapter1' || type === 'the-ever-evolving-world-of-science' || type === 'ever-evolving-world-of-science' || type === 'class7-ever-evolving-world-of-science' || type === 'class7-science-intro' || type === 'exploring-the-world-of-science' || type === 'class7-exploring-the-world-of-science' || type === 'class7-science-exploring-world' || type === 'exploring-world-of-science') {
                    fileUrl = "{{ asset('animations/class7-science-ever-evolving-world.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 1: Exploring the World of Science Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                } else if (type === 'class7-science-exploring-substances' || type === 'chapter2-science-class7' || type === 'class7-science-chapter2' || type === 'exploring-substances-acidic-basic-and-neutral' || type === 'exploring-substances' || type === 'class7-exploring-substances' || type === 'class7-science-substances' || type === 'acids-bases-and-salts-class7' || type === 'class7-acids-bases-and-salts') {
                    fileUrl = "{{ asset('animations/class7-science-exploring-substances.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 2: Acids, Bases, and Salts Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0";
                } else if (type === 'class7-science-circuits' || type === 'chapter3-science-class7' || type === 'class7-science-chapter3' || type === 'electricity-circuits-and-their-components' || type === 'electricity-circuits' || type === 'class7-electricity-circuits' || type === 'electricity-and-circuits-class7' || type === 'class7-electricity-and-circuits' || type === 'electricity-circuits-class7' || type === 'class7-science-electricity-circuits') {
                    fileUrl = "{{ asset('animations/class7-science-circuits.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 3: Electricity: Circuits and their Components Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-metals-and-nonmetals' || type === 'chapter4-science-class7' || type === 'class7-science-chapter4' || type === 'the-world-of-metals-and-non-metals' || type === 'world-of-metals-and-non-metals' || type === 'metals-and-non-metals-class7' || type === 'class7-metals-and-non-metals' || type === 'class7-metals-and-nonmetals' || type === 'metals-and-nonmetals-class7' || type === 'class7-metals-nonmetals' || type === 'class7-science-metals-nonmetals') {
                    fileUrl = "{{ asset('animations/class7-science-metals-and-nonmetals.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 4: Metals and Non-metals Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-physical-chemical-changes' || type === 'chapter5-science-class7' || type === 'class7-science-chapter5' || type === 'changes-around-us-physical-and-chemical' || type === 'changes-around-us' || type === 'class7-changes-around-us' || type === 'class7-physical-and-chemical-changes' || type === 'physical-and-chemical-changes-class7' || type === 'class7-science-changes-around-us' || type === 'changes-around-us-class7' || type === 'physical-and-chemical-changes') {
                    fileUrl = "{{ asset('animations/class7-science-physical-chemical-changes.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 5: Physical and Chemical Changes Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-adolescence-growth' || type === 'chapter6-science-class7' || type === 'class7-science-chapter6' || type === 'adolescence' || type === 'adolescence-a-stage-of-growth-and-change' || type === 'class7-adolescence-growth' || type === 'class7-adolescence-stage-of-growth' || type === 'adolescence-growth-and-change-class7' || type === 'class7-science-adolescence' || type === 'adolescence-class7' || type === 'adolescence-a-stage-of-growth') {
                    fileUrl = "{{ asset('animations/class7-science-adolescence-growth.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 6: Adolescence Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30 shrink-0";
                } else if (type === 'class7-science-heat-nature' || type === 'chapter7-science-class7' || type === 'class7-science-chapter7' || type === 'heat-and-its-effects-in-nature' || type === 'heat-and-its-effects-in-nature-class7' || type === 'class7-heat-and-its-effects-in-nature' || type === 'heat-transfer-in-nature' || type === 'heat-transfer-in-nature-class7' || type === 'class7-heat-transfer-in-nature' || type === 'class7-science-heat-transfer' || type === 'class7-heat-transfer' || type === 'heat-transfer-class7' || type === 'heat-transfer') {
                    fileUrl = "{{ asset('animations/class7-science-heat-nature.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 7: Heat and Its Effects in Nature Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-time-motion' || type === 'chapter8-science-class7' || type === 'class7-science-chapter8' || type === 'measurement-of-time-and-motion' || type === 'measurement-of-time-and-motion-class7' || type === 'class7-measurement-of-time-and-motion' || type === 'class7-time-and-motion' || type === 'time-and-motion-class7' || type === 'time-and-motion' || type === 'measurement-of-time' || type === 'class7-time-motion') {
                    fileUrl = "{{ asset('animations/class7-science-time-motion.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 8: Time and Motion Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-life-processes-animals' || type === 'chapter9-science-class7' || type === 'class7-science-chapter9' || type === 'class7-life-processes-in-animals' || type === 'class7-life-processes-animals' || type === 'class7-science-life-processes' || type === 'life-processes-in-animals-class7' || type === 'life-processes-animals-class7' || type === 'life-processes-in-animals' || type === 'life-processes-animals' || type === 'nutrition-and-respiration-in-animals-class7' || type === 'animal-life' || type === 'animal-life-class7' || type === 'class7-animal-life' || type === 'class7-science-animal-life') {
                    fileUrl = "{{ asset('animations/class7-science-life-processes-animals.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 9: Animal Life Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-life-processes-plants' || type === 'chapter10-science-class7' || type === 'class7-science-chapter10' || type === 'class7-life-processes-in-plants' || type === 'class7-life-processes-plants' || type === 'life-processes-in-plants-class7' || type === 'life-processes-plants-class7' || type === 'life-processes-in-plants' || type === 'life-processes-plants' || type === 'nutrition-and-transport-in-plants-class7' || type === 'plant-life' || type === 'plant-life-class7' || type === 'class7-plant-life' || type === 'class7-science-plant-life') {
                    fileUrl = "{{ asset('animations/class7-science-life-processes-plants.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 10: Plant Life Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-light-shadows-reflections' || type === 'chapter11-science-class7' || type === 'class7-science-chapter11' || type === 'class7-light-shadows-and-reflections' || type === 'class7-light-shadows-reflections' || type === 'class7-science-light' || type === 'light-shadows-and-reflections-class7' || type === 'light-shadows-reflections-class7' || type === 'light-shadows-and-reflections' || type === 'light-shadows-reflections' || type === 'light-shadows' || type === 'light' || type === 'light-class7' || type === 'class7-light') {
                    fileUrl = "{{ asset('animations/class7-science-light-shadows-reflections.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 11: Light Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0";
                } else if (type === 'class7-science-earth-moon-sun' || type === 'chapter12-science-class7' || type === 'class7-science-chapter12' || type === 'class7-earth-moon-and-the-sun' || type === 'class7-earth-moon-sun' || type === 'earth-moon-and-the-sun-class7' || type === 'earth-moon-sun-class7' || type === 'earth-moon-and-the-sun' || type === 'earth-moon-sun' || type === 'earth-moon-and-sun' || type === 'earth-sun-moon') {
                    fileUrl = "{{ asset('animations/class7-science-earth-moon-sun.html') }}";
                    titleText = "NCERT Class 7 Science — Chapter 12: Earth, Moon, and the Sun Master Lab";
                    badgeText = "Class 7 • NCERT Science";
                    badgeClass = "hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0";
                }

                if (iframe.src !== fileUrl) {
                    iframe.src = fileUrl;
                }
                if (fullLink) fullLink.href = fileUrl;
                if (title) title.textContent = titleText;
                if (badge) {
                    badge.textContent = badgeText;
                    badge.className = badgeClass;
                }

                modal.classList.remove('hidden');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeStudentAnimationModal() {
            const modal = document.getElementById('studentAnimationModal');
            const iframe = document.getElementById('studentAnimationIframe');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
            if (iframe) {
                iframe.src = "";
            }
            document.body.style.overflow = '';
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('studentAnimationModal');
                if (modal && modal.style.display === 'flex') {
                    closeStudentAnimationModal();
                }
            }
        });

        // Dark / Light Theme Toggle
        function syncThemeToggleUI() {
            const isLight = document.documentElement.getAttribute('data-theme') === 'light';
            const sun = document.getElementById('themeIconSun');
            const moon = document.getElementById('themeIconMoon');
            const label = document.getElementById('themeToggleLabel');
            const meta = document.querySelector('meta[name="theme-color"]');

            if (sun) sun.classList.toggle('hidden', isLight);
            if (moon) moon.classList.toggle('hidden', !isLight);
            if (label) label.textContent = isLight ? 'Dark' : 'Light';
            if (meta) meta.setAttribute('content', isLight ? '#f8fafc' : '#4f46e5');
        }

        function toggleAppTheme() {
            const isLight = document.documentElement.getAttribute('data-theme') === 'light';
            const nextTheme = isLight ? 'dark' : 'light';

            if (nextTheme === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }

            try {
                localStorage.setItem('study_app_theme', nextTheme);
            } catch (e) {}

            syncThemeToggleUI();
        }

        document.addEventListener('DOMContentLoaded', syncThemeToggleUI);
        syncThemeToggleUI();
    </script>
</body>
</html>
