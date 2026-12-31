/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

import {
  Tabulator,
  FormatModule,
  EditModule,
  PageModule,
  SortModule,
  ResizeTableModule,
  ResizeColumnsModule,
  ResponsiveLayoutModule,
  FrozenColumnsModule,
  DataTreeModule,
  DownloadModule,
  ExportModule,
  PrintModule,
} from "/assets/vendor/tabulator/tabulator_esm.js";
import { tableData } from "../data/table-data.js";
import PNotify from "/assets/vendor/pnotify/PNotify.js";

PNotify.defaults.delay = 2600;
PNotify.defaults.closerHover = false;
PNotify.defaults.stack = {
  dir1: "up",
  dir2: "left",
  firstpos1: 25,
  firstpos2: 25,
  push: "top",
};

const STORAGE_KEY = "eaz-data-management-v1";

const DATA_MANAGEMENT_TEXT = {
  id: {
    numberLocale: "id-ID",
    currencyPrefix: "Rp ",
    millionSuffix: "jt",
    thousandSuffix: "rb",
    tabulator: {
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
        counter: {
          showing: "Menampilkan",
          of: "dari",
          rows: "baris",
          pages: "halaman",
        },
      },
      headerFilters: { default: "saring kolom...", columns: {} },
    },
    columns: {
      name: "Nama",
      level: "Level",
      id: "ID",
      description: "Deskripsi",
      location: "Lokasi",
      status: "Status",
      value: "Nilai",
      actions: "Aksi",
    },
    levels: { company: "Perusahaan", branch: "Cabang", product: "Produk" },
    statuses: { Aktif: "Aktif", Operasional: "Operasional", Nonaktif: "Nonaktif" },
    actions: {
      edit: "Ubah Data",
      delete: "Hapus Data",
      addBranch: "Tambah Cabang",
      addProduct: "Tambah Produk",
    },
    emptyTable: "Tidak ada data untuk ditampilkan.",
    resultInfo:
      "Menampilkan {shown} dari {total} baris data — {companies} perusahaan, {branches} cabang, {products} produk.",
    form: {
      addTitle: "Tambah Data",
      editTitle: "Ubah Data",
      addSubtitle: "Lengkapi bidang berikut untuk menambahkan data baru.",
      editSubtitle: "Perbarui bidang data yang dipilih.",
      levelSubtitleCompany: "Tambahkan perusahaan baru ke dalam struktur data.",
      levelSubtitleBranch: "Tambahkan cabang pada perusahaan yang dipilih.",
      levelSubtitleProduct: "Tambahkan produk pada cabang yang dipilih.",
      submitCreate: "Simpan Data",
      submitEdit: "Perbarui Data",
      selectCompany: "Pilih Perusahaan",
      selectBranch: "Pilih Cabang",
    },
    validation: {
      requiredFields: "Mohon lengkapi semua bidang wajib.",
      uniqueCompanyId: "ID perusahaan sudah digunakan.",
      uniqueBranchId: "ID cabang sudah digunakan.",
      uniqueProductSku: "SKU produk sudah digunakan.",
      selectCompany: "Perusahaan induk wajib dipilih.",
      selectBranch: "Cabang induk wajib dipilih.",
      invalidBranch: "Cabang induk tidak sesuai dengan perusahaan yang dipilih.",
      invalidPrice: "Harga harus berupa angka yang valid dan tidak negatif.",
    },
    confirm: {
      title: "Konfirmasi",
      cancel: "Batal",
      deleteLabel: "Hapus",
      resetLabel: "Reset Data",
      deleteMessage: 'Hapus "{name}"?',
      deleteWithChildren: 'Hapus "{name}"? {count} data turunan juga akan dihapus.',
      resetMessage:
        "Kembalikan semua data ke contoh awal? Perubahan yang tersimpan di browser akan dihapus.",
    },
    notify: {
      savedTitle: "Data Tersimpan",
      savedText: "{name} berhasil ditambahkan.",
      updatedTitle: "Data Diperbarui",
      updatedText: "{name} berhasil diperbarui.",
      deletedTitle: "Data Dihapus",
      deletedText: "{name} berhasil dihapus.",
      resetTitle: "Data Direset",
      resetText: "Data dikembalikan ke contoh awal.",
      importTitle: "Impor Selesai",
      importText: "{imported} baris berhasil diimpor, {skipped} baris dilewati.",
      templatetTitle: "Template Diunduh",
      templateText: "Template CSV berhasil diunduh.",
      exportTitle: "Ekspor Dimulai",
      exportCsvText: "Data diekspor ke CSV.",
      exportXlsxText: "Data diekspor ke XLSX.",
      exportPdfText: "Data diekspor ke PDF.",
      errorTitle: "Terjadi Kesalahan",
      exportFailed: "Gagal mengekspor data.",
      exportCsvFailed: "Gagal mengekspor CSV.",
      exportXlsxFailed: "Gagal mengekspor XLSX.",
      exportPdfFailed: "Gagal mengekspor PDF.",
      templateFailed: "Gagal mengunduh template.",
      vendorMissing: "Library pendukung tidak tersedia.",
    },
    importUi: {
      dropText: "Pilih file CSV/XLSX atau seret ke sini",
      templateTitle: "Template Diunduh",
    },
    importErrors: {
      noFile: "Pilih file CSV atau XLSX terlebih dahulu.",
      unsupportedFile: "Format file tidak didukung. Gunakan .csv, .xlsx, .xls, atau .ods.",
      emptyFile: "File kosong atau tidak memiliki data.",
      invalidHeader: "Kolom wajib (Level, Nama, ID) tidak ditemukan pada file.",
      noValidRows: "Tidak ada baris valid untuk diimpor.",
      vendorMissing: "Library XLSX tidak tersedia.",
      vendorXlsxMissing: "Library XLSX tidak tersedia.",
      readFailed: "Gagal membaca file: {message}",
    },
    chart: {
      total: "Total",
      productValue: "Nilai Produk",
      noData: "Belum ada data produk.",
    },
    export: {
      headers: [
        "Level",
        "Nama",
        "ID",
        "Deskripsi",
        "Lokasi",
        "Status",
        "Kepala Cabang",
        "Kategori",
        "Harga",
        "Induk",
      ],
      sheetName: "Data Perusahaan",
      pdfTitle: "Data Perusahaan, Cabang & Produk",
      pdfMeta: "Total {total} baris data",
    },
  },
  en: {
    numberLocale: "en-US",
    currencyPrefix: "Rp ",
    millionSuffix: "M",
    thousandSuffix: "K",
    tabulator: {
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
        counter: {
          showing: "Showing",
          of: "of",
          rows: "rows",
          pages: "pages",
        },
      },
      headerFilters: { default: "filter column...", columns: {} },
    },
    columns: {
      name: "Name",
      level: "Level",
      id: "ID",
      description: "Description",
      location: "Location",
      status: "Status",
      value: "Value",
      actions: "Actions",
    },
    levels: { company: "Company", branch: "Branch", product: "Product" },
    statuses: { Aktif: "Active", Operasional: "Operational", Nonaktif: "Inactive" },
    actions: {
      edit: "Edit Data",
      delete: "Delete Data",
      addBranch: "Add Branch",
      addProduct: "Add Product",
    },
    emptyTable: "No data to display.",
    resultInfo:
      "Showing {shown} of {total} data rows — {companies} companies, {branches} branches, {products} products.",
    form: {
      addTitle: "Add Data",
      editTitle: "Edit Data",
      addSubtitle: "Complete the following fields to add new data.",
      editSubtitle: "Update the fields of the selected data.",
      levelSubtitleCompany: "Add a new company to the data structure.",
      levelSubtitleBranch: "Add a branch to the selected company.",
      levelSubtitleProduct: "Add a product to the selected branch.",
      submitCreate: "Save Data",
      submitEdit: "Update Data",
      selectCompany: "Select Company",
      selectBranch: "Select Branch",
    },
    validation: {
      requiredFields: "Please complete all required fields.",
      uniqueCompanyId: "Company ID is already in use.",
      uniqueBranchId: "Branch ID is already in use.",
      uniqueProductSku: "Product SKU is already in use.",
      selectCompany: "Parent company is required.",
      selectBranch: "Parent branch is required.",
      invalidBranch: "Parent branch does not match the selected company.",
      invalidPrice: "Price must be a valid non-negative number.",
    },
    confirm: {
      title: "Confirmation",
      cancel: "Cancel",
      deleteLabel: "Delete",
      resetLabel: "Reset Data",
      deleteMessage: 'Delete "{name}"?',
      deleteWithChildren: 'Delete "{name}"? {count} child items will also be deleted.',
      resetMessage:
        "Restore all data to the initial sample? Changes saved in your browser will be removed.",
    },
    notify: {
      savedTitle: "Data Saved",
      savedText: "{name} was added successfully.",
      updatedTitle: "Data Updated",
      updatedText: "{name} was updated successfully.",
      deletedTitle: "Data Deleted",
      deletedText: "{name} was deleted successfully.",
      resetTitle: "Data Reset",
      resetText: "Data restored to the initial sample.",
      importTitle: "Import Complete",
      importText: "{imported} rows imported, {skipped} rows skipped.",
      templatetTitle: "Template Downloaded",
      templateText: "CSV template downloaded successfully.",
      exportTitle: "Export Started",
      exportCsvText: "Data exported to CSV.",
      exportXlsxText: "Data exported to XLSX.",
      exportPdfText: "Data exported to PDF.",
      errorTitle: "Something Went Wrong",
      exportFailed: "Failed to export data.",
      exportCsvFailed: "Failed to export CSV.",
      exportXlsxFailed: "Failed to export XLSX.",
      exportPdfFailed: "Failed to export PDF.",
      templateFailed: "Failed to download template.",
      vendorMissing: "Required library is not available.",
    },
    importUi: {
      dropText: "Choose a CSV/XLSX file or drop it here",
      templateTitle: "Template Downloaded",
    },
    importErrors: {
      noFile: "Choose a CSV or XLSX file first.",
      unsupportedFile: "Unsupported file format. Use .csv, .xlsx, .xls, or .ods.",
      emptyFile: "The file is empty or has no data.",
      invalidHeader: "Required columns (Level, Name, ID) were not found in the file.",
      noValidRows: "There are no valid rows to import.",
      vendorMissing: "XLSX library is not available.",
      vendorXlsxMissing: "XLSX library is not available.",
      readFailed: "Failed to read file: {message}",
    },
    chart: {
      total: "Total",
      productValue: "Product Value",
      noData: "No product data yet.",
    },
    export: {
      headers: [
        "Level",
        "Name",
        "ID",
        "Description",
        "Location",
        "Status",
        "Branch Head",
        "Category",
        "Price",
        "Parent",
      ],
      sheetName: "Company Data",
      pdfTitle: "Company, Branch & Product Data",
      pdfMeta: "Total {total} data rows",
    },
  },
};

class DataManagementHtml
{
  static escape(value)
  {
    return String(value ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }
}

class DataManagementLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    try {
      const stored = window.localStorage.getItem("eaz-lang");
      if (stored === "en" || stored === "id") return stored;
    } catch {
      /* noop */
    }
    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  pack()
  {
    return DATA_MANAGEMENT_TEXT[this.lang] || DATA_MANAGEMENT_TEXT.id;
  }

