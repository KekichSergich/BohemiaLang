/**
 * "Apply for a program" window on the program page.
 *
 * Opens for signed-in users; guests are sent to create an account first.
 * Closes with the close button, a click outside the window or Escape.
 */
document.addEventListener('DOMContentLoaded', function() {
    const openButton = document.getElementById("submitButton");
    const modalWindow = document.getElementById("modal_window");
    const closeButton = document.getElementById("close");

    /**
     * Close the application window.
     *
     * @returns {void}
     */
    function closeModal() {
        modalWindow.classList.remove("is_open");
    }

    openButton.addEventListener('click', function() {
        // The user's login is shown in the header only when someone is signed in
        if (!document.getElementById("h4_login")) {
            alert("Create an account or sign in to apply for a program.");
            window.location.href = "sign_up.php";
            return;
        }
        modalWindow.classList.add("is_open");
        document.getElementById("name").focus();
    });

    closeButton.addEventListener('click', closeModal);

    modalWindow.addEventListener('click', function(event) {
        if (event.target === modalWindow) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeModal();
        }
    });
});
