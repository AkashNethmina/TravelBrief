import axios from "axios"
import router from "./router";

const axiosClient = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL,
    withCredentials: true,
    withXSRFToken: true,
})


axiosClient.interceptors.response.use(response => {
    return response;
}, error => {
    if (error.response && error.response.status === 401) {
        if (error.config && error.config.url !== '/api/user') {
            router.push({name: 'Login'});
        }
    }

    throw error;
})

export default axiosClient