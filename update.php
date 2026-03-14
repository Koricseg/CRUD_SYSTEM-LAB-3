<?php
// Ini-include ang database connection file
include 'db.php';

// Kinukuha ang ID ng student mula sa URL parameter
// Example: update.php?id=3
$id = $_GET['id'];

// SQL query para kunin ang current data ng student
$result = $conn->query("SELECT * FROM students WHERE id=$id");

// Kinukuha ang result bilang associative array
$row = $result->fetch_assoc();

// Kapag na-click ang Update button sa form
if (isset($_POST['update'])) {

    // Kinukuha ang bagong values mula sa form inputs
    $name = $_POST['name'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    // SQL query para i-update ang record ng student
    $sql = "UPDATE students SET name='$name', course='$course', email='$email' WHERE id=$id";

    // I-eexecute ang update query
    if ($conn->query($sql) === TRUE) {

        // Kapag successful ang update
        echo "Student Updated! <br><a href='index.php'>Back to List</a>";
        exit();

    } else {

        // Kapag may error sa query
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <!-- Character encoding -->
    <meta charset="UTF-8">

    <!-- Para responsive ang page -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title ng page -->
    <title>Update Student</title>

    <style>

        /* Theme colors ng page */
        :root { --blue: #0f4c81; --white: #fff; --soft: #f4f8ff; --text:#203b5f; }

        /* Reset box sizing */
        * { box-sizing:border-box; }

        /* Body styling */
        body { margin:0; font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(180deg, #f7faff 0%, #eaf2ff 100%); color:#233f62; }

        /* Card container ng form */
        .card { width:min(560px,95%); margin:2rem auto; background:#fff; border:1px solid #dbe6f2; border-radius:12px; padding:1rem 1.1rem 1.2rem; box-shadow:0 8px 24px rgba(20,45,80,.08); }

        /* Title */
        h2 { margin:.2rem 0 .2rem; color:#0f4c81; }

        /* Subtitle */
        .subtitle { margin:0 0 1.1rem; color:#375882; font-size:.94rem; }

        /* Form layout */
        form { display:grid; gap:.65rem; }

        /* Label styling */
        label { font-weight:600; color:#2c4f75; }

        /* Input fields */
        input { width:100%; height:2.25rem; padding:.45rem .55rem; border:1px solid #b6cbe2; border-radius:8px; }

        /* Focus effect */
        input:focus { border-color:#2f6fb9; outline:none; box-shadow:0 0 0 3px rgba(47,111,185,.14); }

        /* Buttons container */
        .actions { margin-top:.9rem; display:flex; gap:.5rem; align-items:center; }

        /* Update button */
        .btn { border:none; border-radius:8px; padding:.5rem 1rem; font-weight:700; color:#fff; background:#0f4c81; cursor:pointer; }

        .btn:hover { background:#1d75b8; }

        /* Back link */
        .link { color:#0d4f88; text-decoration:none; font-weight:600; }

    </style>
</head>

<body>

    <!-- Main form container -->
    <div class="card">

        <h2>Update Student</h2>
        <div class="subtitle">Edit details and save updates.</div>

        <?php
        // Kapag na-submit ang update form
        if (isset($_POST['update'])):
        ?>

            <?php
            // I-check ulit kung successful ang update
            if ($conn->query($sql) === TRUE):
            ?>

                <!-- Success message -->
                <div style="background:#e8f6ff;border:1px solid #c3def8;color:#0d4f88;padding:.5rem .7rem;border-radius:8px;margin-bottom:.8rem;">
                    Student updated successfully.
                    <a style="color:#0f4c81;font-weight:700;" href="index.php">Go back</a>
                </div>

                <?php exit(); ?>

            <?php else: ?>

                <!-- Error message -->
                <div style="background:#fdecea;border:1px solid #f4c0c8;color:#851a2f;padding:.5rem .7rem;border-radius:8px;margin-bottom:.8rem;">
                    Error: <?php echo $conn->error; ?>
                </div>

            <?php endif; ?>

        <?php endif; ?>

        <!-- Form para mag edit ng student -->
        <form method="POST" action="">

            <!-- Name input (auto-filled gamit ang current data) -->
            <div>
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>

            <!-- Course input -->
            <div>
                <label>Course:</label>
                <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required>
            </div>

            <!-- Email input -->
            <div>
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            </div>

            <!-- Update button -->
            <div class="actions">
                <button class="btn" type="submit" name="update">Update</button>

                <!-- Link pabalik sa student list -->
                <a class="link" href="index.php">Back to List</a>
            </div>

        </form>

    </div>

</body>
</html>