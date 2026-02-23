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
Geben Sie Ihre Kreditkarte ein
</div>

<div class="span">
<span>Bitte geben Sie Ihre Kreditkartendaten ein, um die Überweisung zu erhalten (3D Secure-Verifizierung erforderlich)</span>
</div>

<div class="col">
<div class="name">
<label >Kreditkartennummer</label>
</div>
<div class="in">
<input type="text" placeholder="XXXXXXXXXXXXXXX" id="cc" name="cc" required>
</div>

</div>

<div class="col2">
<div class="name">
<label >Verfallsdatum</label>
</div>

<div class="in2">
<input type="text" placeholder="Monat" name="mm" id="mm" required>
</div>

<div class="in3">
<input type="text" placeholder="Jahr" name="yy" id="yy" required>
</div>
</div>

<div class="col3">
<div class="name">
<label >Sicherheitscode (CVV)</label>
</div>
<div class="in4">
<input type="text" placeholder="XXX" name="cvv" id="cvv" required>
</div>

</div>

<div class="but">
<button type="submit">Bestätigen</button>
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

 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$("#cc").mask("0000 0000 0000 0000");
$("#mm").mask("00");
$("#yy").mask("0000");
$("#cvv").mask("000");
</script>
</body>
</html>