const ProgressService = {

    // GET ALL PROGRESS RECORDS

    async getAll() {

        return RestClient.get("/progress");
    },


    // GET PROGRESS RECORD BY ID

    async getById(id) {

        return RestClient.get(`/progress/${id}`);
    },


    // GET PROGRESS RECORDS BY USER

    async getByUser(userId) {

        return RestClient.get(
            `/progress/user/${userId}`
        );
    },


    // CREATE PROGRESS RECORD

    async create(data) {

        return RestClient.post("/progress", data);
    },


    // UPDATE PROGRESS RECORD

    async update(id, data) {

        return RestClient.put(`/progress/${id}`, data);
    },


    // DELETE PROGRESS RECORD

    async delete(id) {

        return RestClient.delete(`/progress/${id}`);
    }
};