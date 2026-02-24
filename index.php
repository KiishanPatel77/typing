<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Typing Speed Test - Welcome</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;

            /* 🔥 Same Dark Blue Gradient as Result Page */
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        }

        .card{
            width:700px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border-radius:25px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,0.6);
            color:white;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(20px);}
            to{opacity:1; transform:translateY(0);}
        }

        .title{
            font-weight:700;
            font-size:30px;
        }

        .subtitle{
            font-size:14px;
            opacity:0.85;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
            border:none;
            background:rgba(255,255,255,0.1);
            color:white;
        }

        .form-control::placeholder{
            color:#ccc;
        }

        .form-control:focus{
            box-shadow:0 0 15px rgba(0,212,255,0.6);
            background:rgba(255,255,255,0.15);
            color:white;
        }

        .btn-custom{
            border-radius:12px;
            padding:12px;
            font-weight:600;
            background:#00d4ff;
            border:none;
            color:#000;
            transition:0.3s;
        }

        .btn-custom:hover{
            background:#00a8cc;
            transform:scale(1.05);
            box-shadow:0 10px 25px rgba(0,0,0,0.4);
        }

        .footer-text{
            font-size:13px;
            opacity:0.8;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card text-center">

                <h2 class="title mb-2">Typing Speed Test</h2>

                <p class="subtitle mb-4">
                    Improve your typing speed and accuracy 🚀
                </p>

                <form action="select.php" method="POST">

                    <div class="mb-3 text-start">
                        <label class="form-label fw-semibold text-white">
                            Enter Your Name
                        </label>

                        <input type="text" 
                               name="username" 
                               class="form-control" 
                               placeholder="Type your name here..."
                               required>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-custom">
                            Start Test →
                        </button>
                    </div>

                </form>

                <div class="footer-text">
                    ⏳ Choose time • ⚡ Check speed • 🏆 Get Results
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>