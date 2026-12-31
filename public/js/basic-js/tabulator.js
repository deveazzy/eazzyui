/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 * @path      public/js/basic-js/tabulator.js
 *
 * Interaksi halaman Tabulator EazZy UI.
 * Seluruh data demo, formatter, dan inisialisasi tabel dipisah dalam class OOP.
 */

class TabulatorDataSource
{
  static DEPARTMENTS = [
    "Teknologi",
    "Keuangan",
    "Pemasaran",
    "Desain",
    "Operasional",
    "Sumber Daya Manusia",
  ];

  static CITIES = [
    "Jakarta",
    "Bandung",
    "Surabaya",
    "Yogyakarta",
    "Medan",
    "Semarang",
    "Palembang",
    "Makassar",
    "Denpasar",
    "Balikpapan",
    "Malang",
  ];

  static LEGACY_EMPLOYEES = [
    { id: 1, nama: "Budi Santoso", umur: 30, kota: "Jakarta", status: true },
    { id: 2, nama: "Siti Aminah", umur: 24, kota: "Bandung", status: false },
    { id: 3, nama: "Joko Susilo", umur: 35, kota: "Surabaya", status: true },
    { id: 4, nama: "Dewi Lestari", umur: 28, kota: "Yogyakarta", status: true },
    { id: 5, nama: "Rina Wijaya", umur: 42, kota: "Medan", status: false },
    { id: 6, nama: "Hadi Cahyono", umur: 29, kota: "Semarang", status: true },
    { id: 7, nama: "Nurul Hidayah", umur: 31, kota: "Palembang", status: false },
    { id: 8, nama: "Agus Salim", umur: 26, kota: "Makassar", status: true },
    { id: 9, nama: "Fitriani", umur: 33, kota: "Denpasar", status: true },
    { id: 10, nama: "Rio Pratama", umur: 27, kota: "Balikpapan", status: false },
  ];

  static EMPLOYEES = [
    { id: 1, nama: "Budi Santoso", departemen: "Teknologi", jabatan: "Frontend Developer", kota: "Jakarta", umur: 30, gaji: 9500000, status: true, bergabung: "2022-03-14" },
    { id: 2, nama: "Siti Aminah", departemen: "Keuangan", jabatan: "Akuntan", kota: "Bandung", umur: 24, gaji: 7200000, status: false, bergabung: "2023-07-01" },
    { id: 3, nama: "Joko Susilo", departemen: "Teknologi", jabatan: "Backend Developer", kota: "Surabaya", umur: 35, gaji: 12500000, status: true, bergabung: "2020-01-20" },
    { id: 4, nama: "Dewi Lestari", departemen: "Desain", jabatan: "UI/UX Designer", kota: "Yogyakarta", umur: 28, gaji: 8800000, status: true, bergabung: "2022-11-05" },
    { id: 5, nama: "Rina Wijaya", departemen: "Pemasaran", jabatan: "Marketing Manager", kota: "Medan", umur: 42, gaji: 14000000, status: false, bergabung: "2018-06-12" },
    { id: 6, nama: "Hadi Cahyono", departemen: "Operasional", jabatan: "Supervisor", kota: "Semarang", umur: 29, gaji: 7800000, status: true, bergabung: "2023-02-18" },
    { id: 7, nama: "Nurul Hidayah", departemen: "Sumber Daya Manusia", jabatan: "HR Specialist", kota: "Palembang", umur: 31, gaji: 8200000, status: false, bergabung: "2021-09-27" },
    { id: 8, nama: "Agus Salim", departemen: "Teknologi", jabatan: "DevOps Engineer", kota: "Makassar", umur: 26, gaji: 11000000, status: true, bergabung: "2023-04-09" },
    { id: 9, nama: "Fitriani", departemen: "Keuangan", jabatan: "Analis Keuangan", kota: "Denpasar", umur: 33, gaji: 9600000, status: true, bergabung: "2021-12-15" },
    { id: 10, nama: "Rio Pratama", departemen: "Pemasaran", jabatan: "Content Strategist", kota: "Balikpapan", umur: 27, gaji: 7500000, status: false, bergabung: "2024-01-08" },
    { id: 11, nama: "Maya Sari", departemen: "Desain", jabatan: "Graphic Designer", kota: "Malang", umur: 25, gaji: 6800000, status: true, bergabung: "2024-02-19" },
    { id: 12, nama: "Fajar Nugroho", departemen: "Teknologi", jabatan: "QA Engineer", kota: "Jakarta", umur: 29, gaji: 8900000, status: true, bergabung: "2022-08-22" },
    { id: 13, nama: "Lestari Wulandari", departemen: "Sumber Daya Manusia", jabatan: "Recruiter", kota: "Bandung", umur: 34, gaji: 7900000, status: true, bergabung: "2020-05-30" },
    { id: 14, nama: "Hendra Gunawan", departemen: "Operasional", jabatan: "Admin Gudang", kota: "Surabaya", umur: 38, gaji: 6400000, status: false, bergabung: "2019-10-11" },
    { id: 15, nama: "Putri Handayani", departemen: "Keuangan", jabatan: "Bendahara", kota: "Yogyakarta", umur: 30, gaji: 8500000, status: true, bergabung: "2022-01-17" },
    { id: 16, nama: "Eko Prasetyo", departemen: "Teknologi", jabatan: "Mobile Developer", kota: "Medan", umur: 27, gaji: 10200000, status: true, bergabung: "2023-09-04" },
    { id: 17, nama: "Ayu Lestari", departemen: "Pemasaran", jabatan: "SEO Specialist", kota: "Semarang", umur: 26, gaji: 7000000, status: false, bergabung: "2024-03-12" },
    { id: 18, nama: "Rizky Ramadhan", departemen: "Teknologi", jabatan: "Data Analyst", kota: "Palembang", umur: 28, gaji: 9800000, status: true, bergabung: "2022-06-06" },
    { id: 19, nama: "Indah Permata", departemen: "Desain", jabatan: "Motion Designer", kota: "Makassar", umur: 29, gaji: 8600000, status: true, bergabung: "2023-11-21" },
    { id: 20, nama: "Bayu Aditya", departemen: "Operasional", jabatan: "Kurir Senior", kota: "Denpasar", umur: 36, gaji: 5900000, status: false, bergabung: "2018-09-03" },
    { id: 21, nama: "Sari Melati", departemen: "Sumber Daya Manusia", jabatan: "Payroll Staff", kota: "Balikpapan", umur: 31, gaji: 7300000, status: true, bergabung: "2021-04-26" },
    { id: 22, nama: "Dimas Anggara", departemen: "Teknologi", jabatan: "Security Engineer", kota: "Malang", umur: 32, gaji: 13200000, status: true, bergabung: "2020-08-14" },
    { id: 23, nama: "Nabila Zahra", departemen: "Pemasaran", jabatan: "Social Media Specialist", kota: "Jakarta", umur: 23, gaji: 6200000, status: false, bergabung: "2024-05-02" },
    { id: 24, nama: "Taufik Hidayat", departemen: "Keuangan", jabatan: "Auditor Internal", kota: "Bandung", umur: 40, gaji: 11800000, status: true, bergabung: "2017-11-19" },
  ];