  text(key, vars = {})
  {
    const resolve = (pack) => {
      let current = pack;
      for (const part of String(key).split(".")) {
        if (current && Object.prototype.hasOwnProperty.call(current, part)) {
          current = current[part];
        } else {
          return undefined;
        }
      }
      return current;
    };
    const template = resolve(this.pack()) ?? resolve(DATA_MANAGEMENT_TEXT.id) ?? key;
    return String(template).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(vars, name) ? String(vars[name]) : match;
    });
  }

  levelLabel(level)
  {
    return this.pack().levels[level] || level;
  }

  statusLabel(value)
  {
    if (!value) return "";
    return this.pack().statuses[value] || value;
  }

  formatNumber(value)
  {
    const number = Number(value);
    if (!Number.isFinite(number)) return "0";
    return number.toLocaleString(this.pack().numberLocale);
  }

  currency(value)
  {
    return `${this.pack().currencyPrefix}${this.formatNumber(value)}`;
  }

  compactCurrency(value)
  {
    const number = Number(value) || 0;
    const pack = this.pack();
    const trim = (n) => (Math.round(n * 10) / 10).toString().replace(/\.0$/, "");
    if (Math.abs(number) >= 1e9) return `${pack.currencyPrefix}${trim(number / 1e9)} B`;
    if (Math.abs(number) >= 1e6) return `${pack.currencyPrefix}${trim(number / 1e6)} ${pack.millionSuffix}`;
    if (Math.abs(number) >= 1e3) return `${pack.currencyPrefix}${trim(number / 1e3)} ${pack.thousandSuffix}`;
    return this.currency(number);
  }

  tabulatorLangs()
  {
    return {
      id: DATA_MANAGEMENT_TEXT.id.tabulator,
      en: DATA_MANAGEMENT_TEXT.en.tabulator,
    };
  }
}

class DataManagementStore
{
  constructor()
  {
    this.data = [];
    this.load();
  }

  clone(value)
  {
    return JSON.parse(JSON.stringify(value));
  }

  cloneShallow(node)
  {
    const copy = {};
    Object.keys(node).forEach((key) => {
      if (key !== "_children") copy[key] = node[key];
    });
    copy._children = [];
    return copy;
  }

  normalizeTree(raw)
  {
    if (!Array.isArray(raw)) return [];
    const result = [];
    raw.forEach((item) => {
      if (!item || typeof item !== "object") return;
      if (!item.nama_perusahaan && !item.nama_cabang && !item.nama_produk) return;
      const node = { ...item };
      node._children = Array.isArray(item._children) ? this.normalizeTree(item._children) : [];
      if (node.harga !== undefined && node.harga !== null && node.harga !== "") {
        const numeric = Number(node.harga);
        node.harga = Number.isFinite(numeric) ? numeric : 0;
      }
      result.push(node);
    });
    return result;
  }

  seed()
  {
    return this.normalizeTree(this.clone(tableData));
  }

  load()
  {
    try {
      const raw = window.localStorage.getItem(STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw);
        if (Array.isArray(parsed)) {
          this.data = this.normalizeTree(parsed);
          return;
        }
      }
    } catch {
      /* noop */
    }
    this.data = this.seed();
  }

  save()
  {
    try {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(this.data));
    } catch {
      /* noop */
    }
  }

  reset()
  {
    this.data = this.seed();
    this.save();
  }

  findNode(level, key)
  {
    if (level === "company") {
      for (let i = 0; i < this.data.length; i += 1) {
        const node = this.data[i];
        if (node.id_perusahaan === key) {
          return { node, parentList: this.data, index: i, parentCompany: null, parentBranch: null };
        }
      }
      return null;
    }

    if (level === "branch") {
      for (const company of this.data) {
        const branches = company._children || [];
        for (let i = 0; i < branches.length; i += 1) {
          const node = branches[i];
          if (node.id_cabang === key) {
            return { node, parentList: branches, index: i, parentCompany: company, parentBranch: null };
          }
        }
      }
      return null;
    }

    for (const company of this.data) {
      const branches = company._children || [];
      for (const branch of branches) {
        const products = branch._children || [];
        for (let i = 0; i < products.length; i += 1) {
          const node = products[i];
          if (node.sku_produk === key) {
            return { node, parentList: products, index: i, parentCompany: company, parentBranch: branch };
          }
        }
      }
    }
    return null;
  }

  stats()
  {
    const stats = {
      companies: this.data.length,
      branches: 0,
      products: 0,
      totalValue: 0,
      activeCompanies: 0,
      inactiveCompanies: 0,
      companyValues: [],
    };

    this.data.forEach((company) => {
      if ((company.status_perusahaan || "") === "Aktif") stats.activeCompanies += 1;
      else stats.inactiveCompanies += 1;

      let companyValue = 0;
      (company._children || []).forEach((branch) => {
        stats.branches += 1;
        (branch._children || []).forEach((product) => {
          stats.products += 1;
          const value = Number(product.harga) || 0;
          stats.totalValue += value;
          companyValue += value;
        });
      });

      if (companyValue > 0) {
        stats.companyValues.push({
          name: company.nama_perusahaan || company.id_perusahaan || "-",
          value: companyValue,
        });
      }
    });

    return stats;
  }
}

class DataManagementController
{
  constructor()
  {
    this.root = document.querySelector(".ez-data-management");
    this.locale = new DataManagementLocale();
    this.store = new DataManagementStore();
    this.query = "";
    this.status = "all";
    this.table = null;
    this.view = { tree: [], counts: { companies: 0, branches: 0, products: 0 }, totalRows: 0 };
    this.el = {};
    this.editing = null;
    this.confirmAction = null;
    this.importFile = null;
    this.searchTimer = null;
    this.statusChart = null;
    this.valueChart = null;
    this.tableBuilt = false;
    this.pendingRefresh = false;
    this.pageSize = 10;
    this.ready = false;
  }

  async init()
  {
    if (!this.root || this.ready) return;

    Tabulator.registerModule([
      FormatModule,
      EditModule,
      PageModule,
      SortModule,
      ResizeTableModule,
      ResizeColumnsModule,
      ResponsiveLayoutModule,
      FrozenColumnsModule,
      DataTreeModule,
      DownloadModule,
      ExportModule,
      PrintModule,
    ]);

    this.cacheElements();
    this.bindEvents();
    this.buildTable();
    this.updateStats();
    this.bindGlobalEvents();

    await this.ensureGlobal(() => Boolean(window.ApexCharts), "/assets/vendor/apexcharts/apexcharts.min.js");
    this.renderCharts();
    this.refreshIcons();
    this.ready = true;
  }

  ensureGlobal(testFn, src)
  {
    return new Promise((resolve) => {
      if (testFn()) return resolve(true);

      let finished = false;
      let poll = null;
      let timer = null;
      const finish = (ok) => {
        if (finished) return;
        finished = true;
        if (poll) clearInterval(poll);
        if (timer) clearTimeout(timer);
        resolve(Boolean(ok));
      };

      let script = document.querySelector(`script[src="${src}"]`);
      if (script) {
        script.addEventListener("load", () => finish(Boolean(testFn())));
        script.addEventListener("error", () => finish(false));
      } else {
        script = document.createElement("script");
        script.src = src;
        script.defer = true;
        script.onload = () => finish(Boolean(testFn()));
        script.onerror = () => finish(false);
        document.head.appendChild(script);
      }

      poll = setInterval(() => {
        if (testFn()) finish(true);
      }, 80);
      timer = setTimeout(() => finish(Boolean(testFn())), 8000);
    });
  }

  cacheElements()
  {
    const q = (selector) => this.root.querySelector(selector);
    const byId = (id) => this.root.querySelector(`#${id}`);

    this.el = {
      heroCompanies: byId("dm-hero-companies"),
      heroBranches: byId("dm-hero-branches"),
      heroProducts: byId("dm-hero-products"),
      kpiCompanies: byId("dm-kpi-companies"),
      kpiBranches: byId("dm-kpi-branches"),
      kpiProducts: byId("dm-kpi-products"),
      kpiValue: byId("dm-kpi-value"),
      chartStatus: byId("dm-chart-status"),
      chartValue: byId("dm-chart-value"),
      search: byId("dm-search"),
      filterStatus: byId("dm-filter-status"),
      resetBtn: byId("dm-reset-btn"),
      addBtn: byId("dm-add-btn"),
      importBtn: byId("dm-import-btn"),
      exportCsvBtn: byId("export-csv-btn"),
      exportXlsxBtn: byId("export-xlsx-btn"),
      exportPdfBtn: byId("export-pdf-btn"),
      resultInfo: byId("dm-result-info"),
      table: byId("dm-table"),
      tablePagination: byId("dm-table-pagination"),
      formModal: byId("dm-form-modal"),
      formBackdrop: byId("dm-form-backdrop"),
      formClose: byId("dm-form-close"),
      formCancel: byId("dm-form-cancel"),
      formTitle: byId("dm-form-title"),
      formSubtitle: byId("dm-form-subtitle"),
      formSubmit: byId("dm-form-submit"),
      formSubmitLabel: byId("dm-form-submit-label"),
      formError: byId("dm-form-error"),
      dataForm: byId("dm-data-form"),
      level: byId("dm-level"),
      levelGroup: byId("dm-level-group"),
      fieldsCompany: byId("dm-fields-company"),
      fieldsBranch: byId("dm-fields-branch"),
      fieldsProduct: byId("dm-fields-product"),
      parentCompanyGroup: byId("dm-parent-company-group"),
      parentBranchGroup: byId("dm-parent-branch-group"),
      parentCompany: byId("dm-parent-company"),
      parentBranch: byId("dm-parent-branch"),
      namaPerusahaan: byId("dm-nama-perusahaan"),
      idPerusahaan: byId("dm-id-perusahaan"),
      bidangUsaha: byId("dm-bidang-usaha"),
      lokasiPerusahaan: byId("dm-lokasi-perusahaan"),
      statusPerusahaan: byId("dm-status-perusahaan"),
      namaCabang: byId("dm-nama-cabang"),
      idCabang: byId("dm-id-cabang"),
      tipeCabang: byId("dm-tipe-cabang"),
      lokasiKota: byId("dm-lokasi-kota"),
      kepalaCabang: byId("dm-kepala-cabang"),
      statusCabang: byId("dm-status-cabang"),
      namaProduk: byId("dm-nama-produk"),
      skuProduk: byId("dm-sku-produk"),
      deskripsiProduk: byId("dm-deskripsi-produk"),
      lokasiProduk: byId("dm-lokasi-produk"),
      kategoriProduk: byId("dm-kategori-produk"),
      harga: byId("dm-harga"),
      importModal: byId("dm-import-modal"),
      importBackdrop: byId("dm-import-backdrop"),
      importClose: byId("dm-import-close"),
      importCancel: byId("dm-import-cancel"),
      importForm: byId("dm-import-form"),
      importError: byId("dm-import-error"),
      importFile: byId("dm-import-file"),
      importFileName: byId("dm-import-file-name"),
      importDrop: q(".ez-dm-file-drop"),
      templateBtn: byId("dm-template-btn"),
      importSubmit: byId("dm-import-submit"),
      confirmModal: byId("dm-confirm-modal"),
      confirmBackdrop: byId("dm-confirm-backdrop"),
      confirmClose: byId("dm-confirm-close"),
      confirmCancel: byId("dm-confirm-cancel"),
      confirmOk: byId("dm-confirm-ok"),
      confirmOkLabel: byId("dm-confirm-ok-label"),
      confirmTitle: byId("dm-confirm-title"),
      confirmMessage: byId("dm-confirm-message"),
    };
  }

