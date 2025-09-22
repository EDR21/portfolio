// Shuffle text utility
function shuffleText(text) {
    const arr = text.split('');
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr.join('');
}

// Animate shuffling of the name in the header
function animateShuffleName(selector, original, times = 10, interval = 120) {
    let count = 0;
    const el = document.querySelector(selector);
    if (!el) return;
    const shuffleInterval = setInterval(() => {
        if (count < times) {
            el.textContent = shuffleText(original);
            count++;
        } else {
            el.textContent = original;
            clearInterval(shuffleInterval);
        }
    }, interval);
}

document.addEventListener('DOMContentLoaded', function() {
    const nameEl = document.getElementById('shuffle-name');
    if (nameEl) {
        const originalName = nameEl.getAttribute('data-original') || nameEl.textContent.trim();
        nameEl.setAttribute('data-original', originalName);
        // Shuffle on page load
        animateShuffleName('#shuffle-name', originalName);
        // Shuffle on hover
        nameEl.addEventListener('mouseenter', function() {
            animateShuffleName('#shuffle-name', originalName);
        });
        // Shuffle on click
        nameEl.addEventListener('click', function() {
            animateShuffleName('#shuffle-name', originalName);
        });
    }
});

document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    fetch('contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('formMessage').innerText = data;
        form.reset();
    })
    .catch(() => {
        document.getElementById('formMessage').innerText = 'Error sending message.';
    });
});

window.addEventListener('scroll', function() {
    const scrollY = window.scrollY;
    document.querySelector('.bg-shape1').style.transform = `translateY(${scrollY * 0.1}px) scale(1.08)`;
    document.querySelector('.bg-shape2').style.transform = `translateY(${scrollY * 0.15}px) scale(1.08)`;
    document.querySelector('.bg-shape3').style.transform = `translateY(${scrollY * 0.2}px) scale(1.08)`;
});

