<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Freelancer Portfolio</title>

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family: Arial, Helvetica, sans-serif;
    }

    body{
      background:#0f172a;
      color:#fff;
      scroll-behavior:smooth;
    }

    header{
      position:fixed;
      top:0;
      width:100%;
      padding:20px 60px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      background:rgba(15,23,42,0.9);
      z-index:1000;
    }

    header h1{ color:#38bdf8; }

    header a{
      color:white;
      margin-left:20px;
      text-decoration:none;
    }

    .hero{
      height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      padding:20px;
    }

    .hero h2{
      font-size:48px;
    }

    .hero span{ color:#38bdf8; }

    .hero p{
      margin-top:20px;
      max-width:600px;
      opacity:0;
      animation:fadeIn 1.5s forwards;
      animation-delay:1s;
    }

    .hero button{
      margin-top:30px;
      padding:15px 35px;
      border:none;
      border-radius:30px;
      font-size:16px;
      background:#38bdf8;
      cursor:pointer;
    }

    .services{
      padding:100px 60px;
      background:#020617;
    }

    .services h2{
      text-align:center;
      margin-bottom:50px;
      font-size:36px;
    }

    .cards{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
      gap:30px;
    }

    .card{
      background:#0f172a;
      padding:30px;
      border-radius:15px;
      text-align:center;
      transition:0.3s;
    }

    .card:hover{
      transform:translateY(-10px);
    }

    .contact{
      padding:100px 20px;
    }

    .contact h2{
      text-align:center;
      margin-bottom:40px;
      font-size:36px;
    }

    form{
      max-width:500px;
      margin:auto;
      background:#020617;
      padding:40px;
      border-radius:15px;
    }

   input, textarea{
width:100%;
margin-bottom:20px;
padding:15px;
border:none;
border-radius:8px;
font-size:16px;
outline:none;
}


textarea{
resize:none;
height:120px;
}
    button[type="submit"]{
      width:100%;
      padding:15px;
      border:none;
      border-radius:30px;
      background:#38bdf8;
      font-size:18px;
      cursor:pointer;
    }

    footer{
      text-align:center;
      padding:20px;
      background:#020617;
    }

    @keyframes fadeIn{
      to{ opacity:1; }
    }
  </style>
</head>

<body>

<header>
  <h1>Freelancer</h1>
  <nav>
    <a href="#home">Home</a>
    <a href="#services">Services</a>
    <a href="#contact">Contact</a>
  </nav>
</header>

<section class="hero" id="home">
  <div>
    <h2>Hi, I am a <span id="typing"></span></h2>
    <p>I build modern, fast and responsive websites using HTML, CSS, JavaScript and backend technologies.</p>
    <button id="hireBtn">Hire Me</button>
  </div>
</section>

<section class="services" id="services">
  <h2>My Services</h2>
  <div class="cards">
    <div class="card"><h3>Web Design</h3><p>Clean and modern UI designs.</p></div>
    <div class="card"><h3>Frontend</h3><p>HTML, CSS and JavaScript based websites.</p></div>
    <div class="card"><h3>Backend</h3><p>PHP & MySQL integration.</p></div>
  </div>
</section>

<section class="contact" id="contact">
  <h2>Contact Me</h2>
  <form id="contactForm" action="registration.php" method="post">
    <input type="text" id="name" placeholder="Your Name" required   name="firstname"/>
    <input type="email" id="email" placeholder="Your Email" required  name="email"/>
   <textarea id="message" placeholder="Your Message" required name="message"></textarea>
    <button type="submit">Send Message</button>
  </form>
</section>

<footer>
  © 2025 Freelancer Portfolio
</footer>

<script>
  // ===== EVENT LISTENERS =====

  document.getElementById("hireBtn").addEventListener("click", function(){
    document.getElementById("contact").scrollIntoView({ behavior: "smooth" });
  });

  document.getElementById("contactForm").addEventListener("submit", function(){
 

    let name = document.getElementById("name").value;

  

  });

  // ===== TYPING ANIMATION =====
  const roles = ["Web Developer", "Freelancer", "UI Designer"];
  let roleIndex = 0;
  let charIndex = 0;
  const typing = document.getElementById("typing");

  function typeEffect(){
    if(charIndex < roles[roleIndex].length){
      typing.textContent += roles[roleIndex].charAt(charIndex);
      charIndex++;
      setTimeout(typeEffect, 120);
    } else {
      setTimeout(eraseEffect, 1500);
    }
  }

  function eraseEffect(){
    if(charIndex > 0){
      typing.textContent = roles[roleIndex].substring(0, charIndex - 1);
      charIndex--;
      setTimeout(eraseEffect, 80);
    } else {
      roleIndex = (roleIndex + 1) % roles.length;
      setTimeout(typeEffect, 500);
    }
  }

  typeEffect();
</script>
</body>
</html>