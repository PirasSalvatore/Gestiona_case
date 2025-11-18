import axios from "axios";
import Cookies from 'js-cookie';

/* const axiosClient = axios.create({
    baseURL: "http://localhost:8000", // URL Laravel
    withCredentials: true, // fondamentale per i cookie Sanctum
});

axiosClient.defaults.xsrfCookieName = 'XSRF-TOKEN';
axiosClient.defaults.xsrfHeaderName = 'X-XSRF-TOKEN';
axiosClient.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'; */

const axiosClient = axios.create({
    baseURL: 'http://localhost:8000',
    withCredentials: true,
    xsrfCookieName: 'XSRF-TOKEN',
    xsrfHeaderName: 'X-XSRF-TOKEN',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
});

axiosClient.interceptors.request.use((config) => {
    const xsrfToken = Cookies.get('XSRF-TOKEN')
    if (xsrfToken) {
        config.headers['X-XSRF-TOKEN'] = decodeURIComponent(xsrfToken)
    }
    return config
})

axiosClient.get('/sanctum/csrf-cookie')

export default axiosClient;