  static PROJECTS = [
    { id: 1, proyek: "Redesain Situs Perusahaan", tim: "Teknologi", pemilik: "Budi Santoso", anggaran: 45000000, progres: 75, prioritas: "Mendesak", status: "Berjalan", tenggat: "2027-01-15" },
    { id: 2, proyek: "Aplikasi Kasir Mobile", tim: "Teknologi", pemilik: "Eko Prasetyo", anggaran: 60000000, progres: 45, prioritas: "Mendesak", status: "Berjalan", tenggat: "2027-02-28" },
    { id: 3, proyek: "Dashboard Analitik", tim: "Teknologi", pemilik: "Rizky Ramadhan", anggaran: 38000000, progres: 90, prioritas: "Normal", status: "Berjalan", tenggat: "2027-01-20" },
    { id: 4, proyek: "Kampanye Media Sosial", tim: "Pemasaran", pemilik: "Nabila Zahra", anggaran: 18000000, progres: 60, prioritas: "Normal", status: "Berjalan", tenggat: "2027-01-31" },
    { id: 5, proyek: "Rekrutmen Massal", tim: "Sumber Daya Manusia", pemilik: "Lestari Wulandari", anggaran: 12000000, progres: 30, prioritas: "Rendah", status: "Tertunda", tenggat: "2027-03-10" },
    { id: 6, proyek: "Migrasi Server Cloud", tim: "Teknologi", pemilik: "Agus Salim", anggaran: 72000000, progres: 85, prioritas: "Mendesak", status: "Berjalan", tenggat: "2027-01-05" },
    { id: 7, proyek: "Identitas Visual Baru", tim: "Desain", pemilik: "Dewi Lestari", anggaran: 22000000, progres: 100, prioritas: "Normal", status: "Selesai", tenggat: "2026-11-30" },
    { id: 8, proyek: "Audit Laporan Keuangan", tim: "Keuangan", pemilik: "Taufik Hidayat", anggaran: 15000000, progres: 40, prioritas: "Mendesak", status: "Berjalan", tenggat: "2027-02-14" },
    { id: 9, proyek: "Pelatihan Onboarding", tim: "Sumber Daya Manusia", pemilik: "Nurul Hidayah", anggaran: 9000000, progres: 55, prioritas: "Rendah", status: "Berjalan", tenggat: "2027-02-01" },
    { id: 10, proyek: "Optimasi SEO Produk", tim: "Pemasaran", pemilik: "Ayu Lestari", anggaran: 16000000, progres: 70, prioritas: "Normal", status: "Berjalan", tenggat: "2027-01-22" },
    { id: 11, proyek: "Aplikasi Internal HR", tim: "Teknologi", pemilik: "Fajar Nugroho", anggaran: 30000000, progres: 20, prioritas: "Rendah", status: "Tertunda", tenggat: "2027-04-18" },
    { id: 12, proyek: "Video Profil Perusahaan", tim: "Desain", pemilik: "Indah Permata", anggaran: 14000000, progres: 100, prioritas: "Normal", status: "Selesai", tenggat: "2026-12-10" },
  ];

  static PRODUCTS = [
    { id: 1, produk: "Kopi Arabika", kategori: "Minuman", stok: 120, harga: 85000, rating: 4.8 },
    { id: 2, produk: "Teh Hijau", kategori: "Minuman", stok: 85, harga: 45000, rating: 4.5 },
    { id: 3, produk: "Kopi Robusta", kategori: "Minuman", stok: 64, harga: 70000, rating: 4.6 },
    { id: 4, produk: "Cokelat Hitam", kategori: "Makanan Ringan", stok: 42, harga: 55000, rating: 4.7 },
    { id: 5, produk: "Keripik Singkong", kategori: "Makanan Ringan", stok: 150, harga: 25000, rating: 4.3 },
    { id: 6, produk: "Air Mineral", kategori: "Minuman", stok: 300, harga: 12000, rating: 4.4 },
    { id: 7, produk: "Roti Gandum", kategori: "Makanan Ringan", stok: 38, harga: 32000, rating: 4.2 },
    { id: 8, produk: "Selai Kacang", kategori: "Bahan Pokok", stok: 76, harga: 48000, rating: 4.5 },
    { id: 9, produk: "Minyak Zaitun", kategori: "Bahan Pokok", stok: 29, harga: 125000, rating: 4.9 },
    { id: 10, produk: "Madu Hutan", kategori: "Kesehatan", stok: 51, harga: 150000, rating: 4.8 },
    { id: 11, produk: "Biskuit Oat", kategori: "Makanan Ringan", stok: 94, harga: 38000, rating: 4.1 },
    { id: 12, produk: "Susu Almond", kategori: "Minuman", stok: 57, harga: 95000, rating: 4.6 },
  ];

