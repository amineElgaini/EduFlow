@extends('layouts.app')

@section('title', 'EduFlow - Unlock Your Potential')

@section('content')
<div class="relative overflow-hidden bg-white">
    <!-- Hero Section -->
    <div class="relative pt-16 pb-32 sm:pt-24 sm:pb-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <h1>
                        <span class="block text-sm font-semibold uppercase tracking-wide text-brand-primary">Introducing EduFlow</span>
                        <span class="mt-1 block text-5xl tracking-tight font-extrabold sm:text-7xl">
                            <span class="block text-slate-900">Master new skills</span>
                            <span class="block text-brand-primary">anytime, anywhere.</span>
                        </span>
                    </h1>
                    <p class="mt-6 text-xl text-slate-500 sm:mt-8">
                        The ultimate platform for modern learners and expert educators. Join thousands of students already transforming their futures.
                    </p>
                    <div class="mt-10 sm:flex sm:justify-center lg:justify-start gap-4">
                        <a href="/courses" class="flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-full text-white bg-brand-primary hover:bg-brand-primary/90 transition-all shadow-xl shadow-brand-primary/20 md:px-10">
                            Browse Catalog
                        </a>
                        <a href="/register" class="flex items-center justify-center px-8 py-4 border border-slate-200 text-lg font-bold rounded-full text-slate-700 bg-white hover:bg-slate-50 transition-all md:px-10">
                            Join for Free
                        </a>
                    </div>
                </div>
                <div class="mt-16 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full rounded-3xl shadow-2xl overflow-hidden transform hover:scale-[1.02] transition-transform duration-500">
                        <img class="w-full" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Students working together">
                        <div class="absolute inset-0 bg-gradient-to-tr from-brand-primary/20 to-transparent mix-blend-multiply"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="bg-slate-50 py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Why choose EduFlow?</h2>
                <p class="mt-4 text-lg text-slate-500">Built for the next generation of online education.</p>
            </div>
            
            <div class="grid grid-cols-1 gap-12 sm:grid-cols-2 lg:grid-cols-3">
                <div class="group">
                    <div class="w-14 h-14 bg-brand-primary/10 text-brand-primary rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04 Pel" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Premium Content</h3>
                    <p class="text-slate-500 leading-relaxed">High-quality courses vetted by industry professionals to ensure you learn only the best.</p>
                </div>
                <div class="group">
                    <div class="w-14 h-14 bg-brand-accent/10 text-brand-accent rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Learn at Your Pace</h3>
                    <p class="text-slate-500 leading-relaxed">Lifetime access to all enrolled courses. Learn whenever and wherever fits your schedule.</p>
                </div>
                <div class="group">
                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Expert Teachers</h3>
                    <p class="text-slate-500 leading-relaxed">Connect directly with experts and join a community of like-minded learners.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
