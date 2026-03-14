<?php
// Ini-include natin ang db.php para magamit ang database connection ($conn)
include 'db.php';

// Variable na mag-iindicate kung successful ang pag-add ng student
$success = false;

// Variable na maglalaman ng error message kung sakaling may problem sa query
$error = '';

// Chine-check kung na-click ang Save button sa form
if (isset($_POST['save'])) {

    // Kinukuha ang data na galing sa form inputs
    $name = $_POST['name'];      // pangalan ng student
    $course = $_POST['course'];  // course ng student
    $email = $_POST['email'];    // email ng student

    // SQL query para mag INSERT ng bagong student sa database
    $sql = "INSERT INTO students(name, course, email) VALUES('$name', '$course', '$email')";

    // I-eexecute ang query
    if ($conn->query($sql) === TRUE) {

        // Kapag successful ang insert
        $success = true;

    } else {

        // Kapag may error sa query, ise-save ang error message
        $error = $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <!-- Basic page setup -->
    <meta charset="UTF-8">

    <!-- Para responsive sa mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title ng webpage -->
    <title>Add Student</title>

    <style>
        /* Root colors para consistent ang theme ng design */
        :root { --blue: #0f4c81; --white: #fff; --soft: #f5f9ff; --text: #1d3453; }

        /* Reset box sizing */
        * { box-sizing: border-box; }

        /* Body styling ng page */
        body { margin:0; font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(180deg, #f5f9ff 0%, #eaf2ff 100%); color: #1b304f; }

        /* Card container ng form */
        .card { width:min(560px,95%); margin:2.2rem auto; background:#fff; border:1px solid #dbe6f2; border-radius: 12px; padding:1rem 1.1rem 1.2rem; box-shadow:0 8px 24px rgba(22,52,104,.08); }

        /* Title style */
        h2 { margin:0; color:#0f4c81; font-size:1.45rem; }

        /* Subtitle style */
        .subtitle { font-size:.9rem; color:#405b7c; margin:.3rem 0 1rem; }

        /* Form layout */
        form { display:grid; gap:.65rem; }

        /* Label styling */
        label { font-weight:600; color:#2b4567; }

        /* Input fields */
        input { width:100%; height:2.3rem; padding:.45rem .55rem; border:1px solid #b0c8df; border-radius:8px; background:#fff; }

        /* Kapag naka-focus ang input */
        input:focus { border-color:#2f6fb9; outline:none; box-shadow:0 0 0 3px rgba(47,111,185,.12); }

        /* Buttons container */
        .actions { display:flex; align-items:center; gap:.55rem; margin-top:.6rem; }

        /* Button styling */
        .btn { text-decoration:none; color:#fff; background:#0f4c81; border:none; border-radius:8px; padding:.52rem .95rem; font-weight:700; cursor:pointer; transition:.2s; }

        /* Hover effect ng button */
        .btn:hover { background:#1d75b8; }

        /* Link styling */
        .link { color:#0f4c81; text-decoration:none; font-weight:600; }

        .link:hover { text-decoration:underline; }

        /* Success message box */
        .success { background:#e8f6ff; border:1px solid #bcdff8; color:#0e4d8b; border-radius:8px; padding:.5rem .7rem; margin: .7rem 0; }
    </style>
</head>

<body>

    <!-- Main container ng form -->
    <div class="card">

        <h2>Add Student</h2>
        <div class="subtitle">Enter student details and save.</div>

        <?php
        // Kapag successful ang pag-add ng student
        if (isset($_POST['save']) && $success):
        ?>

            <!-- Success message -->
            <div class="success">
                Student Added! <a class="link" href="index.php">Back to List</a>
            </div>

            <?php exit(); ?>

        <?php
        // Kapag may error sa query
        elseif (isset($_POST['save']) && !$success && $error):
        ?>

            <!-- Error message -->
            <div class="success" style="background:#fdefef; border-color:#f7c0c4; color:#7a1928;">
                Error: <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <!-- Form para mag-add ng student -->
        <form method="POST" action="">

            <!-- Input for Name -->
            <div>
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>

            <!-- Input for Course -->
            <div>
                <label>Course:</label>
                <input type="text" name="course" required>
            </div>

            <!-- Input for Email -->
            <div>
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>

            <!-- Save button -->
            <div class="actions">
                <button class="btn" type="submit" name="save">Save</button>

                <!-- Link pabalik sa student list -->
                <a class="link" href="index.php">Back to List</a>
            </div>

        </form>

    </div>

</body>
</html>