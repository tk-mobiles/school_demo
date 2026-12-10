
const RoomAPI = {
    baseUrl: '/api/rooms',

    async request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                ...(options.headers || {})
            }
        });

        const result = await response.json();

        if (!response.ok) {
            const error = new Error(result.message || 'Request failed');
            error.status = response.status;
            error.errors = result.errors || {};
            throw error;
        }

        return result;
    },

    // Get all rooms
    getAll(params = {}) {
        const query = new URLSearchParams(params);
        return this.request(`${this.baseUrl}?${query.toString()}`);
    },

    // Get one room
    getOne(id) {
        return this.request(`${this.baseUrl}/${id}`);
    },

    // Get school classes
    getSchoolClasses(classTypeId, classLevelId) {
        const query = new URLSearchParams({
            class_type_id: classTypeId,
            classlevel_id: classLevelId
        });

        return this.request(
            `${this.baseUrl}/school-classes?${query.toString()}`
        );
    },

    // Create room
    create(data) {
        return this.request(this.baseUrl, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    },

    // Update room
    update(id, data) {
        return this.request(`${this.baseUrl}/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    },

    // Delete room
    delete(id) {
        return this.request(`${this.baseUrl}/${id}`, {
            method: 'DELETE'
        });
    }
};
