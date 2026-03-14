<?php
// Ini-include ang db.php para magamit ang database connection
include 'db.php';

// SQL query para kunin lahat ng records mula sa students table
// Ito ang READ operation ng CRUD
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>

    <!-- Character encoding ng webpage -->
    <meta charset="UTF-8">

    <!-- Para responsive sa mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title ng webpage -->
    <title>Student List</title>

    <style>

        /* Root colors para consistent ang theme ng UI */
        :root { --blue: #0f4c81; --blue-soft: #1d75b8; --white: #ffffff; --light: #f3f8ff; --text: #1e2f44; }

        /* Reset ng box sizing */
        * { box-sizing: border-box; }

        /* Body styling ng page */
        body { margin: 0; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(180deg, #f8fbff 0%, #eaf2ff 100%); color: var(--text); }

        /* Main container ng page */
        .wrapper { width: min(960px, 95%); margin: 2rem auto; background: var(--white); border: 1px solid #dbe6f2; border-radius: 14px; box-shadow: 0 4px 16px rgba(0,0,0,.06); padding: 1.3rem; }

        /* Header section ng page */
        .header { display: flex; align-items: center; justify-content: space-between; gap: .7rem; margin-bottom: 1rem; }

        /* Title style */
        h2 { margin: 0; font-size: 1.45rem; color: var(--blue); }

        /* Subtitle description */
        .subtitle { margin: .2rem 0 .8rem; color: #2f4f73; font-size: .95rem; }

        /* Button styling */
        .btn, .btn-primary { text-decoration: none; margin: .2rem 0; display: inline-block; font-weight: 600; border-radius: 8px; padding: .45rem .9rem; border: 1px solid transparent; background: var(--blue); color: #fff; transition: .2s ease; }

        /* Hover effect ng button */
        .btn-primary:hover, .btn:hover { transform: translateY(-1px); background: var(--blue-soft); }

        /* Table container para scrollable kung maliit ang screen */
        .table-wrap { overflow-x: auto; }

        /* Table styling */
        table { width: 100%; border-collapse: collapse; margin-top: .3rem; }

        th, td { border: 1px solid #d8e6f3; padding: .6rem .5rem; text-align: left; }

        /* Table header */
        th { background: #e3efff; color: #0c3d70; font-weight: 700; font-size: .9rem; }

        /* Table rows */
        tr { background: #fff; }

        tr:nth-child(even) { background: #fbfeff; }

        /* Action links style */
        .actions a { text-decoration: none; color: #0f4c81; font-weight: 600; }

        .actions a:hover { color: #1d75b8; }

        /* Delete button color */
        .actions a.delete { color: #be1e2d; }

        .actions a.delete:hover { color: #d63a49; }

    </style>
</head>

<body>

    <!-- Main container -->
    <div class="wrapper">

        <!-- Header ng page -->
        <div class="header">
            <div>
                <h2>Student Information</h2>

                <!-- Short description ng page -->
                <div class="subtitle">
                    View and manage students quickly from your dashboard.
                </div>
            </div>

            <!-- Button papunta sa add student page -->
            <a class="btn" href="add.php">+ Add Student</a>
        </div>

        <!-- Table container -->
        <div class="table-wrap">

            <!-- Table na magpapakita ng student records -->
            <table>

                <!-- Table headers -->
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>

                <?php
                // Loop para ipakita lahat ng students mula sa database
                while($row = $result->fetch_assoc()) {
                ?>

                <tr>

                    <!-- Student ID -->
                    <td><?php echo $row['id']; ?></td>

                    <!-- htmlspecialchars ginagamit para maiwasan ang XSS -->
                    <td><?php echo htmlspecialchars($row['name']); ?></td>

                    <td><?php echo htmlspecialchars($row['course']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <!-- Action buttons -->
                    <td class="actions">

                        <!-- Edit button papunta sa update page -->
                        <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> |

                        <!-- Delete button -->
                        <a class="delete"
                           href="delete.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this student?')">
                           Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>
    </div>

</body>
</html>