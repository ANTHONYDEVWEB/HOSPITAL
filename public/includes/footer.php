  </main>

  <footer class="bg-white border-t border-slate-100 md:mt-10">
    <div class="max-w-5xl mx-auto px-4 py-6 text-sm text-slate-500
                flex flex-col sm:flex-row justify-between gap-2">
      <span>© <?= date('Y') ?> Hospital — Gestion des patients et des rendez-vous</span>
      <span>PHP · MySQL · Tailwind CSS</span>
    </div>
  </footer>
  <script>
    (function () {
      const btn  = document.getElementById('menu-btn');
      const menu = document.getElementById('menu-mobile');
      if (!btn || !menu) return;

      btn.addEventListener('click', function () {
        const ouvert = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!ouvert));
      });
    })();
  </script>
</body>
</body>
</html>