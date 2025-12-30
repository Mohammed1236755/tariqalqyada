import axios from 'axios';

const currentLang = document.documentElement.lang || 'ar';

// Create an Axios instance
const apiClient = axios.create({
    // Adjust the baseURL if needed
    baseURL: '/api', // Example API base URL
    withCredentials: true, // Send cookies with requests
});

// Automatically retrieve CSRF token and set it in headers
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    apiClient.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
} else {
    console.error('CSRF token not found in meta tag. Ensure the token is included in your HTML.');
}

// Add the X-Requested-With header to identify requests as AJAX
apiClient.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';


apiClient.defaults.headers.common['Accept-Language'] = currentLang;

// Optionally set Axios globally for convenience
// window.axios = apiClient;

export default apiClient;
