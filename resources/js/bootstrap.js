import axios from 'axios';
import Alpine from 'alpinejs';

window.axios = axios;
window.Alpine = Alpine;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Global Auth State
Alpine.store('auth', {
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
    
    setUser(user, token) {
        this.user = user;
        this.token = token;
        localStorage.setItem('user', JSON.stringify(user));
        localStorage.setItem('token', token);
        window.axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    },
    
    logout() {
        this.user = null;
        this.token = null;
        localStorage.removeItem('user');
        localStorage.removeItem('token');
        delete window.axios.defaults.headers.common['Authorization'];
    },
    
    isLoggedIn() {
        return !!this.token;
    },
    
    check() {
        if (this.token) {
            window.axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
        }
    }
});

Alpine.store('auth').check();
Alpine.start();
