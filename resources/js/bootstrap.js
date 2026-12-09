import axios from 'axios';

/**
 * Same-origin JSON client for /api. Axios sends Laravel's XSRF-TOKEN cookie back as
 * X-XSRF-TOKEN automatically; the session cookie authenticates the request.
 */
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common.Accept = 'application/json';
axios.defaults.withCredentials = true;

window.axios = axios;
