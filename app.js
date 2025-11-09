const MOCKTAILS = [
  {
    id: 'strawberry-matcha-latte',
    name: 'Strawberry Matcha Latte',
    image: 'uploads/strawberrymatcha.jpg',
    tags: ['strawberry','matcha','layered','creamy'],
    color: 'rose / jade',
    recipe: [
      '1/2 cup fresh diced strawberries',
      '1 tsp sugar or honey',
      '1/2 cup chilled milk',
      '1 tsp matcha powder',
      '1/4 cup hot water',
      'Ice cubes'
    ],
    method: 'Muddle strawberries with sugar, add ice and milk, then slowly pour whisked matcha over the top for a layered effect.'
  },
  {
    id: 'lavender-lemonade-spritz',
    name: 'Lavender Lemonade Spritz',
    image: 'uploads/Lavender.jpeg',
    tags: ['floral','lemon','sparkling'],
    color: 'soft purple',
    recipe: ['45 ml lavender syrup','25 ml lemon','120 ml soda','Lavender sprig'],
    method: 'Shake, strain, top with soda.'
  },
  {
    id: 'raspberry-mint-sparkler',
    name: 'Raspberry Mint Sparkler',
    image: 'uploads/redlemonade.jpg',
    tags: ['raspberry','mint','sparkling','refreshing'],
    color: 'blush / lime',
    recipe: [
      '1/2 cup fresh raspberries',
      '6–8 fresh mint leaves',
      '2 slices lime',
      '1 tsp sugar (optional)',
      'Sparkling water or soda',
      'Ice cubes'
    ],
    method: 'Muddle raspberries, lime, and mint in a tall glass. Fill with ice, top with sparkling water, and stir gently to combine.'
  },
  {
    id: 'rose-lime-margarita-mocktail',
    name: 'Desert Rose Lime',
    image: 'uploads/Desert-Rose.jpeg',
    tags: ['rose','lime','sweet-sour'],
    color: 'deep pink',
    recipe: ['45 ml rose syrup','25 ml lime','60 ml cranberry','Rim & petals'],
    method: 'Shake, strain to coupe.'
  },
  {
    id: 'bear-hug-latte',
    name: 'Bear Hug Latte',
    image: 'uploads/latte.jpg',
    tags: ['coffee','latte','cute','layered'],
    color: 'ivory / mocha',
    recipe: [
      '1/2 cup chilled milk',
      '1 shot espresso or 1/4 cup strong coffee',
      '1 tsp vanilla syrup (optional)',
      'Bear-shaped ice cubes (or regular ice)'
    ],
    method: 'Fill glass with bear-shaped ice cubes, pour in milk and vanilla syrup, then slowly pour espresso on top to create layers.'
  },
  {
    id: 'cherry-blossom-sparkle',
    name: 'Cherry Blossom Sparkle',
    image: 'uploads/flowerpeach.jpg',
    tags: ['floral','blossom','sparkling','soft'],
    color: 'blush / petal',
    recipe: [
      '1/2 cup cherry blossom tea (chilled)',
      '1 tsp peach syrup',
      'Sparkling water',
      'Edible cherry blossoms or petals',
      'Ice cubes'
    ],
    method: 'Fill a glass with ice, add chilled cherry blossom tea and peach syrup, top with sparkling water, and garnish with blossoms.'
  },
  {
    id: 'lavender-honey-fizz',
    name: 'Lavender Honey Fizz',
    image: 'uploads/pinksparkler.jpg',
    tags: ['lavender','honey','sparkling','calming'],
    color: 'orchid / lilac',
    recipe: [
      '1 tsp dried lavender buds',
      '1 tsp honey',
      '1/2 cup lemonade or soda water',
      'Ice cubes',
      'Lavender sprig for garnish'
    ],
    method: 'Steep lavender in hot water, strain and chill. In a glass, mix lavender tea and honey, add ice, top with lemonade or soda water, and garnish with a lavender sprig.'
  },
  {
    id: 'sunset-tide',
    name: 'Sunset Tide',
    image: 'uploads/ocean.jpg',
    tags: ['layered','citrus','refreshing','tropical'],
    color: 'sunset orange / ocean blue',
    recipe: [
      '1/2 cup pineapple juice (chilled)',
      '1/4 cup blue curaçao syrup (or blue lemonade syrup for non-alcoholic)',
      '1/4 cup orange juice',
      'Sparkling water or soda',
      'Lemon slices, orange slice, herbs for garnish',
      'Ice cubes'
    ],
    method: 'Add ice and pineapple juice to the glass. Gently pour blue syrup to settle at the bottom. Slowly float orange juice on top. Top with sparkling water and garnish with citrus slices and herbs.'
  },
  {
    id: 'berry-lime-cooler',
    name: 'Berry Lime Cooler',
    image: 'uploads/download.jpeg',
    tags: ['berry','lime','tall'],
    color: 'ruby red',
    recipe: ['80 ml berry juice','25 ml lime','15 ml honey','Soda'],
    method: 'Stir in tall glass.'
  },
  {
    id: 'blueberry-thyme-sparkler',
    name: 'Blueberry Thyme Sparkler',
    image: 'uploads/Simple-Garnish-Ideas-That-Wow-Every-Time.jpeg',
    tags: ['blueberry','herb','sparkling'],
    color: 'pastel purple',
    recipe: ['Blueberries','20 ml lemon','20 ml thyme syrup','Soda'],
    method: 'Muddle lightly, top with soda.'
  },
  {
    id: 'calm-thoughtful',
    name: 'Calm Thoughtful Mocktail',
    image: 'uploads/calmthoughtful.jpg',
    tags: ['calm','refreshing','mindful'],
    color: 'soft blue / white',
    recipe: [
      '1/2 cup coconut water',
      '1/4 cup blueberry juice',
      '1 tsp honey',
      'Ice cubes',
      'Mint leaves'
    ],
    method: 'Combine all ingredients in a glass with ice, stir gently, and garnish with mint leaves.'
  }
];


