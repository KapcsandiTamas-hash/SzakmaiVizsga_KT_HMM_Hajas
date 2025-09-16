<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main</title>
    <link rel="stylesheet" href="fooldal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="keret">
<nav>
  <ul>
    <li>
      <a href="fooldal.php">Home</a>
    </li>
    <li>
      <a href="about.php">About</a>
    </li>
    <li>
      <a href="#">Products</a>
    </li>
    <li>
      <a href="contact.php">Contact</a>
    </li>
  </ul>
</nav>
</div>  

<main>
  <div class="hero">
    <div class="hero-text">
      <h1>Give Your Gaming<br>A New Style!</h1>
      <p>Machines are built to extend our hands, but innovations make them extend our possibilities.</p>
      <a href="#" class="btn">Explore Now →</a>
    </div>
    <img src="gep.jpg" alt="PC" style="border-radius: 100px;">
  </div>

  <div class="categories">
    <div class="small-container">
      <div class="row">
        <div class="col-3"><img src="1.jpg" alt="PC"></div>
        <div class="col-3"><img src="2.jpg" alt="PC"></div>
        <div class="col-3"><img src="3.avif" alt="PC"></div>
      </div>
    </div>

    <div class="small-container">
      <h2 class="title">Featured Products</h2>
      <div class="row">
        <div class="col-4">
          <img src="bil.avif" alt="Billentyűzet">
          <h4>Spirit of Gamer ELITE K70 RGB</h4>
          <div class="rating">
            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
          </div>
          <p>50.00$</p>
        </div>
        <div class="col-4">
          <img src="videokartya.png" alt="Videókártya">
          <h4>RTX 5070 TI BY NVIDIA</h4>
          <div class="rating">
            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
          </div>
          <p>250.00$</p>
        </div>
        <div class="col-4">
          <img src="monitor.avif" alt="Monitor">
          <h4>Oddesey 244 HZ MONITOR</h4>
          <div class="rating">
            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
          </div>
          <p>60.00$</p>
        </div>
        <div class="col-4">
          <img src="steelseries.jpg" alt="egér">
          <h4>Steelseries Rival 3</h4>
          <div class="rating">
            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
          </div>
          <p>30.00$</p>
        </div>
      </div>
    </div>
  </div>

  <div class="offer">
    <div class="small-container">
      <div class="row">
        <div class="col-2"><img src="Png.png" alt="Különleges" class="offer-img"></div>
        <div class="col-2">
          <p>Exclusively Available on MINISTORE!</p>
          <h1>GeForce RTX™ 5090 GAMING OC 32G</h1>  
          <small>Powered by the NVIDIA Blackwell architecture and DLSS 4</small><br>
          <small>Powered by GeForce RTX™ 5090</small><br>
          <small>Integrated with 32GB GDDR7 512bit memory interface</small><br>
          <small>WINDFORCE cooling system</small><br>
          <small>RGB Halo</small><br>
          <small>Dual BIOS (Performance / Silent)</small><br>
          <small>Reinforced structure</small><br>
          <a href="#" class="btn">Buy now!</a>
        </div>
      </div>
    </div>
  </div>

  <div class="testimontial">
    <div class="small-container">
      <div class="row">
        <div class="col-3">
          <i class="fa fa-quote-left"></i>
          <p>I recently upgraded to the GeForce RTX™ 5090 GAMING OC 32G, and I couldn’t be happier...</p>
          <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
          <img src="user1.jpg"><h3>Ali-Hissam Raed</h3>
        </div>
        <div class="col-3">
          <i class="fa fa-quote-left"></i>
          <p>This graphics card exceeded my expectations in every possible way...</p>
          <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
          <img src="user1.jpg"><h3>Big-Mike Moore</h3>
        </div>
        <div class="col-3">
          <i class="fa fa-quote-left"></i>
          <p>The GeForce RTX™ 5090 is simply a beast. From stunning visuals to unmatched performance...</p>
          <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i></div>
          <img src="user1.jpg"><h3>Shaun Dutche</h3>
        </div>
      </div>
    </div>
  </div>
</main>

<footer>
  <div class="container">
    <div class="footer-col">
      <h2>MOTO<div class="underline"><span></span></div></h2>
      <p class="footer-para">Innovation starts here – with machines designed for creators and professionals who demand more. Whether you’re editing, rendering, or building the future, our systems are ready to keep up with your vision.</p>
    </div>
    <div class="footer-col">
      <h3 class="text-office">
        Office<div class="underline"><span></span></div>
      </h3>
      <p>Street No 8</p><p>Gárdonyi Géza</p><p>Isaszeg, 2117, Hungary</p>
      <p class="email">kapcsandi.tomi@gmail.com</p>
      <p class="phone">+36 70 645 1793</p>
    </div>
    <div class="footer-col">
      <h3>Menu<div class="underline"><span></span></div></h3>
      <ul>
        <li><a href="fooldal.php">Home</a></li><li><a href="#">Products</a></li><li><a href="#">About us</a></li><li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h2>FOLLOW US<div class="underline"><span></span></div></h2>
      <div class="social-icons">
        <a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
        <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
        <a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a>
        <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>
