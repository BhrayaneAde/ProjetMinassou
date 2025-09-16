import axios from "axios";

// Configuration API URL - éviter la double /api/api
const apiUrl = import.meta.env.VITE_API_URL;
const origin = typeof window !== 'undefined' ? window.location.origin : '';

let baseURL;
if (apiUrl) {
    // Si VITE_API_URL est défini, l'utiliser tel quel (doit déjà contenir /api)
    baseURL = apiUrl.replace(/\/$/, '');
} else {
    // Sinon, utiliser l'origine + /api
    baseURL = `${origin}/api`;
}

const axiosInstance = axios.create({
    baseURL
});

export default axiosInstance
