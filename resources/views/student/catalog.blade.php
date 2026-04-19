@extends('layouts.app')

@section('title', 'Browse Courses - EduFlow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="courseCatalog()">
    <div class="mb-10 text-center max-w-2xl mx-auto">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight sm:text-5xl">Explore Knowledge</h1>
        <p class="mt-4 text-lg text-slate-500">Discover hand-picked courses from top industry experts.</p>
        
        <div class="mt-8 flex rounded-full bg-white shadow-xl ring-1 ring-slate-200 p-2 border border-slate-100 max-w-lg mx-auto">
            <input type="text" x-model="search" placeholder="What do you want to learn today?" 
                class="flex-1 border-none focus:ring-0 px-4 py-2 rounded-full text-slate-900 placeholder-slate-400">
            <button class="bg-brand-primary text-white p-2 rounded-full hover:bg-brand-primary/90 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </button>
        </div>
    </div>

    <!-- Filters & Results -->
    <div class="flex flex-col lg:flex-row gap-10">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 space-y-8">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Interests</h3>
                <div class="space-y-2">
                    <template x-for="interest in allInterests" :key="interest.id">
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input type="checkbox" :value="interest.id" x-model="selectedInterests" 
                                class="w-4 h-4 rounded border-slate-300 text-brand-primary focus:ring-brand-primary/20">
                            <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors" x-text="interest.name"></span>
                        </label>
                    </template>
                </div>
            </div>
        </aside>

        <!-- Course Grid -->
        <div class="flex-1">
            <div x-show="loading" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                 <template x-for="i in 6">
                    <div class="bg-white rounded-2xl p-4 border border-slate-100 animate-pulse">
                        <div class="h-48 bg-slate-50 rounded-xl mb-4"></div>
                        <div class="h-6 bg-slate-50 rounded w-3/4 mb-3"></div>
                        <div class="h-4 bg-slate-50 rounded w-1/2"></div>
                    </div>
                </template>
            </div>

            <div x-show="!loading && filteredCourses.length > 0" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                <template x-for="course in filteredCourses" :key="course.id">
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="h-48 bg-slate-100 relative overflow-hidden">
                            <img :src="'https://api.dicebear.com/7.x/abstract/svg?seed=' + course.id" class="w-full h-full object-cover">
                            <div class="absolute top-4 right-4">
                                <button @click="toggleWishlist(course.id)" 
                                    class="p-2 rounded-full bg-white/90 shadow-sm hover:bg-white text-slate-400 hover:text-red-500 transition-colors"
                                    :class="wishlist.includes(course.id) ? 'text-red-500' : ''">
                                    <svg class="w-5 h-5" :fill="wishlist.includes(course.id) ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 mb-2 truncate" x-text="course.title"></h4>
                            <div class="flex items-center gap-2 mb-4">
                                <span class="text-xs font-semibold text-slate-500" x-text="course.teacher?.name"></span>
                            </div>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                                <div class="flex flex-col">
                                    <span class="text-xs text-slate-400 font-medium">Full Course</span>
                                    <span class="text-xl font-bold text-slate-900">$49.00</span>
                                </div>
                                <button @click="enroll(course)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-bold rounded-lg text-white bg-brand-primary hover:bg-brand-primary/90 transition-all shadow-md shadow-brand-primary/10">
                                    Enroll Now
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="!loading && filteredCourses.length === 0" class="text-center py-20 bg-white border border-slate-100 rounded-3xl">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">No courses found</h3>
                <p class="text-slate-500 mt-2">Try adjusting your search or filters to find what you're looking for.</p>
                <button @click="search = ''; selectedInterests = []" class="mt-6 text-brand-primary font-semibold hover:underline">Clear all filters</button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div x-show="showCheckoutModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" 
         x-cloak>
        <div @click.away="showCheckoutModal = false" class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl overflow-hidden border border-slate-200">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-900">Secure Checkout</h3>
                <button @click="showCheckoutModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="mb-6 bg-slate-50 p-4 rounded-2xl flex items-center gap-4 border border-slate-100">
                <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm">
                     <img :src="'https://api.dicebear.com/7.x/abstract/svg?seed=' + selectedCourse?.id" class="w-10 h-10 object-cover rounded">
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Enrolling in</p>
                    <p class="text-sm font-bold text-slate-900" x-text="selectedCourse?.title"></p>
                </div>
                <div class="ml-auto text-right">
                    <p class="text-lg font-black text-brand-primary">$49.00</p>
                </div>
            </div>

            <form @submit.prevent="confirmPayment" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Credit or Debit Card</label>
                    <div id="card-element" class="px-4 py-3 rounded-xl border border-slate-200 bg-white focus-within:ring-2 focus-within:ring-brand-primary/20 transition-all shadow-sm">
                        <!-- Stripe Element will be mounted here -->
                    </div>
                    <div x-show="paymentError" class="mt-2 text-xs text-red-500 font-medium" x-text="paymentError"></div>
                </div>

                <button type="submit" :disabled="paymentLoading" 
                    class="group relative w-full flex justify-center items-center py-4 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-brand-primary hover:bg-brand-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary transition-all disabled:opacity-70 shadow-lg shadow-brand-primary/20">
                    <div x-show="paymentLoading" class="mr-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </div>
                    <span x-text="paymentLoading ? 'Processing...' : 'Pay $49.00 Now'"></span>
                </button>
                <p class="text-[10px] text-center text-slate-400">Secure payment powered by Stripe. Your data is encrypted and safe.</p>
            </form>
        </div>
    </div>
</div>

<script>
function courseCatalog() {
    return {
        courses: [],
        allInterests: [],
        selectedInterests: [],
        search: '',
        wishlist: [],
        loading: true,
        debounceTimer: null,
        
        // Stripe related
        showCheckoutModal: false,
        stripe: null,
        elements: null,
        cardElement: null,
        selectedCourse: null,
        paymentLoading: false,
        paymentError: null,
        
        async init() {
            try {
                // Initialize Stripe
                const stripeKey = document.querySelector('meta[name="stripe-key"]').content;
                this.stripe = Stripe(stripeKey);
                this.elements = this.stripe.elements();
                this.cardElement = this.elements.create('card', {
                    style: {
                        base: {
                            fontSize: '16px',
                            color: '#1e293b',
                            fontFamily: 'Instrument Sans, sans-serif',
                            '::placeholder': { color: '#94a3b8' },
                        }
                    }
                });

                // Fetch interests once
                const interestsRes = await axios.get('/api/interests');
                this.allInterests = interestsRes.data;
                
                // Initial fetch
                await this.fetchCourses();
                
                // Fetch user wishlist if logged in
                if (Alpine.store('auth').isLoggedIn()) {
                    const wishlistRes = await axios.get('/api/student/wishlist');
                    this.wishlist = wishlistRes.data.map(c => c.id);
                }

                // Add watchers for filters
                this.$watch('selectedInterests', () => this.fetchCourses());
                this.$watch('search', () => {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => this.fetchCourses(), 300);
                });
            } catch (err) {
                console.error('Data loading failed', err);
            }
        },

        async fetchCourses() {
            this.loading = true;
            try {
                const params = new URLSearchParams();
                if (this.search) params.append('search', this.search);
                this.selectedInterests.forEach(id => params.append('interests[]', id));

                const response = await axios.get(`/api/courses?${params.toString()}`);
                this.courses = response.data;
            } catch (err) {
                console.error('Failed to fetch courses', err);
            } finally {
                this.loading = false;
            }
        },
        
        get filteredCourses() {
            return this.courses; // Now courses are already filtered from backend
        },
        
        async toggleWishlist(courseId) {
            if (!Alpine.store('auth').isLoggedIn()) {
                window.location.href = '/login';
                return;
            }
            
            try {
                if (this.wishlist.includes(courseId)) {
                    await axios.delete(`/api/student/wishlist/${courseId}`);
                    this.wishlist = this.wishlist.filter(id => id !== courseId);
                } else {
                    await axios.post('/api/student/wishlist', { course_id: courseId });
                    this.wishlist.push(courseId);
                }
            } catch (err) {
                console.error('Wishlist action failed', err);
            }
        },
        
        async enroll(course) {
            if (!Alpine.store('auth').isLoggedIn()) {
                window.location.href = '/login';
                return;
            }
            
            this.selectedCourse = course;
            this.showCheckoutModal = true;
            this.paymentError = null;
            
            // Wait for modal to render and mount card element
            this.$nextTick(() => {
                this.cardElement.mount('#card-element');
            });
        },

        async confirmPayment() {
            this.paymentLoading = true;
            this.paymentError = null;

            try {
                // 1. Create Payment Intent on our backend
                const { data } = await axios.post('/api/payment-intent', { 
                    course_id: this.selectedCourse.id 
                });

                // 2. Confirm payment with Stripe
                const result = await this.stripe.confirmCardPayment(data.client_secret, {
                    payment_method: {
                        card: this.cardElement,
                        billing_details: {
                            name: Alpine.store('auth').user.name,
                            email: Alpine.store('auth').user.email,
                        },
                    },
                });

                if (result.error) {
                    this.paymentError = result.error.message;
                } else {
                    if (result.paymentIntent.status === 'succeeded') {
                        alert('Payment successful! You are now enrolled.');
                        this.showCheckoutModal = false;
                        window.location.href = '/dashboard';
                    }
                }
            } catch (err) {
                this.paymentError = err.response?.data?.message || 'Payment failed. Please try again.';
                console.error(err);
            } finally {
                this.paymentLoading = false;
            }
        }
    }
}
</script>

@endsection
