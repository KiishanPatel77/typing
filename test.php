<?php
session_start();

if(!isset($_POST['time'])){
    header("Location: select.php");
    exit();
}

$time = $_POST['time'];
$_SESSION['time'] = $time;

$username = $_SESSION['username'] ?? "Guest";



$paragraphs = [

    60   => "Ye 1 minute ke liye paragraph hai. Yahan apna short text likho.",

    300  => "Ye 5 minute ke liye paragraph hai. Yahan thoda bada paragraph likho jo 5 minute me complete ho sake.",

    600  => "Ye 10 minute ke liye paragraph hai. Yahan aur bada paragraph likho jo practice ke liye perfect ho.",

    900  => "Ye 15 minute test ke liye paragraph hai. Yahan aur lamba content likho.",

    1200 => "Ye 20 minute ke liye paragraph hai. Yahan detailed typing practice text likho.",

    1800 => "Ye 30 minute ke liye paragraph hai. Isme long practice content daalo.",

    3000 => "Ye 50 minute ke liye paragraph hai. Advanced level typing ke liye content daalo.",

    3600 => "Ye 1 hour typing test ke liye paragraph hai. Yahan full long content likh sakte ho."
];

/* Agar selected time ka paragraph exist kare to wahi use karo */
$paragraph = $paragraphs[$time] ?? "Default paragraph yahan show hoga.";

?>

<!DOCTYPE html>
<html>
<head>
<title>Typing Test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    font-family:Arial;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.timer{
    font-size:45px;
    font-weight:bold;
    background:#111;
    padding:20px;
    border-radius:15px;
    text-align:center;
}

.paragraph{
    background:#1e1e1e;
    padding:30px;
    border-radius:15px;
    font-size:24px;
    line-height:1.8;
    color:#bbb;
}

.correct{ color:#00ff88; }
.wrong{ color:red; }

textarea{
    margin-top:20px;
    background:#121212 !important;
    color:white !important;
    font-size:20px;
    padding:15px;
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container py-4">

<div class="top-bar">
    <div>
        👤 <?php echo htmlspecialchars($username); ?>
    </div>

    <a href="select.php" class="btn btn-light btn-sm">
        ← Back
    </a>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="timer" id="timer">00:00</div>
    </div>

    <div class="col-md-9">
        <div class="paragraph" id="paragraph">
            <?php echo $paragraph; ?>
        </div>

        <textarea id="inputText" class="form-control" rows="5" placeholder="Start typing here..."></textarea>

        <form action="result.php" method="POST">
            <input type="hidden" name="typedText" id="typedText">
            <button class="btn btn-success mt-3">Finish</button>
        </form>
    </div>
</div>

</div>

<script>
let totalTime = <?php echo $time; ?>;
let timeLeft = totalTime;

let timerDisplay = document.getElementById("timer");
let input = document.getElementById("inputText");
let paragraph = document.getElementById("paragraph");
let originalText = paragraph.innerText;

let timerStarted = false;
let interval;

/* Format MM:SS */
function formatTime(seconds){
    let mins = Math.floor(seconds / 60);
    let secs = seconds % 60;

    if(mins < 10) mins = "0" + mins;
    if(secs < 10) secs = "0" + secs;

    return mins + ":" + secs;
}

timerDisplay.innerText = formatTime(timeLeft);

/* Start Timer */
function startTimer(){
    interval = setInterval(function(){
        if(timeLeft <= 0){
            clearInterval(interval);
            document.forms[0].submit();
        }
        timeLeft--;
        timerDisplay.innerText = formatTime(timeLeft);
    },1000);
}

/* Start only when typing */
input.addEventListener("input", function(){

    if(!timerStarted){
        startTimer();
        timerStarted = true;
    }

    let typed = input.value;
    let resultHTML = "";

    for(let i=0; i<originalText.length; i++){
        if(typed[i] == null){
            resultHTML += originalText[i];
        }
        else if(typed[i] === originalText[i]){
            resultHTML += "<span class='correct'>" + originalText[i] + "</span>";
        }
        else{
            resultHTML += "<span class='wrong'>" + originalText[i] + "</span>";
        }
    }

    paragraph.innerHTML = resultHTML;
});

/* Save typed text */
document.querySelector("form").addEventListener("submit", function(){
    document.getElementById("typedText").value = input.value;
});
</script>

</body>
</html>