const DashboardController = {

    weeklyGoal: 5,
    waterGoal: 2000,


    // INITIALIZATION

    async init() {

        const user = AuthService.getUser();

        if (!user) return;

        const welcome = document.getElementById(
            "dashboardWelcome"
        );

        welcome.textContent =
            `Welcome to FitTrack, ${user.name}!`;

        try {

            const [
                workouts,
                meals,
                hydration,
                progress,
                motivation
            ] = await Promise.all([

                WorkoutService.getByUser(user.user_id),

                MealService.getByUser(user.user_id),

                HydrationService.getByUser(user.user_id),

                ProgressService.getByUser(user.user_id),

                MotivationService.getByUser(user.user_id)
            ]);

            if (!welcome.isConnected) return;

            this.updateWorkouts(workouts);

            this.updateCalories(meals);

            this.updateHydration(hydration);

            this.updateWeight(progress);

            this.renderRecentWorkouts(workouts);

            this.updateMotivation(motivation);

        } catch (error) {

            if (!welcome.isConnected) return;

            this.showMessage(error.message, "danger");
        }
    },


    // FORMAT LOCAL DATE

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

    updateWorkouts(workouts) {

        const now = new Date();

        const monday = new Date(now);

        monday.setDate(
            now.getDate() -
            ((now.getDay() + 6) % 7)
        );

        const sunday = new Date(monday);

        sunday.setDate(
            monday.getDate() + 6
        );

        const start = this.formatDate(monday);

        const end = this.formatDate(sunday);

        const weeklyWorkouts = workouts.filter(
            workout => {

                const date = String(
                    workout.date
                ).slice(0, 10);

                return date >= start && date <= end;
            }
        ).length;

        document.getElementById(
            "dashboardWeeklyWorkouts"
        ).textContent = weeklyWorkouts;

        document.getElementById(
            "dashboardTotalWorkouts"
        ).textContent = workouts.length;

        document.getElementById(
            "dashboardWorkoutGoalText"
        ).textContent =
            `${weeklyWorkouts} / ${this.weeklyGoal} workouts`;

        this.updateProgressBar(
            "dashboardWorkoutBar",
            weeklyWorkouts,
            this.weeklyGoal
        );
    },


    // CALORIE STATISTICS

    updateCalories(meals) {

        const today = this.formatDate(new Date());

        const todayCalories = meals.filter(
            meal =>
                String(meal.date).slice(0, 10) === today
        ).reduce(
            (sum, meal) =>
                sum + Number(meal.calories),
            0
        );

        document.getElementById(
            "dashboardCalories"
        ).textContent = `${todayCalories} kcal`;
    },


    // HYDRATION STATISTICS

    updateHydration(hydration) {

        const today = this.formatDate(new Date());

        const waterConsumed = hydration.filter(
            record =>
                String(record.date).slice(0, 10) === today
        ).reduce(
            (sum, record) =>
                sum + Number(record.amount_ml),
            0
        );

        const liters = Number(
            (waterConsumed / 1000).toFixed(3)
        );

        document.getElementById(
            "dashboardWater"
        ).textContent = `${liters} L`;

        document.getElementById(
            "dashboardWaterGoalText"
        ).textContent =
            `${waterConsumed} / ${this.waterGoal} ml`;

        this.updateProgressBar(
            "dashboardWaterBar",
            waterConsumed,
            this.waterGoal
        );
    },


    // WEIGHT STATISTICS

    updateWeight(progress) {

        const weightElement = document.getElementById(
            "dashboardWeight"
        );

        const changeElement = document.getElementById(
            "dashboardWeightChange"
        );

        if (progress.length === 0) {

            weightElement.textContent = "-- kg";

            changeElement.textContent =
                "No measurements yet";

            return;
        }

        const sorted = [...progress].sort(
            (a, b) =>
                String(a.recorded_at).localeCompare(
                    String(b.recorded_at)
                ) ||
                Number(a.progress_id) -
                Number(b.progress_id)
        );

        const startingWeight = Number(
            sorted[0].weight_kg
        );

        const currentWeight = Number(
            sorted[sorted.length - 1].weight_kg
        );

        const change = Number(
            (currentWeight - startingWeight).toFixed(2)
        );

        weightElement.textContent =
            `${currentWeight} kg`;

        changeElement.textContent =
            `${change > 0 ? "+" : ""}${change} kg overall`;
    },


    // UPDATE PROGRESS BARS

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

        if (id === "dashboardWaterBar") {

            bar.classList.toggle(
                "bg-info",
                value < goal
            );

            bar.classList.toggle(
                "bg-success",
                value >= goal
            );
        }
    },


    // RECENT WORKOUTS

    renderRecentWorkouts(workouts) {

        const tbody = document.getElementById(
            "dashboardWorkoutTable"
        );

        tbody.replaceChildren();

        if (workouts.length === 0) {

            const row = tbody.insertRow();

            const cell = row.insertCell();

            cell.colSpan = 4;

            cell.className = "text-center";

            cell.textContent =
                "No workouts recorded yet.";

            return;
        }

        const recentWorkouts = [...workouts].sort(
            (a, b) =>
                String(b.date).localeCompare(
                    String(a.date)
                ) ||
                Number(b.workout_id) -
                Number(a.workout_id)
        ).slice(0, 5);

        recentWorkouts.forEach(workout => {

            const row = tbody.insertRow();

            const values = [

                workout.name,

                String(workout.date).slice(0, 10),

                workout.duration,

                workout.calories ?? 0
            ];

            values.forEach(value => {

                const cell = row.insertCell();

                cell.textContent = value;
            });
        });
    },


    // DISPLAY LATEST SAVED MOTIVATION

    updateMotivation(motivation) {

        const element = document.getElementById(
            "dashboardQuote"
        );

        if (motivation.length === 0) {

            element.textContent =
                "Visit Motivation to discover and save inspiring quotes.";

            return;
        }

        const sorted = [...motivation].sort(
            (a, b) =>
                String(b.date).localeCompare(
                    String(a.date)
                ) ||
                Number(b.motivation_id) -
                Number(a.motivation_id)
        );

        element.textContent = sorted[0].quote;
    },


    // DISPLAY MESSAGES

    showMessage(text, type) {

        const message = document.getElementById(
            "dashboardMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};