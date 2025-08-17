<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Todo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-blue-50 to-white min-h-screen flex flex-col">
    <?php include 'navbar.php' ?>

    <div class="flex flex-1 items-center justify-center px-4">
        <form class="bg-white shadow-xl rounded-2xl w-full max-w-lg p-8 space-y-6 border border-gray-100"
            action="<?php $_SERVER['PHP_SELF'] ?>"
            method="post">

            <!-- Success / Error Messages -->
            <?= !empty($success) ? "<p class='text-center bg-green-100 text-green-700 font-semibold py-2 rounded-md'>$success</p>" : "" ?>
            <?= !empty($error) ? "<p class='text-center bg-red-100 text-red-700 font-semibold py-2 rounded-md'>$error</p>" : "" ?>

            <!-- Heading -->
            <h1 class="text-center text-3xl font-extrabold text-gray-800">📝 Add Todo</h1>

            <!-- Title -->
            <div class="grid gap-2">
                <label for="title" class="font-semibold text-gray-700">Title</label>
                <input type="text" name="title"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm"
                    placeholder="Enter title...">
            </div>

            <!-- Description -->
            <div class="grid gap-2">
                <label for="description" class="font-semibold text-gray-700">Description</label>
                <textarea name="description" rows="4"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm resize-none"
                    placeholder="Enter description..."></textarea>
            </div>

            <!-- Day -->
            <div class="grid gap-2">
                <label for="day" class="font-semibold text-gray-700">Day</label>
                <select name="day"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none shadow-sm">
                    <option disabled selected>Select a day</option>
                    <option>Monday</option>
                    <option>Tuesday</option>
                    <option>Wednesday</option>
                    <option>Thursday</option>
                    <option>Friday</option>
                    <option>Saturday</option>
                    <option>Sunday</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="grid">
                <input type="submit" value="Add Todo" name="todo"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200 cursor-pointer">
            </div>
        </form>
    </div>
</body>

</html>