// Typing Effect for Terminal Header
const typingText = document.querySelector('.typing-text');
const textToType = "whoami";
let typeIndex = 0;

function typeWriter() {
    if (typeIndex < textToType.length) {
        typingText.innerHTML = textToType.substring(0, typeIndex + 1);
        typeIndex++;
        setTimeout(typeWriter, 150);
    } else {
        setTimeout(() => {
            typingText.innerHTML += " &nbsp;<span style='color: var(--accent-blue)'>// security_analyst</span>";
            typingText.style.borderRight = "none";
        }, 500);
    }
}

// Start typing effect after a small delay
setTimeout(typeWriter, 1000);

// Hero Name Page Load Decrypt Effect
const heroName = document.querySelector('.hero-name');
if (heroName) {
    const originalName = heroName.innerText.trim();
    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
    let iterations = 0;
    
    // Start decryption after a short delay
    setTimeout(() => {
        const interval = setInterval(() => {
            heroName.innerText = heroName.innerText.split("")
                .map((letter, index) => {
                    if (index < iterations) {
                        return originalName[index];
                    }
                    if (originalName[index] === " ") return " ";
                    return letters[Math.floor(Math.random() * letters.length)];
                })
                .join("");
            
            if (iterations >= originalName.length) {
                clearInterval(interval);
            }
            
            iterations += 1;
        }, 30);
    }, 800);
}


// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    const icon = hamburger.querySelector('i');
    if (navLinks.classList.contains('active')) {
        icon.classList.remove('bx-menu');
        icon.classList.add('bx-x');
    } else {
        icon.classList.remove('bx-x');
        icon.classList.add('bx-menu');
    }
});

// Close mobile menu when a link is clicked
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
        const icon = hamburger.querySelector('i');
        icon.classList.remove('bx-x');
        icon.classList.add('bx-menu');
    });
});

// Scroll Reveal Animation
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1
};

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            
            // Trigger counters if it's the stats section
            if (entry.target.classList.contains('about-stats')) {
                startCounters();
            }
            
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.querySelectorAll('.hidden').forEach(el => {
    observer.observe(el);
});

// Number Counter Animation
let countersStarted = false;
function startCounters() {
    if (countersStarted) return;
    countersStarted = true;
    
    const counters = document.querySelectorAll('.counter');
    const speed = 100; // Fast count

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const inc = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target + "+";
            }
        };
        updateCount();
    });
}

// Active Link Highlighting on Scroll
const sections = document.querySelectorAll('section');
const navItems = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
            current = section.getAttribute('id');
        }
    });

    navItems.forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('href').substring(1) === current) {
            item.classList.add('active');
        }
    });
});

// Form Submission Simulation
const contactForm = document.getElementById('contact-form');
const formStatus = document.getElementById('form-status');

// İletişim formunu gerçek veritabanına bağlayan güncel AJAX kodu
contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const btn = contactForm.querySelector('button');
    const originalText = btn.innerText;
    
    btn.innerText = 'Gönderiliyor...';
    btn.disabled = true;
    
    // Form verilerini hazırlıyoruz
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('message', document.getElementById('message').value);
    
    // Arka plandaki send_message.php dosyamıza verileri güvenli şekilde post ediyoruz
    fetch('send_message.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        btn.innerText = originalText;
        btn.disabled = false;
        
        if(data.status === 'success') {
            contactForm.reset();
            formStatus.innerHTML = data.message;
            formStatus.style.color = "#38bdf8"; // Başarılı siber mavi
        } else {
            formStatus.innerHTML = data.message;
            formStatus.style.color = "#ef4444"; // Hata kırmızı
        }
        formStatus.style.display = "block";
        
        setTimeout(() => {
            formStatus.style.display = "none";
        }, 5000);
    })
    .catch(error => {
        btn.innerText = originalText;
        btn.disabled = false;
        formStatus.innerHTML = "> Veri iletim hattında beklenmeyen bir hata oluştu!";
        formStatus.style.color = "#ef4444";
        formStatus.style.display = "block";
    });
});

// Add some random character decrypt effect on header hover (only decrypts the span text)
const logoSpan = document.querySelector('.logo span');
const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

logoSpan.addEventListener('mouseover', () => {
    let iterations = 0;
    const targetText = logoSpan.dataset.text;
    
    const interval = setInterval(() => {
        logoSpan.innerText = logoSpan.innerText.split("")
            .map((letter, index) => {
                if(index < iterations) {
                    return targetText[index];
                }
                if(targetText[index] === " ") return " ";
                return letters[Math.floor(Math.random() * letters.length)];
            })
            .join("");
        
        if(iterations >= targetText.length){ 
            clearInterval(interval);
        }
        
        iterations += 1;
    }, 30);
});
