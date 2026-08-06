<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Spider-Man Student Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Bangers&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    background:
    radial-gradient(circle at top,#ff304f 0%,transparent 25%),
    radial-gradient(circle at bottom,#001845 0%,transparent 30%),
    linear-gradient(135deg,#8B0000,#001845);
    overflow:hidden;
}

/* Spider Web */
body::before{
    content:"";
    position:absolute;
    width:700px;
    height:700px;
    border-radius:50%;
    background:
    repeating-radial-gradient(circle,
    transparent 0 18px,
    rgba(255,255,255,.08) 18px 20px),
    repeating-conic-gradient(
    rgba(255,255,255,.08) 0deg 2deg,
    transparent 2deg 18deg);
    opacity:.3;
}

.card{
    width:430px;
    background:rgba(255,255,255,.95);
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,.45);
    position:relative;
    z-index:1;
    transition:.35s;
}

.card:hover{
    transform:translateY(-8px);
}

.header{
    background:linear-gradient(135deg,#d90429,#001845);
    text-align:center;
    color:white;
    padding:35px;
    position:relative;
}

.header::after{
    content:"";
    position:absolute;
    left:0;
    right:0;
    bottom:-20px;
    height:40px;
    background:white;
    border-radius:50%;
}

.spider{
    font-size:70px;
    margin-bottom:10px;
}

.header h1{
    font-family:'Bangers',cursive;
    letter-spacing:3px;
    font-size:48px;
    text-shadow:3px 3px 10px rgba(0,0,0,.4);
}

.header p{
    margin-top:8px;
    letter-spacing:2px;
}

.content{
    padding:45px 30px 25px;
}

.info{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px;
    margin-bottom:12px;
    border-radius:12px;
    transition:.3s;
}

.info:nth-child(odd){
    background:#f6f6f6;
}

.info:hover{
    background:#ffe9ec;
    transform:translateX(6px);
}

.label{
    font-weight:600;
    color:#001845;
}

.value{
    color:#c1121f;
    font-weight:700;
}

.footer{
    background:#001845;
    color:white;
    text-align:center;
    padding:18px;
    font-weight:600;
    letter-spacing:1px;
}

.footer span{
    color:#ff304f;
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
            <span class="value">BS Information Technology</span>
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
        🕸️ <span>Your Friendly Neighborhood IT Student</span> 🕸️
    </div>

</div>

</body>
</html>