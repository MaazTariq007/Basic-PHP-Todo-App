<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['delete'])) {
    $deleted_id = $_POST['deletedrow'];

    $sql_deleted_query = "DELETE FROM `todolist` WHERE id = $deleted_id";
    try {
        mysqli_query($conn, $sql_deleted_query);
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <?php include 'navbar.php' ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Search -->
        <form class="max-w-lg mx-auto mb-8" method="post">
            <div class="relative shadow-sm">
                <input type="search" id="default-search" name="searchvalue"
                    class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-10 pr-24 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                    placeholder="Search tasks by title..." />
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 20 20" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <button type="submit" name="search"
                    class="absolute right-2.5 bottom-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Search
                </button>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-left">Title</th>
                        <th class="p-3 text-left">Description</th>
                        <th class="p-3 text-left">Day</th>
                        <th class="p-3 text-left">Created</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $sql_fetch = "";

                    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['search'])) {
                        $search_value = $_POST['searchvalue'];
                    }

                    if (!empty($search_value)) {
                        $sql_fetch = "SELECT * FROM `todolist` WHERE title LIKE '%$search_value%'";
                    } else {
                        $sql_fetch = "SELECT * FROM `todolist`";
                    }

                    $result = mysqli_query($conn, $sql_fetch);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr class="hover:bg-gray-50 transition">
                                <td class="p-3 font-semibold">' . htmlspecialchars($row['title']) . '</td>
                                <td class="p-3">' . htmlspecialchars($row['description']) . '</td>
                                <td class="p-3">' . htmlspecialchars($row['day']) . '</td>
                                <td class="p-3 text-gray-500 text-xs">' . htmlspecialchars(date("M d, Y h:i A", strtotime($row['created_at']))) . '</td>
                                <td class="p-3 flex items-center justify-center space-x-2">
                                    <a href="edit.php?item_id=' . $row['id'] . '" 
                                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-xs font-medium shadow-sm transition">
                                        Edit
                                    </a>
                                    <form method="post" class="inline">
                                        <input type="hidden" name="deletedrow" value="' . $row['id'] . '">
                                        <button name="delete" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs font-medium shadow-sm transition">
                                            Done
                                        </button>
                                    </form>
                                </td>
                               </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="p-6 text-center text-gray-500">No data found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>