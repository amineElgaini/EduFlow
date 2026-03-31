@extends('layouts.app')

@section('title', 'My Learning - EduFlow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="studentDashboard()">
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-slate-900 sm:text-3xl sm:truncate">Welcome back, <span x-text="$store.auth.user.name"></span>!</h2>
            <p class="mt-1 text-sm text-slate-500">Pick up where you left off or explore new courses.</p>
        </div>
    </div>

    <!-- Enrolled Courses -->
    <div class="mb-12">
        <h3 class="text-lg font-semibold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            My Courses
        </h3>
        
        <div x-show="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="i in 3">
                <div class="bg-white border border-slate-200 rounded-2xl p-4 animate-pulse">
                    <div class="h-40 bg-slate-100 rounded-xl mb-4"></div>
                    <div class="h-4 bg-slate-100 rounded w-3/4 mb-2"></div>
                    <div class="h-3 bg-slate-100 rounded w-1/2"></div>
                </div>
            </template>
        </div>

        <div x-show="!loading && myCourses.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="course in myCourses" :key="course.id">
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow group">
                    <div class="h-48 bg-slate-100 relative">
                        <img :src="'https://api.dicebear.com/7.x/shapes/svg?seed=' + course.title" class="w-full h-full object-cover" alt="Course cover">
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent">
                            <span class="text-xs font-bold text-white px-2 py-1 bg-brand-primary rounded" x-text="course.category || 'General'"></span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="font-bold text-lg text-slate-900 group-hover:text-brand-primary transition-colors cursor-pointer" x-text="course.title"></h4>
                        <p class="text-sm text-slate-500 mt-2 line-clamp-2" x-text="course.description"></p>
                        <div class="mt-6 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500" x-text="course.teacher?.name.charAt(0)"></div>
                                <span class="text-sm text-slate-600" x-text="course.teacher?.name"></span>
                            </div>
                            <button class="text-sm font-semibold text-brand-primary hover:underline">Continue</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="!loading && myCourses.length === 0" class="text-center py-12 bg-white border border-dashed border-slate-300 rounded-2xl">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            <h3 class="mt-2 text-sm font-medium text-slate-900">No courses yet</h3>
            <p class="mt-1 text-sm text-slate-500">You haven't enrolled in any courses yet.</p>
            <div class="mt-6">
                <a href="/courses" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-full text-white bg-brand-primary hover:bg-brand-primary/90">
                    Browse Catalog
                </a>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    <div>
        <h3 class="text-lg font-semibold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            Recommended for You
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <template x-for="course in recommendations" :key="course.id">
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-40 bg-slate-50">
                         <img :src="'https://api.dicebear.com/7.x/identicon/svg?seed=' + course.id" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-sm text-slate-900 truncate" x-text="course.title"></h4>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-brand-primary font-bold text-sm">$29.99</span>
                            <button @click="enroll(course.id)" class="text-xs font-semibold bg-slate-900 text-white px-3 py-1.5 rounded-lg hover:bg-slate-800 transition-colors">Enroll</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function studentDashboard() {
    return {
        myCourses: [],
        recommendations: [],
        loading: true,
        
        async init() {
            if (!Alpine.store('auth').isLoggedIn()) {
                window.location.href = '/login';
                return;
            }
            
            try {
                // Fetch student recommendations (matches the route in api.php)
                const recResponse = await axios.get('/api/student/courses/recommandation');
                this.recommendations = recResponse.data;
                
                // In a real app, you'd fetch my courses too. 
                // For now, let's assume 'recommandation' returns some courses.
                this.myCourses = []; // This could be another API call
            } catch (err) {
                console.error('Failed to load dashboard data', err);
            } finally {
                this.loading = false;
            }
        },
        
        async enroll(courseId) {
            // Simplified enrollment
            alert('Redirecting to checkout for course #' + courseId);
        }
    }
}
</script>
@endsection
