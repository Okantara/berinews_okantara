<!doctype html>

<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700;800;900&amp;family=Inter:wght@400;500;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "secondary-fixed": "#ffdad5",
              "on-tertiary-container": "#a6a8a9",
              "primary-fixed": "#dce1ff",
              surface: "#fcf9f8",
              "on-tertiary-fixed": "#191c1d",
              "on-primary-fixed-variant": "#153ea3",
              tertiary: "#252729",
              "primary-fixed-dim": "#b5c4ff",
              "on-tertiary-fixed-variant": "#454748",
              "on-primary-container": "#8aa4ff",
              outline: "#747684",
              "surface-container-lowest": "#ffffff",
              "surface-container-highest": "#e5e2e1",
              "on-tertiary": "#ffffff",
              "surface-container": "#f0eded",
              "on-primary-fixed": "#00164e",
              "inverse-on-surface": "#f3f0ef",
              background: "#fcf9f8",
              secondary: "#bb000f",
              "secondary-fixed-dim": "#ffb4aa",
              "on-secondary": "#ffffff",
              "on-surface-variant": "#444653",
              error: "#ba1a1a",
              "on-secondary-container": "#fffbff",
              "surface-variant": "#e5e2e1",
              "on-error": "#ffffff",
              "tertiary-container": "#3b3d3e",
              "tertiary-fixed": "#e1e3e4",
              "secondary-container": "#e32322",
              "inverse-surface": "#313030",
              "surface-bright": "#fcf9f8",
              "on-secondary-fixed-variant": "#930009",
              "inverse-primary": "#b5c4ff",
              "on-secondary-fixed": "#410002",
              "on-error-container": "#93000a",
              "tertiary-fixed-dim": "#c5c7c8",
              "on-background": "#1c1b1b",
              "primary-container": "#003399",
              "surface-container-low": "#f6f3f2",
              "outline-variant": "#c4c5d5",
              "surface-container-high": "#eae7e7",
              "on-surface": "#1c1b1b",
              "on-primary": "#ffffff",
              "error-container": "#ffdad6",
              "surface-tint": "#3557bc",
              "surface-dim": "#dcd9d9",
              primary: "#002068",
            },
            borderRadius: {
              DEFAULT: "0.125rem",
              lg: "0.25rem",
              xl: "0.5rem",
              full: "0.75rem",
            },
            spacing: {
              "stack-sm": "8px",
              "section-gap": "64px",
              "stack-lg": "32px",
              gutter: "24px",
              "margin-mobile": "16px",
              "stack-md": "16px",
              "container-max": "1280px",
            },
            fontFamily: {
              "headline-md": ["Work Sans"],
              "body-lg": ["Inter"],
              "label-caps": ["Inter"],
              "display-hero": ["Work Sans"],
              "headline-sm": ["Work Sans"],
              "headline-lg": ["Work Sans"],
              "body-md": ["Inter"],
            },
            fontSize: {
              "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
              "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
              "label-caps": [
                "12px",
                { lineHeight: "1", letterSpacing: "0.05em", fontWeight: "700" },
              ],
              "display-hero": [
                "48px",
                {
                  lineHeight: "1.1",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "headline-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
              "headline-lg": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
              "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
            },
          },
        },
      };
    </script>
    <style>
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
      .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
      }
      .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
      }
    </style>
  </head>
  <body class="bg-surface font-body-md text-on-surface antialiased">
    <!-- Top Navigation Bar -->
    <header
      class="flex justify-between items-center px-6 h-16 w-full fixed top-0 z-50 bg-white border-b border-slate-200"
    >
      <div class="flex items-center gap-4">
        <span class="text-2xl font-black text-[#003399] tracking-tighter"
          >K-BeriNews</span
        >
        <div class="h-6 w-[1px] bg-slate-200 mx-2"></div>
        <span class="font-headline-sm text-on-surface">Redaksi Panel</span>
      </div>
      <div class="flex items-center gap-4">
        <div class="relative group">
          <span
            class="material-symbols-outlined text-slate-600 cursor-pointer p-2 hover:bg-slate-50 transition-colors rounded-full"
            data-icon="notifications"
            >notifications</span
          >
          <span
            class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full border-2 border-white"
          ></span>
        </div>
        <div class="flex items-center gap-2 pl-4 border-l border-slate-200">
          <img
            alt="User Profile"
            class="w-8 h-8 rounded-full border border-slate-200"
            data-alt="professional portrait of a male news editor in a corporate office setting, soft professional lighting"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuASSQKS-a6qSRTzjqHjmxZFuQhHmuG3vfa3dWL7f4n_eCflebCkJMED99DiCegz6XnxR3B6IMO5BexW3gVZ4i2zlGKHfXWQFi9hFIn7z6iYiQvY83Qmlww_WNoT-MtgaKxwyRjNR5f_EMYTw1Xihr_1o-Pz9iyx5xO-w6j3RLRJmbrpGqe4c8PvbIVYtxPWOTQkfUQSBX0DtOIoBbtPnDQoJ4NUskTSMDnrB7XDXzy1zmULiKuAKrktN_YEyh1n8p6YlEhkmvQ9tps"
          />
          <span class="font-label-caps text-on-surface uppercase tracking-wider"
            >Admin Redaksi</span
          >
        </div>
      </div>
    </header>
    <div class="flex pt-16">
      <!-- Side Navigation Bar -->
      <nav
        class="flex flex-col h-screen fixed left-0 top-0 pt-20 pb-6 px-4 bg-slate-50 border-r border-slate-200 w-64 transition-all duration-200 ease-in-out"
      >
        <div class="mb-8 px-2">
          <h2 class="text-[#003399] font-bold text-xl">K-BeriNews</h2>
          <p
            class="text-slate-500 text-xs font-medium uppercase tracking-widest"
          >
            Admin Portal
          </p>
        </div>
        <div class="flex flex-col gap-1">
          <!-- Active Tab: Tulis Berita -->
          <a
            class="flex items-center gap-3 px-4 py-3 bg-[#003399] text-white rounded-md shadow-sm font-['Work_Sans'] text-sm font-medium transition-all duration-200 ease-in-out"
            href="#"
          >
            <span class="material-symbols-outlined" data-icon="edit_note"
              >edit_note</span
            >
            <span>Tulis Berita</span>
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-slate-200 font-['Work_Sans'] text-sm font-medium transition-all duration-200 ease-in-out"
            href="#"
          >
            <span class="material-symbols-outlined" data-icon="list_alt"
              >list_alt</span
            >
            <span>Daftar Berita</span>
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-slate-200 font-['Work_Sans'] text-sm font-medium transition-all duration-200 ease-in-out"
            href="#"
          >
            <span class="material-symbols-outlined" data-icon="ads_click"
              >ads_click</span
            >
            <span>Iklan</span>
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-slate-200 font-['Work_Sans'] text-sm font-medium transition-all duration-200 ease-in-out"
            href="#"
          >
            <span class="material-symbols-outlined" data-icon="archive"
              >archive</span
            >
            <span>Arsip</span>
          </a>
        </div>
        <div
          class="mt-auto px-4 py-4 bg-white/50 rounded-lg border border-slate-200"
        >
          <div class="flex items-center gap-2 mb-2">
            <span
              class="w-2 h-2 rounded-full bg-green-500 animate-pulse"
            ></span>
            <span class="text-[10px] font-bold text-slate-400 uppercase"
              >Live Server</span
            >
          </div>
          <p class="text-xs text-slate-600 leading-tight">
            Sistem optimal. Semua modul siap tayang.
          </p>
        </div>
      </nav>
      <!-- Main Content Canvas -->
      <main class="ml-64 flex-1 p-gutter bg-background min-h-screen">
        <div class="max-w-[1400px] mx-auto grid grid-cols-12 gap-gutter">
          <!-- Central Form Column -->
          <div class="col-span-8 flex flex-col gap-stack-lg">
            <section
              class="bg-white p-8 rounded-lg shadow-sm border border-slate-200"
            >
              <header class="mb-8 border-b border-slate-100 pb-4">
                <h1 class="font-headline-lg text-primary mb-1">
                  Editor Berita Baru
                </h1>
                <p class="text-slate-500 font-body-md italic text-sm">
                  Pastikan akurasi data sebelum menayangkan berita.
                </p>
              </header>
              <div class="space-y-6">
                <!-- Metadata Grid -->
                <div class="grid grid-cols-2 gap-4">
                  <div class="space-y-2">
                    <label class="font-label-caps text-on-surface-variant block"
                      >Nama Wartawan</label
                    >
                    <input
                      class="w-full px-4 py-3 border border-outline-variant rounded focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all outline-none text-body-md"
                      placeholder="Masukkan nama lengkap..."
                      type="text"
                    />
                  </div>
                  <div class="space-y-2">
                    <label class="font-label-caps text-on-surface-variant block"
                      >Tanggal</label
                    >
                    <input
                      class="w-full px-4 py-3 border border-outline-variant rounded focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all outline-none text-body-md"
                      type="date"
                      value="2023-10-27"
                    />
                  </div>
                </div>
                <!-- Title Area -->
                <div class="space-y-2">
                  <label class="font-label-caps text-on-surface-variant block"
                    >Judul Berita</label
                  >
                  <textarea
                    class="w-full px-4 py-3 border border-outline-variant rounded focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all outline-none font-headline-md text-primary resize-none"
                    placeholder="Tuliskan judul berita yang menarik dan informatif..."
                    rows="2"
                  ></textarea>
                </div>
                <!-- Rich Text Editor Placeholder -->
                <div class="space-y-2">
                  <label class="font-label-caps text-on-surface-variant block"
                    >Isi Berita</label
                  >
                  <div
                    class="border border-outline-variant rounded overflow-hidden"
                  >
                    <div
                      class="bg-slate-50 border-b border-outline-variant p-2 flex items-center gap-1"
                    >
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_bold"
                          >format_bold</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_italic"
                          >format_italic</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_underlined"
                          >format_underlined</span
                        >
                      </button>
                      <div class="w-[1px] h-6 bg-slate-300 mx-1"></div>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_align_left"
                          >format_align_left</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_align_center"
                          >format_align_center</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="format_list_bulleted"
                          >format_list_bulleted</span
                        >
                      </button>
                      <div class="w-[1px] h-6 bg-slate-300 mx-1"></div>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span class="material-symbols-outlined" data-icon="link"
                          >link</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="image"
                          >image</span
                        >
                      </button>
                      <button
                        class="p-2 hover:bg-slate-200 rounded text-slate-600 transition-colors ml-auto"
                      >
                        <span
                          class="material-symbols-outlined"
                          data-icon="fullscreen"
                          >fullscreen</span
                        >
                      </button>
                    </div>
                    <textarea
                      class="w-full px-4 py-4 outline-none border-none resize-y text-body-md leading-relaxed"
                      placeholder="Tuliskan isi berita lengkap di sini..."
                      rows="15"
                    ></textarea>
                  </div>
                </div>
              </div>
            </section>
          </div>
          <!-- Right Sidebar Controls -->
          <div class="col-span-4 flex flex-col gap-6">
            <!-- Action Area -->
            <div
              class="bg-white p-6 rounded-lg shadow-sm border border-slate-200"
            >
              <h3
                class="font-label-caps text-on-surface-variant mb-4 flex items-center gap-2"
              >
                <span
                  class="material-symbols-outlined text-sm"
                  data-icon="publish"
                  >publish</span
                >
                Publikasi
              </h3>
              <div class="flex flex-col gap-3">
                <button
                  class="w-full py-3 px-4 border border-primary-container text-primary-container font-semibold rounded hover:bg-slate-50 transition-all flex items-center justify-center gap-2"
                >
                  <span
                    class="material-symbols-outlined text-sm"
                    data-icon="save"
                    >save</span
                  >
                  Simpan Draf
                </button>
                <button
                  class="w-full py-3 px-4 bg-primary-container text-white font-bold rounded shadow-md hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2"
                >
                  <span
                    class="material-symbols-outlined text-sm"
                    data-icon="rocket_launch"
                    >rocket_launch</span
                  >
                  Tayang Sekarang
                </button>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <div
                  class="flex justify-between items-center text-xs text-slate-500"
                >
                  <span
                    >Status: <strong class="text-slate-700">Draf</strong></span
                  >
                  <span
                    >Visibilitas:
                    <strong class="text-slate-700">Publik</strong></span
                  >
                </div>
              </div>
            </div>
            <!-- Category Section -->
            <div
              class="bg-white p-6 rounded-lg shadow-sm border border-slate-200"
            >
              <h3 class="font-label-caps text-on-surface-variant mb-4">
                Pilih Kategori
              </h3>
              <div class="grid grid-cols-2 gap-y-3 gap-x-2">
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Ekonomi</span
                  >
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Politik</span
                  >
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Kuliner</span
                  >
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Hiburan</span
                  >
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Hukum</span
                  >
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input
                    class="w-4 h-4 text-primary-container border-slate-300 rounded focus:ring-0"
                    type="checkbox"
                  />
                  <span
                    class="text-sm font-medium text-slate-700 group-hover:text-primary transition-colors"
                    >Pemerintah</span
                  >
                </label>
              </div>
            </div>
            <!-- Upload Foto Area -->
            <div
              class="bg-white p-6 rounded-lg shadow-sm border border-slate-200"
            >
              <h3 class="font-label-caps text-on-surface-variant mb-4">
                Upload Foto Utama
              </h3>
              <div
                class="border-2 border-dashed border-slate-200 rounded-lg p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-slate-50 transition-colors group"
              >
                <span
                  class="material-symbols-outlined text-slate-400 text-4xl mb-2 group-hover:text-primary transition-colors"
                  data-icon="cloud_upload"
                  >cloud_upload</span
                >
                <p class="text-xs font-semibold text-slate-600 mb-1">
                  Klik untuk unggah foto
                </p>
                <p class="text-[10px] text-slate-400">
                  Rekomendasi ukuran: 1200 x 800px (Max 2MB)
                </p>
              </div>
              <div class="mt-4 hidden">
                <!-- Image Preview Placeholder -->
                <div class="relative group rounded overflow-hidden">
                  <img
                    alt="News Preview"
                    class="w-full h-32 object-cover"
                    data-alt="a stack of international newspapers on a desk in a modern newsroom environment, vibrant colors"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2bbYpyXCUCDQfwt1n12ZTrBwlTy2KgdKgT6eMPHheXGAsEKQlLH-jrzBYvuBo2eK8N9jlOejAvijos1hOFRCSxQr2GkMmxN9EF662fRkmeteLcmYUUZ8PEQ2HMvjCk57hN2wPYxJ7RWMzxAT8oUwa8Qai3qnGqustVfN1vl7yH9WeO3jZ8z0KaSJUw4Xo3DOc3RJXQs25N6lv4YRNeWyR08TvnfKg3GvLDdIWmpFKguIWAkEek7Mqi1RAb_KSgZ0nKxUa3X24tD0"
                  />
                  <button
                    class="absolute top-2 right-2 bg-red-600 text-white p-1 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-opacity"
                  >
                    <span
                      class="material-symbols-outlined text-xs"
                      data-icon="close"
                      >close</span
                    >
                  </button>
                </div>
              </div>
            </div>
            <!-- Recently Published Sidebar List -->
            <div
              class="bg-white p-6 rounded-lg shadow-sm border border-slate-200"
            >
              <h3
                class="font-label-caps text-on-surface-variant mb-4 flex items-center justify-between"
              >
                Berita Tayang
                <span
                  class="text-[10px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full font-bold"
                  >LIVE</span
                >
              </h3>
              <div
                class="space-y-4 max-h-[400px] overflow-y-auto custom-scrollbar pr-2"
              >
                <!-- Item 1 -->
                <div
                  class="group border-l-2 border-primary-container pl-3 py-1 cursor-pointer"
                >
                  <span
                    class="text-[10px] font-bold text-secondary uppercase tracking-tight"
                    >EKONOMI</span
                  >
                  <p
                    class="text-sm font-semibold text-on-surface line-clamp-2 group-hover:text-primary transition-colors"
                  >
                    IHSG Melejit di Tengah Tren Positif Ekonomi Global
                  </p>
                  <span class="text-[10px] text-slate-400"
                    >10 Menit yang lalu</span
                  >
                </div>
                <!-- Item 2 -->
                <div
                  class="group border-l-2 border-slate-200 pl-3 py-1 cursor-pointer"
                >
                  <span
                    class="text-[10px] font-bold text-blue-500 uppercase tracking-tight"
                    >PEMERINTAH</span
                  >
                  <p
                    class="text-sm font-semibold text-on-surface line-clamp-2 group-hover:text-primary transition-colors"
                  >
                    Program Subsidi BBM Tepat Sasaran Mulai Diuji Coba di 5 Kota
                  </p>
                  <span class="text-[10px] text-slate-400"
                    >24 Menit yang lalu</span
                  >
                </div>
                <!-- Item 3 -->
                <div
                  class="group border-l-2 border-slate-200 pl-3 py-1 cursor-pointer"
                >
                  <span
                    class="text-[10px] font-bold text-orange-500 uppercase tracking-tight"
                    >KULINER</span
                  >
                  <p
                    class="text-sm font-semibold text-on-surface line-clamp-2 group-hover:text-primary transition-colors"
                  >
                    Festival Jajanan Nusantara Siap Manjakan Warga Jakarta
                  </p>
                  <span class="text-[10px] text-slate-400"
                    >45 Menit yang lalu</span
                  >
                </div>
                <!-- Item 4 -->
                <div
                  class="group border-l-2 border-slate-200 pl-3 py-1 cursor-pointer"
                >
                  <span
                    class="text-[10px] font-bold text-purple-500 uppercase tracking-tight"
                    >HIBURAN</span
                  >
                  <p
                    class="text-sm font-semibold text-on-surface line-clamp-2 group-hover:text-primary transition-colors"
                  >
                    Film Dokumenter Alam Indonesia Raih Penghargaan
                    Internasional
                  </p>
                  <span class="text-[10px] text-slate-400"
                    >1 Jam yang lalu</span
                  >
                </div>
              </div>
              <a
                class="block text-center mt-6 text-xs font-bold text-primary-container hover:underline uppercase tracking-widest"
                href="#"
                >Lihat Semua Berita</a
              >
            </div>
          </div>
        </div>
      </main>
    </div>
    <!-- Article Progress Bar (Subtle Red Indicator) -->
    <div class="fixed top-0 left-0 w-1/3 h-1 bg-secondary z-[60]"></div>
  </body>
</html>
