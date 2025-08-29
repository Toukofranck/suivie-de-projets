document.addEventListener('DOMContentLoaded', function() {
    let index = 0;
    const items = document.querySelectorAll('.carousel-item');
    const totalItems = items.length;

    function showNextItem() {
        items.forEach(item => item.style.opacity = '0');
        index = (index + 1) % totalItems;
        items[index].style.opacity = '1';
    }

    items[index].style.opacity = '1';
    setInterval(showNextItem, 5000);
});
