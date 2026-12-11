const AuthService = {

    async login(data) {
        const response = await RestClient.post(
            "/auth/login",
            data
        );

        this.saveSession(response);

        return response;
    },

    async register(data) {
        const response = await RestClient.post(
            "/auth/register",
            data
        );

        this.saveSession(response);

        return response;
    },

    saveSession(response) {
        sessionStorage.setItem(
            "token",
            response.token
        );

        sessionStorage.setItem(
            "user",
            JSON.stringify(response.user)
        );
    },

    getToken() {
        return sessionStorage.getItem("token");
    },

    getUser() {
        return JSON.parse(
            sessionStorage.getItem("user") || "null"
        );
    },

    isLoggedIn() {
        return Boolean(this.getToken());
    },

    isAdmin() {
        const user = this.getUser();

        return user !== null && user.role === "ADMIN";
    },

    async getProfile() {
        return RestClient.get("/auth/me");
    },

    logout() {
        sessionStorage.removeItem("token");
        sessionStorage.removeItem("user");

        window.location.hash = "#login";
    }

};