function tagPills(tags){ return tags.map(t=>`<span class="badge rounded-pill bg-white text-dark border">${t}</span>`).join('') }

function cardTemplate(m, i){
  return `
  <div class="col-12 col-sm-6 col-lg-4 col-xl-3 fade-up delay-${(i%3)+1}">
    <div class="recipe-card h-100">
      <div class="image-wrap">
        <img src="${m.image}" alt="${m.name}">
        <div class="badges">${tagPills(m.tags)}</div>
      </div>
      <div class="card-body">
        <h5 class="card-title mb-1">${m.name}</h5>
        <p class="small-muted mb-2">Color: ${m.color}</p>
        <button class="btn btn-sm btn-primary rounded-pill" data-open-recipe="${m.id}">View Recipe</button>
      </div>
    </div>
  </div>`;
}

function recipeCardWide(m){
  return `
  <div class="col-12 col-md-6 col-xl-4 fade-up">
    <div class="recipe-card h-100 show">
      <div class="image-wrap"><img src="${m.image}" alt="${m.name}"></div>
      <div class="card-body">
        <h5 class="card-title">${m.name}</h5>
        <p class="small-muted mb-1">Color: ${m.color}</p>
        <div class="mb-2">${tagPills(m.tags)}</div>
        <h6 class="mt-2">Ingredients</h6>
        <ul class="small">${m.recipe.map(i=>`<li>${i}</li>`).join('')}</ul>
        <h6>Method</h6>
        <p class="small">${m.method}</p>
      </div>
    </div>
  </div>`;
}

const cardGrid = document.getElementById('cardGrid');
if(cardGrid){
  cardGrid.innerHTML = MOCKTAILS.map((m,i)=>cardTemplate(m,i)).join('');
  // progressive reveal
  setTimeout(()=>{
    cardGrid.querySelectorAll('.recipe-card').forEach(el=>el.classList.add('show'));
  }, 50);
}

const recipeGrid = document.getElementById('recipeGrid');
if(recipeGrid){
  recipeGrid.innerHTML = MOCKTAILS.map(m=>recipeCardWide(m)).join('');
}

// Search logic
const input = document.getElementById('searchInput');
const clearBtn = document.getElementById('clearBtn');
function filterCards(){
  const q = (input?.value || '').toLowerCase().trim();
  if(!cardGrid) return;
  const cards = cardGrid.querySelectorAll('[data-open-recipe]');
  cards.forEach(btn => {
    const id = btn.getAttribute('data-open-recipe');
    const m = MOCKTAILS.find(x => x.id === id);
    const hay = [m.name, m.tags.join(' '), m.color].join(' ').toLowerCase();
    const show = hay.includes(q);
    btn.closest('.col-12').style.display = show ? '' : 'none';
  });
}
input?.addEventListener('input', filterCards);
clearBtn?.addEventListener('click', ()=>{ if(input){ input.value=''; filterCards(); } });

// Modal build
function buildModal(){
  const modalDiv = document.createElement('div');
  modalDiv.className = 'modal fade recipe-modal';
  modalDiv.id = 'recipeModal';
  modalDiv.innerHTML = `
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4 align-items-center">
          <div class="col-md-5">
            <img class="img-fluid rounded-3 shadow" alt="recipe image">
          </div>
          <div class="col-md-7">
            <p class="mb-1 small-muted">Color: <span class="color"></span></p>
            <div class="mb-2 tags"></div>
            <h6>Ingredients</h6>
            <ul class="ingredients"></ul>
            <h6>Method</h6>
            <p class="method"></p>
          </div>
        </div>
      </div>
    </div>
  </div>`;
  document.body.appendChild(modalDiv);
  return new bootstrap.Modal(modalDiv);
}
let modal;
document.addEventListener('click', (e)=>{
  const btn = e.target.closest('[data-open-recipe]');
  if(!btn) return;
  const id = btn.getAttribute('data-open-recipe');
  const m = MOCKTAILS.find(x => x.id === id);
  if(!modal) modal = buildModal();
  const el = document.getElementById('recipeModal');
  el.querySelector('.modal-title').textContent = m.name;
  el.querySelector('img').src = m.image;
  el.querySelector('.color').textContent = m.color;
  el.querySelector('.tags').innerHTML = tagPills(m.tags);
  el.querySelector('.ingredients').innerHTML = m.recipe.map(i=>`<li>${i}</li>`).join('');
  el.querySelector('.method').textContent = m.method;
  modal.show();
});
