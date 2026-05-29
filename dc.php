<?php
$page_title       = 'Leadership & CEO Profile | SLS Logistic';
$page_description = 'Meet Tushar Sharma, Chief Executive Officer of SLS Logistic – 8 years of industry experience driving precision logistics, warehousing, and supply chain solutions across India.';
$page_keywords    = 'SLS Logistic CEO, Tushar Sharma, leadership team, logistics director India';
include('components/head.php');
// include('components/navbar.php');
?>
<!-- 
 <section class="demo-outter">
    <div class="container">
        <div class="row">
            <div class="col-md-12 demo-out">
                <div class=" col-md-4 demo-three">
                    <div class="demo-img">
                        <img loading="lazy" src="img/rt.png" class="demo-main-img" alt="no image">
                    </div>
                    <div class="demo-head">
                    <h2 >Road Transportation</h2>
                    </div>
                    <div class="demo-para">
                    <p>
                        SLS Logistic make it a point through our Transportation to ensure that the goods that we
                        transport are delivered by trained and experienced drivers.
                    </p>
                </div>
                </div>

                <div class=" col-md-4 demo-three">
                    <div class="demo-img">
                        <img loading="lazy" src="img/ware2.png" class="demo-main-img" alt="no image">
                    </div>
                    <div class="demo-head">
                    <h2>Warehousing</h2>
                    </div>
                    <div class="demo-para">
                    <p>
                        The goods are stored in a sequential order of their deliveries and are loaded and
                        unloaded from the warehouses by expert hands
                    </p>
                    </div>
                </div>
                <div class=" col-md-4 demo-three">
                    <div class="demo-img">
                        <img loading="lazy" src="img/ware2.png" class="demo-main-img" alt="no image">
                    </div>
                    <div class="demo-head">
                    <h2>4PL Logistics</h2>
                    </div>
                    <div class="demo-para">
                    <p>
                        Fourth- Party logistics provider and essentially takes third- party logistics a step further by
                        managing resources, technology, infrastructure.
                    </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>  -->
<!-- 
<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Poppins", sans-serif;
}

html {
  scroll-behavior: smooth;
}

body {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  width: 100%;
  background-image: radial-gradient(
      at 40% 20%,
      rgb(255, 184, 122) 0px,
      transparent 50%
    ),
    radial-gradient(at 80% 0%, rgb(31, 221, 255) 0px, transparent 50%),
    radial-gradient(at 0% 50%, rgb(255, 219, 222) 0px, transparent 50%),
    radial-gradient(at 80% 50%, rgb(255, 133, 173) 0px, transparent 50%),
    radial-gradient(at 0% 100%, rgb(255, 181, 138) 0px, transparent 50%),
    radial-gradient(at 80% 100%, rgb(107, 102, 255) 0px, transparent 50%),
    radial-gradient(at 0% 0%, rgb(255, 133, 167) 0px, transparent 50%);
  background-repeat: no-repeat;
}

main {
  width: 800px;
}

main h1 {
  text-align: center;
  font-size: clamp(2rem, 4vw, 2.6rem);
  color: #fff;
  margin-bottom: 70px;
}

.slide-row {
  display: flex;
  width: 3200px;
  transition: 0.5s;
}

.slide-col {
  position: relative;
  width: 800px;
  height: 400px;
}

.hero {
  position: absolute;
  top: 0;
  right: 0;
  height: 100%;
}

.hero img {
  height: 100%;
  border-radius: 10px;
  width: 320px;
  object-fit: cover;
  pointer-events: none;
  user-select: none;
}

.content {
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 520px;
  height: 270px;
  color: #4d4352;
  background: rgba(255, 255, 255, 0.7);
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(4.5px);
  -webkit-backdrop-filter: blur(4.5px);
  border-radius: 10px;
  padding: 45px;
  z-index: 2;
  user-select: none;
}

.content p {
  font-size: 1.25rem;
  font-weight: 400;
  line-height: 1.3;
}

