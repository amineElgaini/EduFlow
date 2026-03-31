@extends('layouts.app')

@section('title', 'Teacher Dashboard - EduFlow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="teacherDashboard()">
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-10">
        <div class="flex-1 min-w-0">
            <h2 class="text-3xl font-extrabold text-slate-900">Teacher Central</h2>
            <p class="mt-2 text-slate-500 text-lg">Manage your curriculum and track student performance.</p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <button @click="showCreateModal = true" class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-sm font-bold rounded-full text-white bg-brand-primary hover:bg-brand-primary/90 transition-all shadow-brand-primary/20">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Create New Course
            </button>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-12">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 mb-1">Total Courses</p>
            <p class="text-3xl font-bold text-slate-900" x-text="myCourses.length"></p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 mb-1">Active Students</p>
            <p class="text-3xl font-bold text-slate-900">--</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 mb-1">Total Revenue</p>
            <p class="text-3xl font-bold text-brand-accent">$0.00</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 mb-1">Avg. Rating</p>
            <p class="text-3xl font-bold text-amber-500">4.9</p>
        </div>
    </div>

    <!-- Course List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50">
            <h3 class="text-lg font-bold text-slate-900">Your Published Courses</h3>
        </div>
        
        <div class="divide-y divide-slate-50">
            <template x-for="course in myCourses" :key="course.id">
                <div class="px-8 py-6 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center text-brand-primary">
                            <img :src="'https://api.dicebear.com/7.x/initials/svg?seed=' + course.title" class="w-full h-full rounded-xl">
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900" x-text="course.title"></h4>
                            <div class="flex items-center gap-4 mt-1 text-sm text-slate-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Updated 2 days ago
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    24 Students
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="p-2 text-slate-400 hover:text-slate-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                        <button class="p-2 text-slate-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                </div>
            </template>
        </div>
        
        <div x-show="!loading && myCourses.length === 0" class="p-12 text-center text-slate-400 italic">
            You haven't created any courses yet.
        </div>
    </div>

    <!-- Create Course Modal -->
    <div x-show="showCreateModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" 
         x-cloak>
        <div @click.away="showCreateModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-10 shadow-2xl overflow-hidden border border-slate-200">
            <h3 class="text-2xl font-bold text-slate-900 mb-6">Create New Course</h3>
            <form @submit.prevent="createCourse" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Course Title</label>
                    <input type="text" x-model="newCourse.title" required 
                           class="w-full px-4 py-3 rounded-xl border-slate-200 focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary bg-slate-50 border transition-all"
                           placeholder="e.g. Master Modern Web Design">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                    <textarea x-model="newCourse.description" rows="4" required 
                              class="w-full px-4 py-3 rounded-xl border-slate-200 focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary bg-slate-50 border transition-all"
                              placeholder="Describe what students will learn..."></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Select Interests</label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="interest in allInterests" :key="interest.id">
                            <button type="button" 
                                    @click="toggleInterest(interest.id)"
                                    :class="newCourse.interests.includes(interest.id) ? 'bg-brand-primary text-white border-brand-primary' : 'bg-slate-100 text-slate-600 border-transparent'"
                                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition-all"
                                    x-text="interest.name">
                            </button>
                        </template>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" @click="showCreateModal = false" class="px-6 py-3 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-full transition-colors">Cancel</button>
                    <button type="submit" class="px-10 py-3 text-sm font-bold text-white bg-brand-primary hover:bg-brand-primary/90 rounded-full shadow-lg shadow-brand-primary/20 transition-all">Create Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function teacherDashboard() {
    return {
        myCourses: [],
        allInterests: [],
        showCreateModal: false,
        loading: true,
        newCourse: {
            title: '',
            description: '',
            interests: []
        },
        
        async init() {
            if (!Alpine.store('auth').isLoggedIn() || Alpine.store('auth').user.role !== 'teacher') {
                window.location.href = '/login';
                return;
            }
            
            try {
                const [coursesRes, interestsRes] = await Promise.all([
                    axios.get('/api/teacher/my-courses'),
                    axios.get('/api/interests')
                ]);
                this.myCourses = coursesRes.data;
                this.allInterests = interestsRes.data;
            } catch (err) {
                console.error('Failed to load teacher data', err);
            } finally {
                this.loading = false;
            }
        },
        
        toggleInterest(id) {
            if (this.newCourse.interests.includes(id)) {
                this.newCourse.interests = this.newCourse.interests.filter(i => i !== id);
            } else {
                this.newCourse.interests.push(id);
            }
        },
        
        async createCourse() {
            try {
                const response = await axios.post('/api/teacher/courses', this.newCourse);
                this.myCourses.push(response.data);
                this.showCreateModal = false;
                this.newCourse = { title: '', description: '', interests: [] };
                alert('Course created successfully!');
            } catch (err) {
                console.error('Failed to create course', err);
                alert('Creation failed. Please try again.');
            }
        }
    }
}
</script>
@endsection
