const ApiConfig = {

    // Local development: frontend on port 5500, backend on port 8000.
    // Production: both are served from the same domain, API under /api.

    BASE_URL: window.location.port === "5500"
        ? "http://localhost:8000"
        : "/api"
};