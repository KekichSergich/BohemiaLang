/**
 * Client-side check of the sign-up form.
 *
 * Shows English error messages under the fields before the form is sent
 * (the form has "novalidate", so the browser does not show its own messages).
 * The rules and texts are the same as in php/registration.php; the server
 * checks everything again, so this script is only a convenience for the user.
 */

/** Maximum avatar size in bytes (2 MB), the same limit as in registration.php. */
const AVATAR_MAX_BYTES = 2 * 1024 * 1024;

// LOGIN
const errorMessageLoginArea = document.getElementById("login_error_text");
const errorMessageAvatarArea = document.getElementById("avatar_error_text");
var loginInput = document.getElementById("login");
var form = document.getElementById("form");

loginInput.addEventListener("keyup", checkLogin);

/**
 * Check the login: 4-20 characters and not used by another user.
 * Shows the error under the login field.
 *
 * @returns {Promise<boolean>} True if the login is OK.
 */
async function checkLogin(){
    var login = document.getElementById("login").value;

    if (login.length < 4 || login.length > 20) {
        errorMessageLoginArea.innerText = "Login must be 4-20 characters long";
        return false;
    }

    let loginExists = await checkIfLoginExists(login);
    if (loginExists == true){
        errorMessageLoginArea.innerText = "This login already exists";
        return false;
    } else {
        errorMessageLoginArea.innerText = "";
        return true;
    }
}

/**
 * Check the chosen avatar: selected, JPG or PNG, at most 2 MB.
 *
 * @returns {boolean} True if the avatar is OK.
 */
function checkAvatar() {
    const avatarInput = document.getElementById("avatar");
    const file = avatarInput.files[0];   // the chosen file, or undefined if none

    if (!file) {
        errorMessageAvatarArea.innerText = "Please choose an avatar";
        return false;
    }
    if (file.type !== "image/jpeg" && file.type !== "image/png") {
        errorMessageAvatarArea.innerText = "Avatar must be a JPG or PNG image";
        return false;
    }
    if (file.size > AVATAR_MAX_BYTES) {
        errorMessageAvatarArea.innerText = "Avatar must be at most 2 MB";
        return false;
    }

    errorMessageAvatarArea.innerText = "";
    return true;
}

/**
 * Ask the server (validation_registration.php) whether the login is already taken.
 *
 * If the request fails, returns false, so the form can be sent
 * and the server decides in registration.php.
 *
 * @param {string} login Entered login.
 * @returns {Promise<boolean>} True if a user with this login already exists.
 */
async function checkIfLoginExists(login){
    return fetch("../php/validation_registration.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(login)
    })
    .then(response => {
        if (!response.ok){
            throw new Error("Error during checking login");
        }
        return response.json();
    })
    .catch(error => {
        console.log(`Error during login checking ${error}`);
        return false;
    });
} 

// PASSWORDS
const errorMessageRepassArea = document.getElementById("reppasword_error_text");
const errorMessagePassArea = document.getElementById("password_error_text");
var reppaswordInput = document.getElementById("reppasword");

reppaswordInput.addEventListener("keyup", checkPassword);

/**
 * Check the password length and that both passwords are the same.
 *
 * @returns {boolean} True if the passwords are OK.
 */
function checkPassword(){
    const password = document.getElementById("password").value;
    const reppasword = document.getElementById("reppasword").value;
    let ok = true;

    // Password: 4-20 characters (the same rule as in registration.php)
    if (password.length < 4 || password.length > 20) {
        errorMessagePassArea.innerText = "Password must be 4-20 characters long";
        ok = false;
    } else {
        errorMessagePassArea.innerText = "";
    }

    // Repeat password: must be the same
    if (password !== reppasword) {
        errorMessageRepassArea.innerText = "Passwords do not match";
        ok = false;
    } else {
        errorMessageRepassArea.innerText = "";
    }

    return ok;
}

/**
 * Before sending: stop the form, run all checks and send it only if everything is OK.
 * All checks run every time, so the user sees all errors at once.
 */
form.addEventListener("submit", async function(event){
    event.preventDefault();
    let loginFunctionResult = await checkLogin();
    let passwordFunctionResult = await checkPassword();
    let avatarResult = checkAvatar();  

    if (loginFunctionResult === true && passwordFunctionResult === true && avatarResult === true) {
        form.submit();
    }
})