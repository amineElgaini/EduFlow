<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EduFlow - Learning Made Simple')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
    <meta name="stripe-key" content="{{ config('services.stripe.key') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="antialiased" x-data="{ mobileMenuOpen: false }">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="flex-shrink-0 flex items-center gap-2">
                            <div class="w-8 h-8 bg-brand-primary rounded-lg flex items-center justify-center text-white font-bold">E</div>
                            <span class="text-xl font-bold tracking-tight text-slate-900">EduFlow</span>
                        </a>
                        <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                            <a href="/courses" class="border-transparent text-slate-500 hover:border-brand-primary hover:text-slate-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Browse Courses</a>
                            <template x-if="$store.auth.user && $store.auth.user.role === 'student'">
                                <a href="/dashboard" class="border-transparent text-slate-500 hover:border-brand-primary hover:text-slate-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">My Learning</a>
                            </template>
                            <template x-if="$store.auth.user && $store.auth.user.role === 'teacher'">
                                <a href="/teacher/dashboard" class="border-transparent text-slate-500 hover:border-brand-primary hover:text-slate-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">My Courses</a>
                            </template>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center gap-4">
                        <template x-if="!$store.auth.isLoggedIn()">
                            <div class="flex items-center gap-4">
                                <a href="/login" class="text-sm font-medium text-slate-600 hover:text-slate-900">Sign in</a>
                                <a href="/register" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-brand-primary hover:bg-brand-primary/90 transition-colors shadow-sm">Get Started</a>
                            </div>
                        </template>
                        <template x-if="$store.auth.isLoggedIn()">
                            <div class="flex items-center gap-4">
                                <span class="text-sm text-slate-600">Hi, <span x-text="$store.auth.user.name" class="font-medium text-slate-900"></span></span>
                                <button @click="$store.auth.logout(); window.location.href = '/'" class="text-sm font-medium text-red-600 hover:text-red-700">Logout</button>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none">
                            <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                            <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" x-cloak class="sm:hidden border-t border-slate-200">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="/courses" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-slate-600 hover:bg-slate-50 hover:border-slate-300 hover:text-slate-800">Browse Courses</a>
                    <template x-if="$store.auth.user && $store.auth.user.role === 'student'">
                        <a href="/dashboard" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-slate-600 hover:bg-slate-50 hover:border-slate-300 hover:text-slate-800">My Learning</a>
                    </template>
                </div>
                <div class="pt-4 pb-3 border-t border-slate-200">
                    <template x-if="!$store.auth.isLoggedIn()">
                        <div class="space-y-1">
                            <a href="/login" class="block pl-3 pr-4 py-2 text-base font-medium text-slate-600 hover:bg-slate-50">Sign in</a>
                            <a href="/register" class="block pl-3 pr-4 py-2 text-base font-medium text-slate-600 hover:bg-slate-50">Register</a>
                        </div>
                    </template>
                    <template x-if="$store.auth.isLoggedIn()">
                        <div class="space-y-1">
                            <div class="px-4 py-2 text-sm text-slate-500">Signed in as <span x-text="$store.auth.user.email" class="font-medium text-slate-900"></span></div>
                            <button @click="$store.auth.logout(); window.location.href = '/'" class="block w-full text-left pl-3 pr-4 py-2 text-base font-medium text-red-600 hover:bg-slate-50">Logout</button>
                        </div>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-brand-primary rounded flex items-center justify-center text-white text-xs font-bold">E</div>
                        <span class="text-lg font-bold tracking-tight text-slate-900">EduFlow</span>
                    </div>
                    <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} EduFlow Inc. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-slate-400 hover:text-slate-500 transition-colors">Privacy</a>
                        <a href="#" class="text-slate-400 hover:text-slate-500 transition-colors">Terms</a>
                        <a href="#" class="text-slate-400 hover:text-slate-500 transition-colors">Help</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