  isDark()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  refreshIcons()
  {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  notify(type, title, text)
  {
    if (typeof PNotify.closeAll === "function") {
      PNotify.closeAll();
      if (Array.isArray(PNotify.notices)) PNotify.notices.length = 0;
    }
    const options = { title, text };
    if (type === "error") PNotify.error(options);
    else if (type === "info") PNotify.info(options);
    else PNotify.success(options);
  }

  buildTable()
  {
    if (!this.el.table) return;

    if (this.table) {
      if (this.tableBuilt) {
        try {
          const currentSize = Number(this.table.getPageSize());
          if (currentSize > 0) this.pageSize = currentSize;
        } catch {
          /* noop */
        }
      }
      try {
        this.table.destroy();
      } catch {
        /* noop */
      }
      this.table = null;
    }

    this.el.table.innerHTML = "";
    if (this.el.tablePagination) {
      // Ganti node paginasi agar timer Tabulator lama (bila rebuild beruntun) tidak menumpuk kontrol.
      const freshPagination = this.el.tablePagination.cloneNode(false);
      this.el.tablePagination.replaceWith(freshPagination);
      this.el.tablePagination = freshPagination;
    }
    this.tableBuilt = false;
    this.pendingRefresh = false;

    const view = this.buildViewModel();
    this.view = view;

    this.table = new Tabulator(this.el.table, {
      height: "440px",
      data: view.tree,
      layout: "fitDataFill",
      locale: this.locale.lang,
      langs: this.locale.tabulatorLangs(),
      placeholder: this.locale.text("emptyTable"),
      dataTree: true,
      dataTreeStartExpanded: false,
      pagination: "local",
      paginationSize: [5, 10, 20, 50, 100].includes(this.pageSize) ? this.pageSize : 10,
      paginationSizeSelector: [5, 10, 20, 50, 100],
      paginationElement: this.el.tablePagination,
      responsiveLayout: false,
      columns: this.createColumns(),
      rowFormatter: (row) => {
        const element = row.getElement();
        element.dataset.level = row.getData()._level || "company";
      },
    });

    this.table.on("pageSizeChanged", (size) => {
      const parsed = Number(size);
      if (parsed > 0) this.pageSize = parsed;
    });
    this.table.on("renderComplete", () => this.refreshIcons());
    this.table.on("tableBuilt", () => {
      this.tableBuilt = true;
      if (this.pendingRefresh) {
        this.pendingRefresh = false;
        this.refreshTableData();
      }
      this.refreshIcons();
    });

    this.updateResultInfo();
  }

  createColumns()
  {
    const esc = DataManagementHtml.escape;
    const locale = this.locale;

    return [
      {
        title: locale.text("columns.name"),
        field: "_name",
        width: 280,
        minWidth: 190,
        frozen: true,
        responsive: 0,
        formatter: (cell) => {
          return `<span class="ez-dm-name"><span class="ez-dm-name-text">${esc(cell.getValue())}</span></span>`;
        },
      },
      {
        title: locale.text("columns.level"),
        field: "_level",
        width: 110,
        responsive: 1,
        formatter: (cell) => {
          const level = cell.getValue();
          return `<span class="ez-dm-level ez-dm-level--${esc(level)}">${esc(locale.levelLabel(level))}</span>`;
        },
      },
      {
        title: locale.text("columns.id"),
        field: "_id",
        width: 150,
        responsive: 2,
        formatter: (cell) => `<span>${esc(cell.getValue() || "—")}</span>`,
      },
      {
        title: locale.text("columns.description"),
        field: "_desc",
        width: 220,
        minWidth: 200,
        responsive: 3,
        formatter: (cell) => `<span>${esc(cell.getValue() || "—")}</span>`,
      },
      {
        title: locale.text("columns.location"),
        field: "_loc",
        width: 140,
        responsive: 4,
        formatter: (cell) => `<span>${esc(cell.getValue() || "—")}</span>`,
      },
      {
        title: locale.text("columns.status"),
        field: "_status",
        width: 122,
        responsive: 5,
        formatter: (cell) => {
          const value = cell.getValue();
          if (!value) return '<span class="ez-dm-muted">—</span>';
          const tone = value === "Aktif" ? "active" : value === "Operasional" ? "operational" : "inactive";
          return `<span class="ez-dm-status ez-dm-status--${tone}">${esc(locale.statusLabel(value))}</span>`;
        },
      },
      {
        title: locale.text("columns.value"),
        field: "_value",
        width: 145,
        hozAlign: "right",
        responsive: 6,
        formatter: (cell) => {
          const value = cell.getValue();
          if (value === null || value === undefined || value === "") {
            return '<span class="ez-dm-muted">—</span>';
          }
          return `<span>${esc(locale.currency(value))}</span>`;
        },
      },
      {
        title: locale.text("columns.actions"),
        field: "_key",
        minWidth: 124,
        hozAlign: "center",
        headerSort: false,
        frozen: true,
        responsive: 0,
        formatter: (cell) => {
          const data = cell.getRow().getData();
          const key = esc(data._key || "");
          const companyKey = esc(data._companyKey || "");
          const branchKey = esc(data._branchKey || "");
          let html = '<div class="ez-dm-row-actions">';

          if (data._level === "company") {
            const label = esc(locale.text("actions.addBranch"));
            html += `<button type="button" class="ez-dm-row-btn ez-dm-row-btn--add" data-action="add-child" data-child-level="branch" data-parent-company="${key}" aria-label="${label}" title="${label}"><i data-lucide="plus" aria-hidden="true"></i></button>`;
          } else if (data._level === "branch") {
            const label = esc(locale.text("actions.addProduct"));
            html += `<button type="button" class="ez-dm-row-btn ez-dm-row-btn--add" data-action="add-child" data-child-level="product" data-parent-company="${companyKey}" data-parent-branch="${branchKey}" aria-label="${label}" title="${label}"><i data-lucide="plus" aria-hidden="true"></i></button>`;
          }

          const level = esc(data._level || "");
          const editLabel = esc(locale.text("actions.edit"));
          const deleteLabel = esc(locale.text("actions.delete"));
          html += `<button type="button" class="ez-dm-row-btn ez-dm-row-btn--edit" data-action="edit" data-level="${level}" data-key="${key}" aria-label="${editLabel}" title="${editLabel}"><i data-lucide="pencil" aria-hidden="true"></i></button>`;
          html += `<button type="button" class="ez-dm-row-btn ez-dm-row-btn--delete" data-action="delete" data-level="${level}" data-key="${key}" aria-label="${deleteLabel}" title="${deleteLabel}"><i data-lucide="trash-2" aria-hidden="true"></i></button>`;
          html += "</div>";
          return html;
        },
      },
    ];
  }

  handleTableClick(event)
  {
    const target = event && event.target ? event.target : null;
    const button = target && target.closest ? target.closest("button[data-action]") : null;
    if (!button || !this.el.table || !this.el.table.contains(button)) return;

    const action = button.dataset.action;
    const level = button.dataset.level || "";
    const key = button.dataset.key || "";

    if (action === "edit") {
      this.openForm({ mode: "edit", level, key });
    } else if (action === "delete") {
      this.requestDelete(level, key);
    } else if (action === "add-child") {
      this.openForm({
        mode: "create",
        level: button.dataset.childLevel || "branch",
        parentCompanyId: button.dataset.parentCompany || "",
        parentBranchId: button.dataset.parentBranch || "",
      });
    }
  }

  nodeLevel(node)
  {
    if (node.nama_perusahaan !== undefined || node.id_perusahaan !== undefined) return "company";
    if (node.nama_cabang !== undefined || node.id_cabang !== undefined) return "branch";
    return "product";
  }

  nodeName(node, level)
  {
    if (level === "company") return node.nama_perusahaan || node.id_perusahaan || "";
    if (level === "branch") return node.nama_cabang || node.id_cabang || "";
    return node.nama_produk || node.sku_produk || "";
  }

  countDescendants(node)
  {
    const children = Array.isArray(node._children) ? node._children : [];
    return children.reduce((total, child) => total + 1 + this.countDescendants(child), 0);
  }

  filterByStatus()
  {
    const data = this.store.data;
    if (this.status === "all") return this.store.clone(data);

    if (this.status === "active") {
      return this.store.clone(data.filter((c) => (c.status_perusahaan || "") === "Aktif"));
    }

    if (this.status === "operational") {
      const result = [];
      data.forEach((company) => {
        const branches = (company._children || [])
          .filter((b) => (b.status_cabang || "") === "Operasional")
          .map((b) => this.store.clone(b));
        if (branches.length) {
          const copy = this.store.cloneShallow(company);
          copy._children = branches;
          result.push(copy);
        }
      });
      return result;
    }

    if (this.status === "inactive") {
      const result = [];
      data.forEach((company) => {
        if ((company.status_perusahaan || "") === "Nonaktif") {
          result.push(this.store.clone(company));
          return;
        }
        const branches = (company._children || [])
          .filter((b) => (b.status_cabang || "") === "Nonaktif")
          .map((b) => this.store.clone(b));
        if (branches.length) {
          const copy = this.store.cloneShallow(company);
          copy._children = branches;
          result.push(copy);
        }
      });
      return result;
    }

    return this.store.clone(data);
  }

  nodeMatchesSearch(node, query)
  {
    const values = [
      node.nama_perusahaan,
      node.nama_cabang,
      node.nama_produk,
      node.id_perusahaan,
      node.id_cabang,
      node.sku_produk,
      node.bidang_usaha,
      node.tipe_cabang,
      node.deskripsi_produk,
      node.lokasi_perusahaan,
      node.lokasi_kota,
      node.lokasi_produk,
      node.status_perusahaan,
      node.status_cabang,
      node.kepala_cabang,
      node.kategori_produk,
      node.harga,
    ]
      .filter((value) => value !== undefined && value !== null && value !== "")
      .map((value) => String(value).toLowerCase());

    const level = this.nodeLevel(node);
    values.push(this.locale.levelLabel(level).toLowerCase());
    if (node.status_perusahaan) values.push(this.locale.statusLabel(node.status_perusahaan).toLowerCase());
    if (node.status_cabang) values.push(this.locale.statusLabel(node.status_cabang).toLowerCase());
    return values.some((value) => value.includes(query));
  }

  filterBySearch(nodes, query)
  {
    const result = [];
    nodes.forEach((node) => {
      if (this.nodeMatchesSearch(node, query)) {
        result.push(this.store.clone(node));
        return;
      }
      const children = Array.isArray(node._children) ? node._children : [];
      const kept = children.length ? this.filterBySearch(children, query) : [];
      if (kept.length) {
        const copy = this.store.cloneShallow(node);
        copy._children = kept;
        result.push(copy);
      }
    });
    return result;
  }

  decorateTree(nodes, parentCompany = null, parentBranch = null)
  {
    return nodes.map((node) => {
      const level = this.nodeLevel(node);
      const copy = { ...node };

      if (level === "company") {
        copy._level = "company";
        copy._key = node.id_perusahaan || "";
        copy._companyKey = copy._key;
        copy._branchKey = "";
        copy._name = node.nama_perusahaan || "";
        copy._id = node.id_perusahaan || "";
        copy._desc = node.bidang_usaha || "";
        copy._loc = node.lokasi_perusahaan || "";
        copy._status = node.status_perusahaan || "";
        copy._value = null;
        const children = this.decorateTree(Array.isArray(node._children) ? node._children : [], copy, null);
        if (children.length) copy._children = children;
        else delete copy._children;
        return copy;
      }

      if (level === "branch") {
        copy._level = "branch";
        copy._key = node.id_cabang || "";
        copy._companyKey = parentCompany ? parentCompany.id_perusahaan || parentCompany._key || "" : "";
        copy._branchKey = copy._key;
        copy._name = node.nama_cabang || "";
        copy._id = node.id_cabang || "";
        copy._desc = node.tipe_cabang || "";
        copy._loc = node.lokasi_kota || "";
        copy._status = node.status_cabang || "";
        copy._value = null;
        const children = this.decorateTree(Array.isArray(node._children) ? node._children : [], parentCompany, copy);
        if (children.length) copy._children = children;
        else delete copy._children;
        return copy;
      }

      copy._level = "product";
      copy._key = node.sku_produk || "";
      copy._companyKey = parentCompany ? parentCompany.id_perusahaan || parentCompany._key || "" : "";
      copy._branchKey = parentBranch ? parentBranch.id_cabang || parentBranch._key || "" : "";
      copy._name = node.nama_produk || "";
      copy._id = node.sku_produk || "";
      copy._desc = node.deskripsi_produk || "";
      copy._loc = node.lokasi_produk || "";
      copy._status = "";
      copy._value = node.harga !== undefined && node.harga !== null && node.harga !== "" ? Number(node.harga) || 0 : null;
      delete copy._children;
      return copy;
    });
  }

  countLevels(nodes, counts)
  {
    nodes.forEach((node) => {
      if (node._level === "company") counts.companies += 1;
      else if (node._level === "branch") counts.branches += 1;
      else if (node._level === "product") counts.products += 1;
      this.countLevels(Array.isArray(node._children) ? node._children : [], counts);
    });
  }

  buildViewModel()
  {
    let tree = this.filterByStatus();
    const query = this.query.trim().toLowerCase();
    if (query) tree = this.filterBySearch(tree, query);

    tree = this.decorateTree(tree);
    const counts = { companies: 0, branches: 0, products: 0 };
    this.countLevels(tree, counts);

    const totals = this.store.stats();
    return {
      tree,
      counts,
      totalRows: totals.companies + totals.branches + totals.products,
    };
  }

  expandAllRows()
  {
    if (!this.table) return;
    const expandPass = (pass) => {
      if (!this.el.table || pass > 6) return;
      const markers = this.el.table.querySelectorAll(
        ".tabulator-data-tree-control .tabulator-data-tree-control-expand"
      );
      if (!markers.length) return;
      markers.forEach((marker) => {
        const control = marker.closest(".tabulator-data-tree-control");
        if (control) control.click();
      });
      window.setTimeout(() => expandPass(pass + 1), 30);
    };
    try {
      expandPass(0);
    } catch {
      /* noop */
    }
  }

  refreshTableData()
  {
    const view = this.buildViewModel();
    this.view = view;
    this.updateResultInfo();

    if (!this.table) return;
    if (!this.tableBuilt) {
      this.pendingRefresh = true;
      return;
    }
    try {
      const result = this.table.setData(view.tree);
      if (result && typeof result.then === "function") {
        result.then(() => {
          if (this.query.trim()) this.expandAllRows();
          this.refreshIcons();
        }).catch(() => {});
      } else if (this.query.trim()) {
        window.setTimeout(() => this.expandAllRows(), 30);
      }
    } catch (error) {
      console.error("[data-management] Gagal memperbarui tabel", error);
    }
    this.refreshIcons();
  }

  updateResultInfo()
  {
    if (!this.el.resultInfo) return;
    const counts = this.view.counts || { companies: 0, branches: 0, products: 0 };
    const shown = counts.companies + counts.branches + counts.products;
    this.el.resultInfo.textContent = this.locale.text("resultInfo", {
      shown,
      total: this.view.totalRows || shown,
      companies: counts.companies,
      branches: counts.branches,
      products: counts.products,
    });
  }

  updateStats()
  {
    const stats = this.store.stats();
    const setText = (el, value) => {
      if (el) el.textContent = String(value);
    };

    setText(this.el.heroCompanies, stats.companies);
    setText(this.el.heroBranches, stats.branches);
    setText(this.el.heroProducts, stats.products);
    setText(this.el.kpiCompanies, stats.companies);
    setText(this.el.kpiBranches, stats.branches);
    setText(this.el.kpiProducts, stats.products);
    setText(this.el.kpiValue, this.locale.currency(stats.totalValue));
  }

  updateAll()
  {
    this.updateStats();
    this.refreshTableData();
    this.renderCharts();
  }

  destroyCharts()
  {
    ["statusChart", "valueChart"].forEach((key) => {
      if (this[key]) {
        try {
          this[key].destroy();
        } catch {
          /* noop */
        }
        this[key] = null;
      }
    });
  }

  renderCharts()
  {
    if (!this.el.chartStatus || !this.el.chartValue || !window.ApexCharts) return;

    this.destroyCharts();
    this.el.chartStatus.innerHTML = "";
    this.el.chartValue.innerHTML = "";

    const stats = this.store.stats();
    const dark = this.isDark();
    const locale = this.locale;
    const foreColor = dark ? "#cbd5e1" : "#475569";
    const mutedColor = dark ? "#94a3b8" : "#64748b";
    const gridColor = dark ? "#1e293b" : "#e2e8f0";
    const surface = dark ? "#0f172a" : "#ffffff";
    const strong = dark ? "#f1f5f9" : "#0f172a";

    try {
      const statusOptions = {
        chart: {
          type: "donut",
          height: 300,
          background: "transparent",
          fontFamily: "Inter, sans-serif",
          foreColor,
          toolbar: { show: false },
          animations: { enabled: true },
        },
        series: [stats.activeCompanies, stats.inactiveCompanies],
        labels: [locale.statusLabel("Aktif"), locale.statusLabel("Nonaktif")],
        colors: ["#10b981", "#ef4444"],
        stroke: { colors: [surface], width: 2 },
        dataLabels: {
          enabled: true,
          formatter: (value) => `${Math.round(value)}%`,
          style: { fontSize: "11px", fontWeight: 600 },
        },
        legend: {
          position: "bottom",
          horizontalAlign: "center",
          labels: { colors: foreColor },
          markers: { width: 10, height: 10, radius: 10 },
          itemMargin: { horizontal: 10, vertical: 4 },
        },
        plotOptions: {
          pie: {
            donut: {
              size: "68%",
              labels: {
                show: true,
                name: { show: true, fontSize: "12px", color: mutedColor, offsetY: -6 },
                value: { show: true, fontSize: "20px", fontWeight: 800, color: strong, offsetY: 16 },
                total: {
                  show: true,
                  label: locale.text("chart.total"),
                  fontSize: "11px",
                  color: mutedColor,
                  formatter: (w) =>
                    String(w.globals.seriesTotals.reduce((total, value) => total + Number(value || 0), 0)),
                },
              },
            },
          },
        },
        tooltip: { theme: dark ? "dark" : "light" },
        noData: { text: locale.text("chart.noData") },
      };

      this.statusChart = new window.ApexCharts(this.el.chartStatus, statusOptions);
      this.statusChart.render();

      const entries = stats.companyValues
        .slice()
        .sort((a, b) => b.value - a.value)
        .slice(0, 6);

      const valueOptions = {
        chart: {
          type: "bar",
          height: 300,
          background: "transparent",
          fontFamily: "Inter, sans-serif",
          foreColor,
          toolbar: { show: false },
          animations: { enabled: true },
        },
        series: [{ name: locale.text("chart.productValue"), data: entries.map((entry) => entry.value) }],
        colors: ["#3b82f6"],
        plotOptions: {
          bar: { horizontal: true, borderRadius: 5, barHeight: "52%", distributed: false },
        },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ["transparent"] },
        grid: { borderColor: gridColor, strokeDashArray: 4, padding: { right: 12, left: 8 } },
        xaxis: {
          categories: entries.map((entry) => entry.name),
          labels: {
            style: { colors: mutedColor, fontSize: "10px" },
            formatter: (value) => locale.compactCurrency(Number(value)),
          },
          axisBorder: { color: gridColor },
          axisTicks: { color: gridColor },
        },
        yaxis: {
          labels: { style: { colors: foreColor, fontSize: "11px" }, maxWidth: 150 },
        },
        tooltip: {
          theme: dark ? "dark" : "light",
          x: { show: true },
          y: { formatter: (value) => locale.currency(value) },
        },
        noData: { text: locale.text("chart.noData") },
      };

      this.valueChart = new window.ApexCharts(this.el.chartValue, valueOptions);
      this.valueChart.render();
    } catch (error) {
      console.error("[data-management] Gagal merender grafik", error);
    }
  }

