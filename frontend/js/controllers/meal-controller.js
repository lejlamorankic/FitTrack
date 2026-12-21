const MealController = {

    meals: [],
    users: [],

    // INITIALIZATION

    async init() {

        const isAdmin = AuthService.isAdmin();

        document.getElementById("mealUserHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("mealUserGroup")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("mealTableTitle")
            .textContent = isAdmin
                ? "All Users' Meals"
                : "My Meal History";

        document.getElementById("addMealButton")
            .addEventListener("click", () => {
                this.prepareAdd();
            });

        document.getElementById("mealForm")
            .addEventListener("submit", event => {
                this.save(event);
            });

        await this.load();
    },


    // LOAD DATA

    async load() {

        const table = document.getElementById(
            "mealsTableBody"
        );

        if (!table) return;

        try {

            const [meals, users] = await Promise.all([

                MealService.getAll(),

                AuthService.isAdmin()
                    ? UserService.getAll()
                    : Promise.resolve([])
            ]);

            if (!table.isConnected) return;

            this.meals = meals;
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
            "mealUserId"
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


    // RENDER MEALS TABLE

    render() {

        const tbody = document.getElementById(
            "mealsTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (this.meals.length === 0) {

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 6 : 5;
            cell.className = "text-center";
            cell.textContent = "No meals found.";

            return;
        }

        this.meals.forEach(meal => {

            const row = tbody.insertRow();

            const values = [meal.meal_id];

            if (isAdmin) {
                values.push(meal.user_id);
            }

            values.push(
                meal.name,
                meal.calories,
                meal.date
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

                this.prepareEdit(meal.meal_id);

            });

            const deleteButton =
                document.createElement("button");

            deleteButton.type = "button";

            deleteButton.className =
                "btn btn-danger btn-sm";

            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", () => {

                this.remove(meal.meal_id);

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


    // NUTRITION STATISTICS

    updateStatistics() {

        const today = this.formatDate(new Date());

        const todayMeals = this.meals.filter(
            meal => meal.date === today
        );

        const todayCalories = todayMeals.reduce(
            (sum, meal) =>
                sum + Number(meal.calories || 0),
            0
        );

        document.getElementById("todayCalories")
            .textContent = `${todayCalories} kcal`;

        document.getElementById("todayMeals")
            .textContent = todayMeals.length;

        document.getElementById("totalMeals")
            .textContent = this.meals.length;
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        document.getElementById("mealForm").reset();

        document.getElementById("mealId").value = "";

        document.getElementById("mealModalTitle")
            .textContent = "Add New Meal";

        document.getElementById("mealDate")
            .value = this.formatDate(new Date());

        const userSelect = document.getElementById(
            "mealUserId"
        );

        userSelect.disabled = !AuthService.isAdmin();

        userSelect.required = AuthService.isAdmin();

        const message = document.getElementById(
            "mealFormMessage"
        );

        message.className = "";

        message.replaceChildren();
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        const form = document.getElementById(
            "mealForm"
        );

        if (!form) return;

        try {

            const meal = await MealService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("mealId")
                .value = meal.meal_id;

            document.getElementById("mealName")
                .value = meal.name;

            document.getElementById("mealCalories")
                .value = meal.calories;

            document.getElementById("mealDate")
                .value = meal.date;

            const userSelect = document.getElementById(
                "mealUserId"
            );

            userSelect.value = meal.user_id;

            userSelect.disabled = true;

            document.getElementById("mealModalTitle")
                .textContent = "Edit Meal";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addMealModal")
            ).show();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // CREATE OR UPDATE MEAL

    async save(event) {

        event.preventDefault();

        const form = event.target;

        const button = document.getElementById(
            "saveMealButton"
        );

        const message = document.getElementById(
            "mealFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "mealId"
        ).value;

        const calories = document.getElementById(
            "mealCalories"
        ).value;

        const data = {

            name: document.getElementById(
                "mealName"
            ).value.trim(),

            calories: Number(calories),

            date: document.getElementById(
                "mealDate"
            ).value
        };

        message.className = "";
        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (
                !data.name ||
                !data.date ||
                calories.trim() === ""
            ) {

                throw new Error(
                    "All fields are required."
                );
            }

            if (Array.from(data.name).length > 100) {

                throw new Error(
                    "Meal name cannot exceed 100 characters."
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
                id &&
                (
                    !Number.isInteger(Number(id)) ||
                    Number(id) < 1 ||
                    Number(id) > 2147483647
                )
            ) {

                throw new Error("Invalid meal ID.");
            }

            // UPDATE MEAL

            if (id) {

                await MealService.update(id, data);

            } else {

                // CREATE MEAL

                if (AuthService.isAdmin()) {

                    data.user_id = Number(
                        document.getElementById(
                            "mealUserId"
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

                await MealService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("addMealModal")
            ).hide();

            this.showMessage(

                id
                    ? "Meal updated successfully."
                    : "Meal created successfully.",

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


    // DELETE MEAL

    async remove(id) {

        if (!confirm(
            "Are you sure you want to delete this meal?"
        )) {
            return;
        }

        try {

            await MealService.delete(id);

            this.showMessage(
                "Meal deleted successfully.",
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
            "mealMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};