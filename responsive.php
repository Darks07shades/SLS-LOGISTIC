<!-- <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responsive GSAP Slider</title>


<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">


<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<style>
html, body {
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  background: #000;
  font-family: Arial, sans-serif;
}


#main {
  display: flex;
  width: 100%;
  height: 100svh;
  position: relative;
}

.part {
  flex: 1;
  overflow: hidden;
}

.section {
  width: 100%;
  height: 100svh;
  position: relative;
}

.section img {
  width: 100vw;
  height: 100svh;
  object-fit: cover;
  position: absolute;
  left: var(--x);
  top: 0;
}


h1 {
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  transform: translateY(-50%);
  text-align: center;
  color: #fff;
  z-index: 10;
  font-size: 2.6em;
}

@media (max-width: 768px) {
  h1 {
    font-size: 1.8em;
  }
}


.buttons {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  z-index: 10;
}

.buttons button {
  background: transparent;
  border: 1px solid #fff;
  color: #fff;
  display: block;
  margin: 10px 0;
  padding: 6px 10px;
  cursor: pointer;
}
</style>
</head>

<body>

<div id="main">
  <h1>Premium Slider</h1>

  <div class="buttons">
    <button onclick="go(-1)">▲</button>
    <button onclick="go(1)">▼</button>
  </div>
</div>

<script>

let cols = window.innerWidth < 768 ? 1 : 3;
const main = document.getElementById("main");
let parts = [];

const images = [
  "https://images.unsplash.com/photo-1549880338-65ddcdfd017b",
  "https://images.unsplash.com/photo-1544198365-f5d60b6d8190",
  "https://images.unsplash.com/photo-1493246507139-91e8fad9978e"
];

let current = 0;
let playing = false;

images.forEach(src => new Image().src = src);

for (let col = 0; col < cols; col++) {
  const part = document.createElement("div");
  part.className = "part";

  const section = document.createElement("div");
  section.className = "section";

  const img = document.createElement("img");
  img.src = images[current];
  img. ;

  section.appendChild(img);
  part.style.setProperty("--x", (-100 / cols * col) + "vw");

  part.appendChild(section);
  main.appendChild(part);
  parts.push(part);
}


function go(dir) {
  if (playing) return;
  playing = true;

  current = (current + dir + images.length) % images.length;

  parts.forEach((part, index) => {
    const next = document.createElement("div");
    next.className = "section";

    const img = document.createElement("img");
    img.src = images[current];
    img. ;

    next.appendChild(img);

    if ((index - Math.max(0, dir)) % 2) {
      part.prepend(next);
      gsap.set(part, { y: -window.innerHeight });
      gsap.to(part, {
        y: 0,
        duration: 2,
        ease: "power4.inOut",
        onComplete: () => {
          part.children[1].remove();
          playing = false;
        }
      });
    } else {
      part.appendChild(next);
      gsap.to(part, {
        y: -window.innerHeight,
        duration: 2,
        ease: "power4.inOut",
        onComplete: () => {
          part.children[0].remove();
          gsap.set(part, { y: 0 });
          playing = false;
        }
      });
    }
  });
} 


window.addEventListener("keydown", e => {
  if (["ArrowDown", "ArrowRight"].includes(e.key)) go(1);
  if (["ArrowUp", "ArrowLeft"].includes(e.key)) go(-1);
});

window.addEventListener("wheel", e => {
  if (e.deltaY > 40) go(1);
  if (e.deltaY < -40) go(-1);
});


let autoplay = setInterval(() => {
  if (!playing) go(1);
}, 4000);

["wheel", "mousedown", "touchstart", "keydown"].forEach(evt => {
  window.addEventListener(evt, () => {
    clearInterval(autoplay);
    autoplay = setInterval(() => {
      if (!playing) go(1);
    }, 4000);
  });
});

window.addEventListener("resize", () => location.reload());
</script>

</body>
</html>
-->



<!-- ========================================================================== -->


<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Simple Slider</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

<style>
body{
    background:#192a56;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

#slider{
    max-width:1440px;
    width:100%;
}

#slider img{
    width:100%;
    height: 680px;;
    object-fit:cover;
    border-radius:10px;
    max-width: 1440px;
}

@media(max-width:768px){
    #slider img{
        height:250px;
    }
}
</style>
</head>

<body>

<div id="slider" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <li class="splide__slide"><img loading="lazy" src="img/logist.avif"></li>
      <li class="splide__slide"><img loading="lazy" src="img/logist1.avif"></li>
       <li class="splide__slide"><img loading="lazy" src="img/logist2.avif"></li>
        <li class="splide__slide"><img loading="lazy" src="img/logist3.avif"></li>
    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<script>
new Splide('#slider',{
    type:'loop',
    autoplay:true,
    interval:1000,
    arrows:false,      
    pagination:true
}).mount();
</script>

</body>
</html>
  -->














  <!-- ==================================================== -->
   <!-- =================================================== -->

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vertical Bottom to Top Slider</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

<style>
body{
    margin:0;
    background:#192a56;
}

/* Slider container */
#slider{
    max-width:1440px;
    margin:auto;
}

/* Track height */
.splide__track{
    height:680px;
}

/* Slide */
.splide__slide{
    position:relative;
}

/* Image */
.splide__slide img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* Overlay */
.overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:2;
}

.overlay-content{
    color:#fff;
    text-align:center;
    width:90%;
}

.overlay-content h1{
    font-size:48px;
    font-weight:700;
}

/* Text animation */
.overlay-content h1{
    font-size:48px;
    font-weight:700;
    white-space: nowrap;
    overflow: hidden;
    border-right: 3px solid #fff;
    width: 0;
    animation: typing 2.5s steps(30, end) forwards,
               blink 0.6s step-end infinite;
}

/* Left → Right typing */
@keyframes typing {
    from { width: 0; }
    to { width: 100%; }
}

/* Cursor blink */
@keyframes blink {
    50% { border-color: transparent; }
}


/* Mobile */
@media(max-width:768px){
    .splide__track{
        height:260px;
    }
    .overlay-content h1{
        font-size:22px;
    }
}
</style>
</head>

<body>

<div id="slider" class="splide">
  <div class="splide__track">
    <ul class="splide__list">

      <li class="splide__slide">
        <img loading="lazy" src="img/logist.avif">
        <div class="overlay">
          <div class="overlay-content">
            <h1>Fast & Reliable Logistics</h1>
          </div>
        </div>
      </li>

      <li class="splide__slide">
        <img loading="lazy" src="img/logist1.avif">
        <div class="overlay">
          <div class="overlay-content">
            <h1>Worldwide Cargo Service</h1>
          </div>
        </div>
      </li>

      <li class="splide__slide">
        <img loading="lazy" src="img/logist2.avif">
        <div class="overlay">
          <div class="overlay-content">
            <h1>Safe & On-Time Delivery</h1>
          </div>
        </div>
      </li>

    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<script>
var splide = new Splide('#slider',{
    type:'loop',
    direction:'ttb',
    height:'680px',
    autoplay:true,
    interval:3000,
    speed:1000,
    arrows:false,
    pagination:true,
}).mount();

splide.on('move', function () {
    document.querySelectorAll('.overlay-content h1').forEach(h1 => {
        h1.style.animation = 'none';
        h1.offsetHeight;
        h1.style.animation = '';
    });
});
</script>


</body>
</html>

