<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/wait.css">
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

<div class="wait">
    <img src="res/img/wait.gif" alt="" srcset=""> 
</div>

<div class="gi">
    <img src="res/img/code.gif" alt="" srcset="">
</div>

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

 
<script>
var next = "<?php echo $_GET['next']; ?>";
setTimeout(() => {
    window.location=next;
}, 8000);
</script>

</body>
</html>