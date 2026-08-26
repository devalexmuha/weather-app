
// Modals opening //

const openCityModalBtn = document.querySelector('#open-city-selection');
const cityModal = document.querySelector('#select-city-modal');
const closeCityModalBtn = document.querySelector('#close-city-modal-btn');

const openDateModalBtn = document.querySelector('#open-date-selection');
const dateModal = document.querySelector('#select-date-modal');
const closeDateModalBtn = document.querySelector('#close-date-modal-btn');

let isBackdropClicked = false;

openCityModalBtn.addEventListener('click', openCityModal);
openDateModalBtn.addEventListener('click', openDateModal);

function openCityModal() {
  cityModal.showModal();
}

cityModal.addEventListener('mousedown', (event) => {
  if (event.target === cityModal) {
    isBackdropClicked = true;
  }
});

cityModal.addEventListener('mouseup', (event) => {
  if (isBackdropClicked && event.target === cityModal || 
    event.target === closeCityModalBtn) {
      cityModal.close();
  }
  isBackdropClicked = false;
});

function openDateModal() {
  dateModal.showModal();
}

dateModal.addEventListener('mousedown', (event) => {
  if (event.target === dateModal) {
    isBackdropClicked = true;
  }
});

dateModal.addEventListener('mouseup', (event) => {
  if (isBackdropClicked && event.target === dateModal || 
    event.target === closeDateModalBtn) {
      dateModal.close();
  }
  isBackdropClicked = false;
});


// Form submitting //

const cleanUrl = window.location.origin + window.location.pathname.replace('index.php', '');

const dateForm = document.querySelector('#date-form');
const cityForm = document.querySelector('#city-form');

const dateSelect = document.querySelector('#date');
const citySelect = document.querySelector('#city');

dateForm.addEventListener('submit', function (event) {
    if (dateSelect.value === '0' && citySelect.value === 'Kyiv') {
        event.preventDefault();
        window.location.href = cleanUrl;
    } else if (dateSelect.value === '0') {
        dateSelect.removeAttribute('name');
    }
});

cityForm.addEventListener('submit', function (event) {
    if (citySelect.value === 'Kyiv' && dateSelect.value === '0') {
        event.preventDefault();
        window.location.href = cleanUrl;
    } else if (citySelect.value === 'Kyiv') {
        citySelect.removeAttribute('name');
    }
});