.content h2 {
  font-size: 1.5rem;
  font-weight: 600;
  margin-top: 35px;
  color: #4d4352;
}

.indicator {
  display: flex;
  justify-content: center;
  margin-top: 4rem;
}

.indicator .btn {
  display: inline-block;
  height: 15px;
  width: 15px;
  margin: 4px;
  border-radius: 15px;
  background: #fff;
  cursor: pointer;
  transition: all 0.5s ease-in-out;
}

.btn.active {
  width: 30px;
}

.slider {
  width: 100%;
  overflow: hidden;
}

.logo {
  position: fixed;
  right: -20px;
  bottom: -30px;
  z-index: 10;
}

.logo img {
  width: 120px;
}

@media (max-width: 890px) {
  .logo {
  right: -10px;
  bottom: -20px;
}
  
 .logo img {
  width: 80px;
  }
}

@media (max-width: 850px) {
  main {
    width: 500px;
  }

  .slide-row {
    width: 2000px;
  }

  .slide-col {
    width: 500px;
    height: 250px;
  }

  .hero img {
    width: 200px;
  }

  .content {
    width: 320px;
    height: 200px;
    padding: 20px;
  }

  .content p {
    font-size: 0.9rem;
  }

  .content h2 {
    font-size: 1.2rem;
    margin-top: 20px;
  }
}

@media (max-width: 550px) {
  main {
    width: 300px;
  }

  .slide-row {
    width: 1200px;
  }

  .slide-col {
    width: 500px;
    height: 300px;
  }

  .hero {
    top: 60%;
    height: 100px;
    z-index: 5;
  }

  .hero img {
    width: 100px;
  }

  .content {
    width: 300px;
  }
}

</style>

    <main>
        <h1>Testimonials</h1>
        <div class="slider">
            <div class="slide-row" id="slide-row">
              <div class="slide-col">
                    <div class="content">
                        <p>Zen Doan is a business analyst, entrepreneur and media proprietor, and investor. She also known as the best selling book author.</p>
                        <h2>Zen</h2>
                        <p>Author</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031693-6bbaba7d-632c-4d7d-965f-75a76a549ce2.jpg" alt="avatar">
                    </div>
                </div>
    
                <div class="slide-col">
                    <div class="content">
                        <p>Jonathan Koletic is an American internet entrepreneur and media proprietor, and investor. He is the founder of the multi-national technology company Treymont.</p>
                        <h2>Jonathan</h2>
                        <p>Treymont Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031617-2dfb19ea-01d0-4370-b63b-bb6bdfb4f78e.jpg" alt="avatar">
                    </div>
                </div>
    
                <div class="slide-col">
                    <div class="content">
                        <p>Charlie Green is an European entrepreneur and media consultant, and investor. He is the founder of the Hallmark Inc.</p>
                        <h2>Charlie</h2>
                        <p>Hallmark Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://user-images.githubusercontent.com/13468728/234031646-10533999-39e5-4c7b-ab54-d0299b13ce74.jpg" alt="avatar">
                    </div>
                </div>
              
               <div class="slide-col">
                    <div class="content">
                        <p>Sarah Dam is an American internet entrepreneur and media proprietor, and investor. She is the founder of the multi-national technology company Zara.</p>
                        <h2>Sarah</h2>
                        <p>Zara Inc.</p>
                    </div>
                    <div class="hero">
                        <img loading="lazy" src="https://github.com/ecemgo/ecemgo/assets/13468728/55116c98-5f9a-4b0a-9fdb-4911b52d5ef3" alt="avatar">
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
      
      <a href="https://www.youtube.com/@ecemgokdogan/videos" target="_blank" class="logo"><img loading="lazy" src="https://assets.codepen.io/9868786/youtube.webp" alt="HTML tutorial"></a>
    </main> -->

