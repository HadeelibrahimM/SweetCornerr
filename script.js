

const cursor = document.getElementById('cursor');
const sweets = ['🍬', '🍭', '🍩', '🍪', '🍫', '🧁', '🍦', '🥐','🥞','🥯','🧇','🥨','🍨','🍇','🍰','☕','🍓','🍒','🍯','🍵','🥝','🥭','🥑','🍉','🍮'];

document.addEventListener('mousemove', (e) => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';

    if (Math.random() > 0.7) { 
        createSweet(e.clientX, e.clientY);
    }
});

function createSweet(x, y) {
    const sweet = document.createElement('div');
    sweet.classList.add('sweet-particle');
    sweet.innerText = sweets[Math.floor(Math.random() * sweets.length)];
    sweet.style.left = x + 'px';
    sweet.style.top = y + 'px';
    document.body.appendChild(sweet);

    setTimeout(() => {
        sweet.remove();
    }, 1000);
}

document.addEventListener('DOMContentLoaded', function() {
    fetch('cart_handler.php?action=count')
        .then(response => response.json())
        .then(data => {
            if(data.cart_count) {
                document.getElementById('cart-count').innerText = data.cart_count;
            }
        })
        .catch(error => {
            console.error('Error fetching cart count:', error);
        });
});