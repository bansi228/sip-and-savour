<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Potion Personality Quiz | Sip & Savour</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
   .option-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  background: var(--glass-bg);
  backdrop-filter: blur(14px) saturate(140%);
  border: 1px solid var(--glass-stroke);
  border-radius: 16px;
  padding: 12px;                  /* doubled padding */
  flex: 1 1 calc(44% - 10px);     /* doubled width for larger card */
  max-width: 280px;                /* doubled max-width */
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.option-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(155, 134, 218, 0.35);
}

.option-card span {
  font-weight: 500;
  font-size: 1.1rem;               /* doubled font size */
  margin-bottom: 10px;
  color: var(--text);
}

.option-img-wrap {
  width: 100%;
  padding-top: 100%;               /* keeps square aspect ratio */
  position: relative;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.option-img-wrap img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;               /* fills box without distortion */
}
.potion-result {
  text-align: center;
  font-family: 'Poppins', sans-serif;
  margin: 20px auto;
  padding: 20px;
  max-width: 600px;
  background-color: #fdf6ff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(144, 128, 160, 0.2);
}

.potion-name {
  font-size: 2rem;
  font-weight: 800;
  color: #6a4caf;
  margin-bottom: 10px;
}

.potion-description {
  font-size: 1.1rem;
  color: #444;
  margin-bottom: 20px;
  line-height: 1.6;
}

.potion-traits {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
}

.potion-traits span {
  background-color: #e6ddff;
  color: #4a2c6d;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.95rem;
  font-weight: 500;
}


  </style>
</head>
<body>
  <?php include 'backbutton.php'; ?>
  <div class="bg-grad"></div>
  <div class="noise"></div>
 <div class="container my-5">
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg mt-3 px-3">
    <a class="navbar-brand fw-bold" href="index.php">
      <span class="logo-bubble">🥂</span>
      <span class="ms-2">Sip & Savour</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item px-2"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
        <li class="nav-item px-2"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="potion.php">Potion Path</a></li>
        <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="recipes.php">All Recipes</a></li>
          <li class="nav-item px-2"><a class="btn btn-primary rounded-pill" href="newsletter.php">newsletter</a></li>
     <li class="nav-item px-2">
  <a class="btn btn-primary rounded-pill d-flex align-items-center justify-content-center gap-2" href="login.php">
    <i class="bi bi-person-gear"></i>
  </a>
</li>
      </ul>
    </div>
  </nav>
  <!-- QUIZ CONTAINER -->
 
    <div class="quiz-container blur-glass p-4">
    <h1 class="text-center mb-4">Discover Your Potion Personality</h1>



      <div id="quiz">
        <!-- Question 1 -->
   <div class="question" data-question="1">
  <h2>1. Which color appeals to you most?</h2>
  <div class="options d-flex justify-content-between flex-wrap gap-2 mt-3">
    <div class="option-card btn" data-value="mystic">
      <span>Purple / Lavender</span>
      <div class="option-img-wrap">
        <img src="uploads/purplelavender.jpg" alt="Purple Potion">
      </div>
    </div>
    <div class="option-card btn" data-value="fiery">
      <span>Red / Orange</span>
      <div class="option-img-wrap">
        <img src="uploads/redorange.jpg" alt="Red Potion">
      </div>
    </div>
    <div class="option-card btn" data-value="calm">
      <span>Blue / Teal</span>
      <div class="option-img-wrap">
        <img src="uploads/blueteal.jpg" alt="Blue Potion">
      </div>
    </div>
    <div class="option-card btn" data-value="earthy">
      <span>Green / Brown</span>
      <div class="option-img-wrap">
        <img src="uploads/greenbrown.jpg" alt="Green Potion">
      </div>
    </div>
  </div>
</div>

