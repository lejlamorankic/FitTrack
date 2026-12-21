// Shared account validators used by the authentication,
// profile and user management controllers.

function validateAccountName(name) {

    if (!name.trim()) {
        throw new Error("Name is required.");
    }

    if (Array.from(name).length > 100) {
        throw new Error(
            "Name cannot exceed 100 characters."
        );
    }
}

function validateAccountEmail(input) {

    const email = input.value.trim();

    if (
        !email ||
        input.validity.typeMismatch ||
        Array.from(email).length > 100
    ) {
        throw new Error(
            "Please enter a valid email address (maximum 100 characters)."
        );
    }
}

function validateAccountPassword(password, minLength = 1) {

    if (Array.from(password).length < minLength) {

        throw new Error(
            `Password must contain at least ${minLength} character(s).`
        );
    }

    if (new TextEncoder().encode(password).length > 72) {

        throw new Error(
            "Password cannot exceed 72 bytes."
        );
    }

    if (password.includes("\0")) {

        throw new Error(
            "Password contains an invalid character."
        );
    }
}