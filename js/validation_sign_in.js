/**
 * Client-side check of the sign-in form.
 *
 * Before the form is sent, asks the server (validation_sign_in.php)
 * whether the login and password are correct and shows an error
 * without reloading the page. The server checks the data again
 * in sign_in_process.php, so this script is only a convenience.
 */

const errorMessageArea = document.getElementById("form_error_text");
const form = document.getElementById("form");

// Send the form only after the login and password have been checked
form.addEventListener("submit", async function(event){
    event.preventDefault();
    const checkUserResult = await checkUser();

    if (checkUserResult === true){
        form.submit();
    }
});

/**
 * Check the entered login and password and show an error if they are wrong.
 *
 * @returns {Promise<boolean>} True if the form can be sent, false otherwise.
 */
async function checkUser(){
    const login = document.getElementById("login").value;
    const password = document.getElementById("password").value;

    const userExists = await checkIfUserExists(login, password);
    if (userExists === false){
        errorMessageArea.innerText = "Incorrect login or password";
        return false;
    } else {
        errorMessageArea.innerText = "";
        return true;
    }
}

/**
 * Ask the server whether a user with this login and password exists.
 *
 * If the request fails (e.g. the server does not respond), returns true,
 * so the form is sent anyway and the server decides.
 *
 * @param {string} login    Entered login.
 * @param {string} password Entered password.
 * @returns {Promise<boolean>} True if the login and password are correct (or the check failed).
 */
async function checkIfUserExists(login, password){
    return fetch("../php/validation_sign_in.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({login, password})
    })
    .then(response => {
        if (!response.ok){
            throw new Error("Error during signing in");
        }
        return response.json();
    })
    .catch(error => {
        console.log(`Error during signing in: ${error}`);
        return true;   // let the server check the login and password itself
    });
}