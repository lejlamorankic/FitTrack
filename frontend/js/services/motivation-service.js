const MotivationService = {

    // GET ALL MOTIVATION RECORDS

    async getAll() {

        return RestClient.get("/motivation");
    },


    // GET MOTIVATION RECORD BY ID

    async getById(id) {

        return RestClient.get(`/motivation/${id}`);
    },


    // GET MOTIVATION RECORDS BY USER

    async getByUser(userId) {

        return RestClient.get(
            `/motivation/user/${userId}`
        );
    },


    // GET RANDOM QUOTE FROM EXTERNAL API

    async getRandomQuote() {

        return RestClient.get("/motivation/random");
    },


    // CREATE MOTIVATION RECORD

    async create(data) {

        return RestClient.post("/motivation", data);
    },


    // UPDATE MOTIVATION RECORD

    async update(id, data) {

        return RestClient.put(`/motivation/${id}`, data);
    },


    // DELETE MOTIVATION RECORD

    async delete(id) {

        return RestClient.delete(`/motivation/${id}`);
    }
};