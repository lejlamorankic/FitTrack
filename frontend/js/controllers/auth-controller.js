const AuthController = {

    initLogin() {
        document.getElementById("loginForm")
            .addEventListener("submit", event => this.login(event));
    },

    initRegister() {
        document.getElementById("registerForm")
            .addEventListener("submit", event => this.register(event));
    },

    initLogout() {
        document.getElementById("logoutButton")
            .addEventListener("click", event => {
                event.preventDefault();
                AuthService.logout();
            });
    },

    async login(event) {
        event.preventDefault();

        await this.submit(event.target, async () => {
            const emailInput = document.getElementById("loginEmail");
            const password = document.getElementById("loginPassword").value;

            validateAccountEmail(emailInput);
            validateAccountPassword(password);

            await AuthService.login({
                email: emailInput.value.trim(),
                password: password
            });
        });
    },

    async register(event) {
        event.preventDefault();

        await this.submit(event.target, async () => {
            const name = document.getElementById("registerName").value.trim();
            const emailInput = document.getElementById("registerEmail");
            const password = document.getElementById("registerPassword").value;
            const confirmPassword =
                document.getElementById("confirmPassword").value;

            validateAccountName(name);
            validateAccountEmail(emailInput);
            validateAccountPassword(password, 8);

            if (password !== confirmPassword) {
                throw new Error("Passwords do not match!");
            }

            await AuthService.register({
                name: name,
                email: emailInput.value.trim(),
                password: password
            });
        });
    },

    // Zajednički dio za obje forme
    async submit(form, action) {
        if (!form.reportValidity()) return;

        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            await action();
            window.location.hash = "#dashboard";
        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
        }
    }
};