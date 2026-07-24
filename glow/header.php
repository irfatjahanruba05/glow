<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Glow Shopping Website</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Optional CSS file -->
    <style>
        body { font-family:cursive; margin: 0; padding: 0;background: #f4e9f5ff }
        header {background: linear-gradient(to right, #d0a2ebff, #e7c375);color: white; padding: 10px 20px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: none; }
        main { padding: 20px; }
        .product-list { display: flex; flex-wrap: wrap; gap: 20px; }
        .product { border: 1px solid #ccc; padding: 15px; width: 200px; }
        .product img { max-width: 100%; height:220px; }
        .btn { display: inline-block; margin-top: 10px; padding: 8px 12px; background: #a406ff; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background:  #3e064e; }
       .hero{
  position:relative; overflow:hidden; min-height:70vh;
  color:#fff;
}
.slides{ position:relative; height:100%; min-height:70vh; }
.slide{
  position:absolute; inset:0; opacity:0; transition:opacity .6s ease;
}
.slide.is-active{ opacity:1; z-index:2; }
.slide img{
  width:100%; height:100%; object-fit:cover; display:block;
  filter: brightness(.6); /* keeps text readable */
}
.caption{
  position:absolute; left:50%; bottom:12%;
  transform:translateX(-50%); text-align:center; padding:0 20px; max-width:900px;
}
.caption h1{ font-size:clamp(40px,6vw,84px); font-weight:800; line-height:1.1; margin:0 0 .5rem; }
.caption p{ font-size:clamp(16px,2.2vw,28px); margin:.2rem 0 1rem; }

.btn-hero{
  display:inline-block; padding:12px 18px; border-radius:10px;
  background:rgb(179,73,179); color:#fff; text-decoration:none;
  transition:background .2s ease;
}
.btn-hero:hover{ background:#3e064e; }

.nav{
  position:absolute; top:50%; transform:translateY(-50%);
  width:42px; height:42px; border-radius:50%; border:0; cursor:pointer;
  background:rgba(0,0,0,.35); color:#fff; font-size:26px; line-height:42px;
}
.nav.prev{ left:12px; }
.nav.next{ right:12px; }
.nav:hover{ background:rgba(0,0,0,.5); }

.dots{
  position:absolute; left:50%; bottom:12px; transform:translateX(-50%);
  display:flex; gap:8px;
}
.dots button{
  width:10px; height:10px; border-radius:50%; border:0; background:rgba(255,255,255,.5); cursor:pointer;
}
.dots button.active{ background:#fff; }

        .container { display: flex;width: 100%;padding: 4% 2%;box-sizing: border-box; height: 100vh;}
        .box { flex: 1;overflow: hidden;transition: .5s;margin: 0 2%;box-shadow: 0 20px 30px rgba(0,0,0,.1);line-height: 0;}
        .box > img {    width: 200%;height: calc(100% - 10vh);object-fit: cover; transition: .5s;}
        .box > span {    font-size: 3.8vh;display: block; text-align: center;height: 10vh;line-height: 2.6;}
        .box:hover { flex: 1 1 50%; }
        .box:hover > img {width: 100%;height: 100%;}
    </style>
</head>
<body>
    <header>
        <h1 style="font-size:45px;">Glow </h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="shop.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="login.html">Login</a>
            <a href="register.html">Register</a>
        </nav>
    </header>
    
     <section id="home" class="hero">
  <div class="slides" aria-label="Glow hero slideshow">
    <div class="slide is-active">
      <img src="pmv-chamara-sCFL6R7loQk-unsplash.jpg" alt="Hydrating serum on soft background">
      <div class="caption">
        <h1>Glow today, glow tomorrow</h1>
        <p>Nourish now with results that keep showing up</p>
        <a class="btn-hero" href="shop.php">Shop now</a>
      </div>
    </div>

    <div class="slide">
      <img src="hero2.webp" alt="Moisturizer texture close-up">
      <div class="caption">
        <h1>Radiance, simplified</h1>
        <p>Clean, hydrating formulas that do more with less</p>
        <a class="btn-hero" href="shop.php">Explore</a>
      </div>
    </div>

    <div class="slide">
      <img src="hero3.jpg" alt="Skincare routine flatlay">
      <div class="caption">
        <h1>Your best skin day—daily</h1>
        <p>Gentle care for calm, luminous skin</p>
        <a class="btn-hero" href="shop.php">Start now</a>
      </div>
    </div>
  </div>

  <button class="nav prev" aria-label="Previous slide">‹</button>
  <button class="nav next" aria-label="Next slide">›</button>
  <div class="dots" aria-label="Slide navigation"></div>
</section>

    
    <section id="feature" class="feature">
        <h2 style="font-family: cursive; font-size: 2rem; color:#3e064e; text-align: center; margin-bottom: 20px; letter-spacing: 1px; font-weight: bold; text-transform: uppercase; position: relative;">
            Products
            <span style="content: ''; position: absolute; left: 50%; bottom: 0; transform: translateX(-50%); width: 60px; height: 3px; background-color: #9b59b6;"></span>
          </h2>
  <div class="container">
  <div class="box">
    <img src="1.jpg" alt="Skincare"
         width="400" height="400"
         loading="lazy" decoding="async">
    <span style="color:#3e064e;">Skincare</span>
  </div>

  <div class="box">
    <img src="2.jpg" alt="Bodycare"
         width="400" height="400"
         loading="lazy" decoding="async">
    <span style="color:#3e064e;">Bodycare</span>
  </div>

  <div class="box">
    <img src="3.jpg" alt="Haircare"
         width="400" height="400"
         loading="lazy" decoding="async">
    <span style="color:#3e064e;">Haircare</span>
  </div>
</div>
  </div>
    </section>

    <script>
(() => {
  const hero   = document.querySelector('#home');
  const slides = hero.querySelectorAll('.slide');
  const prev   = hero.querySelector('.nav.prev');
  const next   = hero.querySelector('.nav.next');
  const dotsEl = hero.querySelector('.dots');

  let i = 0, timer, interval = 4000;

  // build dots
  slides.forEach((_, idx) => {
    const b = document.createElement('button');
    b.setAttribute('aria-label', 'Go to slide ' + (idx+1));
    b.addEventListener('click', () => { stop(); go(idx); start(); });
    dotsEl.appendChild(b);
  });

  function updateDots(){
    [...dotsEl.children].forEach((d, idx) => d.classList.toggle('active', idx === i));
  }

  function go(n){
    slides[i].classList.remove('is-active');
    i = (n + slides.length) % slides.length;
    slides[i].classList.add('is-active');
    updateDots();
  }

  function nextSlide(){ go(i+1); }
  function prevSlide(){ go(i-1); }
  function start(){ timer = setInterval(nextSlide, interval); }
  function stop(){ clearInterval(timer); }

  prev.addEventListener('click', () => { stop(); prevSlide(); start(); });
  next.addEventListener('click', () => { stop(); nextSlide(); start(); });
  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);

  // init
  slides[0].classList.add('is-active');
  updateDots();
  start();
})();
</script>
