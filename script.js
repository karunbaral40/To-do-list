// ============================================
// script.js - Simple validation for the task form
// ============================================

// Wait until the whole page has loaded before running our code
document.addEventListener("DOMContentLoaded", function () {

    // Get references to the elements we need
    var taskForm = document.getElementById("taskForm");
    var taskInput = document.getElementById("taskInput");
    var errorMessage = document.getElementById("errorMessage");

    // Listen for when the user tries to submit the form
    taskForm.addEventListener("submit", function (event) {

        // Get the text the user typed, and remove extra spaces
        // from the beginning and end using trim()
        var taskValue = taskInput.value.trim();

        // If the task box is empty, stop the form from submitting
        if (taskValue === "") {

            // preventDefault() stops the form from being sent to index.php
            event.preventDefault();

            // Show a friendly error message to the user
            errorMessage.textContent = "Please type a task before adding it.";

            // Put a red border on the input box to show something is wrong
            taskInput.style.borderColor = "#d32f2f";

        } else {
            // If the task is fine, clear any old error message
            errorMessage.textContent = "";
            taskInput.style.borderColor = "#cccccc";
        }
    });

    // Optional: clear the error message as soon as the user starts typing again
    taskInput.addEventListener("input", function () {
        errorMessage.textContent = "";
        taskInput.style.borderColor = "#cccccc";
    });

});
