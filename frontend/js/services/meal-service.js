const MealService = {

    // GET ALL MEALS

    async getAll() {

        return RestClient.get("/meals");
    },

    // GET MEAL BY ID

    async getById(id) {

        return RestClient.get(`/meals/${id}`);
    },

    // GET MEALS BY USER

    async getByUser(userId) {

        return RestClient.get(`/meals/user/${userId}`);
    },

    // CREATE MEAL

    async create(data) {

        return RestClient.post("/meals", data);
    },

    // UPDATE MEAL

    async update(id, data) {

        return RestClient.put(`/meals/${id}`, data);
    },

    // DELETE MEAL

    async delete(id) {

        return RestClient.delete(`/meals/${id}`);
    }
};