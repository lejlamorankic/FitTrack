const ViewService = {

    // LOAD HTML TEMPLATE OF A PAGE

    async load(page) {

        const response = await fetch(
            `views/${page}.html`
        );

        if (!response.ok) {
            throw new Error("Page not found");
        }

        return response.text();
    }
};