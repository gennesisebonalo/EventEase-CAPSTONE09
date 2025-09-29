// constants/axios.js
import axios from 'axios';

// Adjust this to your Laravel server base URL
// Examples:
//  - Using `php artisan serve`: http://192.168.1.12:8000Remove-Item -Recurse -Force node_modules
//  - Using Apache (XAMPP) with public folder: http://192.168.1.12/eventease_backend/public
const LARAVEL_BASE_URL = 'http://192.168.1.17:8000';

const api = axios.create({
  baseURL: LARAVEL_BASE_URL,
  headers: { 'Content-Type': 'application/json' },
  timeout: 15000,
});

// Simple request logger to help diagnose 404s
api.interceptors.request.use((config) => {
  try {
    // eslint-disable-next-line no-console
    console.log('[API] Request:', `${config.baseURL?.replace(/\/$/, '')}/${String(config.url || '').replace(/^\//, '')}`);
  } catch {}
  return config;
});

export const setAuthToken = (token) => {
  if (token) {
    api.defaults.headers.Authorization = `Bearer ${token}`;
  } else {
    delete api.defaults.headers.Authorization;
  }
};

export default api;
