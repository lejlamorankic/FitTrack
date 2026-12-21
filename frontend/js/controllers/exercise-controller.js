const ExerciseController = {

    exercises: [],

    // INITIALIZATION

    async init() {

        const isAdmin = AuthService.isAdmin();

        document.getElementById("addExerciseButton")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("exerciseActionsHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("exerciseFilter")
            .addEventListener("change", () => {
                this.filter();
            });

        if (isAdmin) {

            document.getElementById("addExerciseButton")
                .addEventListener("click", () => {
                    this.prepareAdd();
                });

            document.getElementById("exerciseForm")
                .addEventListener("submit", event => {
                    this.save(event);
                });
        }

        await this.load();
    },


    // LOAD EXERCISES

    async load() {

        const table = document.getElementById(
            "exercisesTableBody"
        );

        if (!table) return;

        try {

            const exercises = await ExerciseService.getAll();

            if (!table.isConnected) return;

            this.exercises = exercises;

            this.populateFilter();

            await this.filter();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // RENDER TABLE

    render(exercises) {

        const tbody = document.getElementById(
            "exercisesTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (exercises.length === 0) {

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 5 : 4;
            cell.className = "text-center";
            cell.textContent = "No exercises found.";

            return;
        }

        exercises.forEach(exercise => {

            const row = tbody.insertRow();

            [
                exercise.exercise_id,
                exercise.name,
                exercise.muscle_group,
                exercise.difficulty
            ].forEach(value => {

                const cell = row.insertCell();

                cell.textContent = value;
            });

            if (isAdmin) {

                const actions = row.insertCell();

                const editButton =
                    document.createElement("button");

                editButton.type = "button";

                editButton.className =
                    "btn btn-warning btn-sm me-2";

                editButton.textContent = "Edit";

                editButton.addEventListener("click", () => {

                    this.prepareEdit(exercise.exercise_id);

                });

                const deleteButton =
                    document.createElement("button");

                deleteButton.type = "button";

                deleteButton.className =
                    "btn btn-danger btn-sm";

                deleteButton.textContent = "Delete";

                deleteButton.addEventListener("click", () => {

                    this.remove(exercise.exercise_id);

                });

                actions.append(editButton, deleteButton);
            }
        });
    },


    // MUSCLE GROUP FILTER

    populateFilter() {

        const select = document.getElementById(
            "exerciseFilter"
        );

        if (!select) return;

        const previousValue = select.value;

        select.replaceChildren(
            new Option("All Muscle Groups", "")
        );

        const groups = [
            ...new Set(
                this.exercises.map(
                    exercise => exercise.muscle_group
                )
            )
        ].sort();

        groups.forEach(group => {

            select.add(new Option(group, group));

        });

        if (groups.includes(previousValue)) {

            select.value = previousValue;
        }
    },


    async filter() {

        const select = document.getElementById(
            "exerciseFilter"
        );

        if (!select) return;

        const group = select.value;

        try {

            const exercises = group
                ? await ExerciseService.getByMuscleGroup(group)
                : this.exercises;

            if (
                !select.isConnected ||
                select.value !== group
            ) return;

            this.render(exercises);

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        if (!AuthService.isAdmin()) return;

        document.getElementById("exerciseForm").reset();

        document.getElementById("exerciseId").value = "";

        document.getElementById("exerciseModalTitle")
            .textContent = "Add New Exercise";

        document.getElementById("exerciseFormMessage")
            .replaceChildren();

        document.getElementById("exerciseFormMessage")
            .className = "";
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        if (!AuthService.isAdmin()) return;

        const form = document.getElementById("exerciseForm");

        if (!form) return;

        try {

            const exercise = await ExerciseService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("exerciseId")
                .value = exercise.exercise_id;

            document.getElementById("exerciseName")
                .value = exercise.name;

            document.getElementById("exerciseMuscleGroup")
                .value = exercise.muscle_group;

            document.getElementById("exerciseDifficulty")
                .value = exercise.difficulty.toLowerCase();

            document.getElementById("exerciseModalTitle")
                .textContent = "Edit Exercise";

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addExerciseModal")
            );

            modal.show();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // CREATE OR UPDATE

    async save(event) {

        event.preventDefault();

        if (!AuthService.isAdmin()) return;

        const form = event.target;

        const button = document.getElementById(
            "saveExerciseButton"
        );

        const message = document.getElementById(
            "exerciseFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "exerciseId"
        ).value;

        const data = {

            name: document.getElementById(
                "exerciseName"
            ).value.trim(),

            muscle_group: document.getElementById(
                "exerciseMuscleGroup"
            ).value.trim(),

            difficulty: document.getElementById(
                "exerciseDifficulty"
            ).value
        };

        message.className = "";
        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (!data.name || !data.muscle_group) {

                throw new Error(
                    "All fields are required."
                );
            }

            if (Array.from(data.name).length > 100) {

                throw new Error(
                    "Exercise name cannot exceed 100 characters."
                );
            }

            if (Array.from(data.muscle_group).length > 100) {

                throw new Error(
                    "Muscle group cannot exceed 100 characters."
                );
            }

            const allowedDifficulties = [
                "beginner",
                "intermediate",
                "advanced"
            ];

            if (!allowedDifficulties.includes(data.difficulty)) {

                throw new Error(
                    "Please select a valid difficulty."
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

                throw new Error("Invalid exercise ID.");
            }

            // UPDATE OR CREATE EXERCISE

            if (id) {

                await ExerciseService.update(id, data);

            } else {

                await ExerciseService.create(data);
            }

            if (!form.isConnected) return;

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addExerciseModal")
            );

            modal.hide();

            this.showMessage(

                id
                    ? "Exercise updated successfully."
                    : "Exercise created successfully.",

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


    // DELETE EXERCISE

    async remove(id) {

        if (!AuthService.isAdmin()) return;

        if (!confirm(
            "Are you sure you want to delete this exercise?"
        )) {
            return;
        }

        try {

            await ExerciseService.delete(id);

            this.showMessage(
                "Exercise deleted successfully.",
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
            "exerciseMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;
        message.textContent = text;
    }
};