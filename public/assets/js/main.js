/* PawVibe — skrip bersama (navigasi, profil, booking). Dipakai index dan chat. */
(() => {
  "use strict";

  /* Navigasi aktif saat scroll (hanya tautan #hash di halaman yang sama) */
  const navTabs = [...document.querySelectorAll("[data-nav-tab]")].filter((t) => (t.getAttribute("href") || "").startsWith("#"));
  const navSections = navTabs.map((t) => document.querySelector(t.getAttribute("href"))).filter(Boolean);
  const setActiveTab = (section) => {
    navTabs.forEach((tab) => {
      const isActive = tab.getAttribute("href") === `#${section.id}`;
      tab.classList.toggle("border-primary", isActive);
      tab.classList.toggle("border-transparent", !isActive);
      tab.classList.toggle("font-semibold", isActive);
      tab.classList.toggle("font-medium", !isActive);
      tab.classList.toggle("text-primary", isActive);
      tab.classList.toggle("text-on-surface-variant", !isActive);
      if (isActive) tab.setAttribute("aria-current", "location");
      else tab.removeAttribute("aria-current");
    });
  };
  if (navSections.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => { if (e.isIntersecting) setActiveTab(e.target); });
    }, { rootMargin: "-20% 0px -65% 0px" });
    navSections.forEach((s) => io.observe(s));
  }

  /* Pencarian dokter (hanya di beranda) */
  const bookingForm = document.querySelector("#booking");
  if (bookingForm) {
    const searchStatus = document.querySelector("#search-status");
    const vetCards = [...document.querySelectorAll("[data-vet-card]")];
    bookingForm.addEventListener("submit", (event) => {
      event.preventDefault();
      const selectedPet = document.querySelector("#pet-type").value;
      const selectedTopic = document.querySelector("#consult-topic").value;
      const matching = vetCards.filter((card) =>
        card.dataset.pets.split(",").includes(selectedPet) &&
        card.dataset.topics.split(",").includes(selectedTopic));
      vetCards.forEach((card) => card.classList.toggle("hidden", !matching.includes(card)));
      searchStatus.classList.remove("hidden");
      searchStatus.textContent = matching.length
        ? `${matching.length} dokter sesuai pilihan Anda.`
        : "Belum ada dokter unggulan yang cocok. Coba pilihan lain atau hubungi layanan darurat.";
      document.querySelector("#vets").scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  /* Menu akun di navbar: tutup saat klik di luar, tekan Escape, atau memilih item */
  const accountMenu = document.querySelector(".account-menu");
  if (accountMenu) {
    document.addEventListener("click", (e) => { if (accountMenu.open && !accountMenu.contains(e.target)) accountMenu.open = false; });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape" && accountMenu.open) { accountMenu.open = false; accountMenu.querySelector("summary").focus(); } });
    accountMenu.querySelectorAll("a, button").forEach((el) => el.addEventListener("click", () => { accountMenu.open = false; }));
  }

  /* Profil pemilik hewan (ada di semua halaman) */
  const accountDialog = document.querySelector("#account-dialog");
  const profileForm = document.querySelector("#profile-form");
  const profileStatus = document.querySelector("#profile-status");
  const getSavedProfile = () => {
    try { return JSON.parse(localStorage.getItem("pawvibe-profile") || "{}"); } catch { return {}; }
  };
  const openAccount = document.querySelector("[data-open-account]");
  if (openAccount && accountDialog) {
    openAccount.addEventListener("click", () => {
      const p = getSavedProfile();
      profileForm.elements.ownerName.value = p.ownerName || "";
      profileForm.elements.petName.value = p.petName || "";
      profileForm.elements.petType.value = p.petType || "cat";
      profileStatus.classList.add("hidden");
      accountDialog.showModal();
    });
    profileForm.addEventListener("submit", (event) => {
      event.preventDefault();
      const profile = Object.fromEntries(new FormData(profileForm));
      try {
        localStorage.setItem("pawvibe-profile", JSON.stringify(profile));
        profileStatus.textContent = "Profil berhasil disimpan di perangkat ini.";
      } catch {
        profileStatus.textContent = "Penyimpanan lokal tidak tersedia di browser ini.";
      }
      profileStatus.classList.remove("hidden");
    });
  }

  /* Jadwal konsultasi (hanya di beranda). Di Laravel dikirim ke server; tanpa server disimpan di browser. */
  const appointmentDialog = document.querySelector("#appointment-dialog");
  if (appointmentDialog) {
    const form = document.querySelector("#appointment-form");
    const status = document.querySelector("#appointment-status");
    const timeInput = document.querySelector("#appointment-time");
    const earliest = new Date();
    earliest.setMinutes(earliest.getMinutes() - earliest.getTimezoneOffset());
    timeInput.min = earliest.toISOString().slice(0, 16);

    document.querySelectorAll("[data-book-doctor]").forEach((button) => {
      button.addEventListener("click", () => {
        const doctor = button.dataset.bookDoctor;
        const profile = getSavedProfile();
        document.querySelector("#appointment-doctor").textContent = doctor;
        form.dataset.doctor = doctor;
        form.elements.owner.value = profile.ownerName || "";
        form.elements.petType.value = profile.petType || "cat";
        status.classList.add("hidden");
        appointmentDialog.showModal();
      });
    });

    const saveLocal = (request) => {
      try {
        const list = JSON.parse(localStorage.getItem("pawvibe-appointment-requests") || "[]");
        list.push(request);
        localStorage.setItem("pawvibe-appointment-requests", JSON.stringify(list));
        return "Permintaan tersimpan di browser ini. Sistem booking belum terhubung ke layanan PawVibe.";
      } catch {
        return "Data sudah lengkap, tetapi browser tidak mengizinkan penyimpanan lokal.";
      }
    };

    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const request = {
        doctor: form.dataset.doctor,
        owner: form.elements.owner.value,
        contact: form.elements.contact.value,
        petType: form.elements.petType.value,
        appointmentTime: form.elements.appointmentTime.value,
        createdAt: new Date().toISOString(),
      };
      const url = document.body.dataset.appointmentUrl;
      let message;
      if (url) {
        try {
          const csrf = document.querySelector('meta[name="csrf-token"]');
          const res = await fetch(url, {
            method: "POST",
            headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": csrf ? csrf.content : "" },
            body: JSON.stringify(request),
          });
          const data = await res.json().catch(() => ({}));
          if (res.ok) message = data.message || "Permintaan jadwal berhasil dikirim.";
          else if (res.status === 422 && data.errors) message = Object.values(data.errors).flat().join(" ");
          else message = saveLocal(request);
        } catch {
          message = saveLocal(request);
        }
      } else {
        message = saveLocal(request);
      }
      status.textContent = message;
      status.classList.remove("hidden");
    });
  }

  document.querySelectorAll("[data-close-dialog]").forEach((button) => {
    button.addEventListener("click", () => button.closest("dialog").close());
  });
})();
