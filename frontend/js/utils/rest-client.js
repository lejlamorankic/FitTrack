const RestClient = {

    async request(method, endpoint, data = null) {

        const headers = {
            "Accept": "application/json"
        };

        const token = sessionStorage.getItem("token");

        if (token) {
            headers["Authorization"] = `Bearer ${token}`;
        }

        const options = {
            method: method,
            headers: headers
        };

        if (data !== null) {

            headers["Content-Type"] = "application/json";

            options.body = JSON.stringify(data);
        }

        const response = await fetch(
            ApiConfig.BASE_URL + endpoint,
            options
        );

        // Handle expired or invalid JWT token
        if (
            response.status === 401 &&
            endpoint !== "/auth/login" &&
            endpoint !== "/auth/register"
        ) {

            AuthService.logout();

            throw new Error(
                "Session expired. Please log in again."
            );
        }

        // Handle forbidden access
        if (response.status === 403) {

            throw new Error(
                "You do not have permission to perform this action."
            );
        }

        const result = await response.json();

        if (!response.ok) {

            throw new Error(
                result.error || "Request failed"
            );
        }

        return result;
    },

    get(endpoint) {
        return this.request("GET", endpoint);
    },

    post(endpoint, data) {
        return this.request("POST", endpoint, data);
    },

    put(endpoint, data) {
        return this.request("PUT", endpoint, data);
    },

    delete(endpoint) {
        return this.request("DELETE", endpoint);
    }
};