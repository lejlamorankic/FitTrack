const pages = [
    "dashboard",
    "exercises",
    "workouts",
    "meals",
    "hydration",
    "progress",
    "motivation",
    "profile",
    "users",
    "login",
    "register"
];

const publicPages = ["login", "register"];


// =====================================
// DYNAMIC NAVIGATION
// =====================================

function updateNavigation() {

    const loggedIn = AuthService.isLoggedIn();

    const usersNavLink =
        document.getElementById("usersNavLink");

    if (usersNavLink) {

        usersNavLink.classList.toggle(
            "d-none",
            !loggedIn || !AuthService.isAdmin()
        );
    }

    document.querySelectorAll(
        'a[href="#login"]:not(#logoutButton), a[href="#register"]'
    ).forEach(link => {
        link.classList.toggle("d-none", loggedIn);
    });

    document.querySelectorAll(
        'a[href="#profile"]'
    ).forEach(link => {
        link.classList.toggle("d-none", !loggedIn);
    });

    const logoutButton =
        document.getElementById("logoutButton");

    if (logoutButton) {
        logoutButton.classList.toggle("d-none", !loggedIn);
    }
}


// =====================================
// SPA NAVIGATION
// =====================================

async function loadPage() {

    updateNavigation();

    const page =
        window.location.hash.substring(1) || "dashboard";

    const container =
        document.getElementById("app-content");

    if (!container) {
        return;
    }

    // Protect private pages

    if (
        !publicPages.includes(page) &&
        !AuthService.isLoggedIn()
    ) {
        window.location.hash = "#login";
        return;
    }

    // Protect admin-only page

    if (page === "users" && !AuthService.isAdmin()) {

        container.innerHTML = `
            <div class="alert alert-danger">
                You do not have permission to access this page.
            </div>
        `;

        return;
    }

    // Prevent logged-in users from opening login/register

    if (
        publicPages.includes(page) &&
        AuthService.isLoggedIn()
    ) {
        window.location.hash = "#dashboard";
        return;
    }

    if (!pages.includes(page)) {

        container.innerHTML =
            "<h2>404 - Page Not Found</h2>";

        return;
    }

    try {

        const html = await ViewService.load(page);

        const currentPage =
            window.location.hash.substring(1) || "dashboard";

        if (currentPage !== page) {
            return;
        }

        container.innerHTML = html;

        if (page === "login") {
            AuthController.initLogin();
        }

        if (page === "register") {
            AuthController.initRegister();
        }

        if (page === "profile") {
            await ProfileController.init();
        }

        if (page === "users") {
            await UserController.init();
        }

        if (page === "exercises") {
            await ExerciseController.init();
        }

        if (page === "workouts") {
            await WorkoutController.init();
        }

        if (page === "meals") {
            await MealController.init();
        }

        if (page === "hydration") {
            await HydrationController.init();
        }

        if (page === "progress") {
            await ProgressController.init();
        }

        if (page === "motivation") {
            await MotivationController.init();
        }

        if (page === "dashboard") {
            await DashboardController.init();
        }

        // Highlight active sidebar link

        document.querySelectorAll(
            ".sb-sidenav .nav-link"
        ).forEach(link => {

            link.classList.toggle(
                "active",
                link.getAttribute("href") === `#${page}`
            );

        });

    } catch (error) {

        const currentPage =
            window.location.hash.substring(1) || "dashboard";

        if (currentPage === page) {

            container.innerHTML = `
                <div class="alert alert-warning">
                    This page is not available yet.
                </div>
            `;
        }

        console.error(error);
    }
}

window.addEventListener(
    "hashchange",
    loadPage
);

window.addEventListener(
    "DOMContentLoaded",
    () => {
        AuthController.initLogout();
        loadPage();
    }
);