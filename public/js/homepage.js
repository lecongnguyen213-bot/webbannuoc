// Thêm giỏ hàng AJAX: giữ nguyên URL, dữ liệu form, trạng thái nút và thông báo.
document.addEventListener('DOMContentLoaded', function () {
    const cacForm = document.querySelectorAll('.form-them-gio-hang');

    const toast = document.getElementById('thong-bao-gio-hang');
    const noiDung = document.getElementById('noi-dung-thong-bao');
    const bieuTuong = document.getElementById('bieu-tuong-thong-bao');

    let boDemThongBao;

    function hienThongBao(thongBao, laLoi = false) {
        clearTimeout(boDemThongBao);

        noiDung.textContent = thongBao;
        bieuTuong.textContent = laLoi ? '!' : '✓';

        toast.classList.toggle('loi', laLoi);
        toast.classList.add('hien');

        boDemThongBao = setTimeout(function () {
            toast.classList.remove('hien');
        }, 3000);
    }

    cacForm.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const nutThem = form.querySelector('button[type="submit"]');

            if (nutThem.disabled) {
                return;
            }

            nutThem.disabled = true;

            try {
                const phanHoi = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                const duLieu = await phanHoi.json();

                if (!phanHoi.ok || !duLieu.thanh_cong) {
                    let thongBaoLoi = duLieu.thong_bao
                        || duLieu.message
                        || 'Không thể thêm sản phẩm vào giỏ hàng.';

                    hienThongBao(thongBaoLoi, true);
                    return;
                }

                hienThongBao(duLieu.thong_bao);

                // Cập nhật số lượng trên biểu tượng giỏ hàng.
                document.querySelectorAll('[data-so-luong-gio-hang]')
                    .forEach(function (phanTu) {
                        phanTu.textContent = duLieu.tong_so_luong;
                    });

            } catch (loi) {
                hienThongBao(
                    'Có lỗi kết nối. Vui lòng thử lại.',
                    true
                );
            } finally {
                nutThem.disabled = false;
            }
        });
    });
});

// Slideshow thương hiệu do Admin cấu hình.
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('[data-brand-slider]');
    if (!slider) return;
    const slides = Array.from(slider.querySelectorAll('[data-brand-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-brand-dot]'));
    if (slides.length < 2) return;
    let current = 0;
    let timer = null;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === current);
            slide.setAttribute('aria-hidden', i === current ? 'false' : 'true');
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
            dot.setAttribute('aria-current', i === current ? 'true' : 'false');
        });
    }
    function stop() { if (timer !== null) { clearInterval(timer); timer = null; } }
    function start() {
        stop();
        if (!reducedMotion && !document.hidden) timer = setInterval(() => show(current + 1), 5000);
    }
    slider.querySelector('[data-brand-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    slider.querySelector('[data-brand-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', (event) => { if (!slider.contains(event.relatedTarget)) start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
});

// Hiệu ứng một lần khi cuộn tới nội dung; không ẩn nội dung nếu JS bị tắt.
document.addEventListener('DOMContentLoaded', function () {
    if (!('IntersectionObserver' in window) ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const elements = document.querySelectorAll(
        '.home-page .section-header, .home-page .brand-slider, .home-page .promo-card, ' +
        '.home-page .product-card, .home-page .benefit'
    );
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('home-reveal');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.10 });

    elements.forEach(function (element, index) {
        element.style.setProperty('--reveal-delay', (index % 4) * 65 + 'ms');
        observer.observe(element);
    });
});
