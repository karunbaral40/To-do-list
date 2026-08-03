<?php
// ============================================
// index.php - Main page of our To-Do List app
// ============================================

// This is the name of the text file where we save all tasks.
// Every task will be stored as one line in this file.
$taskFile = "tasks.txt";

// -----------------------------------------------
// STEP 1: Handle "Add Task" when the form is submitted
// -----------------------------------------------
// We check if the form was submitted using the POST method
// and if the "task" field is not empty.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])) {

    // Get the task text typed by the user
    $newTask = $_POST["task"];

    // trim() removes extra spaces from the start and end
    $newTask = trim($newTask);

    // Only add the task if it is not empty after trimming
    if ($newTask != "") {

        // fopen opens the file in "append" mode ("a")
        // Append mode means new text is added at the end of the file
        $file = fopen($taskFile, "a");

        // Write the task followed by a new line (PHP_EOL adds a new line)
        fwrite($file, $newTask . PHP_EOL);

        // Always close the file after we are done using it
        fclose($file);
    }

    // After adding the task, redirect back to this same page.
    // This is good practice so the form does not get submitted again
    // if the user refreshes the page.
    header("Location: index.php");
    exit(); // exit() stops the script right after redirecting
}

// -----------------------------------------------
// STEP 2: Handle "Delete Task" when a delete link is clicked
// -----------------------------------------------
// We check if there is a "delete" value coming from the URL (GET request)
if (isset($_GET["delete"])) {

    // The line number of the task to delete (we send this from the delete link)
    $lineToDelete = $_GET["delete"];

    // First, read all tasks from the file into an array
    // Each line in the file becomes one item in the array
    $allTasks = file($taskFile, FILE_IGNORE_NEW_LINES);

    // If the file could not be read, make it an empty array
    if ($allTasks === false) {
        $allTasks = array();
    }

    // Open the file again, but this time in "write" mode ("w")
    // Write mode clears the file first, so we can rewrite only the tasks we want to keep
    $file = fopen($taskFile, "w");

    // Go through every task and write it back EXCEPT the one we want to delete
    foreach ($allTasks as $lineNumber => $taskText) {
        if ($lineNumber != $lineToDelete) {
            fwrite($file, $taskText . PHP_EOL);
        }
    }

    fclose($file);

    // Redirect back to the main page after deleting
    header("Location: index.php");
    exit();
}

// -----------------------------------------------
// STEP 3: Read all tasks so we can display them on the page
// -----------------------------------------------
// If the tasks file does not exist yet, create an empty one
if (!file_exists($taskFile)) {
    fopen($taskFile, "w");
}

// Read all lines from the file into an array called $tasks
$tasks = file($taskFile, FILE_IGNORE_NEW_LINES);

// If file() failed for some reason, just make $tasks an empty array
if ($tasks === false) {
    $tasks = array();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>

    <!-- Link to our CSS file for styling -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- This is the main white card in the center of the page -->
    <div class="container">

        <h1>My To-Do List</h1>

        <!-- ===================================
             FORM TO ADD A NEW TASK
             This form sends data using POST method
             to this same page (index.php)
        ==================================== -->
        <form action="index.php" method="POST" id="taskForm">
            <input
                type="text"
                name="task"
                id="taskInput"
                placeholder="Enter a new task..."
                autocomplete="off"
            >
            <button type="submit">Add Task</button>
        </form>

        <!-- A place to show an error message if the task is empty -->
        <p id="errorMessage" class="error-message"></p>

        <!-- ===================================
             LIST OF TASKS
        ==================================== -->
        <ul class="task-list">
            <?php
            // Check if there are any tasks at all
            if (count($tasks) == 0) {
                // Show a friendly message when the list is empty
                echo "<li class='no-tasks'>No tasks available</li>";
            } else {
                // Loop through every task and display it
                // $index is the line number (0, 1, 2, ...) which we use for deleting
                foreach ($tasks as $index => $taskText) {

                    // htmlspecialchars() makes sure the task text is shown as plain text
                    // and not run as HTML or JavaScript code (this keeps the app safe)
                    $safeTaskText = htmlspecialchars($taskText);

                    echo "<li>";
                    echo "<span class='task-text'>" . $safeTaskText . "</span>";
                    // The delete link sends the line number using the URL (GET method)
                    echo "<a href='index.php?delete=" . $index . "' class='delete-btn'>Delete</a>";
                    echo "</li>";
                }
            }
            ?>
        </ul>

    </div>

    <!-- Link to our JavaScript file at the bottom of the page -->
    <script src="script.js"></script>
</body>
</html>
