<!doctype html>

<html class="light" lang="id">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700;900&amp;family=Inter:wght@400;600;700&amp;display=swap"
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
              "error-container": "#ffdad6",
              "primary-fixed-dim": "#b5c4ff",
              "primary-container": "#003399",
              "inverse-primary": "#b5c4ff",
              "surface-container-low": "#f6f3f2",
              "on-error": "#ffffff",
              "surface-container-lowest": "#ffffff",
              "secondary-fixed-dim": "#ffb4aa",
              "inverse-on-surface": "#f3f0ef",
              "surface-bright": "#fcf9f8",
              "on-secondary-fixed": "#410002",
              "on-tertiary-container": "#a6a8a9",
              "on-surface-variant": "#444653",
              "inverse-surface": "#313030",
              "on-tertiary-fixed-variant": "#454748",
              "on-surface": "#1c1b1b",
              "secondary-fixed": "#ffdad5",
              "on-tertiary": "#ffffff",
              background: "#fcf9f8",
              "surface-variant": "#e5e2e1",
              "surface-container-highest": "#e5e2e1",
              "surface-dim": "#dcd9d9",
              "on-secondary-container": "#fffbff",
              "on-primary-fixed-variant": "#153ea3",
              "outline-variant": "#c4c5d5",
              "surface-tint": "#3557bc",
              surface: "#fcf9f8",
              primary: "#002068",
              "on-tertiary-fixed": "#191c1d",
              "on-secondary-fixed-variant": "#930009",
              "on-primary-container": "#8aa4ff",
              "tertiary-fixed": "#e1e3e4",
              "tertiary-fixed-dim": "#c5c7c8",
              "on-secondary": "#ffffff",
              "surface-container": "#f0eded",
              secondary: "#bb000f",
              "secondary-container": "#e32322",
              "on-error-container": "#93000a",
              outline: "#747684",
              tertiary: "#252729",
              error: "#ba1a1a",
              "surface-container-high": "#eae7e7",
              "on-primary": "#ffffff",
              "tertiary-container": "#3b3d3e",
              "on-primary-fixed": "#00164e",
              "primary-fixed": "#dce1ff",
              "on-background": "#1c1b1b",
            },
            borderRadius: {
              DEFAULT: "0.125rem",
              lg: "0.25rem",
              xl: "0.5rem",
              full: "0.75rem",
            },
            spacing: {
              "stack-md": "16px",
              "margin-mobile": "16px",
              "section-gap": "64px",
              gutter: "24px",
              "stack-lg": "32px",
              "stack-sm": "8px",
              "container-max": "1280px",
            },
            fontFamily: {
              "body-md": ["Inter"],
              "headline-lg": ["Work Sans"],
              "display-hero": ["Work Sans"],
              "body-lg": ["Inter"],
              "headline-md": ["Work Sans"],
              "headline-sm": ["Work Sans"],
              "label-caps": ["Inter"],
            },
            fontSize: {
              "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
              "headline-lg": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
              "display-hero": [
                "48px",
                {
                  lineHeight: "1.1",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
              "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
              "headline-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
              "label-caps": [
                "12px",
                { lineHeight: "1", letterSpacing: "0.05em", fontWeight: "700" },
              ],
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
        vertical-align: middle;
      }
      .active-tab-indicator {
        font-variation-settings: "FILL" 1;
      }
    </style>
  </head>
  <body class="bg-background font-body-md text-on-background antialiased">
    <!-- TopAppBar Shell -->
    <header
      class="bg-white border-b border-gray-200 fixed top-0 right-0 left-0 z-50 flex justify-between items-center w-full px-6 py-3 h-16"
    >
      <div class="flex items-center gap-4">
        <span
          class="text-xl font-bold text-red-600 tracking-tight font-headline-md"
          >NewsPortal Admin</span
        >
      </div>
      <div class="flex items-center gap-6">
        <div class="hidden md:flex relative group">
          <input
            class="pl-10 pr-4 py-2 border border-outline rounded text-sm bg-surface-container-low focus:ring-2 focus:ring-primary-container outline-none transition-all"
            placeholder="Cari data iklan..."
            type="text"
          />
          <span
            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
            >search</span
          >
        </div>
        <div class="flex items-center gap-4">
          <button
            class="p-2 hover:bg-gray-50 rounded transition-colors relative"
          >
            <span
              class="material-symbols-outlined text-gray-600"
              >notifications</span
            >
            <span
              class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"
            ></span>
          </button>
          <button
            class="p-2 hover:bg-gray-50 rounded transition-colors"
          >
            <span
              class="material-symbols-outlined text-gray-600"
              >settings</span
            >
          </button>
          <div
            class="w-8 h-8 rounded-full overflow-hidden border border-gray-200"
          >
            <img
              alt="Administrator Profile"
              class="w-full h-full object-cover"
              data-alt="close-up portrait of a professional male administrator in a modern office environment with soft focus desk in background"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuDq8zy_BKl_CLmFwuU_iVkav_LmvpQ3q1Ici7e7idmSKqi55o08HesPWzooJPGEq_Q4Q935OOW1qDsOv3wzS7fkGtMQlHg-DnY-h8AQ_BCMv9tBN995wc02TcYq4PxN2HlycjNd5D1IVkJZdLX2kuhx4yQzTrvZRn-5PwbOinReM4kFv4DUMw6M-9ihVusl0_uueYjkIQFIeLcsV_MTgkC9jYGL080hOCYqOH7f9rFrSKw7qDZHmvzhU1KWbbevvn7-Gg_TM3PTOqM"
            />
          </div>
        </div>
      </div>
    </header>
    <!-- SideNavBar Shell -->
    <aside
      class="bg-gray-50 flex flex-col h-screen fixed left-0 top-0 z-40 overflow-y-auto w-64 border-r border-gray-200 pt-16"
    >
      <div class="p-6">
        <div class="flex items-center gap-3 mb-8">
          <div
            class="w-10 h-10 bg-primary-container rounded flex items-center justify-center"
          >
            <span
              class="material-symbols-outlined text-white"
              data-weight="fill"
              style="font-variation-settings: &quot;FILL&quot; 1"
              >ads_click</span
            >
          </div>
          <div>
            <h2
              class="text-lg font-black text-[#003399] uppercase font-headline-sm"
            >
              Ad Manager
            </h2>
            <p
              class="text-[10px] text-gray-500 font-bold tracking-widest uppercase"
            >
              National Portal
            </p>
          </div>
        </div>
        <nav class="space-y-1">
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">dashboard</span>
            Dashboard
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 bg-white text-[#003399] border-r-4 border-red-600 shadow-sm font-bold translate-x-1 duration-200"
            href="#"
          >
            <span
              class="material-symbols-outlined"
              style="font-variation-settings: &quot;FILL&quot; 1"
              >ads_click</span
            >
            Ad Inventory
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">campaign</span>
            Campaigns
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">leaderboard</span>
            Analytics
          </a>
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">perm_media</span>
            Media Library
          </a>
        </nav>
        <div class="mt-8">
          <button
            class="w-full bg-primary-container text-white py-3 rounded-lg flex items-center justify-center gap-2 font-bold hover:opacity-90 transition-opacity"
          >
            <span class="material-symbols-outlined">add_circle</span>
            Create New Ad
          </button>
        </div>
      </div>
      <div class="mt-auto p-6 border-t border-gray-200">
        <nav class="space-y-1">
          <a
            class="flex items-center gap-3 px-4 py-2 text-gray-500 hover:text-gray-900 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">help</span>
            Help Center
          </a>
          <a
            class="flex items-center gap-3 px-4 py-2 text-gray-500 hover:text-gray-900 transition-all font-body-md"
            href="#"
          >
            <span class="material-symbols-outlined">logout</span>
            Logout
          </a>
        </nav>
      </div>
    </aside>
    <!-- Main Workspace -->
    <main class="ml-64 pt-16 min-h-screen">
      <div class="p-8 max-w-7xl mx-auto">
        <!-- Header Section -->
        <div
          class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8"
        >
          <div>
            <nav class="flex text-sm text-outline mb-2">
              <span class="hover:text-primary cursor-pointer">Dashboard</span>
              <span class="mx-2">/</span>
              <span class="text-primary font-semibold">Manajemen Iklan</span>
            </nav>
            <h1 class="font-headline-lg text-primary">Manajemen Iklan</h1>
            <p class="text-on-surface-variant font-body-md">
              Kelola slot iklan dan inventori media portal berita K-BeriNews
            </p>
          </div>
          <div class="flex gap-3">
            <button
              class="flex items-center gap-2 px-4 py-2 bg-white border border-outline rounded-lg text-sm font-semibold hover:bg-surface-container-low transition-colors"
            >
              <span class="material-symbols-outlined text-sm">history</span>
              Riwayat Perubahan
            </button>
            <button
              class="flex items-center gap-2 px-6 py-2 bg-primary-container text-white rounded-lg text-sm font-bold shadow-md hover:bg-primary transition-all"
            >
              <span class="material-symbols-outlined">save</span>
              Simpan Semua
            </button>
          </div>
        </div>
        <!-- Ad Inventory Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
          <!-- Card: Iklan Utama -->
          <div
            class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow"
          >
            <div
              class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center"
            >
              <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-secondary rounded-full"></div>
                <h3 class="font-headline-md text-primary">
                  Iklan Utama (Hero)
                </h3>
              </div>
              <span
                class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider"
                >Aktif</span
              >
            </div>
            <div class="p-6 space-y-6">
              <!-- Image Upload Area -->
              <div class="space-y-2">
                <label
                  class="text-xs font-bold text-outline uppercase tracking-wider"
                  >Visual Iklan (Desktop 1200x200)</label
                >
                <div
                  class="relative group cursor-pointer border-2 border-dashed border-gray-200 rounded-xl overflow-hidden aspect-[6/1] bg-gray-50 flex items-center justify-center hover:border-primary-container transition-all"
                >
                  <img
                    alt="Iklan Utama"
                    class="absolute inset-0 w-full h-full object-cover opacity-30 group-hover:opacity-10 transition-opacity"
                    data-alt="clean minimalistic billboard layout on a white wall in a modern bright setting with soft shadows"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPz9a1Gf_WD4W_cjipmUqTPYpZSuLMU_2GWhvXsy6Cwd8SWflGy0Ff6nnISUL7r4fZyx5KhMF1R1VhP5g8diwudh0rvF4fMkfWJ7728xVk75IDsybZiKca3t0hvQe9NUaNXX92AN4PIfAEQmboP6FgzyKC4RVdRK5oII4bHZvWB_yJEjIJ2PKpN4xu-_1i8pLto9cokHuk9TlHfS-VLalKvJnu2JMeDAxOq_3nBC0MqJ808IIYa430KCA3fzdNBUoadxO96YU_nr0"
                  />
                  <div class="relative z-10 flex flex-col items-center gap-2">
                    <span
                      class="material-symbols-outlined text-primary-container text-3xl"
                      >cloud_upload</span
                    >
                    <span class="font-bold text-primary-container"
                      >Unggah Foto Baru</span
                    >
                    <span class="text-xs text-outline"
                      >Format JPG, PNG (Max 2MB)</span
                    >
                  </div>
                </div>
              </div>
              <!-- Input Fields -->
              <div class="grid grid-cols-1 gap-4">
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Link Tujuan (URL)</label
                  >
                  <div
                    class="flex items-center border border-gray-200 rounded-lg bg-white focus-within:ring-2 focus-within:ring-primary-container transition-all overflow-hidden"
                  >
                    <span
                      class="px-3 text-outline material-symbols-outlined text-lg"
                      >link</span
                    >
                    <input
                      class="w-full py-3 px-1 text-sm border-none focus:ring-0 outline-none"
                      placeholder="https://..."
                      type="text"
                      value="https://advertiser-portal.id/promo-september"
                    />
                  </div>
                </div>
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Isi Iklan (Deskripsi Singkat)</label
                  >
                  <textarea
                    class="w-full border border-gray-200 rounded-lg p-4 text-sm focus:ring-2 focus:ring-primary-container outline-none transition-all"
                    placeholder="Masukkan deskripsi untuk keperluan SEO atau Alt Text..."
                    rows="3"
                  >
Promo diskon spesial 50% untuk langganan koran digital selama periode September Ceria.</textarea
                  >
                </div>
              </div>
              <!-- Action Buttons -->
              <div
                class="flex items-center justify-between pt-4 border-t border-gray-100"
              >
                <button
                  class="flex items-center gap-2 text-error font-bold text-sm hover:underline"
                >
                  <span class="material-symbols-outlined text-sm">delete</span>
                  Hapus
                </button>
                <div class="flex gap-3">
                  <button
                    class="px-6 py-2 bg-primary-container text-white rounded-lg text-sm font-bold hover:bg-primary transition-all"
                  >
                    Simpan
                  </button>
                  <button
                    class="px-6 py-2 bg-[#0055ff] text-white rounded-lg text-sm font-bold hover:opacity-90 transition-all flex items-center gap-2"
                  >
                    <span class="material-symbols-outlined text-sm"
                      >rocket_launch</span
                    >
                    Tayangkan
                  </button>
                </div>
              </div>
            </div>
          </div>
          <!-- Card: Iklan Sidebar -->
          <div
            class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow"
          >
            <div
              class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center"
            >
              <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-primary rounded-full"></div>
                <h3 class="font-headline-md text-primary">
                  Iklan Sidebar (Square)
                </h3>
              </div>
              <span
                class="px-3 py-1 bg-gray-100 text-gray-500 text-xs font-bold rounded-full uppercase tracking-wider"
                >Draft</span
              >
            </div>
            <div class="p-6 space-y-6">
              <!-- Image Upload Area -->
              <div class="space-y-2">
                <label
                  class="text-xs font-bold text-outline uppercase tracking-wider"
                  >Visual Iklan (Square 300x300)</label
                >
                <div
                  class="relative group cursor-pointer border-2 border-dashed border-gray-200 rounded-xl overflow-hidden aspect-square max-w-[200px] bg-gray-50 flex items-center justify-center hover:border-primary-container transition-all"
                >
                  <div
                    class="relative z-10 flex flex-col items-center gap-2 text-center p-4"
                  >
                    <span
                      class="material-symbols-outlined text-outline text-4xl"
                      >image</span
                    >
                    <span class="font-bold text-outline">Upload Foto</span>
                  </div>
                </div>
              </div>
              <!-- Input Fields -->
              <div class="grid grid-cols-1 gap-4">
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Link Tujuan (URL)</label
                  >
                  <div
                    class="flex items-center border border-gray-200 rounded-lg bg-white focus-within:ring-2 focus-within:ring-primary-container transition-all overflow-hidden"
                  >
                    <span
                      class="px-3 text-outline material-symbols-outlined text-lg"
                      >link</span
                    >
                    <input
                      class="w-full py-3 px-1 text-sm border-none focus:ring-0 outline-none"
                      placeholder="https://link-iklan.com"
                      type="text"
                    />
                  </div>
                </div>
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Isi Iklan (Deskripsi Singkat)</label
                  >
                  <textarea
                    class="w-full border border-gray-200 rounded-lg p-4 text-sm focus:ring-2 focus:ring-primary-container outline-none transition-all"
                    placeholder="Masukkan deskripsi iklan..."
                    rows="3"
                  ></textarea>
                </div>
              </div>
              <!-- Action Buttons -->
              <div
                class="flex items-center justify-between pt-4 border-t border-gray-100"
              >
                <button
                  class="flex items-center gap-2 text-error font-bold text-sm hover:underline"
                >
                  <span class="material-symbols-outlined text-sm">delete</span>
                  Hapus
                </button>
                <div class="flex gap-3">
                  <button
                    class="px-6 py-2 bg-primary-container text-white rounded-lg text-sm font-bold hover:bg-primary transition-all"
                  >
                    Simpan
                  </button>
                  <button
                    class="px-6 py-2 bg-[#0055ff] text-white rounded-lg text-sm font-bold hover:opacity-90 transition-all flex items-center gap-2"
                  >
                    <span class="material-symbols-outlined text-sm"
                      >rocket_launch</span
                    >
                    Tayangkan
                  </button>
                </div>
              </div>
            </div>
          </div>
          <!-- Card: Iklan Footer -->
          <div
            class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow xl:col-span-2"
          >
            <div
              class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center"
            >
              <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-secondary-container rounded-full"></div>
                <h3 class="font-headline-md text-primary">
                  Iklan Bawah (Sticky Footer)
                </h3>
              </div>
              <span
                class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full uppercase tracking-wider"
                >Dijadwalkan</span
              >
            </div>
            <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
              <div class="lg:col-span-1 space-y-4">
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Preview Visual</label
                  >
                  <div
                    class="relative rounded-xl overflow-hidden aspect-video bg-gray-900 flex items-center justify-center"
                  >
                    <img
                      alt="Iklan Footer"
                      class="w-full h-full object-cover opacity-50"
                      data-alt="vibrant neon lights of a futuristic city skyline reflecting in water with energetic atmosphere"
                      src="https://lh3.googleusercontent.com/aida-public/AB6AXuA19iEsti62bZp7RTW6JG8NcTbT7Uk-Na2Ws7bRWte5cq1S-CBfaJdPcuo6ZxZ5XL3UP21KCawdrEH5TaH_5R8O5DUTHtTft5ik-UZS10wM9nu-JZcJwSZbv8euWTl4kGdzQeSOiwkyOzcTOfqL1tZHIWpXJmsphYXwXRFljmQLAmju7RvAmRIvnP_jY-7jqEJLVVvLO6lz6QV_XJ27KSIxKNf5DW6wTSL4OMq_BkPmmhscs2kWoWD_JDqSVh0sqvmwBX5_e9I3zm4"
                    />
                    <div
                      class="absolute inset-0 flex items-center justify-center bg-black/40"
                    >
                      <button
                        class="bg-white/20 backdrop-blur-md text-white p-3 rounded-full hover:bg-white/40 transition-all"
                      >
                        <span class="material-symbols-outlined">edit</span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="lg:col-span-2 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div class="space-y-2">
                    <label
                      class="text-xs font-bold text-outline uppercase tracking-wider"
                      >Link Tujuan</label
                    >
                    <input
                      class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-primary-container outline-none"
                      type="text"
                      value="https://portal-wisata.com/promo"
                    />
                  </div>
                  <div class="space-y-2">
                    <label
                      class="text-xs font-bold text-outline uppercase tracking-wider"
                      >Masa Tayang</label
                    >
                    <div class="flex items-center gap-2">
                      <input
                        class="w-full border border-gray-200 rounded-lg p-2 text-sm focus:ring-2 focus:ring-primary-container outline-none"
                        type="date"
                        value="2023-10-01"
                      />
                      <span class="text-outline">sd</span>
                      <input
                        class="w-full border border-gray-200 rounded-lg p-2 text-sm focus:ring-2 focus:ring-primary-container outline-none"
                        type="date"
                        value="2023-10-31"
                      />
                    </div>
                  </div>
                </div>
                <div class="space-y-2">
                  <label
                    class="text-xs font-bold text-outline uppercase tracking-wider"
                    >Isi Pesan Iklan</label
                  >
                  <textarea
                    class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-primary-container outline-none"
                    rows="2"
                  >
Jelajahi keindahan Nusantara dengan paket tour hemat kami!</textarea
                  >
                </div>
                <div class="flex items-center justify-end gap-3 pt-4">
                  <button
                    class="flex items-center gap-2 text-error font-bold text-sm mr-auto"
                  >
                    <span class="material-symbols-outlined text-sm"
                      >delete</span
                    >
                    Hapus
                  </button>
                  <button
                    class="px-6 py-2 bg-white border border-outline text-primary rounded-lg text-sm font-bold hover:bg-gray-50 transition-all"
                  >
                    Simpan Draft
                  </button>
                  <button
                    class="px-6 py-2 bg-[#0055ff] text-white rounded-lg text-sm font-bold hover:opacity-90 transition-all"
                  >
                    Atur Jadwal
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Ad Performance Insights (Bonus Section for Pro Feel) -->
        <div
          class="mt-12 bg-white border border-gray-200 rounded-xl p-6 shadow-sm"
        >
          <div class="flex items-center justify-between mb-6">
            <h3 class="font-headline-md text-primary">
              Statistik Cepat (7 Hari Terakhir)
            </h3>
            <button
              class="text-primary-container font-bold text-sm flex items-center gap-1 hover:underline"
            >
              Lihat Laporan Lengkap
              <span class="material-symbols-outlined text-sm"
                >arrow_forward</span
              >
            </button>
          </div>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div
              class="p-4 bg-surface-container-low rounded-lg border border-gray-100"
            >
              <p
                class="text-xs font-bold text-outline uppercase tracking-widest mb-1"
              >
                Total Klik
              </p>
              <p class="text-2xl font-black text-primary">12,482</p>
              <span
                class="text-[10px] text-green-600 font-bold flex items-center gap-1 mt-1"
              >
                <span class="material-symbols-outlined text-[12px]"
                  >trending_up</span
                >
                +12.4%
              </span>
            </div>
            <div
              class="p-4 bg-surface-container-low rounded-lg border border-gray-100"
            >
              <p
                class="text-xs font-bold text-outline uppercase tracking-widest mb-1"
              >
                CTR Rata-rata
              </p>
              <p class="text-2xl font-black text-primary">2.8%</p>
              <span
                class="text-[10px] text-green-600 font-bold flex items-center gap-1 mt-1"
              >
                <span class="material-symbols-outlined text-[12px]"
                  >trending_up</span
                >
                +0.2%
              </span>
            </div>
            <div
              class="p-4 bg-surface-container-low rounded-lg border border-gray-100"
            >
              <p
                class="text-xs font-bold text-outline uppercase tracking-widest mb-1"
              >
                Tayangan
              </p>
              <p class="text-2xl font-black text-primary">450.2k</p>
              <span
                class="text-[10px] text-error font-bold flex items-center gap-1 mt-1"
              >
                <span class="material-symbols-outlined text-[12px]"
                  >trending_down</span
                >
                -2.1%
              </span>
            </div>
            <div
              class="p-4 bg-surface-container-low rounded-lg border border-gray-100"
            >
              <p
                class="text-xs font-bold text-outline uppercase tracking-widest mb-1"
              >
                Iklan Aktif
              </p>
              <p class="text-2xl font-black text-primary">8</p>
              <span
                class="text-[10px] text-outline font-bold flex items-center gap-1 mt-1"
              >
                Slot Tersisa: 4
              </span>
            </div>
          </div>
        </div>
      </div>
    </main>
    <!-- FAB Content Overlay (Hidden/Decorative for Admin) -->
    <button
      class="fixed bottom-8 right-8 w-14 h-14 bg-secondary text-white rounded-full shadow-xl flex items-center justify-center hover:scale-110 transition-transform z-50"
    >
      <span class="material-symbols-outlined">support_agent</span>
    </button>
  </body>
</html>
