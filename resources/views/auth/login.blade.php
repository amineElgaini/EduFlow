@extends('layouts.app')

@section('title', 'Login - EduFlow')

@section('content')
<div class="flex min-h-[calc(100vh-16rem)] items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50" x-data="loginForm()">
    <div class="w-full max-w-md space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-slate-100">
        <div>
            <div class="mx-auto h-12 w-12 bg-brand-primary rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg ring-4 ring-brand-primary/10">E</div>
            <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-slate-900">Welcome Back</h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Don't have an account?
                <a href="/register" class="font-medium text-brand-primary hover:text-brand-primary/80 transition-colors">Start your learning journey today</a>
            </p>
        </div>
        
        <form class="mt-8 space-y-6" @submit.prevent="submit">
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                    <input id="email" x-model="form.email" name="email" type="email" autocomplete="email" required 
                        class="appearance-none block w-full px-4 py-3 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary sm:text-sm transition-all shadow-sm" 
                        placeholder="you@example.com">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" x-model="form.password" name="password" type="password" autocomplete="current-password" required 
                        class="appearance-none block w-full px-4 py-3 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary sm:text-sm transition-all shadow-sm" 
                        placeholder="••••••••">
                </div>
            </div>

            <div x-show="error" x-cloak class="p-3 rounded-lg bg-red-50 border border-red-100 flex items-center gap-3 text-red-700 text-sm animate-in fade-in slide-in-from-top-2">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                <span x-text="error"></span>
            </div>

            <div>
                <button type="submit" :disabled="loading" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-brand-primary hover:bg-brand-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary transition-all disabled:opacity-70 disabled:cursor-not-allowed shadow-lg shadow-brand-primary/20">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3" x-show="loading">
                        <svg class="animate-spin h-5 w-5 text-white/40" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </span>
                    <span x-text="loading ? 'Signing in...' : 'Sign in'"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function loginForm() {
    return {
        form: {
            email: '',
            password: ''
        },
        error: null,
        loading: false,
        
        async submit() {
            this.loading = true;
            this.error = null;
            
            try {
                const response = await axios.post('/api/login', this.form);
                const { access_token, user } = response.data;
                
                Alpine.store('auth').setUser(user, access_token);
                
                // Redirect based on role
                if (user.role === 'teacher') {
                    window.location.href = '/teacher/dashboard';
                } else {
                    window.location.href = '/dashboard';
                }
            } catch (err) {
                this.error = err.response?.data?.error || 'Invalid credentials. Please try again.';
                console.error(err);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection
