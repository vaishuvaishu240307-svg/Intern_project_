// Theme Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
if(themeToggleBtn) {
    const htmlEl = document.documentElement;
    const themeIcon = themeToggleBtn.querySelector('i');

    themeToggleBtn.addEventListener('click', () => {
        let currentTheme = htmlEl.getAttribute('data-theme');
        let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlEl.setAttribute('data-theme', newTheme);
        document.cookie = `theme=${newTheme};path=/;max-age=31536000`; // Save for 1 year
        
        if (newTheme === 'dark') {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        } else {
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
        }
    });
}

// Payment Method Selection UI
const paymentMethods = document.querySelectorAll('.payment-method');
if (paymentMethods.length > 0) {
    paymentMethods.forEach(method => {
        method.addEventListener('click', () => {
            paymentMethods.forEach(m => m.classList.remove('active'));
            method.classList.add('active');
            const radio = method.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });
}

// Form validation UI improvements
const inputs = document.querySelectorAll('.form-group input');
inputs.forEach(input => {
    input.addEventListener('focus', () => {
        input.parentElement.classList.add('focused');
    });
    input.addEventListener('blur', () => {
        if(input.value === '') {
            input.parentElement.classList.remove('focused');
        }
    });
});
