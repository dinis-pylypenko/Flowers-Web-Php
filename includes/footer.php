    </div> <!-- /.container -->

    <!-- Bootstrap JS (може знадобитися для інших компонентів) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Lightweight Promo Slider JS -->
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('promoSlider');
        if (!slider) return;

        const track = slider.querySelector('.promo-track');
        const slides = Array.from(slider.querySelectorAll('.promo-slide'));
        const dots   = Array.from(slider.querySelectorAll('.promo-dot'));
        const prev   = slider.querySelector('.promo-control.prev');
        const next   = slider.querySelector('.promo-control.next');

        let index = 0, timer = null;

        const go = (i) => {
          index = (i + slides.length) % slides.length;
          track.style.transform = `translateX(-${index * 100}%)`;
          slides.forEach((s, k) => s.classList.toggle('is-active', k === index));
          dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
        };

        const play = () => { stop(); timer = setInterval(() => go(index + 1), 4000); };
        const stop = () => { if (timer) clearInterval(timer); };

        prev.addEventListener('click', () => { go(index - 1); play(); });
        next.addEventListener('click', () => { go(index + 1); play(); });
        dots.forEach(d => d.addEventListener('click', e => { go(+e.currentTarget.dataset.index); play(); }));

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', play);

        play();
      });
    </script>

  </body>
</html>


  </body>
</html>