<div class="question" data-question="2" style="display:none;">
  <h2>2. What describes your energy?</h2>
  <div class="options d-flex justify-content-between flex-wrap gap-2 mt-3">
    <button class="option-card btn" data-value="mystic">
      <span>Creative & Dreamy</span>
      <div class="option-img-wrap">
        <img src="uploads/creativedreamy.jpg" alt="Creative Energy">
      </div>
    </button>
    <button class="option-card btn" data-value="fiery">
      <span>Passionate & Bold</span>
      <div class="option-img-wrap">
        <img src="uploads/passionate and bold.jpg" alt="Fiery Energy">
      </div>
    </button>
    <button class="option-card btn" data-value="calm">
      <span>Calm & Thoughtful</span>
      <div class="option-img-wrap">
        <img src="uploads/calmthoughtful.jpg" alt="Calm Energy">
      </div>
    </button>
    <button class="option-card btn" data-value="earthy">
      <span>Grounded & Stable</span>
      <div class="option-img-wrap">
        <img src="uploads/groundedstable.jpg" alt="Earthy Energy">
      </div>
    </button>
  </div>
</div>

<div class="question" data-question="3" style="display:none;">
  <h2>3. Pick a flavor you love</h2>
  <div class="options d-flex justify-content-between flex-wrap gap-2 mt-3">
    <button class="option-card btn" data-value="mystic">
      <span>Sweet & Floral</span>
      <div class="option-img-wrap">
        <img src="uploads/sweetfloral.jpg" alt="Sweet & Floral">
      </div>
    </button>
    <button class="option-card btn" data-value="fiery">
      <span>Spicy & Tangy</span>
      <div class="option-img-wrap">
        <img src="uploads/spicytangy.jpg" alt="Spicy & Tangy">
      </div>
    </button>
    <button class="option-card btn" data-value="calm">
      <span>Cool & Refreshing</span>
      <div class="option-img-wrap">
        <img src="uploads/coolrefreshing.jpg" alt="Cool & Refreshing">
      </div>
    </button>
    <button class="option-card btn" data-value="earthy">
      <span>Nutty & Herbal</span>
      <div class="option-img-wrap">
        <img src="uploads/nuttyhearbal.jpg" alt="Nutty & Herbal">
      </div>
    </button>
  </div>
</div>

<div class="question" data-question="4" style="display:none;">
  <h2>4. Which potion mood do you vibe with?</h2>
  <div class="options d-flex justify-content-between flex-wrap gap-2 mt-3">
    <button class="option-card btn" data-value="mystic">
      <span>Dreamy & Magical</span>
      <div class="option-img-wrap">
        <img src="uploads/dreamymagical.jpg" alt="Dreamy & Magical">
      </div>
    </button>
    <button class="option-card btn" data-value="fiery">
      <span>Bold & Fiery</span>
      <div class="option-img-wrap">
        <img src="uploads/boldfeirce.jpg" alt="Bold & Fiery">
      </div>
    </button>
    <button class="option-card btn" data-value="calm">
      <span>Relaxed & Soothing</span>
      <div class="option-img-wrap">
        <img src="uploads/relaxedsoothing.jpg" alt="Relaxed & Soothing">
      </div>
    </button>
    <button class="option-card btn" data-value="earthy">
      <span>Grounded & Natural</span>
      <div class="option-img-wrap">
        <img src="uploads/GroundedNatural.jpg" alt="Grounded & Natural">
      </div>
    </button>
  </div>
</div>
<div class="question" data-question="5" style="display:none;">
  <h2>5. Where would you enjoy your potion most?</h2>
  <div class="options d-flex justify-content-between flex-wrap gap-2 mt-3">
    <button class="option-card btn" data-value="mystic">
      <span>Starlit Night</span>
      <div class="option-img-wrap">
        <img src="uploads/StarlitNight.jpg" alt="Starlit Night">
      </div>
    </button>
    <button class="option-card btn" data-value="fiery">
      <span>Festive Celebration</span>
      <div class="option-img-wrap">
        <img src="uploads/FestiveCelebration.jpg" alt="Festive Celebration">
      </div>
    </button>
    <button class="option-card btn" data-value="calm">
      <span>Quiet Morning</span>
      <div class="option-img-wrap">
        <img src="uploads/QuietMorning.jpg" alt="Quiet Morning">
      </div>
    </button>
    <button class="option-card btn" data-value="earthy">
      <span>Nature Escape</span>
      <div class="option-img-wrap">
        <img src="uploads/NatureEscape.jpg" alt="Nature Escape">
      </div>
    </button>
  </div>
