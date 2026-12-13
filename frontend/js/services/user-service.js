const UserService = {

    async getAll() {
        return RestClient.get("/users");
    },

    async getById(id) {
        return RestClient.get(`/users/${id}`);
    },

    async create(data) {
        return RestClient.post("/users", data);
    },

    async update(id, data) {
        return RestClient.put(`/users/${id}`, data);
    },

    async delete(id) {
        return RestClient.delete(`/users/${id}`);
    }

};