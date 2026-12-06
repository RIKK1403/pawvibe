/* PawVibe — Telekonsultasi Hub (Chat, Voice Call, Video Call) */
(() => {
  "use strict";
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const fmt = (s) => String(Math.floor(s / 60)).padStart(2, "0") + ":" + String(s % 60).padStart(2, "0");
  const swap = (el, on, off) => { el.classList.add(...on); el.classList.remove(...off); };

  const IMG = {
    sarah: $("#active-partner-avatar").getAttribute("src"),
    boni: $("#video-pip-img").getAttribute("src"),
  };

  /* ---------- Toast ---------- */
  const toastEl = $("#hub-toast");
  let toastTimer;
  const toast = (msg) => {
    toastEl.textContent = msg;
    toastEl.hidden = false;
    toastEl.classList.remove("hidden");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toastEl.hidden = true; toastEl.classList.add("hidden"); }, 3500);
  };

  /* ---------- Mikrofon / kamera ---------- */
  const hasMedia = () => !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
  const stopStream = (s) => s && s.getTracks().forEach((t) => t.stop());

  /* ---------- Tombol toggle (mic / speaker / cam) ---------- */
  const TOGGLES = {
    mic: { on: "mic", off: "mic_off", onLabel: "Bisukan mikrofon", offLabel: "Aktifkan mikrofon" },
    speaker: { on: "volume_up", off: "volume_off", onLabel: "Matikan speaker", offLabel: "Nyalakan speaker" },
    cam: { on: "videocam", off: "videocam_off", onLabel: "Matikan kamera", offLabel: "Nyalakan kamera" },
  };
  const paintToggle = (btn, off) => {
    const c = TOGGLES[btn.dataset.toggle];
    btn.setAttribute("aria-pressed", String(off));
    btn.setAttribute("aria-label", off ? c.offLabel : c.onLabel);
    btn.querySelector(".material-symbols-outlined").textContent = off ? c.off : c.on;
    if (off) swap(btn, ["bg-light-error-container", "text-light-on-error-container"], ["bg-light-surface-container", "text-light-on-surface", "hover:bg-light-surface-container-high"]);
    else swap(btn, ["bg-light-surface-container", "text-light-on-surface", "hover:bg-light-surface-container-high"], ["bg-light-error-container", "text-light-on-error-container"]);
  };
  const resetToggles = (panel) => $$("[data-toggle]", panel).forEach((b) => paintToggle(b, false));

  /* ---------- Voice Call ---------- */
  const voice = (() => {
    const panel = $("#panel-voice");
    const bars = $$("#voice-bars span");
    const baseH = bars.map((b) => b.className.match(/h-(\d+)/)[1] * 4);
    let stream, ctx, raf, timerId, secs = 0, active = false, token = 0;

    const status = (state, text) => {
      $("#voice-badge-text").textContent = text;
      const badge = $("#voice-badge"), dot = $("#voice-dot");
      const live = ["bg-success-container", "text-on-success-container"];
      const idle = ["bg-light-surface-container", "text-light-on-surface-variant"];
      const err = ["bg-light-error-container", "text-light-on-error-container"];
      badge.classList.remove(...live, ...idle, ...err);
      badge.classList.add(...(state === "live" ? live : state === "error" ? err : idle));
      dot.classList.remove("bg-success", "bg-light-outline", "bg-light-error");
      dot.classList.add(state === "live" ? "bg-success" : state === "error" ? "bg-light-error" : "bg-light-outline");
    };
    const note = (msg) => {
      const n = $("#voice-note");
      n.textContent = msg || "";
      n.hidden = !msg;
      n.classList.toggle("hidden", !msg);
      const r = $("#voice-retry");
      r.hidden = !msg; r.classList.toggle("hidden", !msg);
    };
    const bar = (i, px) => { bars[i].style.height = px + "px"; };

    const start = async () => {
      if (active) return;
      const my = ++token;
      note("");
      status("idle", "Menghubungkan…");
      if (!hasMedia()) {
        status("error", "Mikrofon tidak tersedia");
        note("Browser ini tidak mendukung akses mikrofon. Buka halaman lewat HTTPS atau localhost.");
        return;
      }
      let s;
      try {
        s = await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: true, noiseSuppression: true } });
      } catch (e) {
        if (my !== token) return;
        status("error", "Izin mikrofon ditolak");
        note("Izinkan akses mikrofon di pengaturan browser, lalu tekan Coba lagi.");
        return;
      }
      if (my !== token) { stopStream(s); return; } // pengguna sudah pindah tab
      stream = s; active = true; secs = 0;
      $("#voice-timer").textContent = fmt(0);
      status("live", "Voice Call Terhubung • Audio HD");
      const AC = window.AudioContext || window.webkitAudioContext;
      if (AC) {
        ctx = new AC();
        const an = ctx.createAnalyser();
        an.fftSize = 64;
        ctx.createMediaStreamSource(stream).connect(an);
        const data = new Uint8Array(an.frequencyBinCount);
        const calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
        const loop = () => {
          an.getByteFrequencyData(data);
          bars.forEach((_, i) => {
            const v = data[i * 2] / 255;
            bar(i, calm ? baseH[i] : Math.max(6, 6 + v * 34));
          });
          raf = requestAnimationFrame(loop);
        };
        loop();
      }
      timerId = setInterval(() => { secs++; $("#voice-timer").textContent = fmt(secs); }, 1000);
    };
    const stop = () => {
      token++;
      if (active) {
        active = false;
        cancelAnimationFrame(raf);
        clearInterval(timerId);
        stopStream(stream);
        if (ctx) ctx.close();
        stream = ctx = null;
      }
      bars.forEach((_, i) => bar(i, baseH[i]));
      resetToggles(panel);
      note("");
    };
    const setMuted = (m) => stream && stream.getAudioTracks().forEach((t) => (t.enabled = !m));
    $("#voice-retry").addEventListener("click", start);
    return { start, stop, setMuted };
  })();

  /* ---------- Video Call ---------- */
  const video = (() => {
    const panel = $("#panel-video");
    const vid = $("#video-self"), pipImg = $("#video-pip-img");
    let stream, timerId, secs = 0, active = false, token = 0;

    const status = (state, text) => {
      $("#video-status").textContent = text;
      const dot = $("#video-dot");
      dot.classList.remove("bg-success", "bg-light-outline", "bg-light-error");
      dot.classList.add(state === "live" ? "bg-success" : state === "error" ? "bg-light-error" : "bg-light-outline");
    };
    const showCam = (on) => {
      vid.classList.toggle("hidden", !on);
      pipImg.classList.toggle("hidden", on);
    };
    const start = async () => {
      if (active) return;
      const my = ++token;
      status("idle", "Menghubungkan…");
      $("#video-timer").textContent = "00:00";
      if (!hasMedia()) {
        status("error", "Kamera tidak tersedia");
        toast("Browser ini tidak mendukung kamera. Buka halaman lewat HTTPS atau localhost.");
        return;
      }
      let s;
      try {
        s = await navigator.mediaDevices.getUserMedia({ audio: true, video: { facingMode: "user" } });
      } catch (e) {
        if (my !== token) return;
        status("error", "Izin kamera ditolak");
        toast("Izinkan akses kamera dan mikrofon di pengaturan browser, lalu buka tab Video Call lagi.");
        return;
      }
      if (my !== token) { stopStream(s); return; }
      stream = s; active = true; secs = 0;
      vid.srcObject = stream;
      showCam(true);
      status("live", "Live Clinic HD •");
      timerId = setInterval(() => { secs++; $("#video-timer").textContent = fmt(secs); }, 1000);
    };
    const stop = () => {
      token++;
      if (active) {
        active = false;
        clearInterval(timerId);
        stopStream(stream);
        stream = null;
        vid.srcObject = null;
      }
      showCam(false);
      resetToggles(panel);
    };
    const setMuted = (m) => stream && stream.getAudioTracks().forEach((t) => (t.enabled = !m));
    const setCam = (off) => { if (stream) stream.getVideoTracks().forEach((t) => (t.enabled = !off)); showCam(!!stream && !off); };
    return { start, stop, setMuted, setCam };
  })();

  /* ---------- Tab Chat / Voice / Video ---------- */
  const modeTabs = $$("[data-mode]");
  const TAB_ON = ["bg-light-primary", "text-light-on-primary"];
  const TAB_OFF = ["text-light-on-surface-variant", "hover:text-light-on-surface"];
  const switchMode = (mode) => {
    modeTabs.forEach((t) => {
      const on = t.dataset.mode === mode;
      t.setAttribute("aria-selected", String(on));
      if (on) swap(t, TAB_ON, TAB_OFF); else swap(t, TAB_OFF, TAB_ON);
    });
    ["chat", "voice", "video"].forEach((m) => {
      const p = $("#panel-" + m), on = m === mode;
      p.hidden = !on;
      p.classList.toggle("hidden", !on);
      p.classList.toggle("flex", on);
    });
    if (mode !== "voice") voice.stop();
    if (mode !== "video") video.stop();
    if (mode === "voice") voice.start();
    if (mode === "video") video.start();
  };
  modeTabs.forEach((t) => t.addEventListener("click", () => switchMode(t.dataset.mode)));
  $$("[data-go]").forEach((b) => b.addEventListener("click", () => switchMode(b.dataset.go)));

  $$("#panel-voice [data-toggle]").forEach((b) => b.addEventListener("click", () => {
    const off = b.getAttribute("aria-pressed") !== "true";
    paintToggle(b, off);
    if (b.dataset.toggle === "mic") voice.setMuted(off);
  }));
  $$("#panel-video [data-toggle]").forEach((b) => b.addEventListener("click", () => {
    const off = b.getAttribute("aria-pressed") !== "true";
    paintToggle(b, off);
    if (b.dataset.toggle === "mic") video.setMuted(off);
    if (b.dataset.toggle === "cam") video.setCam(off);
  }));

  /* ---------- Chat ---------- */
  const box = $("#chat-messages"), input = $("#chat-input");
  const nowLabel = () => new Date().toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" }).replace(".", ":");
  const outgoing = (build) => {
    const wrap = document.createElement("div");
    wrap.className = "flex items-end gap-2.5 max-w-[82%] self-end";
    const bubble = document.createElement("div");
    bubble.className = "bg-light-primary text-light-on-primary rounded-[16px] rounded-br-[6px] p-3.5 flex flex-col gap-2";
    build(bubble);
    const t = document.createElement("span");
    t.className = "font-hub-body text-hub-body-sm text-light-primary-container tabular-nums self-end";
    t.textContent = nowLabel() + " • Terkirim";
    bubble.appendChild(t);
    wrap.appendChild(bubble);
    box.appendChild(wrap);
    box.scrollTop = box.scrollHeight;
  };
  $("#chat-form").addEventListener("submit", (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    outgoing((b) => { const p = document.createElement("p"); p.className = "font-hub-body text-hub-body-md text-pretty"; p.textContent = text; b.appendChild(p); });
    input.value = "";
  });
  $$("[data-fill]").forEach((b) => b.addEventListener("click", () => { input.value = b.dataset.fill; input.focus(); }));

  /* Lampiran foto (tombol klip & tombol bagikan di video call) */
  const fileInput = $("#attach-input");
  $$("[data-attach]").forEach((b) => b.addEventListener("click", () => fileInput.click()));
  fileInput.addEventListener("change", () => {
    const f = fileInput.files && fileInput.files[0];
    if (!f) return;
    if (!f.type.startsWith("image/")) { toast("Hanya foto yang dapat dilampirkan."); fileInput.value = ""; return; }
    const url = URL.createObjectURL(f);
    outgoing((b) => {
      const im = document.createElement("img");
      im.src = url; im.alt = "Foto gejala yang dikirim";
      im.className = "w-60 h-36 object-cover rounded-[12px]";
      b.appendChild(im);
    });
    toast("Foto gejala terkirim ke chat.");
    fileInput.value = "";
  });

  /* ---------- Pencarian sesi ---------- */
  const threads = $$("[data-thread]");
  $("#thread-search").addEventListener("input", (e) => {
    const q = e.target.value.trim().toLowerCase();
    let shown = 0;
    threads.forEach((t) => {
      const match = !q || t.textContent.toLowerCase().includes(q);
      t.hidden = !match;
      t.classList.toggle("hidden", !match);
      t.classList.toggle("flex", match);
      if (match) shown++;
    });
    const empty = $("#thread-empty");
    empty.hidden = shown > 0;
    empty.classList.toggle("hidden", shown > 0);
  });

  /* ---------- Peran: Pemilik Hewan / Dokter Hewan ---------- */
  const ROLES = {
    owner: {
      title: "Sesi Konsultasi", subtitle: "3 dokter aktif melayani",
      names: ["Drh. Sarah Amanda", "Drh. Kevin Prasetyo", "Drh. Nurul Aulia"],
      partner: "Drh. Sarah Amanda", video: "Drh. Sarah Amanda",
      meta: "Spesialis Kucing & Penyakit Dalam • Sesi Aktif (Boni)", avatar: IMG.sarah, badge: true,
    },
    vet: {
      title: "Antrean Pasien", subtitle: "3 pemilik hewan menunggu",
      names: ["Annisa Rahmawati", "Dimas Wicaksono", "Clara Stephanie"],
      partner: "Annisa Rahmawati", video: "Annisa Rahmawati (Pemilik Boni)",
      meta: "Pemilik Boni (Kucing Domestik, 2 thn) • Konsultasi Aktif", avatar: IMG.boni, badge: false,
    },
  };
  const ownerPanel = $("#sidebar-owner-panel"), vetPanel = $("#sidebar-vet-panel");
  const showPanel = (p, on) => { p.hidden = !on; p.classList.toggle("hidden", !on); p.classList.toggle("flex", on); };
  const ROLE_ON = ["bg-light-surface-container-lowest", "text-light-primary", "shadow-sm"];
  const ROLE_OFF = ["text-light-on-surface-variant", "hover:text-light-on-surface"];
  const setRole = (role) => {
    const r = ROLES[role];
    $$("[data-role]").forEach((t) => {
      const on = t.dataset.role === role;
      t.setAttribute("aria-selected", String(on));
      if (on) swap(t, ROLE_ON, ROLE_OFF); else swap(t, ROLE_OFF, ROLE_ON);
    });
    showPanel(ownerPanel, role === "owner");
    showPanel(vetPanel, role === "vet");
    $("#active-partner-name").textContent = r.partner;
    $("#active-partner-meta").textContent = r.meta;
    $("#active-partner-avatar").src = r.avatar;
    $("#voice-avatar").src = r.avatar;
    $("#video-main").src = role === "owner" ? IMG.sarah : IMG.boni;
    $("#voice-partner-name").textContent = r.partner;
    $("#video-partner-name").textContent = r.video;
    $("#active-partner-badge-wrap").classList.toggle("hidden", !r.badge);
    $("#sidebar-list-title").textContent = r.title;
    $("#sidebar-list-subtitle").textContent = r.subtitle;
    r.names.forEach((n, i) => { $("#thread-" + (i + 1) + "-name").textContent = n; });
    input.placeholder = "Tulis pesan untuk " + r.partner + "...";
  };
  $$("[data-role]").forEach((t) => t.addEventListener("click", () => setRole(t.dataset.role)));

  /* ---------- Catatan klinis & resep ---------- */
  const soap = $("#soap-notes");
  try { const saved = localStorage.getItem("pawvibe-soap-notes"); if (saved) soap.value = saved; } catch (e) { /* abaikan */ }
  $("#btn-save-soap").addEventListener("click", () => {
    try { localStorage.setItem("pawvibe-soap-notes", soap.value); toast("Catatan klinis tersimpan di browser ini."); }
    catch (e) { toast("Browser tidak mengizinkan penyimpanan lokal."); }
  });
  $("#btn-send-rx").addEventListener("click", () => toast("Resep ditandai terkirim. Integrasi apotek belum terhubung."));
  $("#btn-redeem").addEventListener("click", () => toast("Permintaan tebus obat dicatat. Integrasi apotek belum terhubung."));

  window.addEventListener("pagehide", () => { voice.stop(); video.stop(); });
  switchMode("chat");
})();
