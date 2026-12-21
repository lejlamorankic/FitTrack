const ProfileController = {

    // INITIALIZATION

    async init() {

        document.getElementById("profileForm")
            .addEventListener("submit", event => this.save(event));

        await this.load();
    },


    // LOAD PROFILE

    async load() {

        const form = document.getElementById("profileForm");

        if (!form) return false;

        const button = form.querySelector(
            'button[type="submit"]'
        );

        button.disabled = true;

        try {

            const user = await ProfileService.getProfile();

            if (!form.isConnected) return false;

            this.render(user);

            sessionStorage.setItem(
                "user",
                JSON.stringify(user)
            );

            button.disabled = false;

            return true;

        } catch (error) {

            if (form.isConnected) {
                this.showMessage(error.message, "danger");
            }

            return false;
        }
    },


    // RENDER PROFILE

    render(user) {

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
    },


    // UPDATE PROFILE

    async save(event) {

        event.preventDefault();

        const form = event.target;

        if (!form.reportValidity()) return;

        const button = form.querySelector(
            'button[type="submit"]'
        );

        button.disabled = true;

        try {

            const user = AuthService.getUser();

            if (!user) {
                throw new Error("Please log in again.");
            }

            const name =
                document.getElementById("profileName").value.trim();

            const emailInput =
                document.getElementById("profileEmail");

            validateAccountName(name);

            validateAccountEmail(emailInput);

            await ProfileService.updateProfile(user.user_id, {
                name: name,
                email: emailInput.value.trim()
            });

            if (!form.isConnected) return;

            if (await this.load()) {

                this.showMessage(
                    "Profile updated successfully.",
                    "success"
                );
            }

        } catch (error) {

            if (form.isConnected) {
                this.showMessage(error.message, "danger");
            }

            button.disabled = false;
        }
    },


    // DISPLAY MESSAGES

    showMessage(text, type) {

        const message =
            document.getElementById("profileMessage");

        if (!message) return;

        message.className = `alert alert-${type}`;
        message.textContent = text;
    }
};