</div>


     </div>    
      <!-- Result -->
      <div class="result text-center mt-4" id="result" style="display:none;">
  <h2 class="mb-3">Your Potion Personality:</h2>

  <div class="potion-result">
    <h3 class="potion-name" id="potion-name"></h3>
    <p class="potion-description" id="potion-description"></p>
    <div class="potion-traits" id="potion-traits"></div>
  </div>
</div>


 <footer class="py-4 text-center mt-4 rounded-3 blur-glass">
  <small class="d-block small-muted mb-2">
    Sip slowly, let the magic settle, and let every potion reveal a new spark of your soul.
  </small>
  <small class="d-block" style="color: #9b8fc2;">
    @sipandsavour at INSTAGRAM
  </small>
</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  const quiz = document.getElementById('quiz');
  const resultDiv = document.getElementById('result');
  const resultText = document.getElementById('result-text');

  let answers = [];

  quiz.addEventListener('click', e => {
    // Make sure we get the option-card clicked
    const card = e.target.closest('.option-card');
    if (!card) return;

    const value = card.getAttribute('data-value'); // use getAttribute for safety
    if (!value) return;

    answers.push(value);

    // Move to next question
    const currentQ = card.closest('.question');
    const nextQNum = parseInt(currentQ.dataset.question) + 1;
    const nextQ = document.querySelector(`.question[data-question='${nextQNum}']`);

    if (nextQ) {
      currentQ.style.display = 'none';
      nextQ.style.display = 'block';
    } else {
      quiz.style.display = 'none';
      showResult();
    }
  });

  function showResult() {
    if (answers.length === 0) {
      resultText.textContent = "No answers selected!";
      resultDiv.style.display = 'block';
      return;
    }

    const tally = answers.reduce((acc, val) => {
      acc[val] = (acc[val] || 0) + 1;
      return acc;
    }, {});

    // Pick the type with the highest count
    const maxType = Object.keys(tally).reduce((a, b) => tally[a] >= tally[b] ? a : b);

    let description = '';
    switch(maxType) {
     
  case 'mystic':
    potionName = 'Moonlit Muse';
    description = 'You are a Mystic Potion — dreamy, creative, and full of magical charm. You thrive in imagination and intuition, always casting a soft glow of wonder wherever you go.';
    traits = ['Creative', 'Empathic', 'Enigmatic', 'Visionary'];
    break;

  case 'fiery':
    potionName = 'Ember Elixir';
    description = 'You are a Fiery Potion — bold, passionate, and full of energy. A natural spark, you light up rooms with your confidence and drive.';
    traits = ['Passionate', 'Fearless', 'Energetic', 'Magnetic'];
    break;

  case 'calm':
    potionName = 'Serenity Draught';
    description = 'You are a Calm Potion — relaxed, thoughtful, and soothing to others. You bring peace and clarity wherever you flow.';
    traits = ['Peaceful', 'Mindful', 'Grounded', 'Compassionate'];
    break;

  case 'earthy':
    potionName = 'Verdant Brew';
    description = 'You are an Earthy Potion — grounded, reliable, and connected to nature. You have an ancient wisdom and a nurturing spirit that keeps everyone rooted.';
    traits = ['Loyal', 'Nurturing', 'Wise', 'Down-to-Earth'];
    break;

  default:
    potionName = 'Unknown Essence';
    description = 'Hmm… something went wrong! Your potion defies all known categories. That’s kind of magical too, though.';
    traits = ['Mysterious', 'Unique', 'Undefined'];


    }
document.getElementById('potion-name').textContent = potionName;
document.getElementById('potion-description').textContent = description;

const traitsContainer = document.getElementById('potion-traits');
traitsContainer.innerHTML = '';
traits.forEach(trait => {
  const span = document.createElement('span');
  span.textContent = trait;
  traitsContainer.appendChild(span);
});

    resultDiv.style.display = 'block';
  }
</script>


</body>
</html>
