const counters = document.querySelectorAll('.counter');

const animateCounter = (element) => {
    const target = Number(element.dataset.target || 0);
    const increment = Math.max(1, Math.ceil(target / 100));
    let current = 0;

    const interval = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(interval);
        }

        element.textContent = target > 1000
            ? current.toLocaleString('en-US')
            : String(current);
    }, 20);
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting && !entry.target.dataset.done) {
            entry.target.dataset.done = '1';
            animateCounter(entry.target);
        }
    });
}, { threshold: 0.7 });

counters.forEach((counter) => observer.observe(counter));