<!-- <section class="review-outter">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="demo-review">
                    <div class="col-md-12 demo-reviw-head">
                        <h2>What Clients Say</h2>
                    </div>
                    <div class="col-md-12 demo-review-up">
                        <div class="col-md-6 demo-review-upin">
                            <div class="demo-review-para">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Animi, velit. Aut,
                                    facere
                                    quasi illo voluptatum hic rerum voluptate perspiciatis molestiae esse ipsum
                                    libero,
                                    officiis magni? Voluptas quis quae expedita pariatur.
                                    Fugiat impedit corrupti sint consectetur exercitationem. Perferendis quidem iste
                                    beatae perspiciatis maiores dolorem sequi veniam minus ullam fuga aperiam
                                    tempora
                                    vel laudantium et reprehenderit dolore eligendi, voluptatum corrupti, minima
                                    deleniti.
                                </p>
                            </div>
                            <div class="demo-review-title">
                                <div class="demo-review-name">
                                    <h4>hshshs</h4>
                                </div>
                                <div class="demo-review-cmp">
                                    <h6>jdjuss</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 demo-review-upin">
                            <div class="demo-review-para">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Animi, velit. Aut,
                                    facere
                                    quasi illo voluptatum hic rerum voluptate perspiciatis molestiae esse ipsum
                                    libero,
                                    officiis magni? Voluptas quis quae expedita pariatur.
                                    Fugiat impedit corrupti sint consectetur exercitationem. Perferendis quidem iste
                                    beatae perspiciatis maiores dolorem sequi veniam minus ullam fuga aperiam
                                    tempora
                                    vel laudantium et reprehenderit dolore eligendi, voluptatum corrupti, minima
                                    deleniti.
                                </p>
                            </div>
                            <div class="demo-review-title">
                                <div class="demo-review-name">
                                    <h4>hshshs</h4>
                                </div>
                                <div class="demo-review-cmp">
                                    <h6>jdjuss</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="demo-review-dn">
                    <div class="col-md-12 demo-review-dnin">
                        <div class="col-md-6 demo-review-dnmain">
                            <div class="demo-review-para">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Animi, velit. Aut,
                                    facere
                                    quasi illo voluptatum hic rerum voluptate perspiciatis molestiae esse ipsum
                                    libero,
                                    officiis magni? Voluptas quis quae expedita pariatur.
                                    Fugiat impedit corrupti sint consectetur exercitationem. Perferendis quidem iste
                                    beatae perspiciatis maiores dolorem sequi veniam minus ullam fuga aperiam
                                    tempora
                                    vel laudantium et reprehenderit dolore eligendi, voluptatum corrupti, minima
                                    deleniti.
                                </p>
                            </div>
                            <div class="demo-review-title">
                                <div class="demo-review-name">
                                    <h4>hshshs</h4>
                                </div>
                                <div class="demo-review-cmp">
                                    <h6>jdjuss</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 demo-review-dnmain">
                            <div class="demo-review-para">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Animi, velit. Aut,
                                    facere
                                    quasi illo voluptatum hic rerum voluptate perspiciatis molestiae esse ipsum
                                    libero,
                                    officiis magni? Voluptas quis quae expedita pariatur.
                                    Fugiat impedit corrupti sint consectetur exercitationem. Perferendis quidem iste
                                    beatae perspiciatis maiores dolorem sequi veniam minus ullam fuga aperiam
                                    tempora
                                    vel laudantium et reprehenderit dolore eligendi, voluptatum corrupti, minima
                                    deleniti.
                                </p>
                            </div>
                            <div class="demo-review-title">
                                <div class="demo-review-name">
                                    <h4>hshshs</h4>
                                </div>
                                <div class="demo-review-cmp">
                                    <h6>jdjuss</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
</section>  -->

