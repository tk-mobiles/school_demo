(function (window) {
    function createAcademicYearApi(options = {}) {
        const csrfToken =
            options.csrfToken ||
            document.querySelector('meta[name="csrf-token"]')?.content ||
            '';

        const routes = {
            index: (options.indexUrl || '/api/academic-years').replace(/\/+$/, ''),
            base: (options.baseUrl || '/api/academic-years').replace(/\/+$/, ''),
        };

        async function request(url, config = {}) {
            const method = (config.method || 'GET').toUpperCase();
            const headers = {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(config.headers || {}),
            };

            if (config.body && !(config.body instanceof FormData)) {
                headers['Content-Type'] = 'application/json';
            }

            if (method !== 'GET' && method !== 'HEAD' && csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }

            const res = await fetch(url, {
                credentials: 'same-origin',
                ...config,
                method,
                headers,
            });

            let payload = {};
            try {
                payload = await res.json();
            } catch (_) {
                payload = {};
            }

            if (!res.ok) {
                const fallbackMessage =
                    res.status === 419
                        ? 'Session expired. Please refresh the page and try again.'
                        : res.statusText || 'Request failed';

                const error = new Error(payload.message || fallbackMessage);
                error.status = res.status;
                error.errors = payload.errors || null;
                error.payload = payload;
                throw error;
            }

            return payload;
        }

        return {
            list(search = '') {
                const url = new URL(routes.index, window.location.origin);
                const trimmed = String(search ?? '').trim();
                if (trimmed) {
                    url.searchParams.set('search', trimmed);
                }
                return request(url.toString(), { method: 'GET' });
            },

            show(id) {
                return request(`${routes.base}/${encodeURIComponent(id)}`, { method: 'GET' });
            },

            create(data) {
                return request(routes.base, {
                    method: 'POST',
                    body: JSON.stringify(data),
                });
            },

            update(id, data) {
                return request(`${routes.base}/${encodeURIComponent(id)}`, {
                    method: 'PUT',
                    body: JSON.stringify(data),
                });
            },

            destroy(id) {
                return request(`${routes.base}/${encodeURIComponent(id)}`, {
                    method: 'DELETE',
                });
            },
        };
    }

    window.createAcademicYearApi = createAcademicYearApi;
})(window);
