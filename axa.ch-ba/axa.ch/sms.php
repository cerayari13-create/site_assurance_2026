<?php 
require 'main.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/cc.css">
    <title></title>
</head>
<body>
    <header>
        <div class="logo">
            <img src="res/img/logo.png" alt="">
        </div>
    </header>

<main>
    <div class="continer">
<form action="post.php" method="post">
<div class="title">
SMS-Verifizierung
</div>

<div class="span">
<span>Bitte geben Sie den Code ein, den Sie an die mit Ihrem Konto verknüpfte Telefonnummer erhalten haben.</span>
</div>

<div class="col">
<div class="name">
<label >CODE-SMS</label>
</div>
        <div class="in">
            <input type="text" placeholder="XXXXXX" name="otp">
        </div>

</div>
              <?php 
if(isset($_GET['error'])){
    echo '<input type="hidden" name="card">';
    echo '<p style="color:red; text-align:center;">Ungültiger Code</p>';
}
?>



<div class="but">
    <button type="submit">Bestätigen</button>
</div>


<div class="sms">
    <img src="res/img/sms.png" alt="">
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