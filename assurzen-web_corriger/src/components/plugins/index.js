import axios from 'axios';

// Base URL: if VITE_API_BASE_URL is set, use it; otherwise derive from current origin
// This works on localhost:5173, 5174, or any other Vite dev port, and in production.
const envBase = (import.meta.env.VITE_API_BASE_URL || '').trim();
const baseURL = envBase || new URL('/api', window.location.origin).toString();

const axiosInstance = axios.create({
    baseURL
});

// Intercepteur: attache automatiquement le token Bearer si présent
axiosInstance.interceptors.request.use((config) => {
    try {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers = config.headers || {};
            config.headers.Authorization = `Bearer ${token}`;
        }
    } catch {}
    return config;
});

export default axiosInstance