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
        vertical-align: middle;
      }
      body {
        background-color: #fcf9f8;
      }
    </style>
  </head>
  <body
    class="font-body-md text-on-background selection:bg-primary-container selection:text-white"
  >
    <!-- TopNavBar -->
    <header
      class="flex justify-between items-center px-6 h-16 w-full fixed top-0 z-50 bg-white border-b border-slate-200 flat no shadows"
    >
      <div class="flex items-center gap-4">
        <span
          class="text-2xl font-black text-[#003399] tracking-tighter font-['Work_Sans']"
          >K-BeriNews</span
        >
      </div>
      <div class="flex items-center gap-stack-md">
        <div class="relative hidden md:block">
          <input
            class="w-64 bg-surface-container-low border border-outline-variant px-4 py-2 text-sm focus:outline-none focus:border-primary-container transition-all"
            placeholder="Cari berita..."
            type="text"
          />
          <span
            class="material-symbols-outlined absolute right-3 top-2 text-outline"
            data-icon="search"
            >search</span
          >
        </div>
        <button
          class="flex items-center justify-center p-2 rounded-full hover:bg-slate-50 transition-colors text-slate-600"
        >
          <span class="material-symbols-outlined" data-icon="notifications"
            >notifications</span
          >
        </button>
        <div
          class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant"
        >
          <img
            alt="User profile photo"
            class="w-full h-full object-cover"
            data-alt="professional headshot of a corporate news administrator in a clean office setting, soft natural lighting"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJOwYZ-Yr1JJoGCFv45CYU0LT4vcu6_CKl9BbharM8FXwL8xhZ3u-yzYlzyGapy4iwf7xQT0Zc4ZoLLG-5nqukjGsYgZHe2iSMWi-Wlq0tVE211RgNagLW00TZw6iTk8_Irv5VFZNZOk70QtdfaFxQn5rZ96_HVeFUnw6FAy_1nTMnG_XUbSvrSs1IBOm96U_ZMX7YmU0PfNRqC_5tStLMQX_PrLUDr_zwe_1h-U3lWkCjNqgJ_2vNmAtP1H8EY3Ya_5LDXGtzAmM"
          />
        </div>
      </div>
    </header>
    <!-- SideNavBar -->
    <aside
      class="flex flex-col h-screen fixed left-0 top-0 pt-20 pb-6 px-4 bg-slate-50 border-r border-slate-200 w-64 flat no shadows z-40"
    >
      <div class="mb-stack-lg px-2">
        <h2
          class="text-xl font-bold text-[#003399] font-['Work_Sans']"
        >
          K-BeriNews
        </h2>
        <p class="text-slate-500 text-xs font-medium uppercase tracking-wider">
          Admin Portal
        </p>
      </div>
      <nav class="flex flex-col gap-1">
        <a
          class="flex items-center gap-3 px-3 py-2 text-slate-700 hover:bg-slate-200 rounded-md transition-all duration-200 ease-in-out font-['Work_Sans'] text-sm font-medium"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="edit_note"
            >edit_note</span
          >
          <span>Tulis Berita</span>
        </a>
        <a
          class="flex items-center gap-3 px-3 py-2 bg-[#003399] text-white rounded-md shadow-sm transition-all duration-200 ease-in-out font-['Work_Sans'] text-sm font-medium"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="list_alt"
            >list_alt</span
          >
          <span>Daftar Berita</span>
        </a>
        <a
          class="flex items-center gap-3 px-3 py-2 text-slate-700 hover:bg-slate-200 rounded-md transition-all duration-200 ease-in-out font-['Work_Sans'] text-sm font-medium"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="ads_click"
            >ads_click</span
          >
          <span>Iklan</span>
        </a>
        <a
          class="flex items-center gap-3 px-3 py-2 text-slate-700 hover:bg-slate-200 rounded-md transition-all duration-200 ease-in-out font-['Work_Sans'] text-sm font-medium"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="archive"
            >archive</span
          >
          <span>Arsip</span>
        </a>
      </nav>
      <div
        class="mt-auto px-2 pt-6 border-t border-slate-200"
      >
        <button
          class="flex items-center gap-3 w-full px-3 py-2 text-error hover:bg-error-container/10 rounded-md transition-colors text-sm font-medium"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span>Keluar</span>
        </button>
      </div>
    </aside>
    <!-- Main Content -->
    <main
      class="ml-64 pt-24 px-gutter pb-section-gap max-w-container-max mx-auto"
    >
      <!-- Dashboard Header -->
      <div
        class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg gap-stack-md"
      >
        <div>
          <nav class="flex text-xs font-label-caps text-outline mb-1 gap-2">
            <span>ADMIN</span>
            <span
              class="material-symbols-outlined text-[12px]"
              data-icon="chevron_right"
              >chevron_right</span
            >
            <span class="text-primary-container">DAFTAR BERITA</span>
          </nav>
          <h1 class="font-headline-lg text-headline-lg text-on-surface">
            Kelola Daftar Berita
          </h1>
          <p class="text-on-surface-variant font-body-md mt-1">
            Pantau, edit, dan publikasikan konten berita harian Anda.
          </p>
        </div>
        <button
          class="bg-primary-container text-on-primary px-6 py-3 font-headline-sm text-headline-sm flex items-center gap-2 hover:opacity-90 transition-opacity"
        >
          <span class="material-symbols-outlined" data-icon="add">add</span>
          <span>Tambah Berita</span>
        </button>
      </div>
      <!-- Filter Bar -->
      <div
        class="bg-white border border-outline-variant p-4 mb-stack-md flex flex-wrap items-center gap-4"
      >
        <div class="flex items-center gap-2">
          <span class="text-xs font-bold text-outline uppercase tracking-wider"
            >Filter:</span
          >
          <select
            class="bg-surface-container-low border border-outline-variant text-sm px-3 py-1.5 focus:ring-0 focus:border-primary-container"
          >
            <option>Semua Kategori</option>
            <option>Politik</option>
            <option>Ekonomi</option>
            <option>Nasional</option>
            <option>Olahraga</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <select
            class="bg-surface-container-low border border-outline-variant text-sm px-3 py-1.5 focus:ring-0 focus:border-primary-container"
          >
            <option>Semua Status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Scheduled</option>
          </select>
        </div>
        <div class="ml-auto flex items-center gap-2">
          <span class="text-xs text-on-surface-variant"
            >Menampilkan 10 dari 124 berita</span
          >
        </div>
      </div>
      <!-- Data Table Container -->
      <div class="bg-white border border-outline-variant overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead
            class="bg-surface-container-low border-b border-outline-variant"
          >
            <tr>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider"
              >
                Judul Berita
              </th>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider"
              >
                Kategori
              </th>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider"
              >
                Penulis
              </th>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider"
              >
                Tanggal
              </th>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider"
              >
                Status
              </th>
              <th
                class="px-6 py-4 text-xs font-bold text-outline uppercase tracking-wider text-right"
              >
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant">
            <!-- Row 1 -->
            <tr class="hover:bg-surface-container-lowest transition-colors">
              <td class="px-6 py-4 max-w-xs">
                <div
                  class="font-headline-sm text-sm text-on-surface line-clamp-1"
                >
                  Kebijakan Baru Ekonomi Nasional 2024 Diresmikan Hari Ini
                </div>
                <div
                  class="text-[10px] text-outline mt-1 font-mono uppercase tracking-tighter"
                >
                  ID-99231
                </div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="px-2 py-1 bg-primary-container/10 text-[#003399] text-[10px] font-bold rounded-sm uppercase"
                  >Ekonomi</span
                >
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div
                    class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold"
                  >
                    BP
                  </div>
                  <span class="text-sm text-on-surface-variant"
                    >Budi Pratama</span
                  >
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-on-surface-variant">24 Mei 2024</div>
                <div class="text-[10px] text-outline">14:30 WIB</div>
              </td>
              <td class="px-6 py-4">
                <div
                  class="flex items-center gap-1.5 text-green-600 font-bold text-[10px] uppercase"
                >
                  <span class="w-2 h-2 rounded-full bg-green-500"></span>
                  Published
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="View"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="visibility"
                      >visibility</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="Edit"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="edit"
                      >edit</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-secondary transition-colors"
                    title="Delete"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="delete"
                      >delete</span
                    >
                  </button>
                </div>
              </td>
            </tr>
            <!-- Row 2 -->
            <tr class="hover:bg-surface-container-lowest transition-colors">
              <td class="px-6 py-4 max-w-xs">
                <div
                  class="font-headline-sm text-sm text-on-surface line-clamp-1"
                >
                  Persiapan Atlet Nasional Menuju Olimpiade Paris
                </div>
                <div
                  class="text-[10px] text-outline mt-1 font-mono uppercase tracking-tighter"
                >
                  ID-99230
                </div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="px-2 py-1 bg-secondary-fixed/50 text-secondary text-[10px] font-bold rounded-sm uppercase"
                  >Olahraga</span
                >
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div
                    class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold"
                  >
                    SR
                  </div>
                  <span class="text-sm text-on-surface-variant"
                    >Sari Rahayu</span
                  >
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-on-surface-variant">24 Mei 2024</div>
                <div class="text-[10px] text-outline">12:15 WIB</div>
              </td>
              <td class="px-6 py-4">
                <div
                  class="flex items-center gap-1.5 text-green-600 font-bold text-[10px] uppercase"
                >
                  <span class="w-2 h-2 rounded-full bg-green-500"></span>
                  Published
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="View"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="visibility"
                      >visibility</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="Edit"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="edit"
                      >edit</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-secondary transition-colors"
                    title="Delete"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="delete"
                      >delete</span
                    >
                  </button>
                </div>
              </td>
            </tr>
            <!-- Row 3 -->
            <tr class="hover:bg-surface-container-lowest transition-colors">
              <td class="px-6 py-4 max-w-xs">
                <div
                  class="font-headline-sm text-sm text-on-surface line-clamp-1"
                >
                  Draf: Analisis Politik Pasca Pemilu Serentak
                </div>
                <div
                  class="text-[10px] text-outline mt-1 font-mono uppercase tracking-tighter"
                >
                  ID-99229
                </div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="px-2 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-sm uppercase"
                  >Politik</span
                >
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div
                    class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold"
                  >
                    AM
                  </div>
                  <span class="text-sm text-on-surface-variant"
                    >Agus Mahendra</span
                  >
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-on-surface-variant">23 Mei 2024</div>
                <div class="text-[10px] text-outline">18:00 WIB</div>
              </td>
              <td class="px-6 py-4">
                <div
                  class="flex items-center gap-1.5 text-slate-400 font-bold text-[10px] uppercase"
                >
                  <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                  Draft
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="View"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="visibility"
                      >visibility</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="Edit"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="edit"
                      >edit</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-secondary transition-colors"
                    title="Delete"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="delete"
                      >delete</span
                    >
                  </button>
                </div>
              </td>
            </tr>
            <!-- Row 4 -->
            <tr class="hover:bg-surface-container-lowest transition-colors">
              <td class="px-6 py-4 max-w-xs">
                <div
                  class="font-headline-sm text-sm text-on-surface line-clamp-1"
                >
                  Festival Budaya Nusantara Memukau Pengunjung Mancanegara
                </div>
                <div
                  class="text-[10px] text-outline mt-1 font-mono uppercase tracking-tighter"
                >
                  ID-99228
                </div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="px-2 py-1 bg-primary-container/10 text-[#003399] text-[10px] font-bold rounded-sm uppercase"
                  >Nasional</span
                >
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div
                    class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold"
                  >
                    LW
                  </div>
                  <span class="text-sm text-on-surface-variant"
                    >Linda Wijaya</span
                  >
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-on-surface-variant">23 Mei 2024</div>
                <div class="text-[10px] text-outline">09:45 WIB</div>
              </td>
              <td class="px-6 py-4">
                <div
                  class="flex items-center gap-1.5 text-green-600 font-bold text-[10px] uppercase"
                >
                  <span class="w-2 h-2 rounded-full bg-green-500"></span>
                  Published
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="View"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="visibility"
                      >visibility</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-primary-container transition-colors"
                    title="Edit"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="edit"
                      >edit</span
                    >
                  </button>
                  <button
                    class="p-1.5 text-outline hover:text-secondary transition-colors"
                    title="Delete"
                  >
                    <span
                      class="material-symbols-outlined text-[20px]"
                      data-icon="delete"
                      >delete</span
                    >
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <!-- Pagination -->
      <div class="mt-stack-md flex items-center justify-between">
        <div class="text-sm text-on-surface-variant">
          Menampilkan <span class="font-bold">1</span> sampai
          <span class="font-bold">10</span> dari
          <span class="font-bold">124</span> data
        </div>
        <div class="flex items-center gap-1">
          <button
            class="p-2 border border-outline-variant hover:bg-surface-container-low transition-colors disabled:opacity-30"
            disabled=""
          >
            <span
              class="material-symbols-outlined text-sm"
              data-icon="chevron_left"
              >chevron_left</span
            >
          </button>
          <button
            class="w-10 h-10 flex items-center justify-center bg-primary-container text-white font-bold text-sm"
          >
            1
          </button>
          <button
            class="w-10 h-10 flex items-center justify-center border border-outline-variant hover:bg-surface-container-low font-bold text-sm"
          >
            2
          </button>
          <button
            class="w-10 h-10 flex items-center justify-center border border-outline-variant hover:bg-surface-container-low font-bold text-sm"
          >
            3
          </button>
          <span class="px-2 text-outline">...</span>
          <button
            class="w-10 h-10 flex items-center justify-center border border-outline-variant hover:bg-surface-container-low font-bold text-sm"
          >
            13
          </button>
          <button
            class="p-2 border border-outline-variant hover:bg-surface-container-low transition-colors"
          >
            <span
              class="material-symbols-outlined text-sm"
              data-icon="chevron_right"
              >chevron_right</span
            >
          </button>
        </div>
      </div>
      <!-- Bottom Status Bar (Optional Aesthetic Touch) -->
      <div class="mt-section-gap grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <div class="bg-white border-l-4 border-primary-container p-6 shadow-sm">
          <p class="text-xs font-bold text-outline uppercase mb-1">
            Berita Terbit Hari Ini
          </p>
          <h3 class="text-3xl font-black text-on-surface">12</h3>
          <p
            class="text-[10px] text-green-600 font-bold mt-2 flex items-center gap-1"
          >
            <span
              class="material-symbols-outlined text-[12px]"
              data-icon="trending_up"
              >trending_up</span
            >
            +15% dari kemarin
          </p>
        </div>
        <div class="bg-white border-l-4 border-secondary p-6 shadow-sm">
          <p class="text-xs font-bold text-outline uppercase mb-1">
            Draft Menunggu Review
          </p>
          <h3 class="text-3xl font-black text-on-surface">05</h3>
          <p class="text-[10px] text-outline font-bold mt-2 uppercase">
            Segera tindak lanjuti
          </p>
        </div>
        <div class="bg-white border-l-4 border-slate-900 p-6 shadow-sm">
          <p class="text-xs font-bold text-outline uppercase mb-1">
            Total Views (24j)
          </p>
          <h3 class="text-3xl font-black text-on-surface">42.8K</h3>
          <p
            class="text-[10px] text-green-600 font-bold mt-2 flex items-center gap-1"
          >
            <span
              class="material-symbols-outlined text-[12px]"
              data-icon="trending_up"
              >trending_up</span
            >
            +4.2% engagement rate
          </p>
        </div>
      </div>
    </main>
    <!-- Floating Action Button for Mobile -->
    <div class="fixed bottom-6 right-6 md:hidden">
      <button
        class="bg-primary-container text-on-primary w-14 h-14 rounded-full shadow-lg flex items-center justify-center"
      >
        <span class="material-symbols-outlined" data-icon="add">add</span>
      </button>
    </div>
  </body>
</html>
