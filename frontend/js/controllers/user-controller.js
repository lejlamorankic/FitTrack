const UserController = {

    // INITIALIZATION

    async init() {

        if (!AuthService.isAdmin()) {
            window.location.hash = "#dashboard";
            return;
        }

        const form = document.getElementById("userForm");

        document.getElementById("addUserButton")
            .addEventListener("click", () => this.prepareAdd());

        form.addEventListener("submit", event => this.save(event));

        await this.load();
    },


    // LOAD USERS

    async load() {

        const tbody = document.getElementById("usersTableBody");

        if (!tbody || !AuthService.isAdmin()) return;

        try {

            const users = await UserService.getAll();

            if (!tbody.isConnected) return;

            this.render(tbody, users);

        } catch (error) {

            if (!tbody.isConnected) return;

            tbody.replaceChildren();

            const cell = tbody.insertRow().insertCell();

            cell.colSpan = 5;
            cell.className = "text-center";
            cell.textContent = "Unable to load users.";

            this.showMessage(error.message, "danger");
        }
    },


    // RENDER USERS TABLE

    render(tbody, users) {

        tbody.replaceChildren();

        if (users.length === 0) {

            const cell = tbody.insertRow().insertCell();

            cell.colSpan = 5;
            cell.className = "text-center";
            cell.textContent = "No users found.";

            return;
        }

        const currentUser = AuthService.getUser();

        users.forEach(user => {

            const row = tbody.insertRow();

            [
                user.user_id,
                user.name,
                user.email,
                user.role
            ].forEach(value => {

                row.insertCell().textContent = value;

            });

            const actions = row.insertCell();

            // EDIT BUTTON

            const editButton = document.createElement("button");

            editButton.type = "button";
            editButton.className = "btn btn-warning btn-sm me-2";
            editButton.textContent = "Edit";

            editButton.addEventListener("click", async () => {

                editButton.disabled = true;

                try {

                    await this.prepareEdit(user.user_id);

                } finally {

                    editButton.disabled = false;
                }
            });

            // DELETE BUTTON

            const deleteButton = document.createElement("button");

            deleteButton.type = "button";
            deleteButton.className = "btn btn-danger btn-sm";
            deleteButton.textContent = "Delete";

            if (
                Number(user.user_id) ===
                Number(currentUser?.user_id)
            ) {

                deleteButton.disabled = true;

                deleteButton.title =
                    "You cannot delete your own account here.";
            }

            deleteButton.addEventListener("click", () =>
                this.remove(user.user_id, deleteButton)
            );

            actions.append(editButton, deleteButton);
        });
    },


    // PREPARE ADD USER

    prepareAdd() {

        if (!AuthService.isAdmin()) return;

        const form = document.getElementById("userForm");

        form.reset();

        document.getElementById("managedUserId")
            .value = "";

        document.getElementById("userModalTitle")
            .textContent = "Add New User";

        document.getElementById("managedUserRole")
            .value = "USER";

        document.getElementById("userPasswordGroup")
            .classList.remove("d-none");

        const password = document.getElementById(
            "managedUserPassword"
        );

        password.disabled = false;
        password.required = true;

        this.clearMessage("userFormMessage");

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("userModal")
        ).show();
    },


    // PREPARE EDIT USER

    async prepareEdit(id) {

        if (!AuthService.isAdmin()) return;

        const form = document.getElementById("userForm");

        try {

            const user = await UserService.getById(id);

            if (!form.isConnected) return;

            form.reset();

            document.getElementById("managedUserId")
                .value = user.user_id;

            document.getElementById("managedUserName")
                .value = user.name;

            document.getElementById("managedUserEmail")
                .value = user.email;

            document.getElementById("managedUserRole")
                .value = user.role;

            document.getElementById("userModalTitle")
                .textContent = "Edit User";

            document.getElementById("userPasswordGroup")
                .classList.add("d-none");

            const password = document.getElementById(
                "managedUserPassword"
            );

            password.required = false;
            password.disabled = true;

            this.clearMessage("userFormMessage");

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("userModal")
            ).show();

        } catch (error) {

            if (form.isConnected) {

                this.showMessage(
                    error.message,
                    "danger"
                );
            }
        }
    },


    // CREATE / UPDATE USER

    async save(event) {

        event.preventDefault();

        if (!AuthService.isAdmin()) return;

        const form = event.target;

        const button = document.querySelector(
            'button[type="submit"][form="userForm"]'
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "managedUserId"
        ).value;

        const name = document.getElementById(
            "managedUserName"
        ).value.trim();

        const emailInput = document.getElementById(
            "managedUserEmail"
        );

        const data = {
            name: name,
            email: emailInput.value.trim()
        };

        this.clearMessage("userFormMessage");

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            validateAccountName(name);

            validateAccountEmail(emailInput);

            if (
                id &&
                (
                    !Number.isSafeInteger(Number(id)) ||
                    Number(id) < 1
                )
            ) {
                throw new Error("Invalid user ID.");
            }

            // UPDATE EXISTING USER

            if (id) {

                await UserService.update(id, data);

                const currentUser = AuthService.getUser();

                if (
                    Number(id) ===
                    Number(currentUser?.user_id)
                ) {

                    sessionStorage.setItem(
                        "user",
                        JSON.stringify({
                            ...currentUser,
                            ...data
                        })
                    );
                }

            } else {

                // CREATE NEW USER

                data.password = document.getElementById(
                    "managedUserPassword"
                ).value;

                validateAccountPassword(
                    data.password,
                    8
                );

                await UserService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("userModal")
            ).hide();

            this.showMessage(

                id
                    ? "User updated successfully."
                    : "User created successfully.",

                "success"
            );

            await this.load();

        } catch (error) {

            if (form.isConnected) {

                this.showMessage(
                    error.message,
                    "danger",
                    "userFormMessage"
                );
            }

        } finally {

            button.disabled = false;
        }
    },


    // DELETE USER

    async remove(id, button) {

        if (!AuthService.isAdmin() || button.disabled) return;

        const currentUser = AuthService.getUser();

        if (
            Number(id) ===
            Number(currentUser?.user_id)
        ) return;

        if (!confirm(
            "Delete this user and all their associated fitness records?"
        )) return;

        button.disabled = true;

        try {

            await UserService.delete(id);

            if (!button.isConnected) return;

            this.showMessage(
                "User deleted successfully.",
                "success"
            );

            await this.load();

        } catch (error) {

            if (button.isConnected) {

                this.showMessage(
                    error.message,
                    "danger"
                );
            }

        } finally {

            button.disabled = false;
        }
    },


    // DISPLAY MESSAGES

    showMessage(message, type, id = "userMessage") {

        const element = document.getElementById(id);

        if (!element) return;

        element.className = "alert alert-" + type;
        element.textContent = message;
    },


    // CLEAR MESSAGES

    clearMessage(id) {

        const element = document.getElementById(id);

        if (!element) return;

        element.className = "";
        element.textContent = "";
    }

};