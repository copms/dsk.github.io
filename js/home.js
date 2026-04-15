
        AOS.init({ duration: 1000, once: true, offset: 100 });
        const btn = document.getElementById('mobile-btn');
        if (btn) { btn.addEventListener('click', () => { alert('Mobile menu clicked!'); }); }
    