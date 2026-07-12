const tabOrtu = document.getElementById('tab-ortu');
const tabGuru = document.getElementById('tab-guru');
const formOrtu = document.getElementById('form-ortu');
const formGuru = document.getElementById('form-guru');
const inputChildName = document.getElementById('childName');
const inputUsername = document.getElementById('username');
const inputPassword = document.getElementById('password');

const activeTabClass = "bg-yellow-400 text-yellow-900 shadow-sm".split(' ');
const activeTabClassGuru = "bg-blue-500 text-white shadow-sm".split(' ');
const inactiveTabClass = "bg-transparent text-gray-400 hover:bg-gray-200".split(' ');

function switchTab(role) {
    if (role === 'ortu') {
        tabOrtu.classList.remove(...inactiveTabClass);
        tabOrtu.classList.add(...activeTabClass);
        tabGuru.classList.remove(...activeTabClassGuru);
        tabGuru.classList.add(...inactiveTabClass);
        formOrtu.classList.remove('hidden-form');
        formGuru.classList.add('hidden-form');
    } else {
        tabOrtu.classList.remove(...activeTabClass);
        tabOrtu.classList.add(...inactiveTabClass);
        tabGuru.classList.remove(...inactiveTabClass);
        tabGuru.classList.add(...activeTabClassGuru);
        formGuru.classList.remove('hidden-form');
        formOrtu.classList.add('hidden-form');
    }
}

tabOrtu.addEventListener('click', () => switchTab('ortu'));
tabGuru.addEventListener('click', () => switchTab('guru'));