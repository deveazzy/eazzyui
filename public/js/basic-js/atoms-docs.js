/*
 * atoms-docs.js — interaksi dokumentasi halaman Atoms
 * - tombol Salin pada blok kode
 * - highlight daftar isi (scrollspy)
 */
document.addEventListener("DOMContentLoaded", () => {
  // ---------- Copy code buttons ----------
  const copyText = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      return;
    }
    const ta = document.createElement("textarea");
    ta.value = text;
    ta.setAttribute("readonly", "");
    ta.style.position = "fixed";
    ta.style.opacity = "0";
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand("copy");
    } finally {
      document.body.removeChild(ta);
    }
  };

  document.querySelectorAll(".ez-copy-btn[data-copy-target]").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const target = document.getElementById(btn.dataset.copyTarget);
      if (!target) return;

      const label = btn.querySelector("[data-copy-label]");
      try {
        await copyText(target.innerText);
        btn.classList.add("is-copied");
        if (label) label.textContent = "Tersalin!";
        clearTimeout(btn._ezCopyTimer);
        btn._ezCopyTimer = setTimeout(() => {
          btn.classList.remove("is-copied");
          if (label) label.textContent = "Salin";
        }, 1800);
      } catch (err) {
        if (label) label.textContent = "Gagal";
        clearTimeout(btn._ezCopyTimer);
        btn._ezCopyTimer = setTimeout(() => {
          if (label) label.textContent = "Salin";
        }, 1800);
      }
    });
  });

  // ---------- Scrollspy daftar isi ----------
  const links = Array.from(document.querySelectorAll(".ez-doc-link")).filter(
    (a) => a.getAttribute("href") && a.getAttribute("href").startsWith("#")
  );

  const setActive = (activeLink) => {
    links.forEach((link) => {
      link.classList.toggle("is-active", link === activeLink);
    });
  };

  const sectionMap = new Map();
  links.forEach((link) => {
    const section = document.querySelector(link.getAttribute("href"));
    if (section) sectionMap.set(section, link);
  });

  if (sectionMap.size && "IntersectionObserver" in window) {
    const visible = new Map();

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          visible.set(entry.target, entry.isIntersecting);
        });

        // Pilih section teratas yang sedang terlihat
        let current = null;
        for (const [section] of sectionMap) {
          if (visible.get(section)) {
            if (!current || section.offsetTop < current.offsetTop) {
              current = section;
            }
          }
        }
        if (current) setActive(sectionMap.get(current));
      },
      {
        rootMargin: "-120px 0px -65% 0px",
        threshold: 0,
      }
    );

    sectionMap.forEach((_, section) => observer.observe(section));
  }

  // Set aktif saat klik langsung
  links.forEach((link) => {
    link.addEventListener("click", () => setActive(link));
  });
});
