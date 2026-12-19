/**
 * "Edit profile" window in the site header.
 *
 * Switches between the Login and Password forms, checks the new login
 * (length, not taken) and the new password (length) before sending.
 * The window exists only for signed-in users.
 */
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('myModal');
    if (!modal) {
        return; // guest: there is no Edit profile window on the page
    }

    const editButton = document.getElementById('editButton');
    const closeButton = modal.querySelector('.modal_close');
    const loginTab = document.getElementById('edit_login_button');
    const passwordTab = document.getElementById('edit_password_button');
    const loginForm = document.getElementById("edit_login");
    const passForm = document.getElementById("edit_password");
    const loginInput = document.getElementById("login");
    const passwordInput = document.getElementById("new_pass");
    const errorLoginArea = document.getElementById("errorLogin");
    const errorPassArea = document.getElementById("errorPass");

    // OPEN / CLOSE

    /**
     * Close the Edit profile window.
     *
     * @returns {void}
     */
    function closeModal() {
        modal.classList.remove('is_open');
    }

    editButton.addEventListener('click', function() {
        modal.classList.add('is_open');
        showTab(loginTab, loginForm);
    });

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeModal();
        }
    });

    // TABS

    /**
     * Show one form (Login or Password) and mark its tab as active.
     *
     * @param {HTMLElement} tab  The tab button that was chosen.
     * @param {HTMLElement} form The form that belongs to this tab.
     * @returns {void}
     */
    function showTab(tab, form) {
        [loginTab, passwordTab].forEach(function(t) {
            t.classList.remove('is_active');
            t.setAttribute('aria-pressed', 'false');
        });
        [loginForm, passForm].forEach(function(f) {
            f.classList.remove('is_active');
        });
        tab.classList.add('is_active');
        tab.setAttribute('aria-pressed', 'true');
        form.classList.add('is_active');
        form.querySelector('input').focus();
    }

    loginTab.addEventListener('click', function() {
        showTab(loginTab, loginForm);
    });
    passwordTab.addEventListener('click', function() {
        showTab(passwordTab, passForm);
    });

    // LOGIN

    loginInput.addEventListener("keyup", checkLogin);

    loginForm.addEventListener("submit", async function(event) {
        event.preventDefault();
        if (await checkLogin() === true) {
            loginForm.submit();
        }
    });

    /**
     * Check the new login: 4-20 characters and not taken by another user.
     *
     * @returns {Promise<boolean>} True if the login can be saved.
     */
    async function checkLogin() {
        const login = loginInput.value;

        if (login.length < 4 || login.length > 20) {
            errorLoginArea.innerText = "Login must be 4-20 characters long";
            return false;
        }
        if (await checkIfLoginExists(login) === true) {
            errorLoginArea.innerText = "This login is already taken";
            return false;
        }
        errorLoginArea.innerText = "";
        return true;
    }

    /**
     * Ask the server whether this login is already used.
     *
     * @param {string} login Login to check.
     * @returns {Promise<boolean>} True if the login exists (false if the check failed).
     */
    async function checkIfLoginExists(login) {
        return fetch("../php/validation_registration.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(login)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Error during checking login");
            }
            return response.json();
        })
        .catch(error => {
            console.log(`Error during login checking: ${error}`);
            return false;
        });
    }

    // PASSWORD

    passwordInput.addEventListener("keyup", checkPassword);

    passForm.addEventListener('submit', function(event) {
        event.preventDefault();
        if (checkPassword() === true) {
            passForm.submit();
        }
    });

    /**
     * Check the new password: 4-20 characters.
     *
     * @returns {boolean} True if the password can be saved.
     */
    function checkPassword() {
        const password = passwordInput.value;
        if (password.length < 4 || password.length > 20) {
            errorPassArea.innerText = "Password must be 4-20 characters long";
            return false;
        }
        errorPassArea.innerText = "";
        return true;
    }
});
