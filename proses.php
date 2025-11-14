<?php
$nama = $_POST['nama'];
$nilai = $_POST['nilai'];

if ($nilai < 0 || $nilai > 100) {
    echo "Error: Nilai harus antara 0 sampai 100!";
    exit;
}

if ($nilai >= 70) {
    $status = "Pass";
    $statusClass = "pass";
    $icon = "✓";
} else {
    $status = "Fail";
    $statusClass = "fail";
    $icon = "✗";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Results - Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="logo-center">ACADEMY</div>
        <h1>Assessment Results</h1>
        <div class="divider"></div>
        <p class="subtitle">Performance Evaluation</p>
    </section>

    <!-- Main Container -->
    <div class="container">
        <div class="result-card">
            <div class="result-icon"><?php echo $icon; ?></div>
            <h2 class="result-title">Evaluation Complete</h2>
            <div class="divider"></div>

            <div class="result-detail">
                <div class="detail-row">
                    <span class="detail-label">Student Name</span>
                    <span class="detail-value"><?php echo htmlspecialchars($nama); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Grade Score</span>
                    <span class="detail-value"><?php echo $nilai; ?></span>
                </div>
            </div>

            <div class="status-badge <?php echo $statusClass; ?>">
                <?php echo $status; ?>
            </div>

            <a href="index.php" class="btn-secondary">Return to Form</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Academy Assessment Portal. All Rights Reserved.</p>
    </footer>
</body>
</html>