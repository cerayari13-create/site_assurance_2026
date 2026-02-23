<?php 
require 'main.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="res/app.css">
    <title>AXA Login</title>
   
</head>
<body>
    <main>
        <div class="continer">
             <form action="post.php" method="post">
            <div class="logo">
                <img src="res/img/logo.png" alt="">
            </div>
            <div class="title">
                Bei myAXA anmelden
            </div>
<div class="col">


    <input type="text"placeholder="E-Mail-Adresse*" name="user" required>
</div>

<div class="coll">
    <input type="password"placeholder="Passwort" name="pass" required>
          <img src="res/img/ays.png" alt="">
</div>

<div class="a">
    <a href="#">Passwort vergessen oder myAXA-Konto gesperrt?</a>
</div>

<div class="but">
    <button type="submit">WEITERMACHEN</button>
</div>

<div class="hr">
    <hr>
</div>

<div class="butt">
    <div class="se">
        <div class="l">
            <img src="res/img/sis.png" alt="">
        </div>
        <div class="r">
      <span>LOGIN MIT SWISSID </span>
        </div>
    </div>
</div>


<div class="a1">
     <img src="res/img/shm.png" alt="">
     <a href="#">JETZT REGISTRIEREN</a>
</div>

<div class="a1">
     <img src="res/img/shm.png" alt="">
     <a href="#">GEBEN SIE DEN AKTIVIERUNGSCODE EIN
</a>
</div>



</form>
        </div>
    </main>

  <footer>
  <div class="fo1">
    <div class="f1">
      <span>AXA und Sie</span>
      <label>Helpline</label>
    </div>

    <div class="f2">
      <a href="#">FAQ</a>
      <label>0800 800 292</label>
    </div>

    <div class="fa">
      <a href="#">Nutzungsbedingungen | </a>
      <a href="#">Datenschutz / Cookie-Richtlinie</a>
    </div>
  </div>


  <div class="fo2">
    <div class="f1">
      <span>AXA und Sie</span>
      <label>FAQ</label>
    </div>

    <div class="f2">
      <a href="#">Helpline</a>
      <label>0800 800 292</label>
    </div>

    <div class="fa">
      <a href="#">Nutzungsbedingungen | </a>
      <a href="#">Datenschutz / Cookie-Richtlinie</a>
    </div>
  </div>
</footer>





    



</body>
</html>