  static TREE = [
    {
      id: 1,
      unit: "Divisi Teknologi",
      pimpinan: "Budi Santoso",
      anggota: 12,
      status: true,
      _children: [
        {
          id: 11,
          unit: "Tim Frontend",
          pimpinan: "Budi Santoso",
          anggota: 4,
          status: true,
          _children: [
            { id: 111, unit: "Portal Pelanggan", pimpinan: "Budi Santoso", anggota: 2, status: true },
            { id: 112, unit: "Dasbor Internal", pimpinan: "Maya Sari", anggota: 2, status: true },
          ],
        },
        {
          id: 12,
          unit: "Tim Backend",
          pimpinan: "Joko Susilo",
          anggota: 5,
          status: true,
          _children: [
            { id: 121, unit: "API Layanan", pimpinan: "Joko Susilo", anggota: 3, status: true },
            { id: 122, unit: "Basis Data", pimpinan: "Dimas Anggara", anggota: 2, status: true },
          ],
        },
        {
          id: 13,
          unit: "Tim Infrastruktur",
          pimpinan: "Agus Salim",
          anggota: 3,
          status: true,
          _children: [
            { id: 131, unit: "Cloud & Server", pimpinan: "Agus Salim", anggota: 2, status: true },
            { id: 132, unit: "Keamanan", pimpinan: "Dimas Anggara", anggota: 1, status: true },
          ],
        },
      ],
    },
    {
      id: 2,
      unit: "Divisi Pemasaran",
      pimpinan: "Rina Wijaya",
      anggota: 8,
      status: true,
      _children: [
        {
          id: 21,
          unit: "Tim Konten",
          pimpinan: "Rio Pratama",
          anggota: 3,
          status: true,
          _children: [
            { id: 211, unit: "Media Sosial", pimpinan: "Nabila Zahra", anggota: 2, status: true },
            { id: 212, unit: "SEO", pimpinan: "Ayu Lestari", anggota: 1, status: true },
          ],
        },
        {
          id: 22,
          unit: "Tim Iklan Digital",
          pimpinan: "Ayu Lestari",
          anggota: 2,
          status: false,
          _children: [
            { id: 221, unit: "Kampanye Produk", pimpinan: "Rio Pratama", anggota: 2, status: false },
          ],
        },
      ],
    },
    {
      id: 3,
      unit: "Divisi Keuangan",
      pimpinan: "Fitriani",
      anggota: 6,
      status: true,
      _children: [
        {
          id: 31,
          unit: "Tim Akuntansi",
          pimpinan: "Siti Aminah",
          anggota: 3,
          status: true,
          _children: [
            { id: 311, unit: "Laporan Bulanan", pimpinan: "Siti Aminah", anggota: 2, status: true },
            { id: 312, unit: "Rekonsiliasi", pimpinan: "Putri Handayani", anggota: 1, status: true },
          ],
        },
        {
          id: 32,
          unit: "Tim Audit",
          pimpinan: "Taufik Hidayat",
          anggota: 3,
          status: true,
          _children: [
            { id: 321, unit: "Audit Internal", pimpinan: "Taufik Hidayat", anggota: 2, status: true },
          ],
        },
      ],
    },
  ];

  static LANGS = {
    en: {
      groups: { item: "item", items: "items" },
      columns: {},
      data: { loading: "Loading", error: "Error" },
      pagination: {
        page_size: "Page Size",
        page_title: "Show Page",
        first: "First",
        first_title: "First Page",
        last: "Last",
        last_title: "Last Page",
        prev: "Prev",
        prev_title: "Prev Page",
        next: "Next",
        next_title: "Next Page",
        all: "All",
        counter: { showing: "Showing", of: "of", rows: "rows", pages: "pages" },
      },
      headerFilters: { default: "filter column...", columns: {} },
    },
    id: {
      groups: { item: "item", items: "item" },
      columns: {},
      data: { loading: "Memuat", error: "Galat" },
      pagination: {
        page_size: "Ukuran Halaman",
        page_title: "Tampilkan Halaman",
        first: "Awal",
        first_title: "Halaman Pertama",
        last: "Akhir",
        last_title: "Halaman Terakhir",
        prev: "Sebelumnya",
        prev_title: "Halaman Sebelumnya",
        next: "Berikutnya",
        next_title: "Halaman Berikutnya",
        all: "Semua",
        counter: { showing: "Menampilkan", of: "dari", rows: "baris", pages: "halaman" },
      },
      headerFilters: { default: "filter kolom...", columns: {} },
    },
  };

  static clone(value)
  {
    return JSON.parse(JSON.stringify(value));
  }

  static langs()
  {
    return this.clone(this.LANGS);
  }

  static legacy()
  {
    return this.clone(this.LEGACY_EMPLOYEES);
  }

  static employees()
  {
    return this.clone(this.EMPLOYEES);
  }

  static projects()
  {
    return this.clone(this.PROJECTS);
  }

  static products()
  {
    return this.clone(this.PRODUCTS);
  }

  static tree()
  {
    return this.clone(this.TREE);
  }
}

