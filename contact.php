<?php
$status = "";
$user_name = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_name = htmlspecialchars($_POST['full_name']);
    $user_email = htmlspecialchars($_POST['email']);
    $user_service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['project_details']);

    $is_localhost = ($_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1');

    if ($is_localhost) {
        $status = "success";
    } else {

        $to = "abdulrafay3129@gmail.com";
        $subject = "New Project Inquiry - $user_service";

        $body = "
        <html>
        <body style='font-family:Arial'>
            <h2>New Contact Request</h2>
            <p><b>Name:</b> $user_name</p>
            <p><b>Email:</b> $user_email</p>
            <p><b>Service:</b> $user_service</p>
            <p><b>Message:</b><br>$message</p>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: $user_email\r\n";

        if (mail($to, $subject, $body, $headers)) {
            $status = "success";
        } else {
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | Abdul Rafay</title>

<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

:root{
    --bg:#0b0f19;
    --card:#111827;
    --accent:#6366f1;
    --text:#f9fafb;
    --dim:#9ca3af;
    --border:#1f2937;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Urbanist',sans-serif;
}

body{
    background:var(--bg);
    color:var(--text);
}

/* NAVBAR */
nav{
    position:fixed;
    top:0;
    width:100%;
    padding:20px 10%;
    background:rgba(11,15,25,0.9);
    backdrop-filter:blur(12px);
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid var(--border);
    z-index:1000;
}

.logo{
    font-size:30px;
    font-weight:900;
}
.logo span{color:var(--accent)}

.nav-links a{
    text-decoration:none;
    color:var(--dim);
    margin-left:25px;
    font-weight:600;
}
.nav-links a:hover{color:var(--accent)}

/* LAYOUT */
.container{
    padding:140px 10% 80px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
}

/* LEFT */
.left h1{
    font-size:55px;
    font-weight:900;
}

.left p{
    color:var(--dim);
    margin-top:15px;
    line-height:1.7;
}

.info{
    margin-top:40px;
}

.info-item{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
}

.icon{
    width:50px;
    height:50px;
    background:var(--card);
    border:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    color:var(--accent);
}

/* SOCIAL */
.social{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.social a{
    width:45px;
    height:45px;
    background:var(--card);
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    color:var(--dim);
    border:1px solid var(--border);
    transition:0.3s;
}

.social a:hover{
    color:var(--accent);
    transform:translateY(-3px);
}

/* FORM */
.form{
    background:var(--card);
    padding:35px;
    border-radius:18px;
    border:1px solid var(--border);
}

.input{
    width:100%;
    padding:15px;
    margin-top:10px;
    background:#0b0f19;
    border:1px solid var(--border);
    color:white;
    border-radius:10px;
    outline:none;
}

label{
    font-weight:600;
    font-size:13px;
    color:var(--dim);
}

button{
    width:100%;
    margin-top:20px;
    padding:15px;
    border:none;
    border-radius:10px;
    background:var(--accent);
    color:white;
    font-weight:800;
    cursor:pointer;
}

/* ALERT */
.alert{
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    font-weight:700;
}

.success{
    background:rgba(99,102,241,0.15);
    border:1px solid var(--accent);
    color:var(--accent);
}

.error{
    background:rgba(255,0,0,0.1);
    border:1px solid red;
    color:red;
}

/* RESPONSIVE */
@media(max-width:900px){
    .container{
        grid-template-columns:1fr;
    }
}
footer{
    background:#0a0f1c;
    border-top:1px solid var(--border);
    padding:50px 10%;
    text-align:center;
    margin-top:80px;
}

footer h3{
    font-size:24px;
    margin-bottom:10px;
}

footer p{
    color:var(--dim);
    font-size:14px;
    margin-top:5px;
    line-height:1.6;
}
@media(max-width:900px){
    .about{
        grid-template-columns:1fr;
    }

    .project{
        grid-template-columns:1fr;
    }

    .img-box{
        height:350px;
    }
}

</style>
</head>

<body>

<nav>
    <div class="logo">AR<span>.</span></div>
    <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="about.html">About</a>
        <a href="projects.html">Projects</a>
        <a href="contact.php">Contact</a>
    </div>
</nav>

<div class="container">

<!-- LEFT -->
<div class="left">

<h1>Let’s Work Together</h1>

<p>Have a project idea? I can help you build scalable backend systems, modern UI and full web applications.</p>

<div class="info">

<div class="info-item">
<div class="icon"><i class="fas fa-envelope"></i></div>
<div>abdulrafay3129@gmail.com</div>
</div>

<div class="info-item">
<div class="icon"><i class="fas fa-map-marker-alt"></i></div>
<div>Karachi, Pakistan</div>
</div>

</div>

<div class="social">
<a href="https://linkedin.com/in/abdul-rafay-91b837406" target="_blank"><i class="fab fa-linkedin"></i></a>
<a href="https://instagram.com/abdul_rafay.100" target="_blank"><i class="fab fa-instagram"></i></a>
</div>

</div>

<!-- FORM -->
<div class="form">

<?php if($status=="success"): ?>
<div class="alert success">Message sent successfully 🚀</div>
<?php elseif($status=="error"): ?>
<div class="alert error">Something went wrong ❌</div>
<?php endif; ?>

<form method="POST">

<label>Name</label>
<input class="input" type="text" name="full_name" required>

<label>Email</label>
<input class="input" type="email" name="email" required>

<label>Service</label>
<select class="input" name="service" required>
<option>Web Development</option>
<option>Backend PHP/MySQL</option>
<option>Full Stack</option>
<option>UI Design</option>
</select>

<label>Message</label>
<textarea class="input" name="project_details" rows="5" required></textarea>

<button type="submit">Send Message</button>

</form>

</div>

</div>
<footer>
    <h3>Abdul Rafay</h3>
    <p>Backend Developer specializing in PHP, MySQL & scalable web systems</p>
    <p>Focused on building real-world applications with clean architecture</p>
    <p>Based in Pakistan</p>
    <p>© 2026 Abdul Rafay. All rights reserved.</p>
</footer>

</body>
</html>