<!-- 
<section class="demo-about">
  <div class="demo-about-in">
    <div class="container-fluid demo-about-hs">
      <div class="col-md-12 demo-about-out">
        <div class="col-md-6 demo-about-outter">
          <div class="demo-about-out">
            <img loading="lazy" src="img/logist22.jpg" class="demo-about-img" alt="no found">
          </div>
        </div>
        <div class="col-md-6">
          <div class="col-md-12">
            <div class="demo-about-para">
              <div class="demo-about-head">
                <h2>
                  Our Story
                </h2>
              </div>
            </div>
            <div class="demo-about-para-start">
              <div class="demo-about-head">
                <p>
                  Tushar Sharma is the Chief Executive Officer of SLS Logistic, bringing with him 8 years of
                  valuable industry experience. He began his professional journey at a private firm in 2018,
                  where he built a strong foundation in logistics and business operations.
                </p>
                <p>
                  A young, educated, and highly energetic professional, Mr. Sharma is widely recognised for his
                  unwavering commitment and bold risk-taking ability -- qualities that have been instrumental in
                  shaping the direction and growth of SLS Logistic.
                </p>
                <p>
                  He operates by a guiding principle that defines his leadership: to give 100% in every task and
                  to move forward together with everyone. This collaborative and results-driven approach has
                  fostered a culture of excellence, integrity, and shared purpose within the organisation.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->





<section class="demo-ceo">
  <div class="demo-ceo-in">
    <div class="container-fluid demo-ceo-hs">
      <div class="col-md-12 demo-ceo-out">
        <div class="col-md-6 ">
          <!-- <div class="demo-ceo-outter"> -->
            <div class="demo-ceo-out">
              <div class="demo-img-out">
              <img loading="lazy" src="img/logist22.jpg" class="demo-ceo-img" alt="no found">
              </div>
               <div class="demo-ceo-head">
              <div class="demo-ceo-inhead">
                <h5 class="demo-ceo-post">Tushar Sharma</h5>
              </div>
            </div>
            <div class="demo-ceo-name-div">
              <div class="demo-ceo-inhea">
                <h2 class="demo-ceo-nae">
                  Chief Executive Officer
                </h2>
              </div>
            </div>
            </div>
        </div>
        <div class="col-md-6">
          <div class="col-md-12">
            <div class="demo-ceo-para-start">
              <div class="demo-ceo-head-para">
                <p>
                  Tushar Sharma is the Chief Executive Officer of SLS Logistic, bringing with him 8 years of
                  valuable industry experience. He began his professional journey at a private firm in 2018,
                  where he built a strong foundation in logistics and business operations.
                </p>
                <p>
                  A young, educated, and highly energetic professional, Mr. Sharma is widely recognised for his
                  unwavering commitment and bold risk-taking ability -- qualities that have been instrumental in
                  shaping the direction and growth of SLS Logistic.
                </p>
                <p>
                  He operates by a guiding principle that defines his leadership: to give 100% in every task and
                  to move forward together with everyone. This collaborative and results-driven approach has
                  fostered a culture of excellence, integrity, and shared purpose within the organisation.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>




<!-- 
<section class="demo-ceo-section">
<div class="demo-ceo-div">
  <div>
    <div>
      <div>
        <div>
          <img loading="lazy">
        </div>
      </div>
      <div>
        <div>
          <h5></h5>
        </div>
      </div>
      <div>
        <div>
          <h2>

          </h2>
        </div>
      </div>
    </div>
  </div>
  <div>
    <div>
      <div>
        <div>
          <p></p>
        </div>
      </div>
    </div>
  </div>
</div>
</section> -->

<!-- 
<script>
    const btns = document.querySelectorAll(".btn");
const slideRow = document.getElementById("slide-row");
const main = document.querySelector("main");

let currentIndex = 0;

function updateSlide() {
  const mainWidth = main.offsetWidth;
  const translateValue = currentIndex * -mainWidth;
  slideRow.style.transform = `translateX(${translateValue}px)`;

  btns.forEach((btn, index) => {
    btn.classList.toggle("active", index === currentIndex);
  });
}

btns.forEach((btn, index) => {
  btn.addEventListener("click", () => {
    currentIndex = index;
    updateSlide();
  });
});

window.addEventListener("resize", () => {
  updateSlide();
});

</script> -->
