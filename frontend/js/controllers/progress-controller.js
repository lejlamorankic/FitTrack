const ProgressController = {

    records: [],
    users: [],
    workouts: [],
    hydration: [],

    weeklyGoal: 5,
    waterGoal: 2000,


    // INITIALIZATION

    async init() {

        const isAdmin = AuthService.isAdmin();

        document.getElementById("progressUserHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("progressUserGroup")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("progressTableTitle")
            .textContent = isAdmin
                ? "All Users' Weight History"
                : "My Weight History";

        document.getElementById("addProgressButton")
            .addEventListener("click", () => {
                this.prepareAdd();
            });

        document.getElementById("progressForm")
            .addEventListener("submit", event => {
                this.save(event);
            });

        await this.load();
    },


    // LOAD DATA

    async load() {

        const table = document.getElementById(
            "progressTableBody"
        );

        if (!table) return;

        try {

            const user = AuthService.getUser();

            const [records, users, workouts, hydration] =
                await Promise.all([

                    ProgressService.getAll(),

                    AuthService.isAdmin()
                        ? UserService.getAll()
                        : Promise.resolve([]),

                    WorkoutService.getByUser(user.user_id),

                    HydrationService.getByUser(user.user_id)
                ]);

            if (!table.isConnected) return;

            this.records = records;
            this.users = users;
            this.workouts = workouts;
            this.hydration = hydration;

            this.populateUsers();
            this.render();
            this.updateStatistics();
            this.updateFitnessGoals();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // POPULATE USER DROPDOWN

    populateUsers() {

        const select = document.getElementById(
            "progressUserId"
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


    // RENDER PROGRESS TABLE

    render() {

        const tbody = document.getElementById(
            "progressTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (this.records.length === 0) {

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 6 : 5;
            cell.className = "text-center";
            cell.textContent = "No progress records found.";

            return;
        }

        const sorted = [...this.records].sort(
            (a, b) =>
                String(b.recorded_at).localeCompare(
                    String(a.recorded_at)
                ) ||
                Number(b.progress_id) - Number(a.progress_id)
        );

        sorted.forEach(record => {

            const row = tbody.insertRow();

            const values = [record.progress_id];

            if (isAdmin) {

                values.push(record.user_id);
            }

            values.push(
                String(record.recorded_at).slice(0, 10),
                record.weight_kg,
                record.notes || "-"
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

                this.prepareEdit(record.progress_id);

            });

            const deleteButton =
                document.createElement("button");

            deleteButton.type = "button";

            deleteButton.className =
                "btn btn-danger btn-sm";

            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", () => {

                this.remove(record.progress_id);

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


    // WEIGHT STATISTICS

    updateStatistics() {

        const user = AuthService.getUser();

        if (!user) return;

        const records = this.records.filter(
            record =>
                Number(record.user_id) ===
                Number(user.user_id)
        ).sort(
            (a, b) =>
                String(a.recorded_at).localeCompare(
                    String(b.recorded_at)
                ) ||
                Number(a.progress_id) - Number(b.progress_id)
        );

        if (records.length === 0) {

            document.getElementById("startingWeight")
                .textContent = "-- kg";

            document.getElementById("currentWeight")
                .textContent = "-- kg";

            document.getElementById("weightChange")
                .textContent = "-- kg";

            document.getElementById("weightProgressText")
                .textContent =
                    "Add weight measurements to track your progress.";

            return;
        }

        const startingWeight = Number(
            records[0].weight_kg
        );

        const currentWeight = Number(
            records[records.length - 1].weight_kg
        );

        const change = Number(
            (currentWeight - startingWeight).toFixed(2)
        );

        document.getElementById("startingWeight")
            .textContent = `${startingWeight} kg`;

        document.getElementById("currentWeight")
            .textContent = `${currentWeight} kg`;

        document.getElementById("weightChange")
            .textContent =
                `${change > 0 ? "+" : ""}${change} kg`;

        let text;

        if (records.length === 1) {

            text = "Your first weight measurement has been recorded.";

        } else if (change > 0) {

            text =
                `Your recorded weight has increased by ${change} kg.`;

        } else if (change < 0) {

            text =
                `Your recorded weight has decreased by ${Math.abs(change)} kg.`;

        } else {

            text = "Your recorded weight has remained unchanged.";
        }

        document.getElementById("weightProgressText")
            .textContent = text;
    },


    // FITNESS GOALS

    updateFitnessGoals() {

        const now = new Date();

        const today = this.formatDate(now);

        const monday = new Date(now);

        monday.setDate(
            now.getDate() -
            ((now.getDay() + 6) % 7)
        );

        const sunday = new Date(monday);

        sunday.setDate(monday.getDate() + 6);

        const start = this.formatDate(monday);
        const end = this.formatDate(sunday);

        // WEEKLY WORKOUTS

        const weeklyWorkouts = this.workouts.filter(
            workout =>
                workout.date >= start &&
                workout.date <= end
        ).length;

        document.getElementById("weeklyWorkoutGoalText")
            .textContent =
                `${weeklyWorkouts} out of ${this.weeklyGoal} workouts completed`;

        this.updateProgressBar(
            "weeklyWorkoutGoalBar",
            weeklyWorkouts,
            this.weeklyGoal
        );

        // DAILY HYDRATION

        const waterConsumed = this.hydration.filter(
            record => record.date === today
        ).reduce(
            (sum, record) =>
                sum + Number(record.amount_ml),
            0
        );

        document.getElementById("dailyHydrationGoalText")
            .textContent =
                `${waterConsumed} ml out of ${this.waterGoal} ml`;

        this.updateProgressBar(
            "dailyHydrationGoalBar",
            waterConsumed,
            this.waterGoal
        );
    },


    // UPDATE PROGRESS BAR

    updateProgressBar(id, value, goal) {

        const percentage = Math.min(
            100,
            Math.round((value / goal) * 100)
        );

        const bar = document.getElementById(id);

        bar.style.width = `${percentage}%`;

        bar.textContent = `${percentage}%`;

        bar.setAttribute(
            "aria-valuenow",
            percentage
        );

        bar.classList.toggle(
            "bg-success",
            value >= goal
        );

        bar.classList.toggle(
            "bg-primary",
            id === "weeklyWorkoutGoalBar" &&
            value < goal
        );

        bar.classList.toggle(
            "bg-info",
            id === "dailyHydrationGoalBar" &&
            value < goal
        );
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        document.getElementById("progressForm")
            .reset();

        document.getElementById("progressId")
            .value = "";

        document.getElementById("progressModalTitle")
            .textContent = "Add Progress Entry";

        document.getElementById("progressDate")
            .value = this.formatDate(new Date());

        const userSelect = document.getElementById(
            "progressUserId"
        );

        userSelect.disabled = !AuthService.isAdmin();

        userSelect.required = AuthService.isAdmin();

        const message = document.getElementById(
            "progressFormMessage"
        );

        message.className = "";

        message.replaceChildren();
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        const form = document.getElementById(
            "progressForm"
        );

        if (!form) return;

        try {

            const record =
                await ProgressService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("progressId")
                .value = record.progress_id;

            document.getElementById("progressWeight")
                .value = record.weight_kg;

            document.getElementById("progressNotes")
                .value = record.notes || "";

            document.getElementById("progressDate")
                .value = String(
                    record.recorded_at
                ).slice(0, 10);

            const userSelect = document.getElementById(
                "progressUserId"
            );

            userSelect.value = record.user_id;

            userSelect.disabled = true;

            document.getElementById("progressModalTitle")
                .textContent = "Edit Progress Entry";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addProgressModal")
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
            "saveProgressButton"
        );

        const message = document.getElementById(
            "progressFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "progressId"
        ).value;

        const data = {

            weight_kg: Number(
                document.getElementById(
                    "progressWeight"
                ).value
            ),

            notes: document.getElementById(
                "progressNotes"
            ).value.trim(),

            recorded_at: document.getElementById(
                "progressDate"
            ).value
        };

        message.className = "";
        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (
                !Number.isFinite(data.weight_kg) ||
                data.weight_kg < 0.01 ||
                data.weight_kg > 500
            ) {

                throw new Error(
                    "Weight must be between 0.01 and 500 kg."
                );
            }

            const roundedWeight =
                Math.round(data.weight_kg * 100) / 100;

            if (
                Math.abs(
                    data.weight_kg - roundedWeight
                ) > 0.000000001
            ) {

                throw new Error(
                    "Weight can contain at most two decimal places."
                );
            }

            if (Array.from(data.notes).length > 1000) {

                throw new Error(
                    "Notes cannot exceed 1000 characters."
                );
            }

            if (!data.recorded_at) {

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
                    "Invalid progress record ID."
                );
            }

            // UPDATE RECORD

            if (id) {

                const original = this.records.find(
                    record =>
                        Number(record.progress_id) === Number(id)
                );

                if (
                    original &&
                    String(original.recorded_at).slice(0, 10) ===
                    data.recorded_at
                ) {

                    data.recorded_at = original.recorded_at;
                }

                await ProgressService.update(id, data);

            } else {

                // CREATE RECORD

                if (AuthService.isAdmin()) {

                    data.user_id = Number(
                        document.getElementById(
                            "progressUserId"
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

                await ProgressService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addProgressModal")
            ).hide();

            this.showMessage(

                id
                    ? "Progress updated successfully."
                    : "Progress added successfully.",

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
            "Are you sure you want to delete this progress entry?"
        )) {
            return;
        }

        try {

            await ProgressService.delete(id);

            this.showMessage(
                "Progress deleted successfully.",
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
            "progressMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};