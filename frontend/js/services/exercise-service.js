const ExerciseService = {

    // GET ALL EXERCISES
    async getAll() {

        return RestClient.get("/exercises");
    },

    // GET EXERCISE BY ID
    async getById(id) {

        return RestClient.get(`/exercises/${id}`);
    },

    // FILTER BY MUSCLE GROUP
    async getByMuscleGroup(muscleGroup) {

        return RestClient.get(
            `/exercises/muscle/${encodeURIComponent(muscleGroup)}`
        );
    },

    // CREATE EXERCISE
    async create(data) {

        return RestClient.post("/exercises", data);
    },

    // UPDATE EXERCISE
    async update(id, data) {

        return RestClient.put(
            `/exercises/${id}`,
            data
        );
    },

    // DELETE EXERCISE
    async delete(id) {

        return RestClient.delete(`/exercises/${id}`);
    }
};