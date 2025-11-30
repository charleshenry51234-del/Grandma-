<?php
$messages = file_exists('messages.json') ? json_decode(file_get_contents('messages.json'), true) : [];
$familyMsg = file_exists('family-message.txt') ? nl2br(htmlspecialchars(file_get_contents('family-message.txt'))) : '';
$photos = glob("uploads/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
$videos = glob("videos/*.mp4", GLOB_BRACE);

session_start();
$admin_password = "mama2025";
if (isset($_POST['adminpass'])) {
    if ($_POST['adminpass'] === $admin_password) $_SESSION['admin_logged_in'] = true;
    else $error = "Wrong password";
}
if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }
if (!isset($_SESSION['admin_logged_in'])) {
    die('<html><head><style>body{background:#0a1a3f;color:#d4af37;display:flex;height:100vh;align-items:center;justify-content:center;margin:0;font-family:Arial}
    form{background:rgba(0,0,0,0.6);padding:50px;border-radius:20px;text-align:center} input,button{padding:15px;font-size:18px;margin:10px;border-radius:10px;border:none}</style></head>
    <body><form method="post"><h2>Admin Access</h2><input type="password" name="adminpass" required><br>
    <button type="submit" style="background:#d4af37;color:black;font-weight:bold">Enter</button></form></body></html>');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>In Loving Memory • Mrs ANASTASIA ODO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@300;500;700&family=Crimson+Text:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
:root { --gold:#d4af37; --deep:#0a1a3f; }
*{margin:0;padding:0;box-sizing:border-box}
body{background:linear-gradient(135deg,#fdf8f0 0%,#f5eee4 100%);font-family:'Crimson Text',serif;color:#1c110a}

/* HEADER & FOOTER */
.memorial-header{position:fixed;top:0;left:0;right:0;background:linear-gradient(135deg,#0a1a3f,#0f2d6b);color:white;padding:20px;text-align:center;z-index:9999;box-shadow:0 8px 30px rgba(0,0,0,0.5)}
.memorial-header h1{margin:0;font-family:'Playfair Display',serif;font-size:2.8rem;color:#d4af37;letter-spacing:3px}
.memorial-header .subtitle{font-size:1.4rem;color:#f0e6d2}
.memorial-header p{margin:8px 0 0;font-size:1.1rem;letter-spacing:4px;opacity:0.9}
.memorial-footer{background:linear-gradient(135deg,#0a1a3f,#0f2d6b);color:#d4af37;text-align:center;padding:50px 20px; margin:0 !important;font-size:1.4rem;font-style:italic;position:relative; min-height:200px; width:100vw; margin-left:calc(-50vw + 50%); left: 0; right: 0;}
.memorial-footer::before{content:'Cross';position:absolute;font-size:500px;opacity:0.05;top:50%;left:50%;transform:translate(-50%,-50%);color:#d4af37}

/* HERO */
.hero{min-height:100vh;background:linear-gradient(rgba(0,0,0,0.78),rgba(0,0,0,0.88)),url('uploads/hero.jpg') center/cover no-repeat fixed;display:flex;align-items:center;justify-content:center;text-align:center;color:white;padding-top:140px;position:relative}
.hero::after{content:'Cross';position:absolute;font-size:400px;opacity:0.06;top:50%;left:50%;transform:translate(-50%,-50%)}
.hero-name{font-family:'Playfair Display',serif;font-size:5.5rem;font-weight:700;text-shadow:0 5px 30px #000}
.hero-years{font-size:2.8rem;letter-spacing:5px;margin-bottom:50px}
.hero-quotes{height:110px;overflow:hidden;position:relative}
.quote{position:absolute;width:100%;font-size:2.1rem;font-style:italic;opacity:0;transform:translateY(40px);transition:all 1.5s}
.quote.active{opacity:1;transform:translateY(0)}
.quote:nth-child(1).active{color:#f0e6d2}
.quote:nth-child(2).active{color:#d4af37}
.quote:nth-child(3).active{color:white}
.quote:nth-child(4).active{color:#f7d9a8}

/* GOLDEN HAMBURGER & MOBILE MENU */
.hamburger{position:fixed;top:20px;right:20px;width:68px;height:68px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:99999;box-shadow:0 15px 40px rgba(212,175,55,0.6)}
.mobile-menu{position:fixed;top:0;right:-100%;width:100%;max-width:380px;height:100vh;background:#0a0e1a;z-index:9999;transition:right .5s ease;padding-top:120px;text-align:center;overflow-y:auto}
.mobile-menu a{display:block;color:white;padding:28px 50px;font-size:1.8rem;text-decoration:none;border-bottom:1px solid rgba(255,255,255,0.1)}
.mobile-menu a:hover{background:var(--gold);color:black}

/* GLASS CARDS & SLIDESHOWS */
.glass{background:rgba(255,255,255,0.93);backdrop-filter:blur(16px);border-radius:28px;padding:2.5rem;box-shadow:0 25px 60px rgba(0,0,0,0.14);margin:20px auto;max-width:900px;position:relative;z-index:1}
.photo-slideshow,.video-slideshow{height:70vh;position:relative;border-radius:28px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.2);margin:40px auto;max-width:1000px}
.photo-slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;animation:photoFade 48s infinite}
<?php foreach($photos as $i=>$p): ?>.photo-slide:nth-child(<?=$i+1?>){background-image:url('<?=$p?>');animation-delay:<?=$i*8?>s}<?php endforeach; ?>
@keyframes photoFade{0%,16.66%{opacity:0;transform:scale(1.1)}20%,36.66%{opacity:1;transform:scale(1)}41.66%,100%{opacity:0}}
.vid{position:absolute;inset:0;object-fit:cover;opacity:0;transition:opacity 2.5s}
.vid.active{opacity:1}
</style>
</head>
<bod>

<!-- HEADER -->
<header class="memorial-header">
  <h1>Mrs ANASTASIA ODO <span class="subtitle">(Nee Nweze)</span></h1>
  <p>In Loving Memory • 1955 – 2025</p>
</header>

<!-- GOLDEN HAMBURGER -->
<div class="hamburger" onclick="document.getElementById('mobileMenu').style.right='0'">
  <svg width="38" height="38" viewBox="0 0 100 80" fill="white"><rect width="100" height="12"></rect><rect y="34" width="100" height="12"></rect><rect y="68" width="100" height="12"></rect></svg>
</div>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <div style="position:absolute;top:25px;right:30px;font-size:50px;color:white;cursor:pointer" onclick="this.parentElement.style.right='-100%'">×</div>
  <a href="index.php"     onclick="this.parentElement.style.right='-100%'">Home</a>
  <a href="about.php"     onclick="this.parentElement.style.right='-100%'">About the Family</a>
  <a href="direction.php" onclick="this.parentElement.style.right='-100%'">Direction</a>
  <a href="memories.php"  onclick="this.parentElement.style.right='-100%'">Memories</a>
</div>

<!-- HERO -->
<section class="hero">
  <div>
    <h1 class="hero-name">Mama<br>Mrs ANASTASIA ODO<br>(Nee Nweze)</h1>
    <p class="hero-years">1955 – 2025 (70)</p>
    <div class="hero-quotes">
      <p class="quote active"><b>"A mother in a million • Forever our queen"</b></p>
      <p class="quote">"The heart of our family • Rest in perfect peace"</p>
      <p class="quote">"Your love lives on in all of us"</p>
      <p class="quote">"Heaven gained the most beautiful angel"</p>
    </div>
  </div>
</section>

  <!-- Live Stream -->
<div class="container pt-5 mb-0" style="padding-bottom:0 !important; margin-bottom:- 20px !important;">

  <!-- Burial Ceremony -->
  <div class="glass text-center my-5">
    <h2 class="display-5 mb-4">Burial Ceremony</h2>
    <p class="fs-1 fw-bold">Saturday, 29 November 2025 • 10:00 AM</p>
    <p class="fs-3">ORBA road = udenu , Ohullor  opposite pascal unit </p>
    <a href="https://maps.app.goo.gl/29ky4QbbMq5AdLEB7’s+udenu+ohullor" target="_blank" class="btn btn-dark btn-lg mt-3">Get Directions</a>
  </div>

  <!-- Live Stream -->
  <div class="glass text-center my-5">
    <h3>Live Stream Available</h3>
    <p class="lead">Join from anywhere in the world</p>
    <a href="https://youtube.com/live/your-link-here" target="_blank" class="btn btn-danger btn-lg">Watch Live</a>
  </div>

  <!-- Photos & Videos -->
  <h2 class="text-center display-5 my-5">Her Life in Photos</h2>
  <div class="photo-slideshow">
    <?php foreach($photos as $i=>$p): ?><div class="photo-slide"></div><?php endforeach; ?>
  </div>

  <?php if($videos): ?>
  <h2 class="text-center display-5 my-5">Precious Video Memories</h2>
  <div class="video-slideshow">
    <?php foreach($videos as $i=>$v): ?>
      <video class="vid <?= $i===0?'active':'' ?>" src="<?= $v ?>" muted loop playsinline></video>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Support & Flowers -->
  <div class="row g-4 my-5">
    <div class="col-md-6"><div class="glass text-center p-5">
      <h3>Send Flowers</h3>
      <a href="https://wa.me/2348133117272" class="btn btn-success btn-lg">Order via WhatsApp</a>
    </div></div>
    <div class="col-md-6"><div class="glass text-center p-5">
      <h3>Support the Family</h3>
      <a href="https://paystack.com/pay/mama-agnes" target="_blank" class="btn btn-warning btn-lg text-dark">Donate Now</a>
    </div></div>
  </div>

  <!-- Family Message -->
  <?php if($familyMsg): ?>
  <div class="glass text-center my-5 p-5">
    <h4 class="display-6">Message from the Family</h4>
    <p class="lead fst-italic fs-4"><?= $familyMsg ?></p>
  </div>
  <?php endif; ?>

  <!-- GUESTBOOK – NOW 100% WORKING -->
  <div class="glass p-5 my-5">
    <h2 class="text-center display-5 mb-5">Guestbook of Love</h2>

    <form action="save.php" method="post" style="position:relative;z-index:999;">
      <input type="text" name="name" placeholder="Your Full Name" required style="width:100%;padding:18px;font-size:18px;border:2px solid #d4af37;border-radius:12px;margin-bottom:15px;">
      <textarea name="message" rows="6" placeholder="Your message of love..." required style="width:100%;padding:18px;font-size:18px;border:2px solid #d4af37;border-radius:12px;margin-bottom:15px;"></textarea>
      <input type="text" name="support" placeholder="Optional: Support amount (e.g. ₦50,000)" style="width:100%;padding:18px;font-size:18px;border:2px solid #d4af37;border-radius:12px;margin-bottom:20px;">
      <button type="submit" style="width:100%;padding:20px;font-size:22px;background:#0a1a3f;color:#d4af37;border:none;border-radius:12px;font-weight:bold;cursor:pointer;position:relative;z-index:9999;">
        Send Message of Love
      </button>
    </form>

    <div style="margin-top:40px;">
      <?php foreach(array_reverse($messages) as $m): ?>
        <div style="border-left:5px solid #d4af37;padding-left:15px;margin:25px 0;">
          <strong style="font-size:20px;"><?= htmlspecialchars($m['name']) ?></strong>
          <?php if(!empty($m['support'])): ?>
            <span style="background:#d4af37;color:black;padding:5px 12px;border-radius:20px;margin-left:10px;font-size:14px;">₦<?= htmlspecialchars($m['support']) ?></span>
          <?php endif; ?>
          <br><small style="color:#666;"><?= htmlspecialchars($m['date']) ?></small>
          <p style="margin:10px 0;font-size:18px;line-height:1.6;"><?= nl2br(htmlspecialchars($m['message'])) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<footer class="memorial-footer"  style="margin-top: -10px !important; margin-bottom:-80% !important;  " >
  <p>Made with all my love • Her grandson • November 2025</p>
</footer>

<!-- Scripts -->
<script>
const quotes = document.querySelectorAll('.quote');
let i = 0;
setInterval(() => {
  quotes[i].classList.remove('active');
  i = (i + 1) % quotes.length;
  quotes[i].classList.add('active');
}, 5000);
</script>

<?php if($videos): ?>
<script>
const vids = document.querySelectorAll('.vid');
let cur = 0;
setInterval(() => {
  vids[cur].classList.remove('active');
  cur = (cur + 1) % vids.length;
  vids[cur].classList.add('active');
  vids[cur].play();
}, 18000);
</script>
<?php endif; ?>

<!-- Smartsupp Live Chat script -->
<script type="text/javascript">
var _smartsupp = _smartsupp || {};
_smartsupp.key = '55da350c6ba4396e6905dcd8155968813c5ae541';
window.smartsupp||(function(d) {
  var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
  s=d.getElementsByTagName('script')[0];c=d.createElement('script');
  c.type='text/javascript';c.charset='utf-8';c.async=true;
  c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
})(document);
</script>
<noscript> Powered by <a href=“https://www.smartsupp.com” target=“_blank”>Smartsupp</a></noscript>

</body>
</html>

