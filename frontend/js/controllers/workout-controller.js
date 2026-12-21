const WorkoutController = {

    workouts: [],
    exercises: [],
    users: [],

    // INITIALIZATION

    async init() {

        const isAdmin = AuthService.isAdmin();

        document.getElementById("workoutUserHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("workoutUserGroup")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("workoutTableTitle")
            .textContent = isAdmin
                ? "All Users' Workouts"
                : "My Workout History";

        document.getElementById("addWorkoutButton")
            .addEventListener("click", () => {
                this.prepareAdd();
            });

        document.getElementById("workoutForm")
            .addEventListener("submit", event => {
                this.save(event);
            });

        await this.load();
    },


    // LOAD DATA

    async load() {

        const table = document.getElementById(
            "workoutsTableBody"
        );

        if (!table) return;

        try {

            const [workouts, exercises, users] =
                await Promise.all([

                    WorkoutService.getAll(),

                    ExerciseService.getAll(),

                    AuthService.isAdmin()
                        ? UserService.getAll()
                        : Promise.resolve([])
                ]);

            if (!table.isConnected) return;

            this.workouts = workouts;
            this.exercises = exercises;
            this.users = users;

            this.populateOptions();
            this.render();
            this.updateStatistics();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // POPULATE DROPDOWN OPTIONS

    populateOptions() {

        const exerciseSelect = document.getElementById(
            "workoutExercise"
        );

        exerciseSelect.replaceChildren(
            new Option("No specific exercise", "")
        );

        this.exercises.forEach(exercise => {

            exerciseSelect.add(
                new Option(
                    exercise.name,
                    exercise.exercise_id
                )
            );
        });

        const userSelect = document.getElementById(
            "workoutUserId"
        );

        userSelect.replaceChildren(
            new Option("Select user", "")
        );

        this.users.forEach(user => {

            userSelect.add(
                new Option(
                    `${user.name} (${user.email})`,
                    user.user_id
                )
            );
        });
    },


    // RENDER WORKOUT TABLE

    render() {

        const tbody = document.getElementById(
            "workoutsTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (this.workouts.length === 0) {

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 8 : 7;
            cell.className = "text-center";
            cell.textContent = "No workouts found.";

            return;
        }

        this.workouts.forEach(workout => {

            const row = tbody.insertRow();

            const exercise = this.exercises.find(
                item =>
                    Number(item.exercise_id) ===
                    Number(workout.exercise_id)
            );

            const values = [workout.workout_id];

            if (isAdmin) {
                values.push(workout.user_id);
            }

            values.push(
                workout.name,
                exercise ? exercise.name : "-",
                workout.date,
                workout.duration,
                workout.calories ?? 0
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

                this.prepareEdit(workout.workout_id);

            });

            const deleteButton =
                document.createElement("button");

            deleteButton.type = "button";

            deleteButton.className =
                "btn btn-danger btn-sm";

            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", () => {

                this.remove(workout.workout_id);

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


    // WORKOUT STATISTICS

    updateStatistics() {

        const total = this.workouts.length;

        const totalMinutes = this.workouts.reduce(
            (sum, workout) =>
                sum + Number(workout.duration || 0),
            0
        );

        const today = new Date();

        const monday = new Date(today);

        monday.setDate(
            today.getDate() -
            ((today.getDay() + 6) % 7)
        );

        const sunday = new Date(monday);

        sunday.setDate(monday.getDate() + 6);

        const startDate = this.formatDate(monday);
        const endDate = this.formatDate(sunday);

        const weekly = this.workouts.filter(workout => {

            return workout.date >= startDate &&
                   workout.date <= endDate;

        }).length;

        document.getElementById("totalWorkouts")
            .textContent = total;

        document.getElementById("weeklyWorkouts")
            .textContent = weekly;

        document.getElementById("totalWorkoutMinutes")
            .textContent = totalMinutes;
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        document.getElementById("workoutForm").reset();

        document.getElementById("workoutId").value = "";

        document.getElementById("workoutModalTitle")
            .textContent = "Add New Workout";

        document.getElementById("workoutDate")
            .value = this.formatDate(new Date());

        document.getElementById("workoutCalories")
            .value = 0;

        const userSelect = document.getElementById(
            "workoutUserId"
        );

        userSelect.disabled = false;

        userSelect.required = AuthService.isAdmin();

        const message = document.getElementById(
            "workoutFormMessage"
        );

        message.className = "";
        message.replaceChildren();
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        const form = document.getElementById(
            "workoutForm"
        );

        if (!form) return;

        try {

            const workout =
                await WorkoutService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("workoutId")
                .value = workout.workout_id;

            document.getElementById("workoutName")
                .value = workout.name;

            document.getElementById("workoutExercise")
                .value = workout.exercise_id ?? "";

            document.getElementById("workoutDate")
                .value = workout.date;

            document.getElementById("workoutDuration")
                .value = workout.duration;

            document.getElementById("workoutCalories")
                .value = workout.calories ?? 0;

            const userSelect = document.getElementById(
                "workoutUserId"
            );

            userSelect.value = workout.user_id;
            userSelect.disabled = true;

            document.getElementById("workoutModalTitle")
                .textContent = "Edit Workout";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addWorkoutModal")
            ).show();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // CREATE OR UPDATE WORKOUT

    async save(event) {

        event.preventDefault();

        const form = event.target;

        const button = document.getElementById(
            "saveWorkoutButton"
        );

        const message = document.getElementById(
            "workoutFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "workoutId"
        ).value;

        const exerciseId = document.getElementById(
            "workoutExercise"
        ).value;

        const data = {

            name: document.getElementById(
                "workoutName"
            ).value.trim(),

            exercise_id: exerciseId
                ? Number(exerciseId)
                : null,

            date: document.getElementById(
                "workoutDate"
            ).value,

            duration: Number(
                document.getElementById(
                    "workoutDuration"
                ).value
            ),

            calories: Number(
                document.getElementById(
                    "workoutCalories"
                ).value
            )
        };

        message.className = "";
        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (!data.name || !data.date) {

                throw new Error(
                    "Name and date are required."
                );
            }

            if (Array.from(data.name).length > 100) {

                throw new Error(
                    "Workout name cannot exceed 100 characters."
                );
            }

            if (
                !Number.isInteger(data.duration) ||
                data.duration < 1 ||
                data.duration > 2147483647
            ) {

                throw new Error(
                    "Duration must be a positive integer within the allowed range."
                );
            }

            if (
                !Number.isInteger(data.calories) ||
                data.calories < 0 ||
                data.calories > 2147483647
            ) {

                throw new Error(
                    "Calories must be a non-negative integer within the allowed range."
                );
            }

            if (
                data.exercise_id !== null &&
                (
                    !Number.isInteger(data.exercise_id) ||
                    data.exercise_id < 1 ||
                    data.exercise_id > 2147483647
                )
            ) {

                throw new Error("Invalid exercise.");
            }

            if (
                id &&
                (
                    !Number.isInteger(Number(id)) ||
                    Number(id) < 1 ||
                    Number(id) > 2147483647
                )
            ) {

                throw new Error("Invalid workout ID.");
            }

            // UPDATE WORKOUT

            if (id) {

                await WorkoutService.update(id, data);

            } else {

                // CREATE WORKOUT

                if (AuthService.isAdmin()) {

                    data.user_id = Number(
                        document.getElementById(
                            "workoutUserId"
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

                await WorkoutService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addWorkoutModal")
            ).hide();

            this.showMessage(

                id
                    ? "Workout updated successfully."
                    : "Workout created successfully.",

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


    // DELETE WORKOUT

    async remove(id) {

        if (!confirm(
            "Are you sure you want to delete this workout?"
        )) {
            return;
        }

        try {

            await WorkoutService.delete(id);

            this.showMessage(
                "Workout deleted successfully.",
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
            "workoutMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};