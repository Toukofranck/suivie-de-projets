
const toggleBtn = document.querySelector('.toggle-btn');
const sidebar = document.querySelector('.sidebar');
const submenuItems = document.querySelectorAll('.sidebar ul li');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
});

submenuItems.forEach(item => {
    item.addEventListener('click', () => {
        if (item.querySelector('.submenu')) {
            item.classList.toggle('active');
        }
    });
});



const closeButton = document.querySelector('.close-button');
const popup = document.querySelector('.popup');

closeButton.addEventListener('click', () => {
  popup.style.display = 'none';
});
