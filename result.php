<?php
session_start();

$username = $_SESSION['username'] ?? "Guest";
$time = $_SESSION['time'] ?? 60;
$typedText = $_POST['typedText'] ?? "";

$totalWords = str_word_count($typedText);
$minutes = $time / 60;
$wpm = $minutes > 0 ? round($totalWords / $minutes) : 0;

$mins = floor($time / 60);
$secs = $time % 60;
$formattedTime = sprintf("%02d:%02d", $mins, $secs);
?>

<!DOCTYPE html>
<html>
<head>
<title>Typing Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Poppins',sans-serif;

    /* 🔥 Dark Blue Gradient */
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
}

.result-card{
    width:750px;
    padding:30px;
    border-radius:25px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    color:white;
    text-align:center;
    box-shadow:0 20px 50px rgba(0,0,0,0.6);
}

.username{
    font-size:28px;
    font-weight:700;
    margin-bottom:15px;
}

.result-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:15px;
    margin-top:20px;
}

.score-box{
    background:rgba(255,255,255,0.08);
    padding:15px;
    border-radius:15px;
    font-size:18px;
}

.highlight{
    font-size:22px;
    font-weight:bold;
    color:#00d4ff;
}

.btn-restart{
    margin-top:25px;
    padding:12px;
    border-radius:12px;
    font-weight:600;
    background:#00d4ff;
    border:none;
    color:#000;
}

.btn-restart:hover{
    background:#00a8cc;
}
</style>
</head>

<body>

<div class="result-card">

    <h2>🏆 Typing Test Result</h2>

    <div class="username">
        username : <?php echo htmlspecialchars($username); ?>
    </div>

    <div class="result-grid">

        <div class="score-box">
            ⏱ Duration <br>
            <span class="highlight"><?php echo $formattedTime; ?></span>
        </div>

        <div class="score-box">
            🚀 Speed (WPM) <br>
            <span class="highlight"><?php echo $wpm; ?></span>
        </div>

        <div class="score-box">
            📝 Total Words <br>
            <span class="highlight"><?php echo $totalWords; ?></span>
        </div>

        <div class="score-box">
            🎯 Level <br>
            <span class="highlight">
                <?php 
                    if($wpm < 20) echo "Beginner";
                    elseif($wpm < 40) echo "Intermediate";
                    else echo "Pro";
                ?>
            </span>
        </div>

    </div>

    <a href="index.php" class="btn btn-restart w-100">
        🔁 Restart Test
    </a>

</div>

</body>
</html>