<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Spider-Man Profile</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#8B0000,#d90429,#001f54);
        }

        .card{
            width:420px;
            background:#fff;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,.4);
        }

        .header{
            background:#c1121f;
            color:white;
            text-align:center;
            padding:25px;
        }

        .header h1{
            font-size:34px;
            letter-spacing:2px;
        }

        .header p{
            margin-top:8px;
            font-size:16px;
        }

        .spider{
            font-size:70px;
            margin-top:10px;
        }

        .content{
            padding:25px;
        }

        .info{
            display:flex;
            justify-content:space-between;
            padding:12px 0;
            border-bottom:1px solid #ddd;
        }

        .label{
            font-weight:bold;
            color:#001f54;
        }

        .value{
            color:#c1121f;
            font-weight:bold;
        }

        .footer{
            text-align:center;
            padding:15px;
            background:#001f54;
            color:white;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="header">
        <div class="spider">🕷️</div>
        <h1>SPIDER-MAN</h1>
        <p>Student Profile</p>
    </div>

    <div class="content">

        <div class="info">
            <span class="label">Student Name</span>
            <span class="value">Julius Ecer Amador</span>
        </div>

        <div class="info">
            <span class="label">Student Number</span>
            <span class="value">0124-0545</span>
        </div>

        <div class="info">
            <span class="label">Course</span>
            <span class="value">BSIT</span>
        </div>

        <div class="info">
            <span class="label">Section</span>
            <span class="value">3D</span>
        </div>

        <div class="info">
            <span class="label">Subject</span>
            <span class="value">ITST 302</span>
        </div>

        <div class="info">
            <span class="label">Current Date</span>
            <span class="value"><?php echo date("F d, Y"); ?></span>
        </div>

    </div>

    <div class="footer">
        🕸️ Your Friendly Neighborhood IT Student 🕸️
    </div>

</div>

</body>
</html>