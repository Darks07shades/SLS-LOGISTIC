<?php
$page_title = 'Our Clients – Trusted Partnerships Across India | SLS Logistic';
$page_description = 'SLS Logistic proudly serves a growing base of esteemed clients across India. Discover the companies that trust us for reliable road transport, warehousing, and end-to-end logistics solutions.';
$page_keywords = 'SLS Logistic clients, logistics clients India, transport company clients, warehousing clients, trusted logistics partner';
include('components/head.php');
include('components/navbar.php');
?>

<body class="page-body">

    <!-- ======= Clients Hero Banner ======= -->
    <!-- <section class="client-img-hs">
    <img loading="lazy" src="img/new_client.webp" class="banner-img-hs" alt="Clients Banner">
    <div class="banner-overlay-hs">
      <h1 class="client-h1">Clients</h1>
    </div>
  </section> -->

    <!-- ======= Clients Intro Text ======= -->
    <section style="overflow-x: hidden;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="client-heading">
                        <h3>Reliable Vendor Partnerships</h3>
                    </div>
                    <div class="client-para">
                        <p>
                            Our strong and reliable vendor network enables us to provide efficient and dependable
                            transportation solutions for businesses across India. With a well-coordinated fleet of
                            trusted transport partners and a commitment to operational excellence, we ensure that every
                            consignment is handled with care and transported safely from origin to destination. Our
                            loaded trucks represent our ability to manage transportation requirements efficiently,
                            maintain consistent service quality, and deliver cargo with reliability, professionalism,
                            and timely execution. Through strong vendor relationships and dedicated logistics
                            coordination, we continue to build long-term partnerships by providing seamless and
                            trustworthy freight transportation solutions.


                        </p>
                        <!-- <p>
                            The confidence our clients place in us drives us to continuously raise our standards. Their
                            feedback serves as a vital compass, helping us identify opportunities for improvement and
                            innovate our processes. Whether it is the movement of perishable goods requiring
                            time-sensitive
                            delivery, or non-perishable freight demanding careful warehousing and distribution, SLS
                            Logistic
                            ensures every shipment is handled with the utmost care and professionalism — strengthening
                            relationships built on transparency, accountability, and consistent performance.
                        </p> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= Client Logo Grid ======= -->
    <section class="client-img">
        <div class="container-fluid client-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="client-grid-scroll-hs">
                        <div class="client-grid-hs">
                            <div class="img-div"><img loading="lazy" src="img/vendors/V1.webp" class="client-img-main gallery-thumb" data-index="0" data-src="img/vendors/V1.webp" alt="Glimpse 1">
                            </div>
                            <div class="img-div"><img loading="lazy" src="img/vendors/V3.webp" class="client-img-main gallery-thumb" data-index="1" data-src="img/vendors/V3.webp" alt="Glimpse 2">
                            </div>
                            <div class="img-div"><img loading="lazy" src="img/vendors/V2.webp" class="client-img-main gallery-thumb" data-index="2" data-src="img/vendors/V2.webp" alt="Glimpse 3">
                            </div>
                            <div class="img-div"><img loading="lazy" src="img/vendors/V4.webp" class="client-img-main gallery-thumb" data-index="3" data-src="img/vendors/V4.webp" alt="Glimpse 4">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('components/footer.php'); ?>

    <!-- ======= Lightbox Overlay ======= -->
    <div id="sls-lightbox" role="dialog" aria-modal="true" aria-label="Image viewer" style="display:none;">
        <button id="lb-close" aria-label="Close lightbox">&times;</button>
        <button id="lb-prev" aria-label="Previous image">&#8249;</button>
        <div id="lb-img-wrap">
            <img id="lb-img" src="" alt="Gallery image" />
        </div>
        <button id="lb-next" aria-label="Next image">&#8250;</button>
    </div>

    <style>
        /* ---- Lightbox overlay ---- */
        #sls-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.92);
            display: flex !important;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
            /* used via JS display toggle */
        }
        #sls-lightbox[style*="display:none"],
        #sls-lightbox[style*="display: none"] {
            display: none !important;
        }

        /* ---- Image container ---- */
        #lb-img-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: calc(100vw - 140px);
            max-height: 90vh;
            overflow: hidden;
        }
        #lb-img {
            display: block;
            max-width: 100%;
            max-height: 88vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 6px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.7);
            user-select: none;
            transition: opacity 0.2s ease;
        }
        #lb-img.lb-loading {
            opacity: 0.3;
        }

        /* ---- Nav buttons (prev / next) ---- */
        #lb-prev,
        #lb-next {
            position: relative;
            z-index: 1;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            font-size: 2.4rem;
            line-height: 1;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 12px;
            transition: background 0.2s, transform 0.15s;
            -webkit-tap-highlight-color: transparent;
        }
        #lb-prev:hover,
        #lb-next:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: scale(1.1);
        }
        #lb-prev:active,
        #lb-next:active {
            transform: scale(0.95);
        }

        /* ---- Close button ---- */
        #lb-close {
            position: fixed;
            top: 16px;
            right: 20px;
            z-index: 10001;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            font-size: 1.8rem;
            line-height: 1;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.15s;
            -webkit-tap-highlight-color: transparent;
        }
        #lb-close:hover {
            background: rgba(220, 50, 50, 0.75);
            transform: scale(1.1);
        }

        /* ---- Clickable gallery thumbnails ---- */
        .gallery-thumb {
            cursor: pointer;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .gallery-thumb:hover {
            transform: scale(1.04);
            box-shadow: 0 6px 24px rgba(0,0,0,0.35);
        }

        /* ---- Tablet / small screen ---- */
        @media (max-width: 768px) {
            #lb-img-wrap {
                max-width: calc(100vw - 110px);
                max-height: 80vh;
            }
            #lb-img {
                max-height: 78vh;
            }
            #lb-prev,
            #lb-next {
                width: 44px;
                height: 44px;
                font-size: 1.9rem;
                margin: 0 6px;
            }
            #lb-close {
                top: 10px;
                right: 10px;
                width: 40px;
                height: 40px;
                font-size: 1.5rem;
            }
        }

        /* ---- Mobile ---- */
        @media (max-width: 480px) {
            #sls-lightbox {
                padding: 10px 6px;
            }
            #lb-img-wrap {
                max-width: calc(100vw - 90px);
                max-height: 75vh;
            }
            #lb-img {
                max-height: 72vh;
            }
            #lb-prev,
            #lb-next {
                width: 38px;
                height: 38px;
                font-size: 1.6rem;
                margin: 0 4px;
            }
        }
    </style>

    <script src="js/web.js"></script>

    <script>
        (function () {
            'use strict';

            /* ---- Gather all gallery images in DOM order ---- */
            var thumbs = Array.prototype.slice.call(document.querySelectorAll('.gallery-thumb'));
            var images = thumbs.map(function (img) {
                return { src: img.dataset.src, alt: img.alt };
            });

            var lb       = document.getElementById('sls-lightbox');
            var lbImg    = document.getElementById('lb-img');
            var lbClose  = document.getElementById('lb-close');
            var lbPrev   = document.getElementById('lb-prev');
            var lbNext   = document.getElementById('lb-next');
            var current  = 0;

            /* ---- Open lightbox ---- */
            function openLightbox(index) {
                current = index;
                lb.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                loadImage(current);
            }

            /* ---- Close lightbox ---- */
            function closeLightbox() {
                lb.style.display = 'none';
                document.body.style.overflow = '';
            }

            /* ---- Load image with fade ---- */
            function loadImage(index) {
                lbImg.classList.add('lb-loading');
                lbImg.alt = images[index].alt;
                var tmp = new Image();
                tmp.onload = function () {
                    lbImg.src = images[index].src;
                    lbImg.classList.remove('lb-loading');
                };
                tmp.src = images[index].src;
                /* Show/hide arrows on first/last */
                lbPrev.style.visibility = index === 0 ? 'hidden' : 'visible';
                lbNext.style.visibility = index === images.length - 1 ? 'hidden' : 'visible';
            }

            /* ---- Navigate ---- */
            function showPrev() {
                if (current > 0) { current--; loadImage(current); }
            }
            function showNext() {
                if (current < images.length - 1) { current++; loadImage(current); }
            }

            /* ---- Attach thumbnail clicks ---- */
            thumbs.forEach(function (img) {
                img.addEventListener('click', function () {
                    openLightbox(parseInt(this.dataset.index, 10));
                });
            });

            /* ---- Button events ---- */
            lbClose.addEventListener('click', closeLightbox);
            lbPrev.addEventListener('click', showPrev);
            lbNext.addEventListener('click', showNext);

            /* ---- Click outside image to close ---- */
            lb.addEventListener('click', function (e) {
                if (e.target === lb) { closeLightbox(); }
            });

            /* ---- Keyboard navigation ---- */
            document.addEventListener('keydown', function (e) {
                if (lb.style.display === 'none' || lb.style.display === '') return;
                if (e.key === 'Escape')     { closeLightbox(); }
                if (e.key === 'ArrowLeft')  { showPrev(); }
                if (e.key === 'ArrowRight') { showNext(); }
            });

            /* ---- Touch/swipe support (mobile) ---- */
            var touchStartX = 0;
            lb.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].clientX;
            }, { passive: true });
            lb.addEventListener('touchend', function (e) {
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) { showNext(); } else { showPrev(); }
                }
            }, { passive: true });
        })();
    </script>

</body>

</html>