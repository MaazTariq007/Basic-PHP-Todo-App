<?php

include 'connection.php';

$error = "";
if (isset($_GET['item_id'])) {
    $todo_id = $_GET['item_id'];

    $sql_param_fetch = "SELECT * FROM `todolist` WHERE id = $todo_id";

    $result = mysqli_query($conn, $sql_param_fetch);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $title_fetched = $row['title'];
        $description_fetched = $row['description'];
        $day_fetched = $row['day'];
    }


    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['edit'])) {
        $updated_title = $_POST['title'];
        $updated_description = $_POST['description'];
        $updated_day = $_POST['day'];

        if (!empty($updated_title) && !empty($updated_description) && !empty($updated_day)) {

            echo "???";
            $update_query = "UPDATE `todolist` SET 
                        title = '$updated_title',
                        description = '$updated_description',
                        day = '$updated_day'
                        WHERE id = $todo_id";
            try {
                mysqli_query($conn, $update_query);
                header("location:show.php");
            } catch (mysqli_sql_exception $e) {
                echo $e->getMessage();
            }
        }
    } else {
        $error = "Please fill the given fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Page</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-blue-50 to-white min-h-screen flex flex-col">
    <?php include 'navbar.php' ?>

    <div class="flex flex-1 items-center justify-center px-4">
        <form class="bg-white shadow-xl rounded-2xl w-full max-w-lg p-8 space-y-6 border border-gray-100"
            method="post">

            <!-- Heading -->
            <h1 class="text-center text-3xl font-extrabold text-gray-800">✏️ Edit Todo</h1>

            <!-- Title -->
            <div class="grid gap-2">
                <label for="title" class="font-semibold text-gray-700">Title</label>
                <input type="text" name="title"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm"
                    placeholder="Enter title..."
                    value="<?= $title_fetched ?? '' ?>">
            </div>

            <!-- Description -->
            <div class="grid gap-2">
                <label for="description" class="font-semibold text-gray-700">Description</label>
                <textarea name="description" rows="4"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm resize-none"
                    placeholder="Enter description..."><?= $description_fetched ?? '' ?></textarea>
            </div>

            <!-- Day -->
            <div class="grid gap-2">
                <label for="day" class="font-semibold text-gray-700">Day</label>
                <select name="day"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm">
                    <option disabled>Select a day</option>
                    <option value="Monday" <?= $day_fetched == 'Monday' ? 'selected' : '' ?>>Monday</option>
                    <option value="Tuesday" <?= $day_fetched == 'Tuesday' ? 'selected' : '' ?>>Tuesday</option>
                    <option value="Wednesday" <?= $day_fetched == 'Wednesday' ? 'selected' : '' ?>>Wednesday</option>
                    <option value="Thursday" <?= $day_fetched == 'Thursday' ? 'selected' : '' ?>>Thursday</option>
                    <option value="Friday" <?= $day_fetched == 'Friday' ? 'selected' : '' ?>>Friday</option>
                    <option value="Saturday" <?= $day_fetched == 'Saturday' ? 'selected' : '' ?>>Saturday</option>
                    <option value="Sunday" <?= $day_fetched == 'Sunday' ? 'selected' : '' ?>>Sunday</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="grid">
                <input type="submit" value="Update Todo" name="edit"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200 cursor-pointer">
            </div>

        </form>
    </div>
</body>

</html>