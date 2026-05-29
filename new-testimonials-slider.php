<?php
$page_title       = 'Client Testimonials | SLS Logistic';
$page_description = 'Read what our clients say about SLS Logistic \u2013 trusted reviews on road transport, warehousing, and 4PL logistics services across India.';
$page_keywords    = 'SLS Logistic reviews, client testimonials, logistics feedback India';
include('components/head.php'); ?>
<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");


   .main-slider{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:
        radial-gradient(at 40% 20%, rgb(255,184,122) 0, transparent 50%),
        radial-gradient(at 80% 0%, rgb(31,221,255) 0, transparent 50%),
        radial-gradient(at 0% 50%, rgb(255,219,222) 0, transparent 50%),
        radial-gradient(at 80% 50%, rgb(255,133,173) 0, transparent 50%);
}

.main-slider main{width:800px}
.main-slider h1{text-align:center;color:#fff;margin-bottom:70px}

.main-slider .slider{overflow:hidden}
.main-slider .slide-row{
    display:flex;
    width:3200px;
    transition:0.6s ease;
}
.main-slider .slide-col{
    width:800px;
    height:400px;
    position:relative;
}

.main-slider .hero{
    position:absolute;
    top:0;
    right:0;
    height:100%;
}
.main-slider .hero img{
    width:320px;
    height:100%;
    object-fit:cover;
    border-radius:10px;
}

.main-slider .content{
    position:absolute;
    top:50%;
    left:0;
    transform:translateY(-50%);
    width:520px;
    padding:45px;
    background:rgba(255,255,255,.7);
    border-radius:10px;
}

.main-slider .indicator{
    display:flex;
    justify-content:center;
    margin-top:40px;
}
.main-slider .indicator .btn{
    width:15px;
    height:15px;
    background:#fff;
    margin:5px;
    border-radius:50%;
    cursor:pointer;
    transition:0.3s;
}
.main-slider .indicator .btn.active{width:30px}

</style>


<div class="main-slider">
    <main>
        <h1>Testimonials</h1>

        <div class="slider">
            <div class="slide-row" id="slide-row">

                <div class="slide-col">
                    <div class="content">
                        <p>Zen Doan is a business analyst, entrepreneur and media proprietor.</p>
                        <h2>Zen</h2>
                        <p>Author</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031693-6bbaba7d-632c-4d7d-965f-75a76a549ce2.jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="content">
                        <p>Jonathan Koletic is the founder of Treymont.</p>
                        <h2>Jonathan</h2>
                        <p>Treymont Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031617-2dfb19ea-01d0-4370-b63b-bb6bdfb4f78e.jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="content">
                        <p>Charlie Green is the founder of Hallmark.</p>
                        <h2>Charlie</h2>
                        <p>Hallmark Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031646-10533999-39e5-4c7b-ab54-d0299b13ce74.jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="content">
                        <p>Sarah Dam is the founder of Zara.</p>
                        <h2>Sarah</h2>
                        <p>Zara Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://github.com/ecemgo/ecemgo/assets/13468728/55116c98-5f9a-4b0a-9fdb-4911b52d5ef3">
                    </div>
                </div>

            </div>
        </div>

        <div class="indicator">
            <span class="btn active"></span>
            <span class="btn"></span>
            <span class="btn"></span>
            <span class="btn"></span>
        </div>
    </main>
</div>

<!-- <script>
    const btns = document.querySelectorAll(".btn"),
        row = document.getElementById("slide-row"),
        main = document.querySelector("main");
    let i = 0;
    function slide() {
        row.style.transform = `translateX(${-i * main.offsetWidth}px)`;
        btns.forEach((b, n) => b.classList.toggle("active", n === i))
    }
    btns.forEach((b, n) => b.onclick = () => { i = n; slide() });
    window.onresize = slide;
</script> -->

<script>
const slider = document.querySelector(".main-slider");
const btns   = slider.querySelectorAll(".btn");
const row    = slider.querySelector("#slide-row");
const main   = slider.querySelector("main");

let i = 0;
const totalSlides = btns.length;
let autoSlideInterval;

function slide(){
    row.style.transform = `translateX(${-i * main.offsetWidth}px)`;
    btns.forEach((b,n)=>b.classList.toggle("active", n===i));
}

// manual click
btns.forEach((b,n)=>{
    b.addEventListener("click",()=>{
        i = n;
        slide();
        resetAutoSlide();
    });
});

// auto slide
function startAutoSlide(){
    autoSlideInterval = setInterval(()=>{
        i = (i + 1) % totalSlides;
        slide();
    }, 3000); // 3 sec
}

function resetAutoSlide(){
    clearInterval(autoSlideInterval);
    startAutoSlide();
}

window.addEventListener("resize", slide);
startAutoSlide();
</script>
