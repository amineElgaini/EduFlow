@extends('layouts.app')

@section('title', 'Join EduFlow')

@section('content')
<div class="flex min-h-[calc(100vh-16rem)] items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50" x-data="registerForm()">
    <div class="w-full max-w-xl space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-slate-100">
        <div>
            <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900">Create your account</h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Already have an account?
                <a href="/login" class="font-medium text-brand-primary hover:text-brand-primary/80 transition-colors">Sign in here</a>
            </p>
        </div>
        
        <form class="mt-8 space-y-6" @submit.prevent="submit">
            <div class="space-y-6">
                <!-- Role Selection -->
                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-3 text-center">Which best describes you?</span>
                    <div class="grid grid-cols-2 gap-4">
                        <label :class="form.role === 'student' ? 'border-brand-primary bg-brand-primary/5 ring-1 ring-brand-primary' : 'border-slate-200 hover:border-slate-300'" 
                               class="flex flex-col items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                            <input type="radio" x-model="form.role" value="student" class="sr-only">
                            <div class="w-10 h-10 mb-2 rounded-full flex items-center justify-center" :class="form.role === 'student' ? 'bg-brand-primary text-white' : 'bg-slate-100 text-slate-400'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6" /></svg>
                            </div>
                            <span class="text-sm font-semibold" :class="form.role === 'student' ? 'text-brand-primary' : 'text-slate-700'">Student</span>
                        </label>
                        <label :class="form.role === 'teacher' ? 'border-brand-primary bg-brand-primary/5 ring-1 ring-brand-primary' : 'border-slate-200 hover:border-slate-300'" 
                               class="flex flex-col items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                            <input type="radio" x-model="form.role" value="teacher" class="sr-only">
                            <div class="w-10 h-10 mb-2 rounded-full flex items-center justify-center" :class="form.role === 'teacher' ? 'bg-brand-primary text-white' : 'bg-slate-100 text-slate-400'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            </div>
                            <span class="text-sm font-semibold" :class="form.role === 'teacher' ? 'text-brand-primary' : 'text-slate-700'">Teacher</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                        <input id="name" x-model="form.name" type="text" required 
                            class="appearance-none block w-full px-4 py-3 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary sm:text-sm transition-all">
                    </div>
                    
                    <div class="sm:col-span-2">
                        <label for="reg-email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                        <input id="reg-email" x-model="form.email" type="email" required 
                            class="appearance-none block w-full px-4 py-3 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary sm:text-sm transition-all">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="reg-password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <input id="reg-password" x-model="form.password" type="password" required 
                            class="appearance-none block w-full px-4 py-3 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary sm:text-sm transition-all">
                    </div>
                </div>

                <!-- Interests Selection (Student only) -->
                <div x-show="form.role === 'student'" x-transition x-cloak class="pt-4 border-t border-slate-100">
                    <span class="block text-sm font-medium text-slate-700 mb-3">What are you interested in?</span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="interest in allInterests" :key="interest.id">
                            <button type="button" 
                                    @click="toggleInterest(interest.id)"
                                    :class="form.interests.includes(interest.id) ? 'bg-brand-primary text-white border-brand-primary' : 'bg-slate-100 text-slate-600 border-transparent hover:bg-slate-200'"
                                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition-all"
                                    x-text="interest.name">
                            </button>
                        </template>
                    </div>
                    <div x-show="allInterests.length === 0" class="text-xs text-slate-400 italic">No interests loaded.</div>
                </div>
            </div>

            <div x-show="error" x-cloak class="p-3 rounded-lg bg-red-50 border border-red-100 text-red-700 text-sm">
                <span x-text="error"></span>
            </div>

            <div>
                <button type="submit" :disabled="loading" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-brand-primary hover:bg-brand-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary transition-all disabled:opacity-70 shadow-lg shadow-brand-primary/20">
                    <span x-text="loading ? 'Creating account...' : 'Create Account'"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function registerForm() {
    return {
        form: {
            name: '',
            email: '',
            password: '',
            role: 'student',
            interests: []
        },
        allInterests: [],
        error: null,
        loading: false,
        
        async init() {
            try {
                const response = await axios.get('/api/interests');
                this.allInterests = response.data;
            } catch (err) {
                console.error('Failed to load interests', err);
            }
        },
        
        toggleInterest(id) {
            if (this.form.interests.includes(id)) {
                this.form.interests = this.form.interests.filter(i => i !== id);
            } else {
                this.form.interests.push(id);
            }
        },
        
        async submit() {
            this.loading = true;
            this.error = null;
            
            try {
                const response = await axios.post('/api/register', this.form);
                // After registration, login automatically or redirect to login
                const loginResponse = await axios.post('/api/login', {
                    email: this.form.email,
                    password: this.form.password
                });
                
                const { access_token, user } = loginResponse.data;
                Alpine.store('auth').setUser(user, access_token);
                
                window.location.href = user.role === 'teacher' ? '/teacher/dashboard' : '/dashboard';
            } catch (err) {
                this.error = err.response?.data?.message || 'Registration failed. Please check your details.';
                if (err.response?.data?.errors) {
                    this.error = Object.values(err.response.data.errors).flat().join(' ');
                }
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection
