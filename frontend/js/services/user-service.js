const UserService = {

    async getAll() {
        return RestClient.get("/users");
    },

    async getById(id) {
        return RestClient.get(`/users/${id}`);
    }
};