class TabulatorFormatters
{
  static escape(value)
  {
    const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
    return String(value ?? "").replace(/[&<>"']/g, (char) => map[char]);
  }

  static avatarName(cell)
  {
    const name = String(cell.getValue() ?? "");
    const initials = name
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((part) => part.charAt(0))
      .join("")
      .toUpperCase() || "?";

    return `<span class="ez-tabulator-person"><span class="ez-tabulator-avatar" aria-hidden="true">${this.escape(initials)}</span><span class="ez-tabulator-person-name">${this.escape(name)}</span></span>`;
  }

  static progress(cell)
  {
    const value = Math.max(0, Math.min(100, Number(cell.getValue()) || 0));
    const state = value >= 70 ? "is-high" : value >= 40 ? "is-mid" : "is-low";
    return `<div class="ez-tabulator-progress ${state}" title="${value}%"><span class="ez-tabulator-progress-track"><span class="ez-tabulator-progress-bar" style="width:${value}%"></span></span><span class="ez-tabulator-progress-label">${value}%</span></div>`;
  }

  static priorityBadge(cell)
  {
    const value = String(cell.getValue() ?? "");
    const classes = { Mendesak: "is-danger", Normal: "is-info", Rendah: "is-neutral" };
    return `<span class="ez-tabulator-badge ${classes[value] || "is-neutral"}">${this.escape(value)}</span>`;
  }

  static statusBadge(cell)
  {
    const value = String(cell.getValue() ?? "");
    const classes = { Berjalan: "is-success", Selesai: "is-info", Tertunda: "is-warning" };
    return `<span class="ez-tabulator-badge ${classes[value] || "is-neutral"}">${this.escape(value)}</span>`;
  }

  static statusTextBadge(cell)
  {
    const active = Boolean(cell.getValue());
    return `<span class="ez-tabulator-badge ${active ? "is-success" : "is-neutral"}">${active ? "Aktif" : "Nonaktif"}</span>`;
  }

  static rating(cell)
  {
    const value = Number(cell.getValue()) || 0;
    return `<span class="ez-tabulator-rating">${value.toFixed(1)} / 5</span>`;
  }

  static moneyFormatterParams()
  {
    return { symbol: "Rp ", precision: 0, thousand: ".", decimal: "," };
  }
}

class ToastStack
{
  constructor(root)
  {
    this.root = root;
    this.region = null;
  }

  init()
  {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-tabulator-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-tabulator-toast";
    if (type === "success") toast.classList.add("is-success");
    if (type === "error") toast.classList.add("is-error");
    toast.textContent = message;
    this.region.appendChild(toast);

    window.setTimeout(() => {
      toast.classList.add("is-leaving");
      window.setTimeout(() => toast.remove(), 220);
    }, 3000);
  }
}

class TabulatorPageController
{
  constructor()
  {
    this.root = document.querySelector(".ez-tabulator");
    this.toast = new ToastStack(this.root);
    this.tables = [];
    this.copyButtons = [];
    this.tocLinks = [];
    this.sectionMap = new Map();
    this.iconTimer = null;
  }

  init()
  {
    if (!this.root) return;

    this.toast.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-tabulator-copy-btn[data-copy-target]"));
    this.tocLinks = Array.from(document.querySelectorAll(".ez-tabulator-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });

    this.bindCopyButtons();
    this.bindScrollSpy();
    this.bindGlobalEvents();
    this.updateThemeStatus();

    window.tabulatorController = this;
    this.whenTabulatorReady(() => this.initAllTables());
  }

  whenTabulatorReady(callback)
  {
    if (window.Tabulator) {
      callback();
      return;
    }

    let tries = 0;
    const timer = window.setInterval(() => {
      tries += 1;
      if (window.Tabulator) {
        window.clearInterval(timer);
        callback();
      } else if (tries > 60) {
        window.clearInterval(timer);
      }
    }, 50);
  }

  currentLocale()
  {
    return document.documentElement.getAttribute("lang") === "en" ? "en" : "id";
  }

  createTable(selector, options)
  {
    const table = new window.Tabulator(selector, {
      langs: TabulatorDataSource.langs(),
      locale: this.currentLocale(),
      ...options,
    });
    this.tables.push(table);
    table.on("renderComplete", () => this.scheduleIconRefresh());
    return table;
  }

  destroyTable(table)
  {
    if (!table) return;
    this.tables = this.tables.filter((item) => item !== table);
    try {
      table.destroy();
    } catch (error) {
      // tabel mungkin belum selesai dibangun
    }
  }

  initAllTables()
  {
    this.initBasicTable();
    this.initFilterTable();
    this.initPaginationTable();
    this.initSelectionTable();
    this.initGroupTable();
    this.initEditableTable();
    this.initFormatterTable();
    this.initTreeTable();
    this.initLayoutTable();
    this.initExportTable();
    this.initThemeTable();
    this.scheduleIconRefresh();
  }

  initBasicTable()
  {
    const table = this.createTable("#my-data-table", {
      height: "311px",
      data: TabulatorDataSource.legacy(),
      layout: "fitColumns",
      columns: [
        { title: "ID", field: "id", width: 60 },
        { title: "Nama Lengkap", field: "nama", minWidth: 150, editor: "input" },
        { title: "Umur", field: "umur", width: 80, hozAlign: "center", sorter: "number" },
        { title: "Kota", field: "kota", minWidth: 100, editor: "input" },
        {
          title: "Status",
          field: "status",
          width: 120,
          hozAlign: "center",
          formatter: "tickCross",
          sorter: "boolean",
          formatterParams: {
            allowEmpty: true,
            allowTruthy: true,
            allowFalsy: true,
            tickElement:
              "<i data-lucide='check-circle' class='text-green-500 w-5 h-5'></i>",
            crossElement:
              "<i data-lucide='x-circle' class='text-red-500 w-5 h-5'></i>",
          },
        },
      ],
    });

    table.on("renderComplete", () => this.scheduleIconRefresh());
  }

  initFilterTable()
  {
    const search = document.getElementById("filter-search");
    const count = document.getElementById("filter-count");
    const reset = document.getElementById("filter-reset");
    const statusButtons = Array.from(document.querySelectorAll("[data-filter-status]"));
    let status = "all";

    const departmentValues = {};
    TabulatorDataSource.DEPARTMENTS.forEach((item) => {
      departmentValues[item] = item;
    });

    const cityValues = {};
    TabulatorDataSource.CITIES.forEach((item) => {
      cityValues[item] = item;
    });

    const table = this.createTable("#filter-table", {
      height: "360px",
      data: TabulatorDataSource.employees(),
      layout: "fitColumns",
      initialSort: [{ column: "nama", dir: "asc" }],
      columns: [
        { title: "ID", field: "id", width: 64, hozAlign: "center" },
        { title: "Nama", field: "nama", minWidth: 160, headerFilter: "input" },
        {
          title: "Departemen",
          field: "departemen",
          minWidth: 140,
          headerFilter: "list",
          headerFilterParams: { values: departmentValues, clearable: true },
        },
        { title: "Jabatan", field: "jabatan", minWidth: 160, headerFilter: "input" },
        {
          title: "Kota",
          field: "kota",
          minWidth: 120,
          headerFilter: "list",
          headerFilterParams: { values: cityValues, clearable: true },
        },
        { title: "Umur", field: "umur", width: 84, hozAlign: "center", headerFilter: "input" },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 130,
          hozAlign: "right",
          sorter: "number",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
        {
          title: "Status",
          field: "status",
          width: 104,
          hozAlign: "center",
          sorter: "boolean",
          formatter: TabulatorFormatters.statusTextBadge.bind(TabulatorFormatters),
          headerFilter: "list",
          headerFilterParams: { values: { true: "Aktif", false: "Nonaktif" }, clearable: true },
          headerFilterFunc: (headerValue, rowValue) => {
            if (headerValue === "" || headerValue === null || headerValue === undefined) return true;
            return String(Boolean(rowValue)) === String(headerValue);
          },
        },
      ],
    });

    const applyFilters = () => {
      const query = (search?.value || "").trim().toLowerCase();
      table.setFilter((data) => {
        const matchesQuery =
          !query ||
          [data.nama, data.jabatan, data.departemen, data.kota].some((value) =>
            String(value).toLowerCase().includes(query)
          );
        const matchesStatus = status === "all" || String(Boolean(data.status)) === status;
        return matchesQuery && matchesStatus;
      });
    };

    table.on("dataFiltered", (filters, rows) => {
      if (count) count.textContent = rows.length;
    });

    if (search) {
      search.addEventListener("input", applyFilters);
    }

    statusButtons.forEach((button) => {
      button.addEventListener("click", () => {
        status = button.dataset.filterStatus || "all";
        statusButtons.forEach((item) => {
          const active = item === button;
          item.classList.toggle("is-active", active);
          item.setAttribute("aria-pressed", String(active));
        });
        applyFilters();
      });
    });

    reset?.addEventListener("click", () => {
      if (search) search.value = "";
      status = "all";
      statusButtons.forEach((item) => {
        const active = item.dataset.filterStatus === "all";
        item.classList.toggle("is-active", active);
        item.setAttribute("aria-pressed", String(active));
      });
      if (typeof table.clearHeaderFilter === "function") table.clearHeaderFilter();
      table.clearFilter();
      applyFilters();
      if (count) count.textContent = TabulatorDataSource.EMPLOYEES.length;
    });
  }

  initPaginationTable()
  {
    const pageLabel = document.getElementById("pagination-page");
    const totalLabel = document.getElementById("pagination-total");
    const firstButton = document.getElementById("pagination-first");
    const prevButton = document.getElementById("pagination-prev");
    const nextButton = document.getElementById("pagination-next");
    const lastButton = document.getElementById("pagination-last");

    const table = this.createTable("#pagination-table", {
      data: TabulatorDataSource.employees(),
      layout: "fitColumns",
      pagination: true,
      paginationMode: "local",
      paginationSize: 5,
      paginationSizeSelector: [5, 10, 20],
      paginationCounter: "rows",
      initialSort: [{ column: "nama", dir: "asc" }],
      columns: [
        { title: "ID", field: "id", width: 64, hozAlign: "center" },
        { title: "Nama", field: "nama", minWidth: 170 },
        { title: "Departemen", field: "departemen", minWidth: 140 },
        { title: "Kota", field: "kota", minWidth: 120 },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 130,
          hozAlign: "right",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
      ],
    });

    const updateControls = () => {
      if (typeof table.getPage !== "function") return;
      const page = Number(table.getPage()) || 1;
      const max = Number(table.getPageMax ? table.getPageMax() : 1) || 1;
      if (pageLabel) pageLabel.textContent = page;
      if (totalLabel) totalLabel.textContent = max;
      [firstButton, prevButton].forEach((button) => {
        if (button) button.disabled = page <= 1;
      });
      [nextButton, lastButton].forEach((button) => {
        if (button) button.disabled = page >= max;
      });
    };

    table.on("tableBuilt", updateControls);
    table.on("pageLoaded", updateControls);
    table.on("renderComplete", updateControls);

    firstButton?.addEventListener("click", () => table.setPage(1));
    prevButton?.addEventListener("click", () => {
      const page = Number(table.getPage()) || 1;
      if (page > 1) table.setPage(page - 1);
    });
    nextButton?.addEventListener("click", () => {
      const page = Number(table.getPage()) || 1;
      const max = Number(table.getPageMax ? table.getPageMax() : 1) || 1;
      if (page < max) table.setPage(page + 1);
    });
    lastButton?.addEventListener("click", () => {
      const max = Number(table.getPageMax ? table.getPageMax() : 1) || 1;
      table.setPage(max);
    });
  }

  initSelectionTable()
  {
    const countLabel = document.getElementById("selection-count");
    const selectAllButton = document.getElementById("selection-select-all");
    const clearButton = document.getElementById("selection-clear");
    const deleteButton = document.getElementById("selection-delete");

    const table = this.createTable("#selection-table", {
      height: "360px",
      data: TabulatorDataSource.employees().slice(0, 10),
      layout: "fitColumns",
      selectableRows: true,
      columns: [
        {
          formatter: "rowSelection",
          titleFormatter: "rowSelection",
          hozAlign: "center",
          headerSort: false,
          width: 44,
        },
        { title: "ID", field: "id", width: 64, hozAlign: "center" },
        { title: "Nama", field: "nama", minWidth: 170 },
        { title: "Departemen", field: "departemen", minWidth: 140 },
        { title: "Kota", field: "kota", minWidth: 120 },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 130,
          hozAlign: "right",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
      ],
    });

    const updateSelectionUi = (rows) => {
      const count = rows.length;
      if (countLabel) countLabel.textContent = count;
      if (deleteButton) deleteButton.disabled = count === 0;
      this.scheduleIconRefresh();
    };

    table.on("rowSelectionChanged", (data, rows) => updateSelectionUi(rows));
    table.on("tableBuilt", () => {
      if (table.getSelectedRows) updateSelectionUi(table.getSelectedRows());
    });

    selectAllButton?.addEventListener("click", () => {
      const ids = table.getRows().map((row) => row.getData().id);
      table.selectRow(ids);
    });

    clearButton?.addEventListener("click", () => {
      table.deselectRow();
    });

    deleteButton?.addEventListener("click", () => {
      const selected = table.getSelectedRows();
      if (!selected.length) return;
      const total = selected.length;
      selected.forEach((row) => row.delete());
      this.toast.show(`${total} baris dihapus.`, "success");
      updateSelectionUi([]);
    });
  }

  initGroupTable()
  {
    const fieldSelect = document.getElementById("group-field");
    const openCheckbox = document.getElementById("group-open");

    const table = this.createTable("#group-table", {
      height: "400px",
      data: TabulatorDataSource.employees(),
      layout: "fitColumns",
      groupBy: "departemen",
      groupStartOpen: true,
      groupHeader: (value, count) => {
        const label = typeof value === "boolean" ? (value ? "Aktif" : "Nonaktif") : String(value);
        return `<span class="ez-tabulator-group-title">${TabulatorFormatters.escape(label)}</span><span class="ez-tabulator-group-count">${count} <span>anggota</span></span>`;
      },
      columns: [
        { title: "Nama", field: "nama", minWidth: 170 },
        { title: "Jabatan", field: "jabatan", minWidth: 170 },
        { title: "Kota", field: "kota", minWidth: 120 },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 130,
          hozAlign: "right",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
      ],
    });

    const setGroupsOpen = (open) => {
      let guard = 0;
      while (guard < 100) {
        const target = table.getGroups().find((group) => group.isVisible() !== open);
        if (!target) break;
        if (open) target.show(); else target.hide();
        guard += 1;
      }
    };

    fieldSelect?.addEventListener("change", () => {
      table.setGroupBy(fieldSelect.value);
      if (openCheckbox && !openCheckbox.checked) setGroupsOpen(false);
    });

    openCheckbox?.addEventListener("change", () => {
      setGroupsOpen(openCheckbox.checked);
    });
  }

  initEditableTable()
  {
    const form = document.getElementById("edit-form");
    const resetButton = document.getElementById("edit-reset");
    const countLabel = document.getElementById("edit-count");

    const initialData = () => TabulatorDataSource.employees().slice(0, 10);

    const table = this.createTable("#edit-table", {
      height: "340px",
      data: initialData(),
      layout: "fitColumns",
      columns: [
        { title: "ID", field: "id", width: 60, hozAlign: "center" },
        {
          title: "Nama",
          field: "nama",
          minWidth: 150,
          editor: "input",
          validator: ["required", "minLength:2"],
        },
        {
          title: "Departemen",
          field: "departemen",
          minWidth: 130,
          editor: "list",
          editorParams: { values: TabulatorDataSource.DEPARTMENTS },
        },
        {
          title: "Jabatan",
          field: "jabatan",
          minWidth: 150,
          editor: "input",
          validator: "required",
        },
        { title: "Kota", field: "kota", minWidth: 110, editor: "input" },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 120,
          hozAlign: "right",
          editor: "number",
          validator: ["required", "min:0"],
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
        {
          title: "Status",
          field: "status",
          width: 84,
          hozAlign: "center",
          formatter: "tickCross",
          editor: true,
          sorter: "boolean",
        },
        {
          title: "Aksi",
          field: "aksi",
          width: 70,
          hozAlign: "center",
          headerSort: false,
          formatter: () =>
            `<button type="button" class="ez-tabulator-icon-btn" data-row-delete aria-label="Hapus baris" title="Hapus baris"><i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i></button>`,
          cellClick: (event, cell) => {
            if (!event.target.closest("[data-row-delete]")) return;
            const row = cell.getRow();
            const nama = row.getData().nama || "";
            row.delete();
            this.toast.show(`Baris "${nama}" dihapus.`, "info");
          },
        },
      ],
    });

    const updateCount = () => {
      if (countLabel) countLabel.textContent = table.getRows().length;
      this.scheduleIconRefresh();
    };

    table.on("tableBuilt", updateCount);
    table.on("renderComplete", updateCount);
    table.on("rowAdded", updateCount);
    table.on("rowDeleted", updateCount);
    table.on("dataProcessed", updateCount);
    table.on("cellEdited", (cell) => {
      const field = cell.getField();
      if (field !== "aksi") this.toast.show("Sel diperbarui.", "success");
    });
    table.on("validationFailed", () => {
      this.toast.show("Nilai sel tidak valid.", "error");
    });

    form?.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const nama = document.getElementById("edit-name")?.value.trim() || "";
      if (nama.length < 2) {
        this.toast.show("Nama minimal 2 karakter.", "error");
        return;
      }

      const rows = table.getData();
      const maxId = rows.reduce((max, row) => Math.max(max, Number(row.id) || 0), 0);
      const newRow = {
        id: maxId + 1,
        nama,
        departemen: document.getElementById("edit-dept")?.value || "Teknologi",
        jabatan: document.getElementById("edit-role")?.value.trim() || "",
        kota: document.getElementById("edit-city")?.value.trim() || "",
        gaji: Number(document.getElementById("edit-salary")?.value || 0),
        status: document.getElementById("edit-status")?.value === "true",
      };

      table.addRow(newRow, false);
      this.toast.show(`Baris "${nama}" ditambahkan.`, "success");
      form.reset();
      document.getElementById("edit-name")?.focus();
    });

    const resetData = () => {
      table.replaceData(initialData());
      this.toast.show("Data tabel dikembalikan ke kondisi awal.", "info");
    };

    resetButton?.addEventListener("click", resetData);
  }

  initFormatterTable()
  {
    const table = this.createTable("#formatter-table", {
      height: "400px",
      data: TabulatorDataSource.projects(),
      layout: "fitColumns",
      initialSort: [{ column: "progres", dir: "desc" }],
      columns: [
        { title: "Proyek", field: "proyek", minWidth: 190 },
        {
          title: "Pemilik",
          field: "pemilik",
          minWidth: 160,
          formatter: TabulatorFormatters.avatarName.bind(TabulatorFormatters),
        },
        {
          title: "Anggaran",
          field: "anggaran",
          minWidth: 120,
          hozAlign: "right",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
        {
          title: "Progres",
          field: "progres",
          minWidth: 150,
          formatter: TabulatorFormatters.progress.bind(TabulatorFormatters),
          sorter: "number",
        },
        {
          title: "Prioritas",
          field: "prioritas",
          width: 112,
          hozAlign: "center",
          formatter: TabulatorFormatters.priorityBadge.bind(TabulatorFormatters),
        },
        {
          title: "Status",
          field: "status",
          width: 112,
          hozAlign: "center",
          formatter: TabulatorFormatters.statusBadge.bind(TabulatorFormatters),
        },
        {
          title: "Tenggat",
          field: "tenggat",
          width: 118,
          hozAlign: "center",
          formatter: "datetime",
          formatterParams: { inputFormat: "yyyy-MM-dd", outputFormat: "dd/MM/yyyy" },
        },
      ],
    });

    table.on("renderComplete", () => this.scheduleIconRefresh());
  }

  initTreeTable()
  {
    const expandButton = document.getElementById("tree-expand-all");
    const collapseButton = document.getElementById("tree-collapse-all");

    const table = this.createTable("#tree-table", {
      height: "420px",
      data: TabulatorDataSource.tree(),
      layout: "fitColumns",
      dataTree: true,
      dataTreeChildField: "_children",
      dataTreeStartExpanded: true,
      columns: [
        { title: "Unit", field: "unit", minWidth: 240 },
        { title: "Pimpinan", field: "pimpinan", minWidth: 160 },
        { title: "Anggota", field: "anggota", width: 100, hozAlign: "center" },
        {
          title: "Status",
          field: "status",
          width: 90,
          hozAlign: "center",
          formatter: "tickCross",
          sorter: "boolean",
        },
      ],
    });

    const walkRows = (rows, action) => {
      rows.forEach((row) => {
        action(row);
        const children = typeof row.getTreeChildren === "function" ? row.getTreeChildren() : [];
        if (children && children.length) walkRows(children, action);
      });
    };

    expandButton?.addEventListener("click", () => {
      walkRows(table.getRows(), (row) => {
        if (typeof row.treeExpand === "function") row.treeExpand();
      });
    });

    collapseButton?.addEventListener("click", () => {
      walkRows(table.getRows(), (row) => {
        if (typeof row.treeCollapse === "function") row.treeCollapse();
      });
    });
  }

  initLayoutTable()
  {
    const layoutSelect = document.getElementById("layout-select");
    const toggles = Array.from(document.querySelectorAll("[data-column-toggle]"));
    const hiddenColumns = new Set();
    let table = null;

    const columns = () => [
      { title: "Produk", field: "produk", minWidth: 170 },
      { title: "Kategori", field: "kategori", minWidth: 130 },
      { title: "Stok", field: "stok", width: 90, hozAlign: "center" },
      {
        title: "Harga",
        field: "harga",
        minWidth: 120,
        hozAlign: "right",
        formatter: "money",
        formatterParams: TabulatorFormatters.moneyFormatterParams(),
      },
      {
        title: "Rating",
        field: "rating",
        width: 100,
        hozAlign: "center",
        formatter: TabulatorFormatters.rating.bind(TabulatorFormatters),
      },
    ];

    const buildTable = () => {
      const layout = layoutSelect?.value || "fitColumns";
      if (table) this.destroyTable(table);

      table = this.createTable("#layout-table", {
        height: "360px",
        data: TabulatorDataSource.products(),
        layout,
        movableColumns: true,
        resizableColumns: true,
        columns: columns(),
      });

      table.on("tableBuilt", () => {
        hiddenColumns.forEach((field) => {
          try {
            table.hideColumn(field);
          } catch (error) {
            // kolom mungkin belum tersedia
          }
        });
      });
    };

    buildTable();

    layoutSelect?.addEventListener("change", buildTable);

    toggles.forEach((checkbox) => {
      checkbox.addEventListener("change", () => {
        const field = checkbox.dataset.columnToggle;
        if (!field || !table) return;
        if (checkbox.checked) {
          hiddenColumns.delete(field);
          table.showColumn(field);
        } else {
          hiddenColumns.add(field);
          table.hideColumn(field);
        }
      });
    });
  }

  initExportTable()
  {
    const table = this.createTable("#export-table", {
      height: "340px",
      data: TabulatorDataSource.employees().slice(0, 8),
      layout: "fitColumns",
      columns: [
        { title: "ID", field: "id", width: 64, hozAlign: "center" },
        { title: "Nama", field: "nama", minWidth: 170 },
        { title: "Departemen", field: "departemen", minWidth: 140 },
        { title: "Kota", field: "kota", minWidth: 120 },
        {
          title: "Gaji",
          field: "gaji",
          minWidth: 130,
          hozAlign: "right",
          formatter: "money",
          formatterParams: TabulatorFormatters.moneyFormatterParams(),
        },
        {
          title: "Status",
          field: "status",
          width: 104,
          hozAlign: "center",
          formatter: TabulatorFormatters.statusTextBadge.bind(TabulatorFormatters),
        },
      ],
    });

    const section = document.getElementById("export");
    section?.querySelectorAll("[data-export]").forEach((button) => {
      button.addEventListener("click", async () => {
        const action = button.dataset.export;
        if (!action) return;

        if (action === "copy") {
          try {
            await this.writeClipboard(JSON.stringify(table.getData(), null, 2));
            this.toast.show("Data JSON disalin ke clipboard.", "success");
          } catch (error) {
            this.toast.show("Gagal menyalin data.", "error");
          }
          return;
        }

        if (action === "print") {
          table.print(false, true);
          this.toast.show("Menyiapkan tampilan cetak.", "info");
          return;
        }

        if (["csv", "json", "html"].includes(action)) {
          table.download(action, `karyawan.${action}`);
          this.toast.show(`Ekspor ${action.toUpperCase()} dimulai.`, "success");
        }
      });
    });
  }

  initThemeTable()
  {
    this.createTable("#theme-table", {
      data: TabulatorDataSource.projects().slice(0, 6),
      layout: "fitColumns",
      responsiveLayout: "collapse",
      responsiveLayoutCollapseStartOpen: false,
      columns: [
        { title: "Proyek", field: "proyek", minWidth: 190 },
        {
          title: "Pemilik",
          field: "pemilik",
          minWidth: 160,
          formatter: TabulatorFormatters.avatarName.bind(TabulatorFormatters),
        },
        {
          title: "Progres",
          field: "progres",
          minWidth: 140,
          formatter: TabulatorFormatters.progress.bind(TabulatorFormatters),
        },
        {
          title: "Prioritas",
          field: "prioritas",
          width: 112,
          hozAlign: "center",
          formatter: TabulatorFormatters.priorityBadge.bind(TabulatorFormatters),
        },
        {
          title: "Status",
          field: "status",
          width: 112,
          hozAlign: "center",
          formatter: TabulatorFormatters.statusBadge.bind(TabulatorFormatters),
        },
      ],
    });

    document.getElementById("theme-demo-toggle")?.addEventListener("click", () => {
      document.getElementById("theme-toggle")?.click();
    });
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const lang = event.detail?.lang || this.currentLocale();
      const locale = lang === "en" ? "en" : "id";
      this.tables.forEach((table) => {
        if (typeof table.setLocale === "function") {
          try {
            table.setLocale(locale);
          } catch (error) {
            // tabel mungkin sedang dibangun ulang
          }
        }
      });
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeStatus();
    });
  }

  updateThemeStatus()
  {
    const status = document.getElementById("theme-demo-status");
    if (!status) return;
    const dark =
      document.documentElement.getAttribute("data-theme") === "dark" ||
      document.documentElement.classList.contains("dark");
    status.textContent = dark ? "Gelap" : "Terang";
  }

  scheduleIconRefresh()
  {
    if (!window.lucide || typeof window.lucide.createIcons !== "function") return;
    window.clearTimeout(this.iconTimer);
    this.iconTimer = window.setTimeout(() => {
      try {
        window.lucide.createIcons();
      } catch (error) {
        // biarkan ikon apa adanya bila Lucide gagal
      }
    }, 40);
  }

  async writeClipboard(text)
  {
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        // lanjut ke fallback execCommand bila izin clipboard ditolak
      }
    }

