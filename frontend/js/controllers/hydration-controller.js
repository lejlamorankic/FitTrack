const HydrationController = {

    records: [],
    users: [],
    dailyGoal: 2000,


    // INITIALIZATION

    async init() {

        const isAdmin = AuthService.isAdmin();

        document.getElementById("hydrationUserHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("hydrationUserGroup")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("hydrationTableTitle")
            .textContent = isAdmin
                ? "All Users' Water Intake"
                : "My Water Intake History";

        document.getElementById("addWaterButton")
            .addEventListener("click", () => {
                this.prepareAdd();
            });

        document.getElementById("hydrationForm")
            .addEventListener("submit", event => {
                this.save(event);
            });

        await this.load();
    },


    // LOAD DATA

    async load() {

        const table = document.getElementById(
            "hydrationTableBody"
        );

        if (!table) return;

        try {

            const [records, users] = await Promise.all([

                HydrationService.getAll(),

                AuthService.isAdmin()
                    ? UserService.getAll()
                    : Promise.resolve([])
            ]);

            if (!table.isConnected) return;

            this.records = records;
            this.users = users;

            this.populateUsers();
            this.render();
            this.updateStatistics();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // POPULATE USER DROPDOWN

    populateUsers() {

        const select = document.getElementById(
            "hydrationUserId"
        );

        select.replaceChildren(
            new Option("Select user", "")
        );

        this.users.forEach(user => {

            select.add(
                new Option(
                    `${user.name} (${user.email})`,
                    user.user_id
                )
            );
        });
    },


    // RENDER HYDRATION TABLE

    render() {

        const tbody = document.getElementById(
            "hydrationTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (this.records.length === 0) {

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 5 : 4;
            cell.className = "text-center";
            cell.textContent = "No hydration records found.";

            return;
        }

        this.records.forEach(record => {

            const row = tbody.insertRow();

            const values = [record.hydration_id];

            if (isAdmin) {
                values.push(record.user_id);
            }

            values.push(
                record.amount_ml,
                record.date
            );

            values.forEach(value => {

                const cell = row.insertCell();

                cell.textContent = value;
            });

            const actions = row.insertCell();

            const editButton =
                document.createElement("button");

            editButton.type = "button";

            editButton.className =
                "btn btn-warning btn-sm me-2";

            editButton.textContent = "Edit";

            editButton.addEventListener("click", () => {

                this.prepareEdit(record.hydration_id);

            });

            const deleteButton =
                document.createElement("button");

            deleteButton.type = "button";

            deleteButton.className =
                "btn btn-danger btn-sm";

            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", () => {

                this.remove(record.hydration_id);

            });

            actions.append(editButton, deleteButton);
        });
    },


    // LOCAL DATE FORMAT

    formatDate(date) {

        const year = date.getFullYear();

        const month = String(
            date.getMonth() + 1
        ).padStart(2, "0");

        const day = String(
            date.getDate()
        ).padStart(2, "0");

        return `${year}-${month}-${day}`;
    },


    // HYDRATION STATISTICS

    updateStatistics() {

        const today = this.formatDate(new Date());

        const user = AuthService.getUser();

        if (!user) return;

        const todayRecords = this.records.filter(
            record =>
                record.date === today &&
                Number(record.user_id) ===
                Number(user.user_id)
        );

        const consumed = todayRecords.reduce(
            (sum, record) =>
                sum + Number(record.amount_ml),
            0
        );

        const remaining = Math.max(
            0,
            this.dailyGoal - consumed
        );

        const percentage = Math.min(
            100,
            Math.round(
                (consumed / this.dailyGoal) * 100
            )
        );

        document.getElementById("todayWater")
            .textContent = `${consumed} ml`;

        document.getElementById("dailyWaterGoal")
            .textContent = `${this.dailyGoal} ml`;

        document.getElementById("remainingWater")
            .textContent = `${remaining} ml`;

        document.getElementById("consumedWaterText")
            .textContent = `${consumed} ml`;

        document.getElementById("waterGoalText")
            .textContent = `${this.dailyGoal} ml`;

        const progressBar = document.getElementById(
            "hydrationProgressBar"
        );

        progressBar.style.width = `${percentage}%`;

        progressBar.textContent = `${percentage}%`;

        progressBar.setAttribute(
            "aria-valuenow",
            percentage
        );

        progressBar.classList.toggle(
            "bg-success",
            consumed >= this.dailyGoal
        );

        progressBar.classList.toggle(
            "bg-info",
            consumed < this.dailyGoal
        );

        document.getElementById("hydrationProgressText")
            .textContent = consumed >= this.dailyGoal
                ? "Congratulations! Daily goal reached!"
                : `Only ${remaining} ml left to reach your daily goal!`;
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        document.getElementById("hydrationForm")
            .reset();

        document.getElementById("hydrationId")
            .value = "";

        document.getElementById("hydrationModalTitle")
            .textContent = "Add Water Intake";

        document.getElementById("waterDate")
            .value = this.formatDate(new Date());

        const userSelect = document.getElementById(
            "hydrationUserId"
        );

        userSelect.disabled = !AuthService.isAdmin();

        userSelect.required = AuthService.isAdmin();

        const message = document.getElementById(
            "hydrationFormMessage"
        );

        message.className = "";

        message.replaceChildren();
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        const form = document.getElementById(
            "hydrationForm"
        );

        if (!form) return;

        try {

            const record =
                await HydrationService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("hydrationId")
                .value = record.hydration_id;

            document.getElementById("waterAmount")
                .value = record.amount_ml;

            document.getElementById("waterDate")
                .value = record.date;

            const userSelect = document.getElementById(
                "hydrationUserId"
            );

            userSelect.value = record.user_id;

            userSelect.disabled = true;

            document.getElementById("hydrationModalTitle")
                .textContent = "Edit Water Intake";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addWaterModal")
            ).show();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // CREATE OR UPDATE RECORD

    async save(event) {

        event.preventDefault();

        const form = event.target;

        const button = document.getElementById(
            "saveHydrationButton"
        );

        const message = document.getElementById(
            "hydrationFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "hydrationId"
        ).value;

        const data = {

            amount_ml: Number(
                document.getElementById(
                    "waterAmount"
                ).value
            ),

            date: document.getElementById(
                "waterDate"
            ).value
        };

        message.className = "";
        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (
                !Number.isInteger(data.amount_ml) ||
                data.amount_ml < 1 ||
                data.amount_ml > 2147483647
            ) {

                throw new Error(
                    "Water amount must be a positive integer within the allowed range."
                );
            }

            if (!data.date) {

                throw new Error(
                    "Date is required."
                );
            }

            if (
                id &&
                (
                    !Number.isInteger(Number(id)) ||
                    Number(id) < 1 ||
                    Number(id) > 2147483647
                )
            ) {

                throw new Error(
                    "Invalid hydration record ID."
                );
            }

            // UPDATE RECORD

            if (id) {

                await HydrationService.update(id, data);

            } else {

                // CREATE RECORD

                if (AuthService.isAdmin()) {

                    data.user_id = Number(
                        document.getElementById(
                            "hydrationUserId"
                        ).value
                    );

                    if (
                        !Number.isInteger(data.user_id) ||
                        data.user_id < 1 ||
                        data.user_id > 2147483647
                    ) {

                        throw new Error(
                            "Please select a valid user."
                        );
                    }
                }

                await HydrationService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addWaterModal")
            ).hide();

            this.showMessage(

                id
                    ? "Water intake updated successfully."
                    : "Water intake added successfully.",

                "success"
            );

            await this.load();

        } catch (error) {

            message.className = "alert alert-danger";

            message.textContent = error.message;

        } finally {

            button.disabled = false;
        }
    },


    // DELETE RECORD

    async remove(id) {

        if (!confirm(
            "Are you sure you want to delete this record?"
        )) {
            return;
        }

        try {

            await HydrationService.delete(id);

            this.showMessage(
                "Hydration record deleted successfully.",
                "success"
            );

            await this.load();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // DISPLAY MESSAGES

    showMessage(text, type) {

        const message = document.getElementById(
            "hydrationMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};