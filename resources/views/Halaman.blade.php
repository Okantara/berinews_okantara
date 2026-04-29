<!doctype html>

<html class="light" lang="id">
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
              "primary-fixed": "#dce1ff",
              background: "#fcf9f8",
              "primary-fixed-dim": "#b5c4ff",
              "tertiary-fixed-dim": "#c5c7c8",
              "on-tertiary-container": "#a6a8a9",
              "on-secondary-fixed-variant": "#930009",
              "surface-variant": "#e5e2e1",
              "inverse-primary": "#b5c4ff",
              error: "#ba1a1a",
              "surface-dim": "#dcd9d9",
              "on-secondary-container": "#fffbff",
              "tertiary-fixed": "#e1e3e4",
              "on-surface-variant": "#444653",
              "on-primary-fixed": "#00164e",
              "on-tertiary-fixed-variant": "#454748",
              "surface-container-low": "#f6f3f2",
              "on-primary": "#ffffff",
              "inverse-on-surface": "#f3f0ef",
              "on-tertiary-fixed": "#191c1d",
              "outline-variant": "#c4c5d5",
              "surface-container-highest": "#e5e2e1",
              "secondary-container": "#e32322",
              "primary-container": "#003399",
              "on-error": "#ffffff",
              "on-tertiary": "#ffffff",
              "surface-container-lowest": "#ffffff",
              primary: "#002068",
              "surface-tint": "#3557bc",
              "secondary-fixed-dim": "#ffb4aa",
              "secondary-fixed": "#ffdad5",
              "on-primary-container": "#8aa4ff",
              "on-error-container": "#93000a",
              outline: "#747684",
              "inverse-surface": "#313030",
              "surface-container-high": "#eae7e7",
              "surface-container": "#f0eded",
              surface: "#fcf9f8",
              "surface-bright": "#fcf9f8",
              tertiary: "#252729",
              "on-surface": "#1c1b1b",
              "error-container": "#ffdad6",
              "on-primary-fixed-variant": "#153ea3",
              "on-background": "#1c1b1b",
              "tertiary-container": "#3b3d3e",
              secondary: "#bb000f",
              "on-secondary-fixed": "#410002",
              "on-secondary": "#ffffff",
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
              "stack-md": "16px",
              "margin-mobile": "16px",
              "container-max": "1280px",
              "stack-lg": "32px",
              gutter: "24px",
            },
            fontFamily: {
              "label-caps": ["Inter"],
              "headline-md": ["Work Sans"],
              "body-lg": ["Inter"],
              "headline-lg": ["Work Sans"],
              "display-hero": ["Work Sans"],
              "body-md": ["Inter"],
              "headline-sm": ["Work Sans"],
            },
            fontSize: {
              "label-caps": [
                "12px",
                { lineHeight: "1", letterSpacing: "0.05em", fontWeight: "700" },
              ],
              "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
              "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
              "headline-lg": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
              "display-hero": [
                "48px",
                {
                  lineHeight: "1.1",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
              "headline-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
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
      body {
        background-color: #fcf9f8;
      }
    </style>
  </head>
  <body class="bg-background text-on-background font-body-md">
    <!-- Article Progress Bar -->
    <div class="fixed top-0 left-0 w-full h-1 bg-red-600 z-[60]">
      <div class="h-full bg-red-600 w-[45%]"></div>
    </div>
    <!-- TopNavBar -->
    <header
      class="bg-white border-b-4 border-red-600 shadow-sm sticky top-0 z-50"
    >
      <div
        class="flex justify-between items-center h-16 px-6 max-w-7xl mx-auto"
      >
        <div
          class="text-2xl font-black text-[#003399] tracking-tighter"
        >
          K-BeriNews
        </div>
        <nav
          class="hidden md:flex items-center space-x-6 font-['Work_Sans'] font-medium tracking-tight"
        >
          <a
            class="text-gray-600 hover:text-red-600 transition-all"
            href="#"
            >Nasional</a
          >
          <a
            class="text-gray-600 hover:text-red-600 transition-all"
            href="#"
            >Ekonomi</a
          >
          <a
            class="text-gray-600 hover:text-red-600 transition-all"
            href="#"
            >Politik</a
          >
          <a
            class="text-gray-600 hover:text-red-600 transition-all"
            href="#"
            >Internasional</a
          >
          <a
            class="text-gray-600 hover:text-red-600 transition-all"
            href="#"
            >Olahraga</a
          >
          <a
            class="text-[#003399] font-bold border-b-2 border-[#003399] pb-1"
            href="#"
            >Teknologi</a
          >
        </nav>
        <div class="flex items-center space-x-4">
          <button
            class="p-2 hover:bg-gray-50 transition-all scale-95 active:opacity-80"
          >
            <span class="material-symbols-outlined text-[#003399]">search</span>
          </button>
          <button
            class="p-2 hover:bg-gray-50 transition-all scale-95 active:opacity-80"
          >
            <span class="material-symbols-outlined text-[#003399]"
              >account_circle</span
            >
          </button>
        </div>
      </div>
    </header>
    <!-- Breaking News Ticker -->
    <div class="bg-red-600 text-white overflow-hidden py-2">
      <div class="max-w-7xl mx-auto px-6 flex items-center">
        <span
          class="font-bold text-label-caps bg-white text-red-600 px-2 py-0.5 rounded-sm mr-4 uppercase"
          >Breaking</span
        >
        <div class="text-sm font-medium whitespace-nowrap overflow-hidden">
          RI Targetkan Pertumbuhan Ekonomi 5.2% di Kuartal III — IHSG Menguat
          Signifikan Pagi Ini — Teknologi AI Mulai Diadopsi Massal di Sektor
          Kesehatan...
        </div>
      </div>
    </div>
    <!-- Main Content Grid -->
    <main
      class="max-w-7xl mx-auto px-6 py-stack-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter"
    >
      <!-- Left Article Column -->
      <article class="lg:col-span-8 bg-white p-stack-md rounded-lg shadow-sm">
        <div class="mb-stack-md">
          <span
            class="inline-block bg-primary-container text-white text-label-caps px-3 py-1 rounded-sm mb-4"
            >TEKNOLOGI</span
          >
          <h1
            class="font-headline-lg text-headline-lg text-primary mb-6 leading-tight"
          >
            Perkembangan Kecerdasan Buatan Terbaru Membawa Dampak Signifikan
            Terhadap Berbagai Sektor Industri Di Seluruh Dunia.
          </h1>
          <div
            class="flex items-center justify-between border-y border-gray-100 py-4 mb-6"
          >
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden">
                <img
                  class="w-full h-full object-cover"
                  data-alt="close-up portrait of a professional male journalist with glasses in a newsroom setting"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGp3cMZyotB6kjN4xkl9vI0pN0_WOC4sy9wRw2SmVLn2K-FuWWH7h9_uLzprkELExyjYQGwdRVXIS9yY9QksaAkCOG3CpJYLXtOLnTCEapwmrEp3k0DFd2BwPVS56LUSSVVnRovQrRPdszS8sSnhyU8O1wfkIpSc47ezgWb6N0ob7OX_0YjqVWd7ZlHfYn-53gv5DKmQ31yieOnp7jomI4gYQxyKtImwNABO8-aH6gLb1DNOzakcjlnfDz7zUpv2Mb53IJp-WgkY0"
                />
              </div>
              <div>
                <p class="font-bold text-sm text-primary">Ahmad Yakin</p>
                <p class="text-xs text-gray-500">04-04-2026 • 5 Menit Baca</p>
              </div>
            </div>
            <div class="flex space-x-2">
              <button
                class="w-8 h-8 flex items-center justify-center rounded-full bg-[#25D366] text-white hover:opacity-90 transition-opacity"
              >
                <span class="material-symbols-outlined text-lg">chat</span>
              </button>
              <button
                class="w-8 h-8 flex items-center justify-center rounded-full bg-[#1877F2] text-white hover:opacity-90 transition-opacity"
              >
                <span class="material-symbols-outlined text-lg"
                  >social_leaderboard</span
                >
              </button>
              <button
                class="w-8 h-8 flex items-center justify-center rounded-full bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] text-white hover:opacity-90 transition-opacity"
              >
                <span class="material-symbols-outlined text-lg">camera</span>
              </button>
              <button
                class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50"
              >
                <span class="material-symbols-outlined text-lg">share</span>
              </button>
            </div>
          </div>
        </div>
        <!-- Hero Image -->
        <figure class="mb-stack-lg">
          <img
            class="w-full aspect-video object-cover rounded-lg"
            data-alt="futuristic representation of artificial intelligence neural networks glowing in deep blue and red digital space"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZI07zpKx2C8_wzhnWgcOW4HOJmfJj6Om9JTI56zUN6To4tlJI0f8XWpZfzmy7cjPyh2o8Zx-_q06MMSL0VgeTn4ZaVta8bUZKN04VN820plF3KtNRuv3PTK4ZucqdXjVvEf3ImE3MgCnh34302pUPvku89_Dtlvm6n4SWs-JPFJk9uBTEx0Ynzkoyaq8XAuugaEbydY9znQFFB2QEd_oDxPoq4wM3TFBH00aM6I2BchxfhnahzlSoLFCoeH_QhopvWmli6w5XAOM"
          />
          <figcaption class="text-xs text-gray-500 mt-2 italic text-center">
            Teknologi AI Generatif kini merambah ke sistem otomasi industri
            manufaktur global. (Foto: Istimewa)
          </figcaption>
        </figure>
        <!-- Article Body -->
        <div
          class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed space-y-6"
        >
          <p>
            <span class="text-5xl font-bold float-left mr-3 mt-1 text-primary"
              >D</span
            >unia saat ini tengah menyaksikan lompatan kuantum dalam evolusi
            teknologi kecerdasan buatan (Artificial Intelligence/AI). Tidak lagi
            terbatas pada asisten virtual sederhana, AI kini telah
            bertransformasi menjadi tulang punggung operasional di berbagai
            sektor industri vital, mulai dari kesehatan hingga keuangan global.
          </p>
          <p>
            Dalam laporan terbaru yang dirilis oleh konsorsium teknologi
            internasional, penggunaan model bahasa besar (LLM) dan AI multimodal
            telah meningkatkan efisiensi produksi hingga 40% di beberapa pabrik
            manufaktur di Asia dan Eropa. Integrasi ini memungkinkan sistem
            untuk memprediksi kerusakan mesin sebelum terjadi, menghemat jutaan
            dolar dalam biaya pemeliharaan.
          </p>
          <div
            class="bg-primary-fixed p-6 border-l-4 border-primary my-8 italic"
          >
            "Kita tidak lagi berbicara tentang masa depan, kita berbicara
            tentang realitas saat ini di mana kecerdasan buatan menentukan
            kecepatan inovasi sebuah bangsa." — Dr. Hermawan, Pakar Digital.
          </div>
          <p>
            Di sektor medis, AI telah menunjukkan kemampuan luar biasa dalam
            mendeteksi anomali pada pemindaian radiologi dengan tingkat akurasi
            yang melampaui kemampuan manusia rata-rata. Hal ini memberikan
            harapan baru bagi penanganan dini penyakit-penyakit kritis seperti
            kanker dan gangguan kardiovaskular.
          </p>
          <h3 class="font-headline-md text-headline-md text-primary mt-8">
            Tantangan Etika dan Tenaga Kerja
          </h3>
          <p>
            Namun, perkembangan pesat ini bukannya tanpa tantangan. Kekhawatiran
            mengenai disrupsi lapangan kerja terus menjadi topik hangat di meja
            perundingan kebijakan pemerintah. Di Indonesia, transformasi digital
            ini menuntut percepatan peningkatan keterampilan (upskilling) bagi
            jutaan tenaga kerja agar tetap relevan di era otomatisasi.
          </p>
          <p>
            Pemerintah melalui kementerian terkait telah merancang peta jalan
            'AI Nasional 2030' yang bertujuan untuk memastikan bahwa adopsi
            teknologi ini tetap berpusat pada kesejahteraan manusia dan
            kedaulatan data nasional.
          </p>
        </div>
        <!-- Tags -->
        <div
          class="mt-stack-lg pt-6 border-t border-gray-100 flex flex-wrap gap-2"
        >
          <span
            class="px-3 py-1 bg-gray-100 text-xs font-semibold text-gray-600 rounded-full hover:bg-red-50 hover:text-red-600 cursor-pointer transition-colors"
            >#ArtificialIntelligence</span
          >
          <span
            class="px-3 py-1 bg-gray-100 text-xs font-semibold text-gray-600 rounded-full hover:bg-red-50 hover:text-red-600 cursor-pointer transition-colors"
            >#TeknologiDigital</span
          >
          <span
            class="px-3 py-1 bg-gray-100 text-xs font-semibold text-gray-600 rounded-full hover:bg-red-50 hover:text-red-600 cursor-pointer transition-colors"
            >#Industri4.0</span
          >
          <span
            class="px-3 py-1 bg-gray-100 text-xs font-semibold text-gray-600 rounded-full hover:bg-red-50 hover:text-red-600 cursor-pointer transition-colors"
            >#EkonomiGlobal</span
          >
        </div>
      </article>
      <!-- Sidebar Column -->
      <aside class="lg:col-span-4 space-y-stack-lg">
        <!-- Ad Block -->
        <div
          class="bg-surface-container-high border-2 border-dashed border-outline-variant p-stack-md text-center rounded-lg"
        >
          <p class="text-label-caps text-on-tertiary-container mb-4">
            PAPAN IKLAN
          </p>
          <div
            class="bg-gray-300 w-full aspect-[4/5] flex items-center justify-center rounded overflow-hidden"
          >
            <img
              class="w-full h-full object-cover"
              data-alt="minimalist commercial advertisement for a modern smartphone with sleek design and glowing screen on a white background"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGUe4YCsRGvA7jtYvI6FzMS74uq0AtZxGmRM2ZVA9RymwwxTBKCW8TClyu6Dh95dCf3DM1jNyyF_q-ncKP2zDesOSmBPGhhv7znECMFRjx2KI70eHwtNt1vDQDo6jVGlMym1ye4l5dF3iI6He_ttwxoXse-vaMvjJKIsGac-o2tg8lGq9xHKB1e0LLMzWL4qTs_JfrrY07VzrDS_u7tXQ0WHvTHdIeJPhH4Tef3FIF80nmlAi_d0Pss8TKJPhhJkQLDmHHEYTD49k"
            />
          </div>
        </div>
        <!-- Trending Section -->
        <div class="bg-white p-stack-md rounded-lg shadow-sm">
          <h3
            class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center"
          >
            <span class="w-1 h-6 bg-red-600 mr-3"></span>
            Berita Trending
          </h3>
          <div class="space-y-6">
            <!-- Trending Item 1 -->
            <div class="group cursor-pointer flex gap-4">
              <div
                class="flex-shrink-0 w-20 h-20 bg-slate-100 rounded overflow-hidden"
              >
                <img
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                  data-alt="close-up of stacked physical gold coins and banknotes representing financial growth and investment"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrAdyIw4y7xcfDOgM8cBsDyJUjeJgIi5aDAUs1gz6T-pv7Yr5Pr4O-pWRV5a0JBsXeFGt2FBXY4Ryn4M3SXHaLsJ5rdkaDkwTCmBMqzd0Qgl8WnFZu9TZ1zpMbTtuTt01hI-QYPinrErk9Gi5r5OkbJytoItGcATcWAmhaN1bQ-sc5ME7i-NutNEQPmCbvt41wN2bw04ZmU0xQKF-Xm7f9KWj5Iozr4w1cPrjwS2scJu90Qh64GAzxbRFoi-6QoBBkZnZTNtdR5zM"
                />
              </div>
              <div>
                <h4
                  class="text-sm font-bold leading-tight group-hover:text-red-600 transition-colors"
                >
                  Harga Emas Antam Melonjak Drastis Hari Ini, Tembus Rekor Baru.
                </h4>
                <p class="text-[10px] text-gray-400 mt-2 uppercase font-bold">
                  Ekonomi • 2 Jam Lalu
                </p>
              </div>
            </div>
            <!-- Trending Item 2 -->
            <div class="group cursor-pointer flex gap-4">
              <div
                class="flex-shrink-0 w-20 h-20 bg-slate-100 rounded overflow-hidden"
              >
                <img
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                  data-alt="colorful jerseys of different soccer national teams hanging on a rack in a modern sports store"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCVx5nxmDHpL2DBo66wg8FmVx8zYTNVydNjy372fliSIh2E91lfLVuV7kAEXmnFVpcgBEG76Tf7jwOg0KOZ3U0JvDwaBD5kmXJh_c-mv3Mk5lhUi_bJS6AO6CC7VuhhM4oJaFFFI2lFW9HssO_J3KsMBT-cg_8om1CFD7zwQC9D2k_wptnf_bhCQYt6L1kWdDcJNzIMo4_3kIRVZtWgbqhA-h5q67sOxpIvNRdW-pBNWW2-ZVzB2FE-_5ZjeDqVx9G_TEglmfyiUk4"
                />
              </div>
              <div>
                <h4
                  class="text-sm font-bold leading-tight group-hover:text-red-600 transition-colors"
                >
                  Persiapan Timnas Menjelang Kualifikasi Piala Dunia 2026.
                </h4>
                <p class="text-[10px] text-gray-400 mt-2 uppercase font-bold">
                  Olahraga • 4 Jam Lalu
                </p>
              </div>
            </div>
            <!-- Trending Item 3 -->
            <div class="group cursor-pointer flex gap-4">
              <div
                class="flex-shrink-0 w-20 h-20 bg-slate-100 rounded overflow-hidden"
              >
                <img
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                  data-alt="aerial view of a bustling city skyline at night with neon lights and heavy traffic flow"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBK7QsoKGrgCq1LcZWww7hIYbsWfJhnl7cDToaxjl90iTmCnJALRvlxHjYUF5V44cdXRCe89EZFu0hkmGGPjTSYsivRji9qaKEp0Zv4YxyTT5xGhvXJPfkA4JyxuCHIN06YeMo8ApQOOEcPUaozEVftaYqcAfbx3ARLvyLz9eD_qbg2Uv11PjrWep9dDJ8I02wlLgw4sjBI0_-vLR0YJyNzc-iGpT_jVvpIQ5YueT7Rk7k0U2okHfX-RnFieYhVk5EfX-wItb2HJHE"
                />
              </div>
              <div>
                <h4
                  class="text-sm font-bold leading-tight group-hover:text-red-600 transition-colors"
                >
                  Kebijakan Baru Transportasi Publik di Jakarta Mulai Berlaku.
                </h4>
                <p class="text-[10px] text-gray-400 mt-2 uppercase font-bold">
                  Nasional • 6 Jam Lalu
                </p>
              </div>
            </div>
          </div>
        </div>
        <!-- Newsletter Subscription -->
        <div class="bg-[#003399] p-stack-md rounded-lg text-white">
          <h4 class="font-bold text-lg mb-2">Langganan Berita</h4>
          <p class="text-xs text-blue-200 mb-4">
            Dapatkan rangkuman berita harian langsung di email Anda.
          </p>
          <div class="space-y-2">
            <input
              class="w-full bg-white/10 border-white/20 text-white placeholder-blue-300 focus:ring-red-500 focus:border-red-500 rounded px-3 py-2 text-sm"
              placeholder="Alamat Email"
              type="email"
            />
            <button
              class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded text-sm transition-colors"
            >
              DAFTAR SEKARANG
            </button>
          </div>
        </div>
      </aside>
    </main>
    <!-- Footer -->
    <footer class="bg-slate-900 border-t-8 border-[#003399] mt-section-gap">
      <div class="max-w-7xl mx-auto py-12 px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-stack-lg mb-12">
          <div class="md:col-span-2">
            <div class="text-2xl font-bold text-red-600 mb-6">K-BeriNews</div>
            <p class="text-slate-400 text-sm max-w-sm leading-relaxed">
              Media Terpercaya Bangsa. Menyajikan berita aktual, tajam, dan
              terpercaya dari seluruh penjuru nusantara dan dunia.
            </p>
          </div>
          <div>
            <h5 class="text-white font-bold mb-6">Navigasi</h5>
            <ul class="space-y-3 text-slate-400 text-sm">
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Tentang Kami</a
                >
              </li>
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Redaksi</a
                >
              </li>
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Karir</a
                >
              </li>
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Kontak</a
                >
              </li>
            </ul>
          </div>
          <div>
            <h5 class="text-white font-bold mb-6">Legal</h5>
            <ul class="space-y-3 text-slate-400 text-sm">
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Pedoman Media Siber</a
                >
              </li>
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Privacy Policy</a
                >
              </li>
              <li>
                <a class="hover:text-red-500 transition-colors" href="#"
                  >Disclaimer</a
                >
              </li>
            </ul>
          </div>
        </div>
        <div
          class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-slate-500 text-xs gap-4"
        >
          <p>© 2024 K-BeriNews. Media Terpercaya Bangsa.</p>
          <div class="flex space-x-6">
            <a class="hover:text-white transition-colors" href="#">Twitter</a>
            <a class="hover:text-white transition-colors" href="#">Instagram</a>
            <a class="hover:text-white transition-colors" href="#">Facebook</a>
            <a class="hover:text-white transition-colors" href="#">YouTube</a>
          </div>
        </div>
      </div>
    </footer>
  </body>
</html>
