let allAnimeData = [];
let currentAura = "all";
let searchQuery = "";

const API_URL = "https://api.tenrai.org/v1/top/anime?sfw-strict&limit=12";

const vibeContainer = document.querySelector("#vibe-container");
const vibeLoading = document.querySelector("#vibe-loading");
const vibeError = document.querySelector("#vibe-error");
const vibeErrorMsg = document.querySelector("#vibe-error-msg");
const vibeEmpty = document.querySelector("#vibe-empty");
const vibeStatusCount = document.querySelector("#vibe-status-count");
const vibeSearchInput = document.querySelector("#vibe-search");
const vibeSearchClear = document.querySelector("#vibe-search-clear");
const auraButtonsContainer = document.querySelector("#aura-buttons-container");
const activeAuraLabel = document.querySelector("#active-aura-label");
const vibeRetryBtn = document.querySelector("#vibe-retry-btn");
const vibeResetBtn = document.querySelector("#vibe-reset-btn");

const animeModal = document.querySelector("#anime-modal");
const modalContent = document.querySelector("#modal-content");
const modalCloseBtn = document.querySelector("#modal-close-btn");

const mobileMenuBtn = document.querySelector("#mobile-menu-btn");
const mobileMenu = document.querySelector("#mobile-menu");
const contactForm = document.querySelector("#contact-form");
const contactFeedback = document.querySelector("#contact-feedback");
const heroEmailForm = document.querySelector("#hero-email-form");
const heroEmailInput = document.querySelector("#hero-email-input");
const heroEmailMsg = document.querySelector("#hero-email-msg");

const getAnimeAuras = (anime) => {
  const genres = (anime.genres || []).map((g) => g.name.toLowerCase());
  const themes = (anime.themes || []).map((t) => t.name.toLowerCase());
  const demographics = (anime.demographics || []).map((d) => d.name.toLowerCase());
  const allTags = [...genres, ...themes, ...demographics];

  const auras = ["all"];

  const highEnergyTags = ["action", "sports", "shounen", "martial arts", "super power", "racing"];
  if (allTags.some((tag) => highEnergyTags.includes(tag))) {
    auras.push("high-energy");
  }

  const melancholyTags = ["drama", "psychological", "romance", "suspense", "mystery"];
  if (allTags.some((tag) => melancholyTags.includes(tag))) {
    auras.push("melancholy");
  }

  const episodes = Number(anime.episodes) || 0;
  if (episodes >= 24) {
    auras.push("binge-mode");
  }

  const chillTags = ["comedy", "slice of life", "parody", "gag humor"];
  if (allTags.some((tag) => chillTags.includes(tag))) {
    auras.push("chill");
  }

  return auras;
};

const renderCards = (items) => {
  if (!items || items.length === 0) {
    vibeContainer.innerHTML = "";
    vibeEmpty.classList.remove("hidden");
    return;
  }

  vibeEmpty.classList.add("hidden");

  const cardsHtml = items
    .map((anime) => {
      const {
        mal_id,
        title,
        title_english,
        score,
        episodes,
        type,
        status,
        year,
        synopsis,
        genres = []
      } = anime;

      const imageUrl =
        anime.images?.webp?.large_image_url ||
        anime.images?.jpg?.large_image_url ||
        anime.images?.jpg?.image_url ||
        "./image/Gambar1.png";

      const displayTitle = title || title_english || "Untitled Media";
      const scoreBadge = score ? `⭐ ${Number(score).toFixed(1)}` : "⭐ N/A";
      const epBadge = episodes ? `${episodes} Ep` : type || "TV";
      const genresText =
        genres.map((g) => g.name).slice(0, 3).join(" • ") || "ANIME & MEDIA";

      const shortSynopsis = synopsis
        ? synopsis.slice(0, 110) + (synopsis.length > 110 ? "..." : "")
        : "Sinopsis tayangan ini belum tersedia di basis data FlipPlay.";

      return `
        <article 
          data-id="${mal_id}" 
          tabindex="0"
          role="button"
          aria-label="Lihat detail ${displayTitle}"
          class="vibe-card group cursor-pointer overflow-hidden rounded-2xl border border-red-600/70 bg-[#111111] shadow-[0_0_0_1px_rgba(239,68,68,0.18)] transition duration-200 hover:-translate-y-1 hover:border-red-500 flex flex-col justify-between focus:outline-none focus:ring-2 focus:ring-red-500"
        >
          <div>
            <div class="relative overflow-hidden bg-neutral-900">
              <img 
                class="h-60 w-full object-cover group-hover:scale-105 transition duration-300" 
                src="${imageUrl}" 
                alt="${displayTitle}" 
                loading="lazy"
                onerror="this.onerror=null; this.src='./image/Gambar1.png';"
              >
              <div class="absolute top-2.5 left-2.5 bg-black/85 backdrop-blur-sm text-yellow-400 text-[11px] font-bold px-2 py-0.5 rounded border border-yellow-500/30 shadow">
                ${scoreBadge}
              </div>
              <div class="absolute top-2.5 right-2.5 bg-black/85 backdrop-blur-sm text-white text-[11px] font-medium px-2 py-0.5 rounded border border-neutral-700 shadow">
                ${epBadge}
              </div>
            </div>

            <div class="p-4">
              <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-red-400 truncate">
                ${genresText}
              </p>
              <h3 class="mt-1 text-lg font-black tracking-[-0.04em] text-white group-hover:text-red-500 transition line-clamp-1" title="${displayTitle}">
                ${displayTitle}
              </h3>
              <p class="mt-2 text-xs leading-5 text-neutral-300 line-clamp-3">
                ${shortSynopsis}
              </p>
            </div>
          </div>

          <div class="px-4 pb-4 pt-2 flex items-center justify-between border-t border-neutral-850 text-[11px] text-neutral-400">
            <span class="truncate max-w-[130px]">${year || status || "FlipPlay Stream"}</span>
            <span class="text-red-500 font-semibold group-hover:underline flex items-center gap-1 shrink-0">
              Detail Media &gt;
            </span>
          </div>
        </article>
      `;
    })
    .join("");

  vibeContainer.innerHTML = cardsHtml;
};