  bindEvents()
  {
    if (this.el.table) {
      this.el.table.addEventListener("click", (event) => this.handleTableClick(event));
    }

    if (this.el.search) {
      this.el.search.addEventListener("input", () => {
        window.clearTimeout(this.searchTimer);
        this.searchTimer = window.setTimeout(() => {
          this.query = this.el.search.value || "";
          this.refreshTableData();
        }, 160);
      });
    }

    if (this.el.filterStatus) {
      this.el.filterStatus.addEventListener("change", () => {
        this.status = this.el.filterStatus.value || "all";
        this.refreshTableData();
      });
    }

    if (this.el.resetBtn) this.el.resetBtn.addEventListener("click", () => this.requestReset());
    if (this.el.addBtn) this.el.addBtn.addEventListener("click", () => this.openForm({ mode: "create", level: "company" }));
    if (this.el.importBtn) this.el.importBtn.addEventListener("click", () => this.openImportModal());

    if (this.el.exportCsvBtn) this.el.exportCsvBtn.addEventListener("click", () => this.exportCsv());
    if (this.el.exportXlsxBtn) this.el.exportXlsxBtn.addEventListener("click", () => this.exportXlsx());
    if (this.el.exportPdfBtn) this.el.exportPdfBtn.addEventListener("click", () => this.exportPdf());

    const closePairs = [
      [this.el.formBackdrop, this.el.formModal],
      [this.el.formClose, this.el.formModal],
      [this.el.formCancel, this.el.formModal],
      [this.el.importBackdrop, this.el.importModal],
      [this.el.importClose, this.el.importModal],
      [this.el.importCancel, this.el.importModal],
      [this.el.confirmBackdrop, this.el.confirmModal],
      [this.el.confirmClose, this.el.confirmModal],
      [this.el.confirmCancel, this.el.confirmModal],
    ];
    closePairs.forEach(([trigger, modal]) => {
      if (!trigger || !modal) return;
      trigger.addEventListener("click", () => {
        if (modal === this.el.confirmModal) this.confirmAction = null;
        this.closeModal(modal);
      });
    });

    if (this.el.dataForm) {
      this.el.dataForm.addEventListener("submit", (event) => this.submitForm(event));
      this.el.dataForm.addEventListener("input", (event) => {
        if (event.target && event.target.classList) event.target.classList.remove("ez-dm-input--invalid");
        if (this.el.formError) this.el.formError.classList.add("hidden");
      });
      this.el.dataForm.addEventListener("change", (event) => {
        if (event.target && event.target.classList) event.target.classList.remove("ez-dm-input--invalid");
      });
    }

    if (this.el.level) {
      this.el.level.addEventListener("change", () => this.syncFormLevel());
    }

    if (this.el.parentCompany) {
      this.el.parentCompany.addEventListener("change", () => {
        this.populateBranchSelect(this.el.parentCompany.value, "");
      });
    }

    if (this.el.importFile) {
      this.el.importFile.addEventListener("change", () => {
        const file = this.el.importFile.files && this.el.importFile.files[0] ? this.el.importFile.files[0] : null;
        this.setImportFile(file);
      });
    }

    if (this.el.importDrop) {
      ["dragenter", "dragover"].forEach((name) => {
        this.el.importDrop.addEventListener(name, (event) => {
          event.preventDefault();
          this.el.importDrop.classList.add("ez-dm-file-drop--active");
        });
      });
      ["dragleave", "dragend"].forEach((name) => {
        this.el.importDrop.addEventListener(name, () => {
          this.el.importDrop.classList.remove("ez-dm-file-drop--active");
        });
      });
      this.el.importDrop.addEventListener("drop", (event) => {
        event.preventDefault();
        this.el.importDrop.classList.remove("ez-dm-file-drop--active");
        const file = event.dataTransfer && event.dataTransfer.files ? event.dataTransfer.files[0] : null;
        if (file) this.setImportFile(file);
      });
    }

    if (this.el.templateBtn) this.el.templateBtn.addEventListener("click", () => this.downloadTemplate());
    if (this.el.importForm) {
      this.el.importForm.addEventListener("submit", (event) => this.submitImport(event));
    }

    if (this.el.confirmOk) {
      this.el.confirmOk.addEventListener("click", () => {
        const action = this.confirmAction;
        this.confirmAction = null;
        this.closeModal(this.el.confirmModal);
        if (typeof action === "function") action();
      });
    }

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape") return;
      if (this.el.confirmModal && !this.el.confirmModal.classList.contains("hidden")) {
        this.confirmAction = null;
        this.closeModal(this.el.confirmModal);
      } else if (this.el.formModal && !this.el.formModal.classList.contains("hidden")) {
        this.closeModal(this.el.formModal);
      } else if (this.el.importModal && !this.el.importModal.classList.contains("hidden")) {
        this.closeModal(this.el.importModal);
      }
    });
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event && event.detail ? event.detail.lang : this.locale.detectLanguage();
      const normalized = nextLang === "en" ? "en" : "id";
      if (normalized === this.locale.lang) return;
      this.locale.setLanguage(normalized);
      this.buildTable();
      this.updateStats();
      this.updateResultInfo();
      this.renderCharts();
      this.refreshIcons();
      if (this.el.formModal && !this.el.formModal.classList.contains("hidden")) {
        this.updateFormChrome();
        this.populateCompanySelect(this.el.parentCompany ? this.el.parentCompany.value : "");
        this.populateBranchSelect(this.el.parentCompany ? this.el.parentCompany.value : "", this.el.parentBranch ? this.el.parentBranch.value : "");
      }
    });

    document.addEventListener("eaz:themechange", () => {
      this.renderCharts();
    });
  }

  openModal(modal)
  {
    if (!modal) return;
    modal.classList.remove("hidden");
    modal.setAttribute("aria-hidden", "false");
  }

  closeModal(modal)
  {
    if (!modal) return;
    modal.classList.add("hidden");
    modal.setAttribute("aria-hidden", "true");
  }

  openConfirm({ title, message, confirmLabel, onConfirm })
  {
    if (!this.el.confirmModal) return;
    if (this.el.confirmTitle) this.el.confirmTitle.textContent = title;
    if (this.el.confirmMessage) this.el.confirmMessage.textContent = message;
    if (this.el.confirmOkLabel) this.el.confirmOkLabel.textContent = confirmLabel;
    this.confirmAction = onConfirm || null;
    this.openModal(this.el.confirmModal);
  }

  populateCompanySelect(selectedId = "")
  {
    if (!this.el.parentCompany) return;
    const esc = DataManagementHtml.escape;
    const options = [`<option value="">${esc(this.locale.text("form.selectCompany"))}</option>`];
    this.store.data.forEach((company) => {
      const id = company.id_perusahaan || "";
      const name = company.nama_perusahaan || "";
      options.push(`<option value="${esc(id)}">${esc(id ? `${name} (${id})` : name)}</option>`);
    });
    this.el.parentCompany.innerHTML = options.join("");
    if (selectedId && this.store.data.some((company) => company.id_perusahaan === selectedId)) {
      this.el.parentCompany.value = selectedId;
    }
  }

  populateBranchSelect(companyId = "", selectedId = "")
  {
    if (!this.el.parentBranch) return;
    const esc = DataManagementHtml.escape;
    const options = [`<option value="">${esc(this.locale.text("form.selectBranch"))}</option>`];
    const company = this.store.data.find((item) => item.id_perusahaan === companyId);
    const branches = company && Array.isArray(company._children) ? company._children : [];
    branches.forEach((branch) => {
      const id = branch.id_cabang || "";
      const name = branch.nama_cabang || "";
      options.push(`<option value="${esc(id)}">${esc(id ? `${name} (${id})` : name)}</option>`);
    });
    this.el.parentBranch.innerHTML = options.join("");
    if (selectedId && branches.some((branch) => branch.id_cabang === selectedId)) {
      this.el.parentBranch.value = selectedId;
    }
  }

  syncFormLevel()
  {
    const level = this.editing ? this.editing.level : this.el.level ? this.el.level.value : "company";
    if (this.el.fieldsCompany) this.el.fieldsCompany.classList.toggle("hidden", level !== "company");
    if (this.el.fieldsBranch) this.el.fieldsBranch.classList.toggle("hidden", level !== "branch");
    if (this.el.fieldsProduct) this.el.fieldsProduct.classList.toggle("hidden", level !== "product");
    if (this.el.parentCompanyGroup) {
      this.el.parentCompanyGroup.classList.toggle("hidden", !(level === "branch" || level === "product"));
    }
    if (this.el.parentBranchGroup) {
      this.el.parentBranchGroup.classList.toggle("hidden", level !== "product");
    }
  }

  updateFormChrome()
  {
    const level = this.editing ? this.editing.level : this.el.level ? this.el.level.value : "company";
    const isEdit = Boolean(this.editing);
    const subtitleKey =
      level === "branch" ? "form.levelSubtitleBranch" : level === "product" ? "form.levelSubtitleProduct" : "form.levelSubtitleCompany";
    if (this.el.formTitle) this.el.formTitle.textContent = this.locale.text(isEdit ? "form.editTitle" : "form.addTitle");
    if (this.el.formSubtitle) {
      this.el.formSubtitle.textContent = this.locale.text(isEdit ? "form.editSubtitle" : subtitleKey);
    }
    if (this.el.formSubmitLabel) {
      this.el.formSubmitLabel.textContent = this.locale.text(isEdit ? "form.submitEdit" : "form.submitCreate");
    }
  }

  clearFormErrors()
  {
    if (this.el.formError) {
      this.el.formError.textContent = "";
      this.el.formError.classList.add("hidden");
    }
    if (!this.el.dataForm) return;
    this.el.dataForm.querySelectorAll(".ez-dm-input--invalid").forEach((field) => {
      field.classList.remove("ez-dm-input--invalid");
    });
  }

  showFormError(message, fields = [])
  {
    if (this.el.formError) {
      this.el.formError.textContent = message;
      this.el.formError.classList.remove("hidden");
    }
    fields.forEach((field) => {
      if (field && field.classList) field.classList.add("ez-dm-input--invalid");
    });
    if (fields[0] && typeof fields[0].focus === "function") {
      window.setTimeout(() => fields[0].focus(), 20);
    }
  }

  fillFormValues(found)
  {
    const node = found.node;
    const level = this.editing ? this.editing.level : this.nodeLevel(node);

    if (level === "company") {
      this.el.namaPerusahaan.value = node.nama_perusahaan || "";
      this.el.idPerusahaan.value = node.id_perusahaan || "";
      this.el.bidangUsaha.value = node.bidang_usaha || "";
      this.el.lokasiPerusahaan.value = node.lokasi_perusahaan || "";
      this.el.statusPerusahaan.value = node.status_perusahaan === "Nonaktif" ? "Nonaktif" : "Aktif";
    } else if (level === "branch") {
      this.el.namaCabang.value = node.nama_cabang || "";
      this.el.idCabang.value = node.id_cabang || "";
      this.el.tipeCabang.value = node.tipe_cabang || "";
      this.el.lokasiKota.value = node.lokasi_kota || "";
      this.el.kepalaCabang.value = node.kepala_cabang || "";
      this.el.statusCabang.value = node.status_cabang === "Nonaktif" ? "Nonaktif" : "Operasional";
    } else {
      this.el.namaProduk.value = node.nama_produk || "";
      this.el.skuProduk.value = node.sku_produk || "";
      this.el.deskripsiProduk.value = node.deskripsi_produk || "";
      this.el.lokasiProduk.value = node.lokasi_produk || "";
      this.el.kategoriProduk.value = node.kategori_produk || "";
      this.el.harga.value = node.harga !== undefined && node.harga !== null ? node.harga : "";
    }
  }

  openForm(options = {})
  {
    if (!this.el.formModal || !this.el.dataForm) return;

    const mode = options.mode === "edit" ? "edit" : "create";
    const level = options.level || "company";
    this.editing = mode === "edit" ? { level, key: options.key || "" } : null;

    this.el.dataForm.reset();
    this.clearFormErrors();

    if (this.el.level) {
      this.el.level.disabled = mode === "edit";
      this.el.level.value = level;
    }

    let selectedCompany = options.parentCompanyId || "";
    let selectedBranch = options.parentBranchId || "";

    if (mode === "edit") {
      const found = this.store.findNode(level, options.key || "");
      if (!found) return;
      selectedCompany = found.parentCompany ? found.parentCompany.id_perusahaan || "" : "";
      selectedBranch = found.parentBranch ? found.parentBranch.id_cabang || "" : "";
      this.populateCompanySelect(selectedCompany);
      this.populateBranchSelect(selectedCompany, selectedBranch);
      this.fillFormValues(found);
    } else {
      this.populateCompanySelect(selectedCompany);
      this.populateBranchSelect(this.el.parentCompany ? this.el.parentCompany.value : "", selectedBranch);
    }

    this.syncFormLevel();
    this.updateFormChrome();
    this.openModal(this.el.formModal);
    this.refreshIcons();

    window.setTimeout(() => {
      const focusTarget =
        mode === "edit"
          ? level === "company"
            ? this.el.namaPerusahaan
            : level === "branch"
            ? this.el.namaCabang
            : this.el.namaProduk
          : this.el.level;
      if (focusTarget && typeof focusTarget.focus === "function") focusTarget.focus();
    }, 60);
  }

  validateForm()
  {
    this.clearFormErrors();
    if (!this.el.dataForm) return null;

    const level = this.editing ? this.editing.level : this.el.level ? this.el.level.value : "company";
    const required = () => this.locale.text("validation.requiredFields");

    if (level === "company") {
      const nama = this.el.namaPerusahaan.value.trim();
      const id = this.el.idPerusahaan.value.trim();
      const bidang = this.el.bidangUsaha.value.trim();
      const lokasi = this.el.lokasiPerusahaan.value.trim();
      const missing = [];
      if (!nama) missing.push(this.el.namaPerusahaan);
      if (!id) missing.push(this.el.idPerusahaan);
      if (!bidang) missing.push(this.el.bidangUsaha);
      if (!lokasi) missing.push(this.el.lokasiPerusahaan);
      if (missing.length) {
        this.showFormError(required(), missing);
        return null;
      }
      const duplicate = this.store.findNode("company", id);
      if (duplicate && !(this.editing && this.editing.level === "company" && this.editing.key === id)) {
        this.showFormError(this.locale.text("validation.uniqueCompanyId"), [this.el.idPerusahaan]);
        return null;
      }
      return {
        level,
        name: nama,
        id,
        desc: bidang,
        loc: lokasi,
        status: this.el.statusPerusahaan.value || "Aktif",
      };
    }

    if (level === "branch") {
      const parentCompanyId = this.el.parentCompany.value;
      const parentCompany = this.store.findNode("company", parentCompanyId);
      if (!parentCompanyId || !parentCompany) {
        this.showFormError(this.locale.text("validation.selectCompany"), [this.el.parentCompany]);
        return null;
      }
      const nama = this.el.namaCabang.value.trim();
      const id = this.el.idCabang.value.trim();
      const tipe = this.el.tipeCabang.value.trim();
      const lokasi = this.el.lokasiKota.value.trim();
      const kepala = this.el.kepalaCabang.value.trim();
      const missing = [];
      if (!nama) missing.push(this.el.namaCabang);
      if (!id) missing.push(this.el.idCabang);
      if (!tipe) missing.push(this.el.tipeCabang);
      if (!lokasi) missing.push(this.el.lokasiKota);
      if (missing.length) {
        this.showFormError(required(), missing);
        return null;
      }
      const duplicate = this.store.findNode("branch", id);
      if (duplicate && !(this.editing && this.editing.level === "branch" && this.editing.key === id)) {
        this.showFormError(this.locale.text("validation.uniqueBranchId"), [this.el.idCabang]);
        return null;
      }
      return {
        level,
        name: nama,
        id,
        desc: tipe,
        loc: lokasi,
        head: kepala,
        status: this.el.statusCabang.value || "Operasional",
        parentCompanyId,
      };
    }

    const parentCompanyId = this.el.parentCompany.value;
    const parentCompany = this.store.findNode("company", parentCompanyId);
    if (!parentCompanyId || !parentCompany) {
      this.showFormError(this.locale.text("validation.selectCompany"), [this.el.parentCompany]);
      return null;
    }
    const parentBranchId = this.el.parentBranch.value;
    const parentBranch = this.store.findNode("branch", parentBranchId);
    if (!parentBranchId || !parentBranch) {
      this.showFormError(this.locale.text("validation.selectBranch"), [this.el.parentBranch]);
      return null;
    }
    if (!parentBranch.parentCompany || parentBranch.parentCompany.id_perusahaan !== parentCompanyId) {
      this.showFormError(this.locale.text("validation.invalidBranch"), [this.el.parentBranch]);
      return null;
    }
    const nama = this.el.namaProduk.value.trim();
    const sku = this.el.skuProduk.value.trim();
    const deskripsi = this.el.deskripsiProduk.value.trim();
    const lokasi = this.el.lokasiProduk.value.trim();
    const kategori = this.el.kategoriProduk.value.trim();
    const missing = [];
    if (!nama) missing.push(this.el.namaProduk);
    if (!sku) missing.push(this.el.skuProduk);
    if (!deskripsi) missing.push(this.el.deskripsiProduk);
    if (!lokasi) missing.push(this.el.lokasiProduk);
    if (!kategori) missing.push(this.el.kategoriProduk);
    if (missing.length) {
      this.showFormError(required(), missing);
      return null;
    }
    const priceRaw = this.el.harga.value.trim();
    const price = Number(priceRaw);
    if (priceRaw === "" || !Number.isFinite(price) || price < 0) {
      this.showFormError(this.locale.text("validation.invalidPrice"), [this.el.harga]);
      return null;
    }
    const duplicate = this.store.findNode("product", sku);
    if (duplicate && !(this.editing && this.editing.level === "product" && this.editing.key === sku)) {
      this.showFormError(this.locale.text("validation.uniqueProductSku"), [this.el.skuProduk]);
      return null;
    }
    return {
      level,
      name: nama,
      id: sku,
      desc: deskripsi,
      loc: lokasi,
      category: kategori,
      price,
      parentCompanyId,
      parentBranchId,
    };
  }

  createNode(level, values)
  {
    if (level === "company") {
      this.store.data.push({
        nama_perusahaan: values.name,
        id_perusahaan: values.id,
        bidang_usaha: values.desc,
        lokasi_perusahaan: values.loc,
        status_perusahaan: values.status,
        _children: [],
      });
      return;
    }

    if (level === "branch") {
      const company = this.store.findNode("company", values.parentCompanyId);
      if (!company) return;
      if (!Array.isArray(company.node._children)) company.node._children = [];
      company.node._children.push({
        nama_cabang: values.name,
        id_cabang: values.id,
        tipe_cabang: values.desc,
        lokasi_kota: values.loc,
        status_cabang: values.status,
        kepala_cabang: values.head,
        _children: [],
      });
      return;
    }

    const branch = this.store.findNode("branch", values.parentBranchId);
    if (!branch) return;
    if (!Array.isArray(branch.node._children)) branch.node._children = [];
    branch.node._children.push({
      nama_produk: values.name,
      sku_produk: values.id,
      deskripsi_produk: values.desc,
      lokasi_produk: values.loc,
      kategori_produk: values.category,
      harga: values.price,
      _children: [],
    });
  }

  updateNode(found, level, values)
  {
    const node = found.node;
    if (!Array.isArray(node._children)) node._children = [];

    if (level === "company") {
      node.nama_perusahaan = values.name;
      node.id_perusahaan = values.id;
      node.bidang_usaha = values.desc;
      node.lokasi_perusahaan = values.loc;
      node.status_perusahaan = values.status;
      return;
    }

    if (level === "branch") {
      node.nama_cabang = values.name;
      node.id_cabang = values.id;
      node.tipe_cabang = values.desc;
      node.lokasi_kota = values.loc;
      node.status_cabang = values.status;
      node.kepala_cabang = values.head;

      const oldParentId = found.parentCompany ? found.parentCompany.id_perusahaan : "";
      if (values.parentCompanyId !== oldParentId) {
        const target = this.store.findNode("company", values.parentCompanyId);
        if (target) {
          found.parentList.splice(found.index, 1);
          if (!Array.isArray(target.node._children)) target.node._children = [];
          target.node._children.push(node);
        }
      }
      return;
    }

    node.nama_produk = values.name;
    node.sku_produk = values.id;
    node.deskripsi_produk = values.desc;
    node.lokasi_produk = values.loc;
    node.kategori_produk = values.category;
    node.harga = values.price;

    const oldBranchId = found.parentBranch ? found.parentBranch.id_cabang : "";
    if (values.parentBranchId !== oldBranchId) {
      const target = this.store.findNode("branch", values.parentBranchId);
      if (target) {
        found.parentList.splice(found.index, 1);
        if (!Array.isArray(target.node._children)) target.node._children = [];
        target.node._children.push(node);
      }
    }
  }

  submitForm(event)
  {
    event.preventDefault();
    const values = this.validateForm();
    if (!values) return;

    const level = values.level;

    if (this.editing) {
      const found = this.store.findNode(level, this.editing.key);
      if (!found) {
        this.closeModal(this.el.formModal);
        return;
      }
      this.updateNode(found, level, values);
      this.store.save();
      this.updateAll();
      this.closeModal(this.el.formModal);
      this.notify(
        "success",
        this.locale.text("notify.updatedTitle"),
        this.locale.text("notify.updatedText", { name: values.name })
      );
    } else {
      this.createNode(level, values);
      this.store.save();
      this.updateAll();
      this.closeModal(this.el.formModal);
      this.notify(
        "success",
        this.locale.text("notify.savedTitle"),
        this.locale.text("notify.savedText", { name: values.name })
      );
    }
  }

  requestDelete(level, key)
  {
    const found = this.store.findNode(level, key);
    if (!found) return;
    const name = this.nodeName(found.node, level);
    const children = this.countDescendants(found.node);
    const message = children
      ? this.locale.text("confirm.deleteWithChildren", { name, count: children })
      : this.locale.text("confirm.deleteMessage", { name });

    this.openConfirm({
      title: this.locale.text("confirm.title"),
      message,
      confirmLabel: this.locale.text("confirm.deleteLabel"),
      onConfirm: () => {
        const current = this.store.findNode(level, key);
        if (!current) return;
        current.parentList.splice(current.index, 1);
        this.store.save();
        this.updateAll();
        this.notify(
          "success",
          this.locale.text("notify.deletedTitle"),
          this.locale.text("notify.deletedText", { name })
        );
      },
    });
  }

  requestReset()
  {
    this.openConfirm({
      title: this.locale.text("confirm.title"),
      message: this.locale.text("confirm.resetMessage"),
      confirmLabel: this.locale.text("confirm.resetLabel"),
      onConfirm: () => {
        this.store.reset();
        this.query = "";
        this.status = "all";
        if (this.el.search) this.el.search.value = "";
        if (this.el.filterStatus) this.el.filterStatus.value = "all";
        this.updateAll();
        this.notify(
          "success",
          this.locale.text("notify.resetTitle"),
          this.locale.text("notify.resetText")
        );
      },
    });
  }

  openImportModal()
  {
    if (!this.el.importModal) return;
    if (this.el.importForm) this.el.importForm.reset();
    this.clearImportError();
    this.setImportFile(null);
    this.openModal(this.el.importModal);
  }

  setImportFile(file)
  {
    this.importFile = file || null;
    if (this.el.importFileName) {
      this.el.importFileName.textContent = file ? file.name : this.locale.text("importUi.dropText");
    }
  }

  clearImportError()
  {
    if (!this.el.importError) return;
    this.el.importError.textContent = "";
    this.el.importError.classList.add("hidden");
  }

  showImportError(message)
  {
    if (!this.el.importError) return;
    this.el.importError.textContent = message;
    this.el.importError.classList.remove("hidden");
  }

  normalizeHeader(value)
  {
    return String(value ?? "")
      .trim()
      .toLowerCase()
      .replace(/[()]/g, " ")
      .replace(/\s+/g, " ")
      .trim();
  }

  normalizeLevel(value)
  {
    const text = String(value ?? "").trim().toLowerCase();
    if (["perusahaan", "company", "companies", "corp"].includes(text)) return "company";
    if (["cabang", "branch", "branches"].includes(text)) return "branch";
    if (["produk", "product", "products", "item"].includes(text)) return "product";
    return null;
  }

  normalizeStatus(value, level)
  {
    if (level === "product") return "";
    const text = String(value ?? "").trim().toLowerCase();
    if (!text) return level === "company" ? "Aktif" : "Operasional";
    if (["active", "aktif"].includes(text)) return level === "branch" ? "Operasional" : "Aktif";
    if (["operational", "operasional"].includes(text)) return "Operasional";
    if (["inactive", "nonaktif", "non aktif", "non-active"].includes(text)) return "Nonaktif";
    if (level === "company") return text.includes("non") ? "Nonaktif" : "Aktif";
    return text.includes("non") ? "Nonaktif" : "Operasional";
  }

  parsePrice(value)
  {
    if (typeof value === "number") return Number.isFinite(value) ? value : NaN;
    let text = String(value ?? "").trim();
    if (!text) return NaN;
    text = text.replace(/^rp\.?\s*/i, "").replace(/\s+/g, "");
    if (/^-?\d+(\.\d+)?$/.test(text)) return Number(text);
    if (text.includes(",") && text.includes(".")) {
      if (text.lastIndexOf(",") > text.lastIndexOf(".")) {
        text = text.replace(/\./g, "").replace(",", ".");
      } else {
        text = text.replace(/,/g, "");
      }
    } else if (text.includes(",")) {
      if (/^-?\d{1,3}(,\d{3})+$/.test(text)) text = text.replace(/,/g, "");
      else text = text.replace(",", ".");
    } else if (/^-?\d{1,3}(\.\d{3})+$/.test(text)) {
      text = text.replace(/\./g, "");
    }
    const parsed = Number(text);
    return Number.isFinite(parsed) ? parsed : NaN;
  }

  parseCsv(text)
  {
    const input = String(text ?? "").replace(/^\uFEFF/, "");
    const firstLine = input.split(/\r?\n/)[0] || "";
    const delimiter = firstLine.includes(";") && !firstLine.includes(",") ? ";" : ",";
    const rows = [];
    let row = [];
    let field = "";
    let inQuotes = false;

    for (let i = 0; i < input.length; i += 1) {
      const char = input[i];
      if (inQuotes) {
        if (char === '"') {
          if (input[i + 1] === '"') {
            field += '"';
            i += 1;
          } else {
            inQuotes = false;
          }
        } else {
          field += char;
        }
      } else if (char === '"') {
        inQuotes = true;
      } else if (char === delimiter) {
        row.push(field);
        field = "";
      } else if (char === "\n") {
        row.push(field);
        rows.push(row);
        row = [];
        field = "";
      } else if (char === "\r") {
        if (input[i + 1] !== "\n") {
          row.push(field);
          rows.push(row);
          row = [];
          field = "";
        }
      } else {
        field += char;
      }
    }

    if (field !== "" || row.length) {
      row.push(field);
      rows.push(row);
    }
    return rows;
  }

  parseImportRows(rawRows)
  {
    const aliasMap = {
      level: ["level", "tingkat"],
      name: [
        "nama",
        "name",
        "nama perusahaan",
        "company name",
        "nama cabang",
        "branch name",
        "nama produk",
        "product name",
      ],
      id: ["id", "kode", "code", "sku", "id perusahaan", "id cabang", "sku produk"],
      desc: ["deskripsi", "description", "bidang usaha", "tipe cabang", "tipe"],
      loc: ["lokasi", "location", "kota", "lokasi kota"],
      status: ["status"],
      head: ["kepala cabang", "kepala", "branch head", "head"],
      category: ["kategori", "category", "kategori produk"],
      price: ["harga", "harga rp", "price", "nilai", "value"],
      parent: ["induk", "parent", "parent id", "induk id"],
    };

    let headerIndex = -1;
    for (let i = 0; i < rawRows.length; i += 1) {
      const row = Array.isArray(rawRows[i]) ? rawRows[i] : [];
      if (row.some((cell) => String(cell ?? "").trim() !== "")) {
        headerIndex = i;
        break;
      }
    }
    if (headerIndex < 0) throw new Error(this.locale.text("importErrors.emptyFile"));

    const header = (Array.isArray(rawRows[headerIndex]) ? rawRows[headerIndex] : []).map((cell) =>
      this.normalizeHeader(cell)
    );
    const indices = {};
    let matchedHeader = false;
    Object.keys(aliasMap).forEach((key) => {
      indices[key] = header.findIndex((cell) => aliasMap[key].includes(cell));
      if (indices[key] >= 0) matchedHeader = true;
    });

    let dataStart = headerIndex + 1;
    if (!matchedHeader) {
      // Impor sementara tanpa validasi: file tanpa header dikenali berdasarkan urutan kolom.
      indices.level = 0;
      indices.name = 1;
      indices.id = 2;
      indices.desc = 3;
      indices.loc = 4;
      indices.status = 5;
      indices.head = 6;
      indices.category = 7;
      indices.price = 8;
      indices.parent = 9;
      dataStart = headerIndex;
    } else {
      if (indices.level < 0) indices.level = 0;
      if (indices.name < 0) indices.name = 1;
      if (indices.id < 0) indices.id = 2;
    }

    const rows = [];
    let autoIndex = 0;
    let skipped = 0;

    for (let i = dataStart; i < rawRows.length; i += 1) {
      const rawRow = Array.isArray(rawRows[i]) ? rawRows[i] : [];
      if (!rawRow.some((cell) => String(cell ?? "").trim() !== "")) continue;
      const cell = (key) => {
        const index = indices[key];
        if (index === undefined || index < 0) return "";
        return rawRow[index] === undefined || rawRow[index] === null ? "" : String(rawRow[index]).trim();
      };

      const rawLevel = cell("level");
      const level = this.normalizeLevel(rawLevel) || "";
      let id = cell("id");
      let name = cell("name");
      if (!id) {
        autoIndex += 1;
        id = `IMP-${autoIndex}`;
        while (rows.some((row) => row.id === id)) {
          autoIndex += 1;
          id = `IMP-${autoIndex}`;
        }
      }
      if (!name) name = id;

      rows.push({
        level,
        rawLevel,
        name,
        id,
        desc: cell("desc"),
        loc: cell("loc"),
        status: cell("status"),
        head: cell("head"),
        category: cell("category"),
        priceRaw: indices.price >= 0 ? rawRow[indices.price] : "",
        parent: cell("parent"),
      });
    }

    return { rows, skipped };
  }

  collectImportIds(data)
  {
    const companyIds = [];
    const branchIds = [];
    (data || []).forEach((company) => {
      if (!company || typeof company !== "object") return;
      if (company.id_perusahaan) companyIds.push(company.id_perusahaan);
      const branches = Array.isArray(company._children) ? company._children : [];
      branches.forEach((branch) => {
        if (branch && branch.id_cabang) branchIds.push(branch.id_cabang);
      });
    });
    return { companyIds, branchIds };
  }

  resolveImportLevels(rows, knownCompanyIds = [], knownBranchIds = [])
  {
    const companyIds = new Set(knownCompanyIds.filter(Boolean));
    const branchIds = new Set(knownBranchIds.filter(Boolean));
    rows.forEach((row) => {
      if (row.level === "company") companyIds.add(row.id);
      else if (row.level === "branch") branchIds.add(row.id);
    });

    return rows.map((row) => {
      let level = row.level;
      if (!level) {
        if (!row.parent) level = "company";
        else if (branchIds.has(row.parent)) level = "product";
        else level = "branch";
      }
      return { ...row, level };
    });
  }

  importMerge(rows)
  {
    const data = this.store.data;
    const known = this.collectImportIds(data);
    const resolved = this.resolveImportLevels(rows, known.companyIds, known.branchIds);
    let imported = 0;

    const ensureCompany = (id, name) => {
      const companyId = id || "TANPA-INDUK";
      const existing = this.store.findNode("company", companyId);
      if (existing) return existing.node;
      const node = {
        nama_perusahaan: name || (id ? `Induk ${id}` : "Tanpa Induk"),
        id_perusahaan: companyId,
        bidang_usaha: "",
        lokasi_perusahaan: "",
        status_perusahaan: "Aktif",
        _children: [],
      };
      data.push(node);
      return node;
    };

    const ensureBranch = (id, name) => {
      const branchId = id || "TANPA-CABANG";
      const existing = this.store.findNode("branch", branchId);
      if (existing) return existing.node;
      const company = ensureCompany(`INDUK-${branchId}`, `Induk ${branchId}`);
      if (!Array.isArray(company._children)) company._children = [];
      const node = {
        nama_cabang: name || branchId,
        id_cabang: branchId,
        tipe_cabang: "",
        lokasi_kota: "",
        status_cabang: "Operasional",
        kepala_cabang: "",
        _children: [],
      };
      company._children.push(node);
      return node;
    };

    resolved
      .filter((row) => row.level === "company")
      .forEach((row) => {
        const existing = this.store.findNode("company", row.id);
        if (existing) {
          const node = existing.node;
          node.nama_perusahaan = row.name;
          node.id_perusahaan = row.id;
          node.bidang_usaha = row.desc;
          node.lokasi_perusahaan = row.loc;
          node.status_perusahaan = this.normalizeStatus(row.status, "company");
          if (!Array.isArray(node._children)) node._children = [];
        } else {
          data.push({
            nama_perusahaan: row.name,
            id_perusahaan: row.id,
            bidang_usaha: row.desc,
            lokasi_perusahaan: row.loc,
            status_perusahaan: this.normalizeStatus(row.status, "company"),
            _children: [],
          });
        }
        imported += 1;
      });

    resolved
      .filter((row) => row.level === "branch")
      .forEach((row) => {
        const parentCompany = ensureCompany(row.parent, row.parent ? `Induk ${row.parent}` : "Tanpa Induk");
        const existing = this.store.findNode("branch", row.id);
        if (existing) {
          const node = existing.node;
          node.nama_cabang = row.name;
          node.id_cabang = row.id;
          node.tipe_cabang = row.desc;
          node.lokasi_kota = row.loc;
          node.status_cabang = this.normalizeStatus(row.status, "branch");
          node.kepala_cabang = row.head;
          if (!Array.isArray(node._children)) node._children = [];
          if (!existing.parentCompany || existing.parentCompany.id_perusahaan !== parentCompany.id_perusahaan) {
            existing.parentList.splice(existing.index, 1);
            if (!Array.isArray(parentCompany._children)) parentCompany._children = [];
            parentCompany._children.push(node);
          }
        } else {
          if (!Array.isArray(parentCompany._children)) parentCompany._children = [];
          parentCompany._children.push({
            nama_cabang: row.name,
            id_cabang: row.id,
            tipe_cabang: row.desc,
            lokasi_kota: row.loc,
            status_cabang: this.normalizeStatus(row.status, "branch"),
            kepala_cabang: row.head,
            _children: [],
          });
        }
        imported += 1;
      });

    resolved
      .filter((row) => row.level === "product")
      .forEach((row) => {
        const parentBranch = ensureBranch(row.parent, row.parent || "Tanpa Cabang");
        const parsedPrice = this.parsePrice(row.priceRaw);
        const price = Number.isFinite(parsedPrice) ? Math.max(0, parsedPrice) : 0;
        const existing = this.store.findNode("product", row.id);
        if (existing) {
          const node = existing.node;
          node.nama_produk = row.name;
          node.sku_produk = row.id;
          node.deskripsi_produk = row.desc;
          node.lokasi_produk = row.loc;
          node.kategori_produk = row.category;
          node.harga = price;
          if (!Array.isArray(node._children)) node._children = [];
          if (!existing.parentBranch || existing.parentBranch.id_cabang !== parentBranch.id_cabang) {
            existing.parentList.splice(existing.index, 1);
            if (!Array.isArray(parentBranch._children)) parentBranch._children = [];
            parentBranch._children.push(node);
          }
        } else {
          if (!Array.isArray(parentBranch._children)) parentBranch._children = [];
          parentBranch._children.push({
            nama_produk: row.name,
            sku_produk: row.id,
            deskripsi_produk: row.desc,
            lokasi_produk: row.loc,
            kategori_produk: row.category,
            harga: price,
            _children: [],
          });
        }
        imported += 1;
      });

    return { imported, skipped: 0 };
  }

  importReplace(rows)
  {
    const resolved = this.resolveImportLevels(rows, [], []);
    let imported = 0;
    const companies = new Map();
    const companyOrder = [];
    const branches = new Map();
    const products = new Map();

    const ensureCompany = (id, name) => {
      const companyId = id || "TANPA-INDUK";
      let node = companies.get(companyId);
      if (!node) {
        node = {
          nama_perusahaan: name || (id ? `Induk ${id}` : "Tanpa Induk"),
          id_perusahaan: companyId,
          bidang_usaha: "",
          lokasi_perusahaan: "",
          status_perusahaan: "Aktif",
          _children: [],
        };
        companies.set(companyId, node);
        companyOrder.push(node);
      }
      return node;
    };

    const ensureBranch = (id, name) => {
      const branchId = id || "TANPA-CABANG";
      let node = branches.get(branchId);
      if (!node) {
        const companyNode = ensureCompany(`INDUK-${branchId}`, `Induk ${branchId}`);
        node = {
          nama_cabang: name || branchId,
          id_cabang: branchId,
          tipe_cabang: "",
          lokasi_kota: "",
          status_cabang: "Operasional",
          kepala_cabang: "",
          _children: [],
        };
        branches.set(branchId, node);
        companyNode._children.push(node);
      }
      return node;
    };

    resolved
      .filter((row) => row.level === "company")
      .forEach((row) => {
        let node = companies.get(row.id);
        if (!node) {
          node = {
            nama_perusahaan: row.name,
            id_perusahaan: row.id,
            bidang_usaha: row.desc,
            lokasi_perusahaan: row.loc,
            status_perusahaan: this.normalizeStatus(row.status, "company"),
            _children: [],
          };
          companies.set(row.id, node);
          companyOrder.push(node);
        } else {
          node.nama_perusahaan = row.name;
          node.bidang_usaha = row.desc;
          node.lokasi_perusahaan = row.loc;
          node.status_perusahaan = this.normalizeStatus(row.status, "company");
        }
        imported += 1;
      });

    resolved
      .filter((row) => row.level === "branch")
      .forEach((row) => {
        const company = ensureCompany(row.parent, row.parent ? `Induk ${row.parent}` : "Tanpa Induk");
        let node = branches.get(row.id);
        if (!node) {
          node = {
            nama_cabang: row.name,
            id_cabang: row.id,
            tipe_cabang: row.desc,
            lokasi_kota: row.loc,
            status_cabang: this.normalizeStatus(row.status, "branch"),
            kepala_cabang: row.head,
            _children: [],
          };
          branches.set(row.id, node);
          company._children.push(node);
        } else {
          node.nama_cabang = row.name;
          node.tipe_cabang = row.desc;
          node.lokasi_kota = row.loc;
          node.status_cabang = this.normalizeStatus(row.status, "branch");
          node.kepala_cabang = row.head;
        }
        imported += 1;
      });

    resolved
      .filter((row) => row.level === "product")
      .forEach((row) => {
        const branch = ensureBranch(row.parent, row.parent || "Tanpa Cabang");
        const parsedPrice = this.parsePrice(row.priceRaw);
        const price = Number.isFinite(parsedPrice) ? Math.max(0, parsedPrice) : 0;
        let node = products.get(row.id);
        if (!node) {
          node = {
            nama_produk: row.name,
            sku_produk: row.id,
            deskripsi_produk: row.desc,
            lokasi_produk: row.loc,
            kategori_produk: row.category,
            harga: price,
            _children: [],
          };
          products.set(row.id, node);
          branch._children.push(node);
        } else {
          node.nama_produk = row.name;
          node.deskripsi_produk = row.desc;
          node.lokasi_produk = row.loc;
          node.kategori_produk = row.category;
          node.harga = price;
        }
        imported += 1;
      });

    this.store.data = companyOrder;
    return { imported, skipped: 0 };
  }

  async submitImport(event)
  {
    event.preventDefault();
    this.clearImportError();
    const file = this.importFile;

    if (!file) {
      this.showImportError(this.locale.text("importErrors.noFile"));
      return;
    }

    const fileName = String(file.name || "").toLowerCase();
    if (!/\.(csv|xlsx|xls|ods)$/.test(fileName)) {
      this.showImportError(this.locale.text("importErrors.unsupportedFile"));
      return;
    }

    try {
      let rawRows = [];
      if (fileName.endsWith(".csv")) {
        const text = await file.text();
        rawRows = this.parseCsv(text);
      } else {
        const ready = await this.ensureGlobal(() => Boolean(window.XLSX), "/assets/vendor/xlxs/xlsx.min.js");
        if (!ready) throw new Error(this.locale.text("importErrors.vendorXlsxMissing"));
        const buffer = await file.arrayBuffer();
        const workbook = window.XLSX.read(buffer, { type: "array" });
        const sheetName = workbook.SheetNames && workbook.SheetNames[0];
        const sheet = sheetName ? workbook.Sheets[sheetName] : null;
        if (!sheet) throw new Error(this.locale.text("importErrors.emptyFile"));
        rawRows = window.XLSX.utils.sheet_to_json(sheet, { header: 1, defval: "", raw: true });
      }

      if (!rawRows || rawRows.length < 2) {
        throw new Error(this.locale.text("importErrors.emptyFile"));
      }

      const parsed = this.parseImportRows(rawRows);
      if (!parsed.rows.length) {
        throw new Error(this.locale.text("importErrors.noValidRows"));
      }

      const checkedMode = this.el.importForm
        ? this.el.importForm.querySelector('input[name="import_mode"]:checked')
        : null;
      const mode = checkedMode && checkedMode.value === "replace" ? "replace" : "merge";
      const result = mode === "replace" ? this.importReplace(parsed.rows) : this.importMerge(parsed.rows);
      const skipped = parsed.skipped + result.skipped;

      this.store.save();
      this.updateAll();
      this.closeModal(this.el.importModal);
      this.notify(
        "success",
        this.locale.text("notify.importTitle"),
        this.locale.text("notify.importText", { imported: result.imported, skipped })
      );
    } catch (error) {
      console.error("[data-management] Gagal mengimpor data", error);
      this.showImportError(
        error && error.message
          ? error.message
          : this.locale.text("importErrors.readFailed", { message: "" })
      );
    }
  }

  downloadTemplate()
  {
    try {
      const headers = this.locale.pack().export.headers;
      const rows = [
        headers,
        [
          this.locale.levelLabel("company"),
          "PT. Contoh Baru",
          "CORP-900",
          "Teknologi Informasi",
          "Jakarta",
          this.locale.statusLabel("Aktif"),
          "",
          "",
          "",
          "",
        ],
        [
          this.locale.levelLabel("branch"),
          "Kantor Cabang Contoh",
          "BRANCH-CNT01",
          "Operasional",
          "Jakarta Selatan",
          this.locale.statusLabel("Operasional"),
          "Nama Kepala",
          "",
          "",
          "CORP-900",
        ],
        [
          this.locale.levelLabel("product"),
          "Produk Contoh",
          "SKU-CNT-01",
          "Deskripsi produk contoh",
          "Jakarta",
          "",
          "",
          "Kategori Contoh",
          15000000,
          "BRANCH-CNT01",
        ],
      ];
      const csv = `\uFEFF${rows.map((row) => row.map((cell) => this.csvCell(cell)).join(",")).join("\r\n")}`;
      this.downloadBlob(csv, "text/csv;charset=utf-8;", "template-impor-data.csv");
      this.notify(
        "success",
        this.locale.text("notify.templatetTitle"),
        this.locale.text("notify.templateText")
      );
    } catch (error) {
      console.error("[data-management] Gagal mengunduh template", error);
      this.notify("error", this.locale.text("notify.errorTitle"), this.locale.text("notify.templateFailed"));
    }
  }

  buildExportRows()
  {
    const rows = [];
    const walk = (nodes, level, parentId = "") => {
      (Array.isArray(nodes) ? nodes : []).forEach((node) => {
        if (!node || typeof node !== "object") return;
        if (level === "company") {
          rows.push([
            this.locale.levelLabel("company"),
            node.nama_perusahaan || "",
            node.id_perusahaan || "",
            node.bidang_usaha || "",
            node.lokasi_perusahaan || "",
            this.locale.statusLabel(node.status_perusahaan || ""),
            "",
            "",
            "",
            "",
          ]);
          walk(node._children, "branch", node.id_perusahaan || "");
          return;
        }
        if (level === "branch") {
          rows.push([
            this.locale.levelLabel("branch"),
            node.nama_cabang || "",
            node.id_cabang || "",
            node.tipe_cabang || "",
            node.lokasi_kota || "",
            this.locale.statusLabel(node.status_cabang || ""),
            node.kepala_cabang || "",
            "",
            "",
            parentId,
          ]);
          walk(node._children, "product", node.id_cabang || "");
          return;
        }
        rows.push([
          this.locale.levelLabel("product"),
          node.nama_produk || "",
          node.sku_produk || "",
          node.deskripsi_produk || "",
          node.lokasi_produk || "",
          "",
          "",
          node.kategori_produk || "",
          node.harga !== undefined && node.harga !== null ? node.harga : "",
          parentId,
        ]);
      });
    };
    walk(this.store.data, "company");
    return rows;
  }

  csvCell(value)
  {
    let text = String(value ?? "");
    if (/[",\n\r]/.test(text)) {
      text = `"${text.replace(/"/g, '""')}"`;
    }
    return text;
  }

  downloadBlob(content, type, filename)
  {
    const blob = new Blob([content], { type });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = filename;
    link.style.visibility = "hidden";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  exportCsv()
  {
    try {
      const headers = this.locale.pack().export.headers;
      const rows = [headers, ...this.buildExportRows()];
      const csv = `\uFEFF${rows.map((row) => row.map((cell) => this.csvCell(cell)).join(",")).join("\r\n")}`;
      this.downloadBlob(csv, "text/csv;charset=utf-8;", "data-perusahaan.csv");
      this.notify("success", this.locale.text("notify.exportTitle"), this.locale.text("notify.exportCsvText"));
    } catch (error) {
      console.error("[data-management] Gagal mengekspor CSV", error);
      this.notify("error", this.locale.text("notify.errorTitle"), this.locale.text("notify.exportCsvFailed"));
    }
  }

  async exportXlsx()
  {
    try {
      const ready = await this.ensureGlobal(() => Boolean(window.XLSX), "/assets/vendor/xlxs/xlsx.min.js");
      if (!ready) throw new Error(this.locale.text("notify.vendorMissing"));
      const headers = this.locale.pack().export.headers;
      const data = [headers, ...this.buildExportRows()];
      const sheet = window.XLSX.utils.aoa_to_sheet(data);
      sheet["!cols"] = [
        { wch: 12 },
        { wch: 28 },
        { wch: 16 },
        { wch: 32 },
        { wch: 16 },
        { wch: 12 },
        { wch: 18 },
        { wch: 20 },
        { wch: 14 },
        { wch: 16 },
      ];
      const book = window.XLSX.utils.book_new();
      window.XLSX.utils.book_append_sheet(book, sheet, this.locale.text("export.sheetName"));
      window.XLSX.writeFile(book, "data-perusahaan.xlsx");
      this.notify("success", this.locale.text("notify.exportTitle"), this.locale.text("notify.exportXlsxText"));
    } catch (error) {
      console.error("[data-management] Gagal mengekspor XLSX", error);
      this.notify("error", this.locale.text("notify.errorTitle"), this.locale.text("notify.exportXlsxFailed"));
    }
  }

  async exportPdf()
  {
    try {
      const readyPdf = await this.ensureGlobal(
        () => Boolean(window.jspdf && window.jspdf.jsPDF),
        "/assets/vendor/jspdf/jspdf.umd.min.js"
      );
      if (!readyPdf) throw new Error(this.locale.text("notify.vendorMissing"));
      const readyTable = await this.ensureGlobal(
        () =>
          Boolean(
            window.jspdf &&
              window.jspdf.jsPDF &&
              window.jspdf.jsPDF.API &&
              typeof window.jspdf.jsPDF.API.autoTable === "function"
          ),
        "/assets/vendor/jspdf/jspdf.plugin.autotable.min.js"
      );
      if (!readyTable) throw new Error(this.locale.text("notify.vendorMissing"));

      const { jsPDF } = window.jspdf;
      const doc = new jsPDF({ orientation: "landscape", unit: "mm", format: "a4" });
      const rows = this.buildExportRows();
      const headers = this.locale.pack().export.headers;

      doc.setFontSize(13);
      doc.setTextColor(30, 41, 59);
      doc.text(this.locale.text("export.pdfTitle"), 14, 14);
      doc.setFontSize(8);
      doc.setTextColor(100, 116, 139);
      doc.text(this.locale.text("export.pdfMeta", { total: rows.length }), 14, 20);

      const body = rows.map((row) =>
        row.map((cell, index) => {
          if (index === 8 && cell !== "" && cell !== null && cell !== undefined) {
            const numeric = Number(cell);
            return Number.isFinite(numeric) ? this.locale.currency(numeric) : String(cell);
          }
          return String(cell ?? "");
        })
      );

      doc.autoTable({
        head: [headers],
        body,
        startY: 24,
        styles: { fontSize: 7, cellPadding: 1.4, overflow: "linebreak", valign: "middle" },
        headStyles: { fillColor: [37, 99, 235], textColor: 255, fontStyle: "bold", fontSize: 7.5 },
        alternateRowStyles: { fillColor: [248, 250, 252] },
        margin: { left: 8, right: 8, top: 12, bottom: 12 },
        didDrawPage: (data) => {
          const pageWidth = doc.internal.pageSize.getWidth();
          const pageHeight = doc.internal.pageSize.getHeight();
          doc.setFontSize(8);
          doc.setTextColor(120, 120, 130);
          doc.text(String(data.pageNumber || 1), pageWidth - 12, pageHeight - 6);
        },
      });

      doc.save("data-perusahaan.pdf");
      this.notify("success", this.locale.text("notify.exportTitle"), this.locale.text("notify.exportPdfText"));
    } catch (error) {
      console.error("[data-management] Gagal mengekspor PDF", error);
      this.notify("error", this.locale.text("notify.errorTitle"), this.locale.text("notify.exportPdfFailed"));
    }
  }
}

function initDataManagementPage()
{
  if (window.dataManagementController) return;
  const controller = new DataManagementController();
  window.dataManagementController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initDataManagementPage);
} else {
  initDataManagementPage();
}

