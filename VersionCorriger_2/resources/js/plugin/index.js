import axios from "axios";

// Prefer an explicit API URL from env; fallback to current origin
const origin = typeof window !== 'undefined' ? window.location.origin : '';
const base = (import.meta.env.VITE_API_URL || origin || '').replace(/\/$/, '');

const axiosInstance = axios.create({
    baseURL: `${base}/api`
});

export default axiosInstance
