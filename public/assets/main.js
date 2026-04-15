// Bisa ditambahkan interaksi UI kecil di sini
document.addEventListener('DOMContentLoaded', () => {
  // Smooth scroll untuk link sidebar
  const sidebar = document.querySelector('.app-sidebar');
  const links = document.querySelectorAll('.app-sidebar .nav-link[href^="#"]');

  links.forEach(link => {
    link.addEventListener('click', (e) => {
      const targetId = link.getAttribute('href').slice(1);
      const target = document.getElementById(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // Set active pada klik
        links.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      }
    });
  });

  // Observer untuk menandai link aktif saat scroll
  const sections = Array.from(document.querySelectorAll('section[id]'));
  if (sections.length && 'IntersectionObserver' in window) {
    const map = new Map();
    links.forEach(l => map.set(l.getAttribute('href').slice(1), l));

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const id = entry.target.id;
          const active = map.get(id);
          if (active) {
            links.forEach(l => l.classList.remove('active'));
            active.classList.add('active');
          }
        }
      });
    }, { rootMargin: '-30% 0px -60% 0px', threshold: 0.2 });

    sections.forEach(sec => observer.observe(sec));
  }

  // Opsional: toggle tema navy/white melalui class body
  const themeToggle = document.querySelector('[data-toggle-theme="navy"]');
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      document.body.classList.toggle('theme-navy');
    });
  }

  // Toggle panel notifikasi ketika ikon lonceng diklik
  const notifTriggers = document.querySelectorAll('[data-notif-trigger]');
  notifTriggers.forEach(trigger => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const wrap = trigger.closest('.notif-wrap');
      const panel = wrap ? wrap.querySelector('.notif-panel') : null;
      if (!panel) return;
      const isShown = panel.classList.contains('show');
      document.querySelectorAll('.notif-panel.show').forEach(p => p.classList.remove('show'));
      if (!isShown) panel.classList.add('show');
    });
  });

  // Klik di luar untuk menutup panel
  document.addEventListener('click', (e) => {
    const anyPanel = document.querySelector('.notif-panel.show');
    if (!anyPanel) return;
    if (!e.target.closest('.notif-wrap')) {
      anyPanel.classList.remove('show');
    }
  });

  // Toggle visibility untuk input password (ikon mata)
  document.querySelectorAll('[data-toggle-password]').forEach(btn => {
    btn.addEventListener('click', () => {
      const group = btn.closest('.input-group');
      const input = group ? group.querySelector('input[type="password"], input[type="text"]') : null;
      if (!input) return;
      const isPw = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPw ? 'text' : 'password');
      const icon = btn.querySelector('i');
      if (icon) {
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      }
    });
  });

  // Auto-calc Total (Rp) pada Form Reimbursement
  const qtyInput = document.querySelector('input[name="qty"]');
  const priceInput = document.querySelector('input[name="unit_price"]');
  const amountInput = document.querySelector('input[name="amount"]');
  const recalcTotal = () => {
    if (!qtyInput || !priceInput || !amountInput) return;
    const hasQty = qtyInput.value !== '';
    const hasPrice = priceInput.value !== '';
    if (!hasQty || !hasPrice) {
      amountInput.value = '';
      return;
    }
    const qty = parseFloat(qtyInput.value);
    const price = parseFloat(priceInput.value);
    if (!isFinite(qty) || !isFinite(price) || qty <= 0 || price < 0) {
      amountInput.value = '';
      return;
    }
    const total = qty * price;
    amountInput.value = total.toFixed(2);
  };
  if (qtyInput && priceInput && amountInput) {
    qtyInput.addEventListener('input', recalcTotal);
    priceInput.addEventListener('input', recalcTotal);
    // Jangan isi otomatis pada load; tunggu input pengguna
  }
});