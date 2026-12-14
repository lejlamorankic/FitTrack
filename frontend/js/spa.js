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
    if (!publicPages.includes(page) &&
        !AuthService.isLoggedIn()) {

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
    if (publicPages.includes(page) &&
        AuthService.isLoggedIn()) {

        window.location.hash = "#dashboard";
        return;
    }

    if (!pages.includes(page)) {

        container.innerHTML =
            "<h2>404 - Page Not Found</h2>";

        return;
    }

    try {

        const response = await fetch(
            `views/${page}.html`
        );

        if (!response.ok) {
            throw new Error("Page not found");
        }

        const html = await response.text();

        container.innerHTML = html;

        if (page === "profile") {
            await loadProfile();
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

        container.innerHTML = `
            <div class="alert alert-warning">
                This page is not available yet.
            </div>
        `;

        console.error(error);
    }
}

window.addEventListener(
    "hashchange",
    loadPage
);

window.addEventListener(
    "DOMContentLoaded",
    loadPage
);


// =====================================
// AUTHENTICATION FORMS
// =====================================

document.addEventListener("submit", async function (event) {

    const form = event.target;

    if (form.id !== "loginForm" &&
        form.id !== "registerForm") {

        return;
    }

    event.preventDefault();

    const button = form.querySelector(
        'button[type="submit"]'
    );

    button.disabled = true;

    try {

        // LOGIN
        if (form.id === "loginForm") {

            const data = {

                email: document.getElementById(
                    "loginEmail"
                ).value.trim(),

                password: document.getElementById(
                    "loginPassword"
                ).value
            };

            await AuthService.login(data);

            window.location.hash = "#dashboard";
        }

        // REGISTER
        if (form.id === "registerForm") {

            const password = document.getElementById(
                "registerPassword"
            ).value;

            const confirmPassword = document.getElementById(
                "confirmPassword"
            ).value;

            if (password !== confirmPassword) {

                throw new Error(
                    "Passwords do not match!"
                );
            }

            if (password.length < 8) {

                throw new Error(
                    "Password must contain at least 8 characters."
                );
            }

            const data = {

                name: document.getElementById(
                    "registerName"
                ).value.trim(),

                email: document.getElementById(
                    "registerEmail"
                ).value.trim(),

                password: password
            };

            await AuthService.register(data);

            window.location.hash = "#dashboard";
        }

    } catch (error) {

        alert(error.message);

    } finally {

        button.disabled = false;
    }

});


// =====================================
// LOGOUT
// =====================================

document.addEventListener("click", function (event) {

    const logoutButton = event.target.closest(
        "#logoutButton"
    );

    if (logoutButton) {

        event.preventDefault();

        AuthService.logout();
    }

});


// =====================================
// PROFILE MANAGEMENT
// =====================================

async function loadProfile() {

    const form = document.getElementById("profileForm");

    if (!form) return;

    const button = form.querySelector('button[type="submit"]');
    const message = document.getElementById("profileMessage");

    button.disabled = true;

    try {

        const user = await ProfileService.getProfile();

        if (!form.isConnected) return;

        // Profile overview
        document.getElementById("profileDisplayName")
            .textContent = user.name;

        document.getElementById("profileDisplayEmail")
            .textContent = user.email;

        document.getElementById("profileDisplayRole")
            .textContent = user.role;

        document.getElementById("profileDisplayId")
            .textContent = user.user_id;

        // Profile form
        document.getElementById("profileName")
            .value = user.name;

        document.getElementById("profileEmail")
            .value = user.email;

        document.getElementById("profileRole")
            .value = user.role;

        document.getElementById("profileUserId")
            .value = user.user_id;

        sessionStorage.setItem(
            "user",
            JSON.stringify(user)
        );

        button.disabled = false;

    } catch (error) {

        message.className = "alert alert-danger";
        message.textContent = error.message;
    }
}


// =====================================
// UPDATE PROFILE
// =====================================

document.addEventListener("submit", async function (event) {

    if (event.target.id !== "profileForm") {
        return;
    }

    event.preventDefault();

    const form = event.target;

    const button = form.querySelector(
        'button[type="submit"]'
    );

    const message =
        document.getElementById("profileMessage");

    button.disabled = true;

    try {

        const user = AuthService.getUser();

        if (!user) {
            throw new Error("Please log in again.");
        }

        const data = {

            name: document.getElementById(
                "profileName"
            ).value.trim(),

            email: document.getElementById(
                "profileEmail"
            ).value.trim()
        };

        if (!data.name || !data.email) {
            throw new Error("All fields are required.");
        }

        await ProfileService.updateProfile(
            user.user_id,
            data
        );

        if (!form.isConnected) return;

        await loadProfile();

        if (!form.isConnected || button.disabled) return;

        message.className = "alert alert-success";

        message.textContent =
            "Profile updated successfully.";

    } catch (error) {

        message.className = "alert alert-danger";
        message.textContent = error.message;

        button.disabled = false;
    }

});