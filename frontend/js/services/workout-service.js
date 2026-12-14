const WorkoutService = {

    // GET ALL WORKOUTS
    async getAll() {

        return RestClient.get("/workouts");
    },

    // GET WORKOUT BY ID
    async getById(id) {

        return RestClient.get(`/workouts/${id}`);
    },

    // GET WORKOUTS BY USER
    async getByUser(userId) {

        return RestClient.get(`/workouts/user/${userId}`);
    },

    // CREATE WORKOUT
    async create(data) {

        return RestClient.post("/workouts", data);
    },

    // UPDATE WORKOUT
    async update(id, data) {

        return RestClient.put(`/workouts/${id}`, data);
    },

    // DELETE WORKOUT
    async delete(id) {

        return RestClient.delete(`/workouts/${id}`);
    }
};