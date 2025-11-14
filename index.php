<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Assessment Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="logo-center">ACADEMY</div>
        <h1>Student Assessment</h1>
        <div class="divider"></div>
        <p class="subtitle">Excellence in Education</p>
    </section>

    <!-- Main Container -->
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2>Grade Evaluation</h2>
                <p>Enter student information below</p>
            </div>

            <form action="proses.php" method="POST">
                <div class="form-group">
                    <label for="nama">Student Name</label>
                    <input type="text" id="nama" name="nama" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label for="nilai">Grade Score</label>
                    <input type="number" id="nilai" name="nilai" min="0" max="100" placeholder="Enter score (0-100)" required>
                </div>

                <button type="submit" class="btn-primary">Evaluate Performance</button>

                <div class="info-box">
                    <p><strong>Assessment Criteria:</strong> Students must achieve a minimum score of 70 to pass this evaluation.</p>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Academy Assessment Portal. All Rights Reserved.</p>
    </footer>
</body>
</html>