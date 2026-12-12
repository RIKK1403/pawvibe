/* PawVibe — Telekonsultasi Hub: chat, voice call, video call (WebRTC) antar akun. */
(() => {
  "use strict";
  const cfg = window.PAWVIBE;
  if (!cfg) return;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const fmt = (s) => String(Math.floor(s / 60)).padStart(2, "0") + ":" + String(s % 60).padStart(2, "0");
  const fmtClock = (iso) => (iso ? new Date(iso).toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" }).replace(".", ":") : "");
  const fmtWhen = (iso) => {
    if (!iso) return "";
    const d = new Date(iso), n = new Date();
    return d.toDateString() === n.toDateString() ? fmtClock(iso) : d.toLocaleDateString("id-ID", { day: "numeric", month: "short" });
  };
  const initials = (n) => (n || "?").replace(/^Drh\.\s*/i, "").split(/\s+/).slice(0, 2).map((w) => w[0] || "").join("").toUpperCase();
  const swap = (el, on, off) => { el.classList.add(...on); el.classList.remove(...off); };
  const show = (el, on, display = "flex") => { el.hidden = !on; el.classList.toggle("hidden", !on); el.classList.toggle(display, on); el.style.display = on ? "" : "none"; };

  const me = cfg.me, active = cfg.active, isDokter = me.role === "dokter";
  const PET = { cat: "Kucing", dog: "Anjing", rabbit: "Kelinci", exotic: "Hewan eksotis & burung" };

  /* ---------- Toast & API ---------- */
  const toastEl = $("#hub-toast");
  let toastTimer;
  const toast = (msg) => {
    toastEl.textContent = msg;
    show(toastEl, true, "block");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => show(toastEl, false, "block"), 4000);
  };
  const api = async (url, { method = "GET", json, form, keepalive } = {}) => {
    const headers = { Accept: "application/json", "X-Requested-With": "XMLHttpRequest", "X-CSRF-TOKEN": cfg.csrf };
    let body;
    if (json !== undefined) { headers["Content-Type"] = "application/json"; body = JSON.stringify(json); }
    if (form) body = form;
    const res = await fetch(url, { method, headers, body, credentials: "same-origin", keepalive });
    let data = {};
    try { data = await res.json(); } catch (e) { /* bukan JSON */ }
    if (!res.ok) {
      const msg = data.errors ? Object.values(data.errors).flat().join(" ") : data.message || "Permintaan gagal (" + res.status + ").";
      const err = new Error(msg); err.status = res.status; throw err;
    }
    return data;
  };

  /* ---------- Header peran ---------- */
  $("#role-badge-text").textContent = (isDokter ? "Dokter Hewan" : "Pemilik Hewan") + " • " + me.name;
  $("#sidebar-list-title").textContent = isDokter ? "Antrean Pasien" : "Sesi Konsultasi";
  $("#sidebar-list-subtitle").textContent = cfg.conversations.length + (isDokter ? " percakapan pasien" : " percakapan");

  /* ---------- Daftar percakapan ---------- */
  const list = $("#thread-list");
  const mkAvatar = (name, size, extra = "") => {
    const d = document.createElement("div");
    d.className = `${size} rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0 font-hub-label text-hub-label-lg ${extra}`;
    d.setAttribute("aria-hidden", "true");
    d.textContent = initials(name);
    return d;
  };
  cfg.conversations.forEach((c) => {
    const a = document.createElement("a");
    a.href = c.url;
    a.dataset.thread = "";
    a.dataset.search = (c.partner_name + " " + c.pet_name).toLowerCase();
    const on = active && c.id === active.id;
    a.className = "bg-light-surface-container-lowest rounded-[12px] p-3 flex items-start gap-3 cursor-pointer transition-colors duration-state-change " +
      (on ? "border-2 border-light-primary" : "border border-light-outline-variant hover:bg-light-surface-container-low");
    const body = document.createElement("div");
    body.className = "flex-1 min-w-0";
    const row = document.createElement("div");
    row.className = "flex items-center justify-between gap-1";
    const h = document.createElement("h3"); h.className = "font-hub-title text-hub-title-md text-light-on-surface truncate"; h.textContent = c.partner_name;
    const t = document.createElement("span"); t.className = "font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums shrink-0"; t.textContent = fmtWhen(c.last_at);
    row.append(h, t);
    const pet = document.createElement("p"); pet.className = "font-hub-label text-hub-label-sm text-light-primary"; pet.textContent = c.pet_name + " • " + (PET[c.pet_type] || c.pet_type);
    const last = document.createElement("p"); last.className = "font-hub-body text-hub-body-sm text-light-on-surface-variant truncate"; last.textContent = c.last_body || "Belum ada pesan";
    body.append(row, pet, last);
    a.append(mkAvatar(c.partner_name, "w-11 h-11"), body);
    list.append(a);
  });
  show($("#thread-empty"), cfg.conversations.length === 0, "block");
  $("#thread-search").addEventListener("input", (e) => {
    const q = e.target.value.trim().toLowerCase();
    let n = 0;
    $$("[data-thread]").forEach((t) => {
      const ok = !q || t.dataset.search.includes(q);
      t.hidden = !ok; t.classList.toggle("hidden", !ok); t.classList.toggle("flex", ok);
      if (ok) n++;
    });
    const empty = $("#thread-empty");
    empty.textContent = q ? "Tidak ada percakapan yang cocok." : "Belum ada percakapan.";
    show(empty, n === 0, "block");
  });
  if (!isDokter) { const nc = $("#new-consult"); nc.href = cfg.urls.index + "?new=1"; show(nc, true, "inline-flex"); }

  /* ---------- Belum ada percakapan terpilih ---------- */
  if (!active) {
    show($("#conversation-view"), false);
    show($("#empty-state"), true);
    show($("#pet-card"), false);
    if (isDokter) {
      $("#empty-title").textContent = "Belum ada pasien";
      $("#empty-text").textContent = "Pemilik hewan akan muncul di sini setelah memulai konsultasi dengan Anda.";
    } else {
      $("#empty-title").textContent = "Mulai konsultasi baru";
      $("#empty-text").textContent = "Pilih dokter hewan dan ceritakan hewan Anda. Setelah itu Anda bisa chat, voice call, atau video call.";
      const sel = $("#start-dokter");
      cfg.doctors.forEach((d) => { const o = document.createElement("option"); o.value = d.id; o.textContent = d.name; sel.append(o); });
      show($("#start-form"), true);
      $("#start-form").addEventListener("submit", async (e) => {
        e.preventDefault();
        try {
          const r = await api(cfg.urls.start, { method: "POST", json: { dokter_id: Number(sel.value), pet_name: $("#start-pet").value.trim(), pet_type: $("#start-type").value } });
          location.href = r.url;
        } catch (err) { toast(err.message); }
      });
    }
    return;
  }

  /* ---------- Info percakapan aktif ---------- */
  const partner = active.partner;
  $("#active-partner-avatar").textContent = initials(partner.name);
  $("#active-partner-name").textContent = partner.name;
  $("#active-partner-meta").textContent = partner.subtitle + " • " + active.pet_name;
  show($("#active-partner-badge-wrap"), partner.role === "dokter", "inline-flex");
  $("#voice-avatar").textContent = initials(partner.name);
  $("#video-avatar").textContent = initials(partner.name);
  $("#voice-partner-name").textContent = partner.name;
  $("#video-partner-name").textContent = partner.name;
  $("#voice-subtitle").textContent = "Konsultasi Suara • " + active.pet_name;
  $("#video-partner-sub").textContent = partner.subtitle;
  $("#video-pet").textContent = active.pet_name + " • " + (PET[active.pet_type] || active.pet_type);
  $("#chat-input").placeholder = "Tulis pesan untuk " + partner.name + "...";
  $("#chat-divider").textContent = "Sesi Telekonsultasi #PV-" + active.id;
  $("#pet-name").textContent = active.pet_name;
  $("#pet-type").textContent = PET[active.pet_type] || active.pet_type;
  $("#pet-owner").textContent = isDokter ? "Pemilik: " + partner.name : "Dokter: " + partner.name;

  const soap = $("#soap-notes"), rx = $("#rx-notes");
  const setRx = (text) => { $("#rx-view").textContent = text || "Belum ada resep dari dokter."; };
  show($("#sidebar-vet-panel"), isDokter);
  show($("#sidebar-owner-panel"), !isDokter);
  if (isDokter) { soap.value = active.soap_notes || ""; rx.value = active.prescription || ""; } else setRx(active.prescription);

  const chips = isDokter
    ? ["Tolong kirim foto area yang bermasalah.", "Coba dekatkan kamera ke area yang sakit.", "Saya akan kirim resep sebentar lagi."]
    : ["Nafsu makan hewan saya sudah membaik.", "Suhu tubuh hewan saya terlihat normal.", "Apakah perlu resep obat?"];
  chips.forEach((txt) => {
    const b = document.createElement("button");
    b.type = "button";
    b.className = "px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-label text-hub-label-sm text-light-on-surface-variant hover:text-light-primary";
    b.textContent = "+ " + txt.replace(/\.$/, "");
    b.addEventListener("click", () => { $("#chat-input").value = txt; $("#chat-input").focus(); });
    $("#chip-row").append(b);
  });

  /* ---------- Chat ---------- */
  const box = $("#chat-messages"), input = $("#chat-input");
  const seen = new Set();
  let lastMsgId = 0;
  const addMessage = (m) => {
    if (seen.has(m.id)) return;
    seen.add(m.id);
    lastMsgId = Math.max(lastMsgId, m.id);
    const mine = m.sender_id === me.id;
    const wrap = document.createElement("div");
    wrap.className = "flex items-end gap-2.5 max-w-[82%]" + (mine ? " self-end" : "");
    const bubble = document.createElement("div");
    bubble.className = mine
      ? "bg-light-primary text-light-on-primary rounded-[16px] rounded-br-[6px] p-3.5 flex flex-col gap-2"
      : "bg-light-surface-container-lowest border border-light-outline-variant rounded-[16px] rounded-bl-[6px] p-3.5 flex flex-col gap-2";
    if (m.image_url) {
      const im = document.createElement("img");
      im.src = m.image_url; im.alt = "Foto gejala"; im.className = "w-60 max-w-full max-h-60 object-cover rounded-[12px]";
      bubble.append(im);
    }
    if (m.body) {
      const p = document.createElement("p");
      p.className = "font-hub-body text-hub-body-md text-pretty whitespace-pre-line " + (mine ? "" : "text-light-on-surface");
      p.textContent = m.body;
      bubble.append(p);
    }
    const t = document.createElement("span");
    t.className = "font-hub-body text-hub-body-sm tabular-nums self-end " + (mine ? "text-light-primary-container" : "text-light-on-surface-variant");
    t.textContent = fmtClock(m.created_at);
    bubble.append(t);
    if (!mine) wrap.append(mkAvatar(partner.name, "w-8 h-8", "text-hub-label-sm"));
    wrap.append(bubble);
    const nearBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 120;
    box.append(wrap);
    if (mine || nearBottom) box.scrollTop = box.scrollHeight;
  };
  cfg.messages.forEach(addMessage);
  box.scrollTop = box.scrollHeight;

  $("#chat-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    input.value = "";
    try { addMessage(await api(cfg.urls.messages, { method: "POST", json: { body: text } })); }
    catch (err) { input.value = text; toast(err.message); }
  });
  /* ---------- Kompresi foto sebelum dikirim ---------- */
  // Foto kamera ponsel bisa 5-12 MB. Di sini foto diperkecil (resolusi & kualitas) di browser
  // sebelum diunggah, sehingga cepat terkirim dan hemat kuota. EXIF (termasuk lokasi GPS) ikut terbuang.
  const IMG = { maxSide: 1600, quality: 0.8, skipBelow: 300 * 1024, maxInput: 30 * 1024 * 1024 };
  const fmtSize = (b) => (b >= 1048576 ? (b / 1048576).toFixed(1) + " MB" : Math.max(1, Math.round(b / 1024)) + " KB");
  const loadBitmap = async (file) => {
    if (window.createImageBitmap) {
      try { return await createImageBitmap(file, { imageOrientation: "from-image" }); } catch (e) { /* coba cara lain */ }
    }
    return new Promise((resolve, reject) => {
      const url = URL.createObjectURL(file), img = new Image();
      img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
      img.onerror = () => { URL.revokeObjectURL(url); reject(new Error("Foto tidak dapat dibaca.")); };
      img.src = url;
    });
  };
  const compressImage = async (file) => {
    if (file.type === "image/gif") return file; // GIF bisa beranimasi, biarkan apa adanya
    let bmp;
    try { bmp = await loadBitmap(file); } catch (e) { return file; }
    const w = bmp.naturalWidth || bmp.width, h = bmp.naturalHeight || bmp.height;
    const scale = Math.min(1, IMG.maxSide / Math.max(w, h));
    if (scale === 1 && file.size <= IMG.skipBelow) { if (bmp.close) bmp.close(); return file; } // sudah kecil
    const cw = Math.round(w * scale), ch = Math.round(h * scale);
    const canvas = document.createElement("canvas");
    canvas.width = cw; canvas.height = ch;
    const ctx = canvas.getContext("2d");
    ctx.fillStyle = "#fff"; ctx.fillRect(0, 0, cw, ch); // PNG transparan -> latar putih
    ctx.drawImage(bmp, 0, 0, cw, ch);
    if (bmp.close) bmp.close();
    const blob = await new Promise((r) => canvas.toBlob(r, "image/jpeg", IMG.quality));
    canvas.width = canvas.height = 0;
    if (!blob || blob.size >= file.size) return file; // hasil tidak lebih kecil: pakai aslinya
    return new File([blob], file.name.replace(/\.[^.]+$/, "") + ".jpg", { type: "image/jpeg", lastModified: Date.now() });
  };

  const fileInput = $("#attach-input");
  let uploading = false;
  $$("[data-attach]").forEach((b) => b.addEventListener("click", () => { if (!uploading) fileInput.click(); }));
  fileInput.addEventListener("change", async () => {
    const f = fileInput.files && fileInput.files[0];
    fileInput.value = "";
    if (!f) return;
    if (!f.type.startsWith("image/")) return toast("Hanya foto yang dapat dikirim.");
    if (f.size > IMG.maxInput) return toast("Foto terlalu besar (maksimal 30 MB).");
    uploading = true;
    toast("Mengompres foto…");
    try {
      const out = await compressImage(f);
      if (out.size > 4 * 1024 * 1024) throw new Error("Ukuran foto maksimal 4 MB, bahkan setelah dikompres.");
      const fd = new FormData(); fd.append("image", out);
      addMessage(await api(cfg.urls.messages, { method: "POST", form: fd }));
      toast(out === f ? "Foto terkirim ke chat." : "Foto terkirim (" + fmtSize(f.size) + " → " + fmtSize(out.size) + ").");
    } catch (err) { toast(err.message); }
    finally { uploading = false; }
  });

  /* ---------- Catatan & resep (dokter) ---------- */
  const saveNotes = (send) => api(cfg.urls.notes, { method: "POST", json: { soap_notes: soap.value, prescription: rx.value, send: !!send } });
  $("#btn-save-soap").addEventListener("click", async () => {
    try { await saveNotes(false); toast("Catatan klinis tersimpan."); } catch (err) { toast(err.message); }
  });
  $("#btn-send-rx").addEventListener("click", async () => {
    if (!rx.value.trim()) return toast("Isi resep obat terlebih dahulu.");
    try { const r = await saveNotes(true); if (r.message) addMessage(r.message); toast("Resep dikirim ke pemilik hewan."); }
    catch (err) { toast(err.message); }
  });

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
    ["chat", "voice", "video"].forEach((m) => show($("#panel-" + m), m === mode));
  };
  modeTabs.forEach((t) => t.addEventListener("click", () => switchMode(t.dataset.mode)));
  $$("[data-go]").forEach((b) => b.addEventListener("click", () => switchMode(b.dataset.go)));

  /* ---------- Tombol toggle ---------- */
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
  const toggleState = { mic: false, speaker: false, cam: false };
  $$("[data-toggle]").forEach((b) => b.addEventListener("click", () => {
    const k = b.dataset.toggle;
    toggleState[k] = !toggleState[k];
    $$(`[data-toggle="${k}"]`).forEach((x) => paintToggle(x, toggleState[k]));
    applyToggles();
  }));
  const resetToggles = () => { Object.keys(toggleState).forEach((k) => (toggleState[k] = false)); $$("[data-toggle]").forEach((b) => paintToggle(b, false)); };

  /* ---------- Panggilan (WebRTC + signaling lewat server) ---------- */
  const remoteAudio = $("#remote-audio"), remoteVideo = $("#video-remote"), selfVideo = $("#video-self");
  const bars = $$("#voice-bars span");
  const baseH = bars.map((b) => Number((b.className.match(/\bh-(\d+)\b/) || [0, 4])[1]) * 4);
  let call = null;        // { id, type, role: 'caller'|'callee', status }
  let pc = null, local = null, remote = null, pendingOffer = null, pendingCand = [];
  let connectedAt = 0, timerId = null, audioCtx = null, raf = 0, ending = false;
  let lastSignalId = 0, starting = false;

  const setStatus = (state, text) => {
    const colors = { live: ["bg-success-container", "text-on-success-container"], idle: ["bg-light-surface-container", "text-light-on-surface-variant"], error: ["bg-light-error-container", "text-light-on-error-container"] };
    const badge = $("#voice-badge"), dot = $("#voice-dot"), vdot = $("#video-dot");
    $("#voice-badge-text").textContent = text;
    $("#video-status").textContent = text;
    Object.values(colors).forEach((c) => badge.classList.remove(...c));
    badge.classList.add(...colors[state]);
    [dot, vdot].forEach((d) => { d.classList.remove("bg-success", "bg-light-outline", "bg-light-error"); d.classList.add(state === "live" ? "bg-success" : state === "error" ? "bg-light-error" : "bg-light-outline"); });
  };
  const refreshButtons = () => {
    const busy = !!call;
    show($("#voice-start"), !busy, "inline-flex");
    show($("#video-start"), !busy, "inline-flex");
    show($("#voice-end"), busy && call.type === "voice");
    show($("#video-end"), busy && call.type === "video", "inline-flex");
  };
  const applyToggles = () => {
    if (local) {
      local.getAudioTracks().forEach((t) => (t.enabled = !toggleState.mic));
      local.getVideoTracks().forEach((t) => (t.enabled = !toggleState.cam));
      const camOn = local.getVideoTracks().length > 0 && !toggleState.cam;
      show(selfVideo, camOn, "block");
      show($("#video-self-off"), !camOn, "inline-block");
    }
    remoteAudio.muted = toggleState.speaker;
  };
  const startTimer = () => {
    connectedAt = Date.now();
    clearInterval(timerId);
    timerId = setInterval(() => { const s = Math.floor((Date.now() - connectedAt) / 1000); $("#voice-timer").textContent = fmt(s); $("#video-timer").textContent = fmt(s); }, 1000);
  };
  const startBars = () => {
    const AC = window.AudioContext || window.webkitAudioContext;
    if (!AC || !remote) return;
    try {
      audioCtx = new AC();
      const an = audioCtx.createAnalyser(); an.fftSize = 64;
      audioCtx.createMediaStreamSource(remote).connect(an);
      const data = new Uint8Array(an.frequencyBinCount);
      const calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
      const loop = () => {
        an.getByteFrequencyData(data);
        bars.forEach((b, i) => { b.style.height = (calm ? baseH[i] : Math.max(6, 6 + (data[i * 2] / 255) * 34)) + "px"; });
        raf = requestAnimationFrame(loop);
      };
      loop();
    } catch (e) { /* abaikan */ }
  };
  const cleanup = () => {
    stopStats(true);
    cancelAnimationFrame(raf);
    clearInterval(timerId);
    if (audioCtx) { audioCtx.close().catch(() => {}); audioCtx = null; }
    if (pc) { pc.onicecandidate = pc.ontrack = pc.onconnectionstatechange = null; pc.close(); pc = null; }
    if (local) { local.getTracks().forEach((t) => t.stop()); local = null; }
    remote = null; pendingOffer = null; pendingCand = [];
    remoteAudio.srcObject = null; remoteVideo.srcObject = null; selfVideo.srcObject = null;
    show(remoteVideo, false, "block"); show(selfVideo, false, "block"); show($("#video-self-off"), true, "inline-block");
    show($("#video-placeholder"), true);
    bars.forEach((b, i) => { b.style.height = baseH[i] + "px"; });
    $("#voice-timer").textContent = "00:00"; $("#video-timer").textContent = "00:00";
    call = null;
    resetToggles();
    refreshButtons();
    show($("#incoming-call"), false);
  };

  /* ---------- Statistik kualitas panggilan (latency, packet loss, throughput) ---------- */
  // Dibaca dari RTCPeerConnection.getStats() tiap detik selama panggilan terhubung.
  // Saat panggilan diakhiri, ringkasan tetap tampil dan bisa disalin untuk laporan uji.
  const stats = { timer: null, prev: null, samples: [], type: "", start: 0, el: null, body: null, route: "-" };
  const statsPanel = () => {
    if (stats.el) return stats.el;
    const el = document.createElement("div");
    el.id = "call-stats";
    el.setAttribute("aria-live", "polite");
    el.style.cssText = "position:fixed;left:16px;bottom:16px;z-index:60;width:300px;max-width:calc(100vw - 32px);background:#0f1f1a;color:#e8f3ee;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.25);font:12px/1.5 ui-monospace,Consolas,monospace;display:none";
    el.innerHTML =
      '<div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-bottom:1px solid rgba(255,255,255,.1)">' +
      '<strong style="font-family:inherit">Statistik Panggilan</strong>' +
      '<span><button type="button" data-stats-copy style="background:#2e6b57;color:#fff;border:0;border-radius:6px;padding:2px 8px;cursor:pointer;margin-right:4px">Salin</button>' +
      '<button type="button" data-stats-close aria-label="Tutup statistik" style="background:transparent;color:#e8f3ee;border:0;cursor:pointer;font-size:14px">×</button></span></div>' +
      '<pre data-stats-body style="margin:0;padding:8px 12px;white-space:pre-wrap;font:inherit"></pre>';
    document.body.appendChild(el);
    stats.el = el;
    stats.body = el.querySelector("[data-stats-body]");
    el.querySelector("[data-stats-close]").addEventListener("click", () => { el.style.display = "none"; });
    el.querySelector("[data-stats-copy]").addEventListener("click", async () => {
      try { await navigator.clipboard.writeText(stats.body.textContent); toast("Statistik disalin."); }
      catch (e) { toast("Gagal menyalin. Pilih teksnya lalu salin manual."); }
    });
    return el;
  };
  const num = (v, d = 0) => (Number.isFinite(v) ? v.toFixed(d) : "-");
  const avg = (a) => (a.length ? a.reduce((s, v) => s + v, 0) / a.length : NaN);
  const pct = (a, b) => (b > 0 ? (a / b) * 100 : NaN);

  const readStats = async () => {
    if (!pc) return;
    const r = await pc.getStats();
    const cur = { t: performance.now(), rtt: NaN, sent: 0, recv: 0, lostIn: 0, recvPk: 0, jitter: NaN, outLoss: NaN, fps: NaN, res: "" };
    let pairId = null;
    r.forEach((s) => { if (s.type === "transport" && s.selectedCandidatePairId) pairId = s.selectedCandidatePairId; });
    r.forEach((s) => {
      if (s.type === "candidate-pair" && (s.id === pairId || (!pairId && s.nominated && s.state === "succeeded"))) {
        if (Number.isFinite(s.currentRoundTripTime)) cur.rtt = s.currentRoundTripTime * 1000;
        cur.sent = s.bytesSent || 0; cur.recv = s.bytesReceived || 0;
        const lc = r.get(s.localCandidateId), rc = r.get(s.remoteCandidateId);
        if (lc && rc) stats.route = lc.candidateType + " → " + rc.candidateType + (lc.protocol ? " (" + lc.protocol + ")" : "");
      } else if (s.type === "inbound-rtp") {
        cur.lostIn += Math.max(0, s.packetsLost || 0); cur.recvPk += s.packetsReceived || 0;
        if (s.kind === "audio" && Number.isFinite(s.jitter)) cur.jitter = s.jitter * 1000;
        if (s.kind === "video") { if (Number.isFinite(s.framesPerSecond)) cur.fps = s.framesPerSecond; if (s.frameWidth) cur.res = s.frameWidth + "×" + s.frameHeight; }
      } else if (s.type === "remote-inbound-rtp" && Number.isFinite(s.fractionLost)) {
        cur.outLoss = Math.max(Number.isFinite(cur.outLoss) ? cur.outLoss : 0, s.fractionLost * 100);
      }
    });
    const p = stats.prev;
    if (p) {
      const dt = (cur.t - p.t) / 1000;
      const dLost = cur.lostIn - p.lostIn, dRecv = cur.recvPk - p.recvPk;
      stats.samples.push({
        rtt: cur.rtt, jitter: cur.jitter, outLoss: cur.outLoss, fps: cur.fps,
        upKbps: dt > 0 ? ((cur.sent - p.sent) * 8) / 1000 / dt : NaN,
        downKbps: dt > 0 ? ((cur.recv - p.recv) * 8) / 1000 / dt : NaN,
        lossNow: pct(dLost, dLost + dRecv),
      });
    }
    stats.prev = cur;
    renderStats(cur, false);
  };
  const statsSummary = (cur) => {
    const S = stats.samples, pick = (k) => S.map((s) => s[k]).filter(Number.isFinite);
    const rtt = pick("rtt"), up = pick("upKbps"), down = pick("downKbps");
    const lossTotal = cur ? pct(cur.lostIn, cur.lostIn + cur.recvPk) : NaN;
    return { rtt, up, down, lossTotal, jitter: pick("jitter"), outLoss: pick("outLoss"), fps: pick("fps") };
  };
  const renderStats = (cur, final) => {
    const S = stats.samples, last = S[S.length - 1] || {}, sum = statsSummary(cur);
    const dur = Math.round((Date.now() - stats.start) / 1000);
    const lines = [
      (final ? "RINGKASAN " : "") + "Panggilan " + (stats.type === "video" ? "video" : "suara") + " • " + fmt(dur) + " • " + S.length + " sampel",
      "Rute ICE   : " + stats.route,
      "",
      final ? "Latency (RTT) rata-rata : " + num(avg(sum.rtt)) + " ms" : "Latency (RTT)  : " + num(last.rtt) + " ms (rata-rata " + num(avg(sum.rtt)) + ")",
      final ? "Latency (RTT) min/maks  : " + num(Math.min(...sum.rtt)) + " / " + num(Math.max(...sum.rtt)) + " ms" : "Jitter audio   : " + num(last.jitter, 1) + " ms",
      final ? "Jitter audio rata-rata  : " + num(avg(sum.jitter), 1) + " ms" : "Packet loss    : " + num(last.lossNow, 2) + " % (total " + num(sum.lossTotal, 2) + " %)",
      final ? "Packet loss masuk total : " + num(sum.lossTotal, 2) + " % (" + (cur ? cur.lostIn + " dari " + (cur.lostIn + cur.recvPk) : "-") + " paket)" : "Loss keluar    : " + num(last.outLoss, 2) + " % (dilaporkan lawan)",
      final ? "Loss keluar maks        : " + num(sum.outLoss.length ? Math.max(...sum.outLoss) : NaN, 2) + " %" : "Throughput ↑   : " + num(last.upKbps) + " kbps",
      final ? "Throughput ↑ rata-rata  : " + num(avg(sum.up)) + " kbps" : "Throughput ↓   : " + num(last.downKbps) + " kbps",
      final ? "Throughput ↓ rata-rata  : " + num(avg(sum.down)) + " kbps" : "",
    ];
    if (stats.type === "video") lines.push(final ? "Video FPS rata-rata     : " + num(avg(sum.fps), 1) : "Video masuk    : " + (cur && cur.res ? cur.res : "-") + " @ " + num(last.fps, 0) + " fps");
    lines.push("", "Diukur " + new Date().toLocaleString("id-ID") + " • " + (me.name || ""));
    stats.body.textContent = lines.join("\n").replace(/\n{3,}/g, "\n\n");
  };
  const startStats = (type) => {
    stopStats(false);
    statsPanel().style.display = "block";
    Object.assign(stats, { prev: null, samples: [], type, start: Date.now(), route: "-" });
    stats.body.textContent = "Mengukur…";
    stats.timer = setInterval(() => { readStats().catch(() => {}); }, 1000);
  };
  const stopStats = (final) => {
    if (!stats.timer) return;
    clearInterval(stats.timer); stats.timer = null;
    if (final && stats.samples.length) {
      renderStats(stats.prev, true);
      console.info("[PawVibe] Statistik panggilan:\n" + stats.body.textContent);
    }
  };

  const postSignal = (type, payload) => api(cfg.urls.callBase + "/" + call.id + "/signal", { method: "POST", json: { type, payload } }).catch(() => {});
  const createPc = () => {
    pc = new RTCPeerConnection({ iceServers: cfg.ice });
    local.getTracks().forEach((t) => pc.addTrack(t, local));
    pc.onicecandidate = (e) => { if (e.candidate && call) postSignal("candidate", e.candidate.toJSON()); };
    pc.ontrack = (e) => {
      remote = e.streams[0] || new MediaStream([e.track]);
      remoteAudio.srcObject = remote;
      remoteAudio.play().catch(() => {});
      if (call && call.type === "video") { remoteVideo.srcObject = remote; show(remoteVideo, true, "block"); show($("#video-placeholder"), false); remoteVideo.play().catch(() => {}); }
    };
    pc.onconnectionstatechange = () => {
      if (!pc) return;
      if (pc.connectionState === "connected") {
        setStatus("live", call.type === "video" ? "Live Clinic HD •" : "Voice Call Terhubung • Audio HD");
        startTimer(); startBars(); startStats(call.type);
      } else if (pc.connectionState === "failed") {
        toast("Koneksi panggilan gagal. Coba lagi atau gunakan jaringan yang sama."); endCall(true);
      }
    };
  };
  const flushCandidates = async () => {
    while (pendingCand.length && pc && pc.remoteDescription) { try { await pc.addIceCandidate(pendingCand.shift()); } catch (e) { /* abaikan */ } }
  };
  const getMedia = async (type) => {
    if (!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia)) throw new Error("Browser ini tidak mendukung mikrofon/kamera. Buka lewat HTTPS atau localhost.");
    try { return await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: true, noiseSuppression: true }, video: type === "video" ? { facingMode: "user" } : false }); }
    catch (e) { throw new Error("Izin " + (type === "video" ? "kamera dan " : "") + "mikrofon ditolak. Izinkan di pengaturan browser lalu coba lagi."); }
  };
  const attachLocal = (type) => {
    if (type === "video") { selfVideo.srcObject = local; }
    applyToggles();
  };

  const startCall = async (type) => {
    if (call) return toast("Masih ada panggilan yang berjalan.");
    let stream;
    try { stream = await getMedia(type); } catch (e) { return toast(e.message); }
    let srv;
    starting = true;
    try { srv = await api(cfg.urls.calls, { method: "POST", json: { type } }); }
    catch (e) { starting = false; stream.getTracks().forEach((t) => t.stop()); return toast(e.message); }
    local = stream;
    call = { id: srv.id, type, role: "caller", status: "ringing" };
    starting = false;
    switchMode(type);
    attachLocal(type);
    refreshButtons();
    setStatus("idle", "Memanggil " + partner.name + "…");
    createPc();
    try {
      const offer = await pc.createOffer();
      await pc.setLocalDescription(offer);
      await postSignal("offer", pc.localDescription.toJSON());
    } catch (e) { toast("Gagal memulai panggilan."); endCall(true); }
    schedulePoll(0);
  };

  const showIncoming = (c) => {
    $("#incoming-avatar").textContent = initials(c.caller_name);
    $("#incoming-title").textContent = c.caller_name + " memanggil Anda";
    $("#incoming-sub").textContent = c.type === "video" ? "Video Call" : "Voice Call";
    show($("#incoming-call"), true);
  };
  const acceptCall = async () => {
    if (!call || call.role !== "callee") return;
    show($("#incoming-call"), false);
    try { local = await getMedia(call.type); } catch (e) { toast(e.message); return declineCall(); }
    try { await api(cfg.urls.callBase + "/" + call.id + "/accept", { method: "POST" }); }
    catch (e) { toast(e.message); return cleanup(); }
    call.status = "active";
    switchMode(call.type);
    attachLocal(call.type);
    refreshButtons();
    setStatus("idle", "Menyambungkan…");
    createPc();
    if (pendingOffer) await applyOffer();
  };
  const applyOffer = async () => {
    if (!pc || !pendingOffer) return;
    const offer = pendingOffer; pendingOffer = null;
    await pc.setRemoteDescription(offer);
    await flushCandidates();
    const answer = await pc.createAnswer();
    await pc.setLocalDescription(answer);
    await postSignal("answer", pc.localDescription.toJSON());
  };
  const declineCall = async () => {
    if (!call) return;
    const id = call.id;
    cleanup();
    api(cfg.urls.callBase + "/" + id + "/decline", { method: "POST" }).catch(() => {});
  };
  const endCall = (notify) => {
    if (!call || ending) return;
    ending = true;
    const id = call.id;
    cleanup();
    if (notify) api(cfg.urls.callBase + "/" + id + "/end", { method: "POST" }).catch(() => {}).finally(() => { ending = false; });
    else ending = false;
  };

  const handleSignal = async (s) => {
    if (!call || s.call_id !== call.id) return;
    const p = s.payload;
    try {
      if (s.type === "offer") {
        pendingOffer = p;
        if (pc && call.role === "callee") await applyOffer();
      } else if (s.type === "answer") {
        if (pc && call.role === "caller" && !pc.remoteDescription) { await pc.setRemoteDescription(p); await flushCandidates(); }
      } else if (s.type === "candidate") {
        if (pc && pc.remoteDescription) await pc.addIceCandidate(p).catch(() => {}); else pendingCand.push(p);
      }
    } catch (e) { /* sinyal usang */ }
  };

  const handleCallState = (srv) => {
    if (!srv) { if (call && !starting) { toast("Panggilan berakhir."); cleanup(); } return; }
    if (!call) {
      if (starting) return;
      if (srv.status === "ringing" && srv.callee_id === me.id) {
        call = { id: srv.id, type: srv.type, role: "callee", status: "ringing" };
        refreshButtons();
        showIncoming(srv);
      } else if (srv.status === "ringing" || srv.status === "active") {
        // sisa panggilan dari halaman yang di-refresh: bersihkan
        api(cfg.urls.callBase + "/" + srv.id + "/end", { method: "POST" }).catch(() => {});
      }
      return;
    }
    if (srv.id !== call.id) return;
    if (["ended", "declined", "missed"].includes(srv.status)) {
      const msg = srv.status === "declined" ? "Panggilan ditolak." : srv.status === "missed" ? "Panggilan tidak dijawab." : "Panggilan berakhir.";
      toast(msg); cleanup(); return;
    }
    if (srv.status === "active" && call.role === "caller" && call.status === "ringing") {
      call.status = "active";
      setStatus("idle", "Menyambungkan…");
    }
  };

  $("#voice-start").addEventListener("click", () => startCall("voice"));
  $("#video-start").addEventListener("click", () => startCall("video"));
  $("#voice-end").addEventListener("click", () => endCall(true));
  $("#video-end").addEventListener("click", () => endCall(true));
  $("#incoming-accept").addEventListener("click", acceptCall);
  $("#incoming-decline").addEventListener("click", declineCall);

  /* ---------- Polling ---------- */
  let pollTimer = null, polling = false;
  const poll = async () => {
    if (polling) return;
    polling = true;
    try {
      const q = new URLSearchParams({ after: lastMsgId, signal: lastSignalId });
      if (call) q.set("call", call.id);
      const d = await api(cfg.urls.poll + "?" + q.toString());
      d.messages.forEach(addMessage);
      if (!isDokter && d.prescription !== undefined) setRx(d.prescription);
      handleCallState(d.call);
      for (const s of d.signals) { lastSignalId = Math.max(lastSignalId, s.id); await handleSignal(s); }
    } catch (e) {
      if (e.status === 401 || e.status === 419) { toast("Sesi login berakhir. Memuat ulang…"); setTimeout(() => location.reload(), 1500); return; }
    } finally { polling = false; }
    schedulePoll(call ? 700 : 1500);
  };
  const schedulePoll = (ms) => { clearTimeout(pollTimer); pollTimer = setTimeout(poll, ms); };
  document.addEventListener("visibilitychange", () => { if (!document.hidden) schedulePoll(0); });
  window.addEventListener("pagehide", () => {
    if (call) api(cfg.urls.callBase + "/" + call.id + (call.role === "callee" && call.status === "ringing" ? "/decline" : "/end"), { method: "POST", keepalive: true }).catch(() => {});
  });

  refreshButtons();
  switchMode("chat");
  schedulePoll(0);
})();
