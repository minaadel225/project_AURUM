// ─── NAV SCROLL ───
  const nav = document.getElementById('mainNav');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 80);
  });

  // ─── MOBILE MENU ───
  document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.add('open');
  });
  document.getElementById('mobileClose').addEventListener('click', closeMobileMenu);
  function closeMobileMenu() {
    document.getElementById('mobileMenu').classList.remove('open');
  }

  // ─── SCROLL REVEAL ───
  const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  reveals.forEach(el => observer.observe(el));

  // ─── ROOM FILTER ───
  function filterRooms(type, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.room-card').forEach(card => {
      const match = type === 'all' || card.dataset.type === type;
      card.style.display = match ? 'block' : 'none';
    });
  }

  // ─── DEFAULT DATES ───
  const today = new Date();
  const tomorrow = new Date(today); tomorrow.setDate(tomorrow.getDate() + 1);
  const nextWeek = new Date(today); nextWeek.setDate(nextWeek.getDate() + 7);
  const fmt = d => d.toISOString().split('T')[0];
  document.querySelectorAll('input[type="date"]').forEach((inp, i) => {
    inp.value = i % 2 === 0 ? fmt(tomorrow) : fmt(nextWeek);
    inp.min = fmt(today);
  });