const applyFilters = () => {
  const filtered = allAnimeData.filter((item) => {
    const matchesAura = currentAura === "all" || (item.auras && item.auras.includes(currentAura));

    const titleMatch = (item.title || "").toLowerCase().includes(searchQuery);
    const engTitleMatch = (item.title_english || "").toLowerCase().includes(searchQuery);
    const genreMatch = (item.genres || []).some((g) =>
      g.name.toLowerCase().includes(searchQuery)
    );

    const matchesSearch = searchQuery === "" || titleMatch || engTitleMatch || genreMatch;

    return matchesAura && matchesSearch;
  });

  renderCards(filtered);
  updateStatusBadge(filtered.length, allAnimeData.length);
};

const updateStatusBadge = (shownCount, totalCount) => {
  if (vibeStatusCount) {
    vibeStatusCount.textContent = `Menampilkan ${shownCount} dari ${totalCount} media`;
  }
};

const updateSearchClearState = () => {
  if (!vibeSearchInput || !vibeSearchClear) return;
  vibeSearchClear.classList.toggle("hidden", searchQuery.length === 0);
};

const toggleAuraButtonState = (selectedBtn) => {
  if (!selectedBtn) return;

  auraButtons.forEach((btn) => {
    const isActive = btn === selectedBtn;
    btn.classList.toggle("active-aura", isActive);
    btn.classList.toggle("bg-red-600", isActive);
    btn.classList.toggle("text-white", isActive);
    btn.classList.toggle("border-red-600", isActive);
    btn.classList.toggle("shadow-lg", isActive);
    btn.classList.toggle("shadow-red-600/30", isActive);
    btn.classList.toggle("border-neutral-800", !isActive);
    btn.classList.toggle("bg-neutral-950", !isActive);
    btn.classList.toggle("text-neutral-300", !isActive);
  });

  currentAura = selectedBtn.dataset.aura || "all";
  if (activeAuraLabel) {
    activeAuraLabel.textContent = `Aura: ${selectedBtn.textContent.trim()}`;
  }
};

const fetchAnimeData = async () => {
  try {

    if (!navigator.onLine) {
      throw new Error("Koneksi internet terputus. Pastikan perangkat Anda terhubung ke internet.");
    }

    vibeLoading.classList.remove("hidden");
    vibeError.classList.add("hidden");
    vibeEmpty.classList.add("hidden");
    vibeContainer.innerHTML = "";
    if (vibeStatusCount) {
      vibeStatusCount.textContent = "Mengambil data dari API...";
    }

    const response = await fetch(API_URL);

    if (!response.ok) {
      throw new Error(`Server API status HTTP ${response.status} (${response.statusText || "Gagal"})`);
    }

    const json = await response.json();

    if (!json.data || !Array.isArray(json.data) || json.data.length === 0) {
      throw new Error("Data respons dari server kosong.");
    }

    allAnimeData = json.data.map((anime) => ({
      ...anime,
      auras: getAnimeAuras(anime)
    }));

    vibeLoading.classList.add("hidden");
    applyFilters();
  } catch (error) {
    allAnimeData = [];
    vibeContainer.innerHTML = "";
    vibeLoading.classList.add("hidden");
    vibeError.classList.remove("hidden");
    vibeErrorMsg.textContent = `${error.message || "Koneksi terputus"}. Gagal mengambil data dari API publik secara live. Silakan periksa koneksi internet Anda lalu klik 'Coba Lagi'.`;

    if (vibeStatusCount) {
      vibeStatusCount.textContent = "Koneksi terputus / API gagal";
    }
  }
};

