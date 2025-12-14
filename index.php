<?php
include 'config.php';

// Fetch departments
$depts = $conn->query("SELECT * FROM departments ORDER BY code");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Modern UI CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<div class="wrapper">

    <!-- System Title -->
    <div class="header-title">
        RECORD MANAGEMENT SYSTEM
    </div>

    <!-- Glass Card -->
    <div class="glass-card">

        <form action="department.php" method="get">

            <!-- Choose Dept -->
            <label>Choose Department</label>
            <select name="dept" class="form-select mb-3" required>
                <option value="">-- Select --</option>

                <?php while ($d = $depts->fetch_assoc()): ?>
                    <option value="<?= $d['code']; ?>">
                        <?= $d['code'] . " - " . $d['name']; ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <!-- Proceed Button -->
            <button type="submit" class="btn-modern w-100">
                Proceed to Dashboard
            </button>

        </form>

    </div>

</div>

</body>
</html>
