const HydrationService = {

    // GET ALL HYDRATION RECORDS

    async getAll() {

        return RestClient.get("/hydration");
    },


    // GET HYDRATION RECORD BY ID

    async getById(id) {

        return RestClient.get(`/hydration/${id}`);
    },


    // GET HYDRATION RECORDS BY USER

    async getByUser(userId) {

        return RestClient.get(
            `/hydration/user/${userId}`
        );
    },


    // CREATE HYDRATION RECORD

    async create(data) {

        return RestClient.post("/hydration", data);
    },


    // UPDATE HYDRATION RECORD

    async update(id, data) {

        return RestClient.put(
            `/hydration/${id}`,
            data
        );
    },


    // DELETE HYDRATION RECORD

    async delete(id) {

        return RestClient.delete(`/hydration/${id}`);
    }
};