if (vibeSearchInput) {
  vibeSearchInput.addEventListener("input", (e) => {
    searchQuery = e.target.value.trim().toLowerCase();
    updateSearchClearState();
    applyFilters();
  });
}

if (vibeSearchClear) {
  vibeSearchClear.addEventListener("click", () => {
    if (!vibeSearchInput) return;
    vibeSearchInput.value = "";
    searchQuery = "";
    updateSearchClearState();
    applyFilters();
    vibeSearchInput.focus();
  });
}

const auraButtons = document.querySelectorAll(".aura-btn");
auraButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    toggleAuraButtonState(btn);
    applyFilters();
  });
});

if (vibeContainer) {
  vibeContainer.addEventListener("click", (e) => {
    const card = e.target.closest(".vibe-card");
    if (!card) return;
  });

  vibeContainer.addEventListener("keydown", (e) => {
    if (e.key === "Enter") {
      const card = e.target.closest(".vibe-card");
      if (!card) return;
    }
  });
}

if (vibeRetryBtn) {
  vibeRetryBtn.addEventListener("click", () => {
    fetchAnimeData();
  });
}

if (vibeResetBtn) {
  vibeResetBtn.addEventListener("click", () => {
    if (vibeSearchInput) vibeSearchInput.value = "";
    searchQuery = "";
    updateSearchClearState();

    const defaultBtn = document.querySelector('.aura-btn[data-aura="all"]');
    if (defaultBtn) toggleAuraButtonState(defaultBtn);
    applyFilters();
  });
}

window.addEventListener("offline", () => {
  allAnimeData = [];
  vibeContainer.innerHTML = "";
  vibeLoading.classList.add("hidden");
  vibeError.classList.remove("hidden");
  vibeErrorMsg.textContent = "Koneksi internet terputus. Tidak dapat mengambil data dari API publik.";
  if (vibeStatusCount) {
    vibeStatusCount.textContent = "Koneksi terputus";
  }
});

window.addEventListener("online", () => {
  fetchAnimeData();
});

if (mobileMenuBtn && mobileMenu) {
  mobileMenuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });

  mobileMenu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      mobileMenu.classList.add("hidden");
    });
  });
}

if (contactForm) {
  contactForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const nameInput = document.querySelector("#name");
    const emailInput = document.querySelector("#email");
    const messageInput = document.querySelector("#message");

    const nameVal = nameInput ? nameInput.value.trim() : "";
    const emailVal = emailInput ? emailInput.value.trim() : "";
    const msgVal = messageInput ? messageInput.value.trim() : "";

    if (!nameVal || !emailVal || !msgVal) {
      alert("Harap lengkapi semua kolom formulir kontak!");
      return;
    }

    if (contactFeedback) {
      contactFeedback.classList.remove("hidden");
      contactFeedback.innerHTML = `
        <div class="p-3 rounded-lg bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 text-xs flex items-center gap-2">
          <span>✓</span>
          <span>Pesan Anda berhasil dikirim, <strong>${nameVal}</strong>! Tim FlipPlay akan menghubungi ke <strong>${emailVal}</strong>.</span>
        </div>
      `;

      setTimeout(() => {
        contactFeedback.classList.add("hidden");
      }, 5000);
    }

    contactForm.reset();
  });
}

if (heroEmailForm && heroEmailInput) {
  heroEmailForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const email = heroEmailInput.value.trim();

    if (!email || !email.includes("@")) {
      if (heroEmailMsg) {
        heroEmailMsg.className = "text-xs text-red-400 mt-2 block";
        heroEmailMsg.textContent = "Mohon masukkan alamat email yang valid.";
      }
      return;
    }

    if (heroEmailMsg) {
      heroEmailMsg.className = "text-xs text-emerald-400 mt-2 block";
      heroEmailMsg.textContent = `Selamat bergabung di FlipPlay! Kode akses promo telah dikirim ke ${email}.`;
    }
    heroEmailInput.value = "";

    setTimeout(() => {
      if (heroEmailMsg) heroEmailMsg.className = "text-xs hidden mt-2";
    }, 5000);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  fetchAnimeData();
});
