const MotivationController = {

    records: [],
    users: [],
    randomQuote: null,


    // INITIALIZATION

    async init() {

        this.randomQuote = null;

        const isAdmin = AuthService.isAdmin();

        document.getElementById("motivationUserHeader")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("motivationUserGroup")
            .classList.toggle("d-none", !isAdmin);

        document.getElementById("motivationTableTitle")
            .textContent = isAdmin
                ? "All Users' Saved Quotes"
                : "My Saved Quotes";

        document.getElementById("generateQuoteButton")
            .addEventListener("click", () => {
                this.generateQuote();
            });

        document.getElementById("saveRandomQuoteButton")
            .addEventListener("click", () => {
                this.saveRandomQuote();
            });

        document.getElementById("addMotivationButton")
            .addEventListener("click", () => {
                this.prepareAdd();
            });

        document.getElementById("motivationForm")
            .addEventListener("submit", event => {
                this.save(event);
            });

        await this.load();
    },


    // LOAD DATA

    async load() {

        const table = document.getElementById(
            "motivationTableBody"
        );

        if (!table) return;

        try {

            const [records, users] = await Promise.all([

                MotivationService.getAll(),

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


    // GENERATE RANDOM QUOTE - EXTERNAL API

    async generateQuote() {

        const button = document.getElementById(
            "generateQuoteButton"
        );

        const saveButton = document.getElementById(
            "saveRandomQuoteButton"
        );

        if (!button || !saveButton || button.disabled) return;

        button.disabled = true;
        saveButton.disabled = true;

        this.randomQuote = null;

        document.getElementById("randomQuoteText")
            .textContent = "Loading motivational quote...";

        document.getElementById("randomQuoteAuthor")
            .textContent = "";

        try {

            const result =
                await MotivationService.getRandomQuote();

            if (!button.isConnected) return;

            // VALIDATE EXTERNAL API RESPONSE

            if (
                !result ||
                typeof result.quote !== "string" ||
                !result.quote.trim() ||
                typeof result.author !== "string"
            ) {

                throw new Error(
                    "Invalid quote received."
                );
            }

            this.randomQuote = result;

            document.getElementById("randomQuoteText")
                .textContent = `"${result.quote}"`;

            document.getElementById("randomQuoteAuthor")
                .textContent = result.author
                    ? `— ${result.author}`
                    : "";

            saveButton.disabled = false;

        } catch (error) {

            if (!button.isConnected) return;

            document.getElementById("randomQuoteText")
                .textContent = "Unable to load a quote.";

            this.showMessage(error.message, "danger");

        } finally {

            button.disabled = false;
        }
    },


    // SAVE RANDOM QUOTE

    async saveRandomQuote() {

        if (!this.randomQuote) return;

        const button = document.getElementById(
            "saveRandomQuoteButton"
        );

        const generateButton = document.getElementById(
            "generateQuoteButton"
        );

        if (
            !button ||
            !generateButton ||
            button.disabled
        ) return;

        button.disabled = true;

        generateButton.disabled = true;

        try {

            const user = AuthService.getUser();

            if (!user) {

                throw new Error(
                    "Please log in again."
                );
            }

            let quote = this.randomQuote.quote.trim();

            if (this.randomQuote.author) {

                const fullQuote =
                    `${quote} — ${this.randomQuote.author}`;

                if (Array.from(fullQuote).length <= 500) {

                    quote = fullQuote;
                }
            }

            if (!quote) {

                throw new Error(
                    "Motivational quote is required."
                );
            }

            if (Array.from(quote).length > 500) {

                throw new Error(
                    "Quote cannot exceed 500 characters."
                );
            }

            const data = {
                quote: quote,
                date: this.formatDate(new Date())
            };

            if (AuthService.isAdmin()) {

                data.user_id = Number(user.user_id);

                if (
                    !Number.isInteger(data.user_id) ||
                    data.user_id < 1 ||
                    data.user_id > 2147483647
                ) {

                    throw new Error(
                        "Invalid user ID."
                    );
                }
            }

            await MotivationService.create(data);

            if (!button.isConnected) return;

            this.randomQuote = null;

            this.showMessage(
                "Random quote saved successfully.",
                "success"
            );

            await this.load();

        } catch (error) {

            this.showMessage(error.message, "danger");

            button.disabled = false;

        } finally {

            generateButton.disabled = false;
        }
    },


    // POPULATE ADMIN USER DROPDOWN

    populateUsers() {

        const select = document.getElementById(
            "motivationUserId"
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


    // RENDER TABLE

    render() {

        const tbody = document.getElementById(
            "motivationTableBody"
        );

        if (!tbody) return;

        const isAdmin = AuthService.isAdmin();

        tbody.replaceChildren();

        if (this.records.length === 0) {

            const row = tbody.insertRow();

            const cell = row.insertCell();

            cell.colSpan = isAdmin ? 5 : 4;
            cell.className = "text-center";
            cell.textContent = "No saved quotes found.";

            return;
        }

        const sorted = [...this.records].sort(
            (a, b) =>
                String(b.date).localeCompare(
                    String(a.date)
                ) ||
                Number(b.motivation_id) -
                Number(a.motivation_id)
        );

        sorted.forEach(record => {

            const row = tbody.insertRow();

            const values = [record.motivation_id];

            if (isAdmin) {

                values.push(record.user_id);
            }

            values.push(
                record.quote,
                String(record.date).slice(0, 10)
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

                this.prepareEdit(record.motivation_id);

            });

            const deleteButton =
                document.createElement("button");

            deleteButton.type = "button";

            deleteButton.className =
                "btn btn-danger btn-sm";

            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", () => {

                this.remove(record.motivation_id);

            });

            actions.append(editButton, deleteButton);
        });
    },


    // FORMAT DATE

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


    // UPDATE STATISTICS

    updateStatistics() {

        const user = AuthService.getUser();

        if (!user) return;

        const today = this.formatDate(new Date());

        const personalRecords = this.records.filter(
            record =>
                Number(record.user_id) ===
                Number(user.user_id)
        );

        const todayQuotes = personalRecords.filter(
            record => record.date === today
        ).length;

        document.getElementById("totalQuotes")
            .textContent = personalRecords.length;

        document.getElementById("todayQuotes")
            .textContent = todayQuotes;
    },


    // PREPARE ADD MODAL

    prepareAdd() {

        document.getElementById("motivationForm")
            .reset();

        document.getElementById("motivationId")
            .value = "";

        document.getElementById("motivationModalTitle")
            .textContent = "Add Motivational Quote";

        document.getElementById("motivationDate")
            .value = this.formatDate(new Date());

        const userSelect = document.getElementById(
            "motivationUserId"
        );

        userSelect.disabled = !AuthService.isAdmin();

        userSelect.required = AuthService.isAdmin();

        const message = document.getElementById(
            "motivationFormMessage"
        );

        message.className = "";

        message.replaceChildren();
    },


    // PREPARE EDIT MODAL

    async prepareEdit(id) {

        const form = document.getElementById(
            "motivationForm"
        );

        if (!form) return;

        try {

            const record =
                await MotivationService.getById(id);

            if (!form.isConnected) return;

            this.prepareAdd();

            document.getElementById("motivationId")
                .value = record.motivation_id;

            document.getElementById("motivationQuote")
                .value = record.quote;

            document.getElementById("motivationDate")
                .value = String(record.date).slice(0, 10);

            const userSelect = document.getElementById(
                "motivationUserId"
            );

            userSelect.value = record.user_id;

            userSelect.disabled = true;

            document.getElementById("motivationModalTitle")
                .textContent = "Edit Motivational Quote";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("motivationModal")
            ).show();

        } catch (error) {

            this.showMessage(error.message, "danger");
        }
    },


    // CREATE OR UPDATE QUOTE

    async save(event) {

        event.preventDefault();

        const form = event.target;

        const button = document.getElementById(
            "saveMotivationButton"
        );

        const message = document.getElementById(
            "motivationFormMessage"
        );

        if (!button || button.disabled) return;

        if (!form.reportValidity()) return;

        const id = document.getElementById(
            "motivationId"
        ).value;

        const data = {

            quote: document.getElementById(
                "motivationQuote"
            ).value.trim(),

            date: document.getElementById(
                "motivationDate"
            ).value
        };

        message.className = "";

        message.textContent = "";

        button.disabled = true;

        try {

            // FRONTEND VALIDATION

            if (!data.quote) {

                throw new Error(
                    "Motivational quote is required."
                );
            }

            if (Array.from(data.quote).length > 500) {

                throw new Error(
                    "Quote cannot exceed 500 characters."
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
                    "Invalid motivation record ID."
                );
            }

            // UPDATE QUOTE

            if (id) {

                await MotivationService.update(id, data);

            } else {

                // CREATE QUOTE

                if (AuthService.isAdmin()) {

                    data.user_id = Number(
                        document.getElementById(
                            "motivationUserId"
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

                await MotivationService.create(data);
            }

            if (!form.isConnected) return;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("motivationModal")
            ).hide();

            this.showMessage(

                id
                    ? "Quote updated successfully."
                    : "Quote added successfully.",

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


    // DELETE QUOTE

    async remove(id) {

        if (!confirm(
            "Are you sure you want to delete this quote?"
        )) {
            return;
        }

        try {

            await MotivationService.delete(id);

            this.showMessage(
                "Quote deleted successfully.",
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
            "motivationMessage"
        );

        if (!message) return;

        message.className = `alert alert-${type}`;

        message.textContent = text;
    }
};