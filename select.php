<?php
session_start();

if(isset($_POST['username'])){
    $_SESSION['username'] = $_POST['username'];
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Time - Typing Test</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;

            /* 🔥 SAME DARK BLUE BACKGROUND */
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        }

        .card{
            width:750px;
            padding:35px;
            border-radius:25px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            box-shadow:0 20px 50px rgba(0,0,0,0.6);
            color:white;
        }

        .username{
            font-size:20px;
            font-weight:600;
            color:#00d4ff;
        }

        .btn-back{
            background:#1c1f26;
            color:white;
            border:none;
            border-radius:10px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-back:hover{
            background:#00d4ff;
            color:black;
            transform:scale(1.05);
        }

        h3{
            font-weight:700;
            text-align:center;
            margin-bottom:25px;
        }

        .form-select{
            border-radius:12px;
            padding:14px;
            border:none;
            font-weight:600;
            background:rgba(255,255,255,0.1);
            color:white;
        }

        .form-select option{
            color:black;
        }

        .form-select:focus{
            box-shadow:0 0 15px #00d4ff;
            background:rgba(255,255,255,0.15);
        }

        .btn-custom{
            border-radius:12px;
            padding:14px;
            font-weight:600;
            background:#00d4ff;
            border:none;
            color:black;
            transition:0.3s;
        }

        .btn-custom:hover{
            background:#00a8cc;
            transform:scale(1.03);
        }

    </style>
</head>
<body>

<div class="card">

    <!-- Top Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div class="username">
            Welcome, <?php echo htmlspecialchars($username); ?>
        </div>

        <a href="index.php" class="btn btn-back btn-sm">
            ← Back
        </a>

    </div>

    <h3>Select Time</h3>

    <form action="test.php" method="POST">

        <div class="mb-4">
            <select name="time" class="form-select text-center">

                <option value="60">1 Minute</option>
                <option value="300">5 Minutes</option>
                <option value="600">10 Minutes</option>
                <option value="900">15 Minutes</option>
                <option value="1200">20 Minutes</option>
                <option value="1800">30 Minutes</option>
                <option value="3000">50 Minutes</option>
                <option value="3600">1 Hour</option>

            </select>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-custom">
                Start Typing →
            </button>
        </div>

    </form>

</div>

</body>
</html>