    const helper = document.createElement("textarea");
    helper.value = text;
    helper.setAttribute("readonly", "");
    helper.style.position = "fixed";
    helper.style.opacity = "0";
    document.body.appendChild(helper);
    helper.select();
    try {
      const copied = document.execCommand("copy");
      if (!copied) throw new Error("Copy command failed");
    } finally {
      document.body.removeChild(helper);
    }
  }

  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const target = document.getElementById(button.dataset.copyTarget);
        if (!target) return;

        const label = button.querySelector("[data-copy-label]");
        try {
          await this.writeClipboard(target.innerText);
          button.classList.add("is-copied");
          if (label) label.textContent = "Tersalin!";
        } catch (error) {
          if (label) label.textContent = "Gagal";
        }

        clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = "Salin";
        }, 1800);
      });
    });
  }

  setActiveLink(activeLink)
  {
    this.tocLinks.forEach((link) => {
      const isActive = link === activeLink;
      link.classList.toggle("is-active", isActive);
      if (isActive) {
        link.setAttribute("aria-current", "true");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }

  bindScrollSpy()
  {
    this.tocLinks.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (section) this.sectionMap.set(section, link);
      link.addEventListener("click", () => this.setActiveLink(link));
    });

    if (!this.sectionMap.size || !("IntersectionObserver" in window)) return;

    const visibility = new Map();
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => visibility.set(entry.target, entry.isIntersecting));

        let current = null;
        for (const section of this.sectionMap.keys()) {
          if (visibility.get(section) && (!current || section.offsetTop < current.offsetTop)) {
            current = section;
          }
        }
        if (current) this.setActiveLink(this.sectionMap.get(current));
      },
      { rootMargin: "-120px 0px -65% 0px", threshold: 0 }
    );

    this.sectionMap.forEach((_, section) => observer.observe(section));

    const firstLink = this.tocLinks[0];
    const syncTopState = () => {
      if (window.scrollY < 140) this.setActiveLink(firstLink);
    };
    syncTopState();
    window.addEventListener("scroll", syncTopState, { passive: true });
  }
}

document.addEventListener("DOMContentLoaded", () => new TabulatorPageController().init());
