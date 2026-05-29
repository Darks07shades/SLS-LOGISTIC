Skip to content
Chat history

You said:
give me a slider using javasceript 3boxes and fix it in auto play 
ChatGPT said:
Here's a simple JavaScript slider with 3 boxes and autoplay (no external libraries):

✅ Features:
3 boxes

Automatic sliding every 2 seconds

Looping back to start

Pure HTML, CSS, and JavaScript

✅ Full Code:
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>JavaScript Slider with Autoplay</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
    }

    .slider-container {
      width: 900px;
      overflow: hidden;
      margin: 50px auto;
      border: 2px solid #ccc;
    }

    .slider-track {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .box {
      min-width: 300px;
      height: 200px;
      color: white;
      font-size: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .box1 { background-color: #3498db; }
    .box2 { background-color: #e74c3c; }
    .box3 { background-color: #2ecc71; }
  </style>
</head>
<body>

<div class="slider-container">
  <div class="slider-track" id="sliderTrack">
    <div class="box box1">Box 1</div>
    <div class="box box2">Box 2</div>
    <div class="box box3">Box 3</div>
        <div class="box box2">Box 2</div>
    <div class="box box3">Box 3</div>
        <div class="box box2">Box 2</div>
    <div class="box box3">Box 3</div>
  </div>
</div>
  <div class="buttons">
    <button onclick="prevSlide()">Prev</button>
    <button onclick="nextSlide()">Next</button>
  </div>

<script>
  const track = document.getElementById('sliderTrack');
  const boxWidth = 300;
  const totalBoxes = 3;
  let currentIndex = 0;

  function slide() {
    currentIndex = (currentIndex + 1) % totalBoxes;
    track.style.transform = `translateX(-${boxWidth * currentIndex}px)`;
  }

  setInterval(slide, 2000); // Change every 2 seconds
   
    
</script>
<script>
  
    function nextSlide() {
      if (currentPosition < maxPosition) {
        currentPosition++;
        updateSlider();
      }
    }

    function prevSlide() {
      if (currentPosition > 0) {
        currentPosition--;
        updateSlider();
      }
    }
</script>
</body>
</html>
📌 Notes:
You can change box colors, content, or timing (2000 ms) easily.

No need for external CSS or JS frameworks.

Let me know if you want to add pause on hover, navigation arrows, or infinite loop feel with clones.




No file chosenNo file chosen
ChatGPT can make mistakes. Check important info. See Cookie Preferences.
