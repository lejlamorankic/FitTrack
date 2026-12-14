const ProfileService = {

    async getProfile() {

        return AuthService.getProfile();
    },

    async updateProfile(userId, data) {

        return RestClient.put(
            `/users/${userId}`,
            data
        );
    }
};