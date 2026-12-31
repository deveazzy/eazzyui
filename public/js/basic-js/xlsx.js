/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const XLSX_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    light: "Terang",
    dark: "Gelap",
    libraryMissing: "Library SheetJS belum dimuat.",
    nameLabel: "Nama",
    departmentLabel: "Departemen",
    salaryLabel: "Gaji",
    statusLabel: "Status",
    actionLabel: "Aksi",
    deptTechnology: "Teknologi",
    deptFinance: "Keuangan",
    deptMarketing: "Pemasaran",
    deptDesign: "Desain",
    deptOperations: "Operasional",
    statusActive: "Aktif",
    statusInactive: "Nonaktif",
    writeCount: "{n} baris siap diekspor",
    rowFieldAria: "{field} baris {n}",
    removeRow: "Hapus baris {n}",
    removeButton: "Hapus",
    addRowToast: "Baris baru ditambahkan.",
    resetToast: "Data tabel dikembalikan ke contoh.",
    minRowToast: "Minimal satu baris harus tersedia.",
    writeExportDone: "Data {format} berhasil diunduh.",
    exportFailed: "Gagal mengekspor file.",
    sheetEmployees: "Karyawan",
    sheetProducts: "Produk",
    sheetSales: "Penjualan",
    sheetSummary: "Ringkasan",
    codeLabel: "Kode",
    productLabel: "Produk",
    priceLabel: "Harga",
    productTshirt: "Kaos",
    productHat: "Topi",
    productJacket: "Jaket",
    productShoes: "Sepatu",
    monthLabel: "Bulan",
    soldLabel: "Terjual",
    revenueLabel: "Pendapatan",
    monthJan: "Jan",
    monthFeb: "Feb",
    monthMar: "Mar",
    monthApr: "Apr",
    summaryMetric: "Ringkasan",
    valueLabel: "Nilai",
    totalProducts: "Total Produk",
    totalSold: "Total Terjual",
    totalRevenue: "Total Pendapatan",
    avgMonthly: "Rata-rata per Bulan",
    workbookMeta: "{sheets} lembar kerja · Lembar aktif: {sheet} · {rows} baris data",
    workbookDownloaded: "Buku kerja multi-sheet berhasil diunduh.",
    convertStatus: "{rows} baris × {cols} kolom siap digunakan.",
    convertInvalid: "JSON tidak valid. Pastikan berupa array objek.",
    convertReset: "Contoh JSON dimuat ulang.",
    qtyLabel: "Qty",
    subtotalLabel: "Subtotal",
    totalLabel: "Total",
    formulaStatus: "{n} rumus siap dihitung aplikasi spreadsheet.",
    formulaDownloaded: "Contoh rumus berhasil diunduh.",
    sheetFormula: "Rumus",
    discountLabel: "Diskon",
    ratioLabel: "Rasio",
    dateLabel: "Tanggal",
    formatStatus: "{n} sel diformat dengan kode angka dan tanggal.",
    formatDownloaded: "Contoh format berhasil diunduh.",
    sheetFormat: "Format",
    cityLabel: "Kota",
    exportReady: "{rows} baris data siap diekspor.",
    exportStatus: "Format {format} · {filename} · {rows} baris data",
    exportDone: "Format {format} berhasil diunduh.",
    csvStatus: "{rows} baris data × {cols} kolom dibaca dari CSV.",
    csvDownloaded: "Data CSV berhasil diunduh sebagai XLSX.",
    csvEmpty: "Teks CSV masih kosong.",
    csvFailed: "Gagal membaca teks CSV.",
    scoreLabel: "Skor",
    noteLabel: "Catatan",
    noteDone: "Selesai",
    noteProgress: "Proses",
    optionsStatus: "Menampilkan {rows} baris JSON dari opsi terpilih.",
    apiStatus: "Selesai: sel {cell}, rentang {range}.",
    apiInvalid: "Alamat sel atau rentang tidak valid.",
    apiReset: "Contoh alamat sel dan rentang dikembalikan.",
    readReady: "Siap membaca file. Pilih file atau muat contoh.",
    readLoaded: "Berhasil membaca {file}: {sheets} lembar, lembar aktif {sheet}.",
    readFileToast: "File {file} berhasil dibaca.",
    readMeta: "Rentang {range} · {rows} baris data · {cols} kolom",
    readEmpty: "Pilih file spreadsheet atau muat contoh untuk melihat pratinjau.",
    readSheetPlaceholder: "Belum ada buku kerja",
    readSampleFilename: "contoh-data.xlsx",
    readCleared: "Pratinjau dibersihkan.",
    readInvalid: "Gagal membaca file spreadsheet. Pastikan formatnya didukung.",
    readTooLarge: "Ukuran file terlalu besar (maksimal 10 MB).",
    readUnsupported: "Format file tidak didukung.",
    readDownloaded: "Contoh XLSX berhasil diunduh.",
    projectLabel: "Proyek",
    ownerLabel: "Pemilik",
    progressLabel: "Progres",
    project1: "Desain Ulang Situs",
    project2: "Aplikasi Mobile",
    project3: "Migrasi Data",
    project4: "Kampanye Pemasaran",
    statusDone: "Selesai",
    statusPending: "Tertunda",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    light: "Light",
    dark: "Dark",
    libraryMissing: "SheetJS library is not loaded.",
    nameLabel: "Name",
    departmentLabel: "Department",
    salaryLabel: "Salary",
    statusLabel: "Status",
    actionLabel: "Action",
    deptTechnology: "Technology",
    deptFinance: "Finance",
    deptMarketing: "Marketing",
    deptDesign: "Design",
    deptOperations: "Operations",
    statusActive: "Active",
    statusInactive: "Inactive",
    writeCount: "{n} rows ready to export",
    rowFieldAria: "{field} row {n}",
    removeRow: "Delete row {n}",
    removeButton: "Delete",
    addRowToast: "New row added.",
    resetToast: "Table data reset to sample.",
    minRowToast: "At least one row must remain.",
    writeExportDone: "{format} data downloaded successfully.",
    exportFailed: "Failed to export file.",
    sheetEmployees: "Employees",
    sheetProducts: "Products",
    sheetSales: "Sales",
    sheetSummary: "Summary",
    codeLabel: "Code",
    productLabel: "Product",
    priceLabel: "Price",
    productTshirt: "T-Shirt",
    productHat: "Hat",
    productJacket: "Jacket",
    productShoes: "Shoes",
    monthLabel: "Month",
    soldLabel: "Units Sold",
    revenueLabel: "Revenue",
    monthJan: "Jan",
    monthFeb: "Feb",
    monthMar: "Mar",
    monthApr: "Apr",
    summaryMetric: "Summary",
    valueLabel: "Value",
    totalProducts: "Total Products",
    totalSold: "Total Sold",
    totalRevenue: "Total Revenue",
    avgMonthly: "Monthly Average",
    workbookMeta: "{sheets} worksheets · Active sheet: {sheet} · {rows} data rows",
    workbookDownloaded: "Multi-sheet workbook downloaded successfully.",
    convertStatus: "{rows} rows × {cols} columns ready to use.",
    convertInvalid: "Invalid JSON. Make sure it is an array of objects.",
    convertReset: "Sample JSON reloaded.",
    qtyLabel: "Qty",
    subtotalLabel: "Subtotal",
    totalLabel: "Total",
    formulaStatus: "{n} formulas ready to be calculated by spreadsheet apps.",
    formulaDownloaded: "Formula sample downloaded successfully.",
    sheetFormula: "Formulas",
    discountLabel: "Discount",
    ratioLabel: "Ratio",
    dateLabel: "Date",
    formatStatus: "{n} cells formatted with number and date codes.",
    formatDownloaded: "Format sample downloaded successfully.",
    sheetFormat: "Format",
    cityLabel: "City",
    exportReady: "{rows} data rows ready to export.",
    exportStatus: "{format} format · {filename} · {rows} data rows",
    exportDone: "{format} format downloaded successfully.",
    csvStatus: "{rows} data rows × {cols} columns read from CSV.",
    csvDownloaded: "CSV data downloaded as XLSX.",
    csvEmpty: "CSV text is still empty.",
    csvFailed: "Failed to read CSV text.",
    scoreLabel: "Score",
    noteLabel: "Note",
    noteDone: "Done",
    noteProgress: "In Progress",
    optionsStatus: "Showing {rows} JSON rows from the selected options.",
    apiStatus: "Done: cell {cell}, range {range}.",
    apiInvalid: "Invalid cell address or range.",
    apiReset: "Sample cell and range addresses restored.",
    readReady: "Ready to read a file. Choose a file or load the sample.",
    readLoaded: "Successfully read {file}: {sheets} sheets, active sheet {sheet}.",
    readFileToast: "File {file} read successfully.",
    readMeta: "Range {range} · {rows} data rows · {cols} columns",
    readEmpty: "Choose a spreadsheet file or load the sample to see the preview.",
    readSheetPlaceholder: "No workbook loaded",
    readSampleFilename: "sample-data.xlsx",
    readCleared: "Preview cleared.",
    readInvalid: "Failed to read spreadsheet file. Make sure the format is supported.",
    readTooLarge: "File is too large (maximum 10 MB).",
    readUnsupported: "File format is not supported.",
    readDownloaded: "Sample XLSX downloaded successfully.",
    projectLabel: "Project",
    ownerLabel: "Owner",
    progressLabel: "Progress",
    project1: "Website Redesign",
    project2: "Mobile App",
    project3: "Data Migration",
    project4: "Marketing Campaign",
    statusDone: "Done",
    statusPending: "Pending",
  },
};

class XlsxLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    try {
      const queryLang = new URLSearchParams(window.location.search).get("lang");
      if (queryLang === "en" || queryLang === "id") return queryLang;

      const stored = window.localStorage.getItem("eaz-lang");
      if (stored === "en" || stored === "id") return stored;
    } catch (error) {
      // abaikan bila localStorage tidak tersedia
    }

    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  text(key)
  {
    const table = XLSX_TEXT[this.lang] || XLSX_TEXT.id;
    const value = table[key] ?? XLSX_TEXT.id[key] ?? key;
    return Array.isArray(value) ? [...value] : value;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class XlsxToast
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
    this.region.className = "ez-xlsx-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-xlsx-toast";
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

class XlsxClipboard
{
  static async write(text)
  {
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        // fallback ke execCommand bila izin clipboard ditolak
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
}

class XlsxTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-xlsx-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });

    this.links.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (section) this.sectionMap.set(section, link);
      link.addEventListener("click", () => this.setActiveLink(link));
    });

    if (!this.sectionMap.size) return this;

    if ("IntersectionObserver" in window) {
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
    }

    const firstLink = this.links[0];
    const syncTopState = () => {
      if (window.scrollY < 140) this.setActiveLink(firstLink);
    };
    syncTopState();
    window.addEventListener("scroll", syncTopState, { passive: true });
    return this;
  }

  setActiveLink(activeLink)
  {
    this.links.forEach((link) => {
      const isActive = link === activeLink;
      link.classList.toggle("is-active", isActive);
      if (isActive) {
        link.setAttribute("aria-current", "true");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }
}

class XlsxTable
{
  static build(headers, rows)
  {
    const table = document.createElement("table");
    table.className = "ez-xlsx-table";

    const thead = document.createElement("thead");
    const headRow = document.createElement("tr");
    headers.forEach((header) => {
      const th = document.createElement("th");
      th.scope = "col";
      th.textContent = String(header);
      headRow.appendChild(th);
    });
    thead.appendChild(headRow);

    const tbody = document.createElement("tbody");
    rows.forEach((row) => {
      const tr = document.createElement("tr");
      row.forEach((value) => {
        const td = document.createElement("td");
        td.textContent = value === null || value === undefined ? "" : String(value);
        tr.appendChild(td);
      });
      tbody.appendChild(tr);
    });

    table.append(thead, tbody);
    return table;
  }

  static fromWorksheet(worksheet, maxRows = 40, maxCols = 12)
  {
    const table = document.createElement("table");
    table.className = "ez-xlsx-table";
    if (!worksheet) return table;

    const html = window.XLSX.utils.sheet_to_html(worksheet);
    const parsed = new DOMParser().parseFromString(html, "text/html");
    const source = parsed.querySelector("table");
    if (!source) return table;

    const thead = document.createElement("thead");
    const tbody = document.createElement("tbody");
    const sourceRows = Array.from(source.querySelectorAll("tr")).slice(0, maxRows);

    sourceRows.forEach((sourceRow, rowIndex) => {
      const tr = document.createElement("tr");
      Array.from(sourceRow.children).slice(0, maxCols).forEach((sourceCell) => {
        const cell = document.createElement(rowIndex === 0 ? "th" : "td");
        if (rowIndex === 0) cell.scope = "col";
        if (Number(sourceCell.colSpan) > 1) cell.colSpan = Number(sourceCell.colSpan);
        if (Number(sourceCell.rowSpan) > 1) cell.rowSpan = Number(sourceCell.rowSpan);
        cell.textContent = sourceCell.textContent || "";
        tr.appendChild(cell);
      });
      (rowIndex === 0 ? thead : tbody).appendChild(tr);
    });

    table.append(thead, tbody);
    return table;
  }
}

class XlsxExporter
{
  static safeFilename(value, fallback = "laporan")
  {
    const cleaned = String(value || "")
      .trim()
      .replace(/[\\/:*?"<>|]+/g, "-")
      .replace(/\s+/g, "-")
      .replace(/^-+|-+$/g, "");
    return cleaned || fallback;
  }

  static downloadBlob(filename, content, mime)
  {
    const blob = new Blob([content], { type: mime });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  static writeWorkbook(sheets, filename, bookType)
  {
    const workbook = window.XLSX.utils.book_new();
    sheets.forEach((sheet) => {
      const worksheet = sheet.worksheet || window.XLSX.utils.aoa_to_sheet(sheet.rows);
      window.XLSX.utils.book_append_sheet(workbook, worksheet, sheet.name);
    });
    window.XLSX.writeFile(workbook, filename, bookType ? { bookType } : undefined);
  }
}

class XlsxDataFactory
{
  static writeRows(locale)
  {
    return [
      { nama: "Budi Santoso", departemen: locale.text("deptTechnology"), gaji: 8500000, status: true },
      { nama: "Siti Aminah", departemen: locale.text("deptFinance"), gaji: 9200000, status: false },
      { nama: "Andi Pratama", departemen: locale.text("deptMarketing"), gaji: 7800000, status: true },
      { nama: "Dewi Lestari", departemen: locale.text("deptDesign"), gaji: 8100000, status: true },
      { nama: "Rizky Hidayat", departemen: locale.text("deptOperations"), gaji: 7600000, status: false },
    ];
  }

  static workbookSheets(locale)
  {
    return [
      {
        name: locale.text("sheetProducts"),
        rows: [
          [locale.text("codeLabel"), locale.text("productLabel"), locale.text("priceLabel")],
          ["P01", locale.text("productTshirt"), 12000],
          ["P02", locale.text("productHat"), 15000],
          ["P03", locale.text("productJacket"), 18000],
          ["P04", locale.text("productShoes"), 25000],
        ],
      },
      {
        name: locale.text("sheetSales"),
        rows: [
          [locale.text("monthLabel"), locale.text("soldLabel"), locale.text("revenueLabel")],
          [locale.text("monthJan"), 120, 1440000],
          [locale.text("monthFeb"), 150, 1800000],
          [locale.text("monthMar"), 130, 1560000],
          [locale.text("monthApr"), 160, 1920000],
        ],
      },
      {
        name: locale.text("sheetSummary"),
        rows: [
          [locale.text("summaryMetric"), locale.text("valueLabel")],
          [locale.text("totalProducts"), 4],
          [locale.text("totalSold"), 560],
          [locale.text("totalRevenue"), 6720000],
          [locale.text("avgMonthly"), 1680000],
        ],
      },
    ];
  }

  static convertSample()
  {
    return JSON.stringify(
      [
        { name: "Budi Santoso", city: "Jakarta", score: 92 },
        { name: "Siti Aminah", city: "Bandung", score: 88 },
        { name: "Andi Pratama", city: "Surabaya", score: 81 },
        { name: "Dewi Lestari", city: "Yogyakarta", score: 95 },
      ],
      null,
      2
    );
  }

  static formulaWorkbook(locale)
  {
    const headers = [
      locale.text("productLabel"),
      locale.text("priceLabel"),
      locale.text("qtyLabel"),
      locale.text("subtotalLabel"),
    ];
    const products = [
      locale.text("productTshirt"),
      locale.text("productHat"),
      locale.text("productJacket"),
    ];
    const prices = [12000, 15000, 9000];
    const quantities = [3, 2, 4];
    const subtotals = prices.map((price, index) => price * quantities[index]);
    const total = subtotals.reduce((sum, value) => sum + value, 0);

    const aoa = [
      headers,
      ...products.map((product, index) => [product, prices[index], quantities[index], subtotals[index]]),
      [locale.text("totalLabel"), "", "", total],
    ];

    const worksheet = window.XLSX.utils.aoa_to_sheet(aoa);
    worksheet["D2"] = { t: "n", v: subtotals[0], f: "B2*C2" };
    worksheet["D3"] = { t: "n", v: subtotals[1], f: "B3*C3" };
    worksheet["D4"] = { t: "n", v: subtotals[2], f: "B4*C4" };
    worksheet["D5"] = { t: "n", v: total, f: "SUM(D2:D4)" };
    worksheet["!ref"] = "A1:D5";

    return {
      worksheet,
      formulae: window.XLSX.utils.sheet_to_formulae(worksheet),
      formulaCount: 4,
    };
  }

  static formatWorkbook(locale)
  {
    const worksheet = { "!ref": "A1:B4" };
    worksheet["A1"] = { t: "s", v: locale.text("priceLabel") };
    worksheet["B1"] = { t: "n", v: 1250000, z: "#,##0" };
    worksheet["A2"] = { t: "s", v: locale.text("discountLabel") };
    worksheet["B2"] = { t: "n", v: 0.15, z: "0%" };
    worksheet["A3"] = { t: "s", v: locale.text("ratioLabel") };
    worksheet["B3"] = { t: "n", v: 0.825, z: "0.00" };
    worksheet["A4"] = { t: "s", v: locale.text("dateLabel") };
    worksheet["B4"] = { t: "n", v: 46386, z: "yyyy-mm-dd" };

    return { worksheet, formattedCount: 4 };
  }

  static exportRows(locale)
  {
    const productKey = locale.text("productLabel");
    const cityKey = locale.text("cityLabel");
    const soldKey = locale.text("soldLabel");
    const revenueKey = locale.text("revenueLabel");
    const data = [
      [locale.text("productTshirt"), "Jakarta", 120, 1440000],
      [locale.text("productHat"), "Bandung", 90, 1350000],
      [locale.text("productJacket"), "Surabaya", 60, 1080000],
      [locale.text("productShoes"), "Medan", 45, 1125000],
      [locale.text("productTshirt"), "Semarang", 80, 960000],
      [locale.text("productHat"), "Makassar", 55, 825000],
    ];

    return data.map(([product, city, sold, revenue]) => ({
      [productKey]: product,
      [cityKey]: city,
      [soldKey]: sold,
      [revenueKey]: revenue,
    }));
  }

  static csvSample(locale)
  {
    return [
      [locale.text("nameLabel"), locale.text("departmentLabel"), locale.text("salaryLabel")].join(","),
      ["Budi Santoso", locale.text("deptTechnology"), 8500000].join(","),
      ["Siti Aminah", locale.text("deptFinance"), 9200000].join(","),
      ["Andi Pratama", locale.text("deptMarketing"), 7800000].join(","),
      ["Dewi Lestari", locale.text("deptDesign"), 8100000].join(","),
    ].join("\n");
  }

  static optionsWorksheet(locale)
  {
    const aoa = [
      [locale.text("nameLabel"), locale.text("scoreLabel"), locale.text("dateLabel"), locale.text("noteLabel")],
      ["Budi Santoso", 85.5, 46386, locale.text("noteDone")],
      ["Siti Aminah", 92.25, 46387],
      ["Andi Pratama", 78, 46388, locale.text("noteProgress")],
    ];
    const worksheet = window.XLSX.utils.aoa_to_sheet(aoa);
    ["B2", "B3", "B4"].forEach((address) => {
      if (worksheet[address]) worksheet[address].z = "0.0";
    });
    ["C2", "C3", "C4"].forEach((address) => {
      if (worksheet[address]) worksheet[address].z = "yyyy-mm-dd";
    });
    worksheet["!ref"] = "A1:D4";
    return worksheet;
  }

  static themeRows(locale)
  {
    return [
      [locale.text("project1"), "Budi Santoso", "100%", locale.text("statusDone")],
      [locale.text("project2"), "Siti Aminah", "75%", locale.text("statusActive")],
      [locale.text("project3"), "Andi Pratama", "60%", locale.text("statusPending")],
      [locale.text("project4"), "Dewi Lestari", "40%", locale.text("statusActive")],
    ];
  }
}

class XlsxPageController
{
  constructor()
  {
    this.locale = new XlsxLocale();
    this.root = document.querySelector("main.ez-xlsx");
    this.toast = new XlsxToast(this.root);
    this.tocSpy = new XlsxTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-xlsx-copy-btn"));

    this.readWorkbook = null;
    this.readFileName = "";
    this.readSheetIndex = 0;
    this.readFromSample = false;

    this.writeRows = [];
    this.writeDirty = false;

    this.workbookSheets = [];
    this.workbookIndex = 0;

    this.convertDirty = false;
    this.csvDirty = false;

    this.ready = false;
  }

  async init()
  {
    window.xlsxController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindExportControls();
    this.bindThemeControls();

    const libraryReady = await this.waitForLibrary();
    if (!libraryReady) {
      this.showLibraryError();
      this.ready = true;
      return;
    }

    this.initializeDemos();
    this.bindAllControls();
    this.refreshCopyButtonLabels();
    this.ready = true;
  }

  waitForLibrary(timeoutMs = 6000)
  {
    if (window.XLSX && window.XLSX.utils) return Promise.resolve(true);

    return new Promise((resolve) => {
      const started = Date.now();
      const timer = window.setInterval(() => {
        if (window.XLSX && window.XLSX.utils) {
          window.clearInterval(timer);
          resolve(true);
          return;
        }
        if (Date.now() - started >= timeoutMs) {
          window.clearInterval(timer);
          resolve(false);
        }
      }, 50);
    });
  }

  showLibraryError()
  {
    const message = this.locale.text("libraryMissing");
    this.toast.show(message, "error");
    ["read-status", "write-count", "convert-status", "formula-status", "format-status", "export-status", "csv-status", "options-status", "api-status", "workbook-meta"].forEach((id) => {
      const el = document.getElementById(id);
      if (el) el.textContent = message;
    });
  }

  initializeDemos()
  {
    this.initializeRead();
    this.initializeWrite();
    this.initializeWorkbook();
    this.initializeConvert();
    this.initializeFormula();
    this.initializeFormat();
    this.initializeExport();
    this.initializeCsv();
    this.initializeOptions();
    this.initializeApi();
    this.initializeTheme();
  }

  bindAllControls()
  {
    this.bindReadControls();
    this.bindWriteControls();
    this.bindWorkbookControls();
    this.bindConvertControls();
    this.bindFormulaControls();
    this.bindFormatControls();
    this.bindCsvControls();
    this.bindOptionsControls();
    this.bindApiControls();
  }

  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const target = document.getElementById(button.dataset.copyTarget);
        if (!target) return;

        const label = button.querySelector("[data-copy-label]");
        try {
          await XlsxClipboard.write(target.innerText ?? target.textContent ?? "");
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
          this.toast.show(this.locale.text("codeCopied"), "success");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
          this.toast.show(this.locale.text("copyError"), "error");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage());
      this.refreshLanguage();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeStatus();
    });
  }

  bindThemeControls()
  {
    document.getElementById("theme-demo-toggle")?.addEventListener("click", () => {
      document.getElementById("theme-toggle")?.click();
    });
  }

  bindExportControls()
  {
    // Binding tombol ekspor dilakukan setelah inisialisasi data di bindExportButtons().
  }

  bindAllAfterLibrary()
  {
    this.bindExportButtons();
  }

  el(id)
  {
    return document.getElementById(id);
  }

  isDark()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  countRows(worksheet)
  {
    if (!worksheet || !worksheet["!ref"]) return 0;
    const range = window.XLSX.utils.decode_range(worksheet["!ref"]);
    return range.e.r - range.s.r + 1;
  }

  countCols(worksheet)
  {
    if (!worksheet || !worksheet["!ref"]) return 0;
    const range = window.XLSX.utils.decode_range(worksheet["!ref"]);
    return range.e.c - range.s.c + 1;
  }

  countDataRows(worksheet)
  {
    return Math.max(0, this.countRows(worksheet) - 1);
  }

  renderEmpty(container, message)
  {
    const paragraph = document.createElement("p");
    paragraph.className = "ez-xlsx-empty";
    paragraph.textContent = message;
    container.replaceChildren(paragraph);
  }

  // ---------------- Baca file ----------------
  initializeRead()
  {
    this.readWorkbook = null;
    this.readFromSample = false;
    this.readLoadSample(false);
  }

  bindReadControls()
  {
    const input = this.el("read-file-input");
    const dropzone = this.el("read-dropzone");

    input?.addEventListener("change", () => {
      const file = input.files && input.files[0];
      if (file) this.loadReadFile(file);
      input.value = "";
    });

    if (dropzone) {
      ["dragenter", "dragover"].forEach((eventName) => {
        dropzone.addEventListener(eventName, (event) => {
          event.preventDefault();
          dropzone.classList.add("is-dragover");
        });
      });
      ["dragleave", "drop"].forEach((eventName) => {
        dropzone.addEventListener(eventName, (event) => {
          event.preventDefault();
          dropzone.classList.remove("is-dragover");
        });
      });
      dropzone.addEventListener("drop", (event) => {
        const file = event.dataTransfer?.files?.[0];
        if (file) this.loadReadFile(file);
      });
    }

    this.el("read-load-sample")?.addEventListener("click", () => this.readLoadSample(true));
    this.el("read-clear")?.addEventListener("click", () => this.clearReadPreview());
    this.el("read-download-sample")?.addEventListener("click", () => this.downloadReadSample());
    this.el("read-sheet-select")?.addEventListener("change", (event) => {
      this.readSheetIndex = Number.parseInt(event.target.value, 10) || 0;
      this.renderReadPreview();
    });
  }

  readLoadSample(showToast = false)
  {
    this.readWorkbook = this.buildSampleWorkbook();
    this.readFileName = this.locale.text("readSampleFilename");
    this.readSheetIndex = 0;
    this.readFromSample = true;
    this.renderReadPreview();
    if (showToast) this.toast.show(this.locale.text("readReady"), "info");
  }

  buildSampleWorkbook()
  {
    const workbook = window.XLSX.utils.book_new();
    XlsxDataFactory.workbookSheets(this.locale).forEach((sheet) => {
      window.XLSX.utils.book_append_sheet(workbook, window.XLSX.utils.aoa_to_sheet(sheet.rows), sheet.name);
    });
    return workbook;
  }

  renderReadPreview()
  {
    const select = this.el("read-sheet-select");
    const preview = this.el("read-preview");
    const status = this.el("read-status");
    const meta = this.el("read-meta");
    if (!select || !preview || !status || !meta) return;

    if (!this.readWorkbook) {
      select.innerHTML = "";
      const option = document.createElement("option");
      option.value = "0";
      option.textContent = this.locale.text("readSheetPlaceholder");
      select.appendChild(option);
      select.disabled = true;
      this.renderEmpty(preview, this.locale.text("readEmpty"));
      status.textContent = this.locale.text("readReady");
      meta.textContent = "";
      return;
    }

    const sheetNames = this.readWorkbook.SheetNames;
    this.readSheetIndex = Math.min(Math.max(this.readSheetIndex, 0), Math.max(sheetNames.length - 1, 0));
    select.innerHTML = "";
    sheetNames.forEach((name, index) => {
      const option = document.createElement("option");
      option.value = String(index);
      option.textContent = name;
      if (index === this.readSheetIndex) option.selected = true;
      select.appendChild(option);
    });
    select.disabled = false;

    const sheetName = sheetNames[this.readSheetIndex] || "";
    const worksheet = this.readWorkbook.Sheets[sheetName];
    const table = XlsxTable.fromWorksheet(worksheet, 40, 12);
    if (table.querySelector("tr")) {
      preview.replaceChildren(table);
    } else {
      this.renderEmpty(preview, this.locale.text("readEmpty"));
    }

    status.textContent = this.locale.format("readLoaded", {
      file: this.readFileName,
      sheets: sheetNames.length,
      sheet: sheetName,
    });
    meta.textContent = this.locale.format("readMeta", {
      range: worksheet?.["!ref"] || "-",
      rows: this.countDataRows(worksheet),
      cols: this.countCols(worksheet),
    });
  }

  async loadReadFile(file)
  {
    const extension = (file.name.split(".").pop() || "").toLowerCase();
    const allowed = ["xlsx", "xls", "xlsm", "xlsb", "ods", "fods", "csv", "txt"];
    if (!allowed.includes(extension)) {
      this.toast.show(this.locale.text("readUnsupported"), "error");
      return;
    }
    if (file.size > 10 * 1024 * 1024) {
      this.toast.show(this.locale.text("readTooLarge"), "error");
      return;
    }

    try {
      const buffer = await file.arrayBuffer();
      const workbook = window.XLSX.read(new Uint8Array(buffer), { type: "array", cellDates: true });
      this.readWorkbook = workbook;
      this.readFileName = file.name;
      this.readSheetIndex = 0;
      this.readFromSample = false;
      this.renderReadPreview();
      this.toast.show(this.locale.format("readFileToast", { file: file.name }), "success");
    } catch (error) {
      console.error("[xlsx] Gagal membaca file", error);
      this.toast.show(this.locale.text("readInvalid"), "error");
    }
  }

  clearReadPreview()
  {
    this.readWorkbook = null;
    this.readFileName = "";
    this.readSheetIndex = 0;
    this.readFromSample = false;
    const input = this.el("read-file-input");
    if (input) input.value = "";
    this.renderReadPreview();
    this.toast.show(this.locale.text("readCleared"), "info");
  }

  downloadReadSample()
  {
    try {
      XlsxExporter.writeWorkbook(
        XlsxDataFactory.workbookSheets(this.locale).map((sheet) => ({ name: sheet.name, rows: sheet.rows })),
        this.locale.text("readSampleFilename"),
        "xlsx"
      );
      this.toast.show(this.locale.text("readDownloaded"), "success");
    } catch (error) {
      console.error("[xlsx] Gagal mengunduh contoh", error);
      this.toast.show(this.locale.text("exportFailed"), "error");
    }
  }

  // ---------------- Tulis data ----------------
  initializeWrite()
  {
    this.writeRows = XlsxDataFactory.writeRows(this.locale);
    this.writeDirty = false;
    this.renderWriteRows();
  }

  bindWriteControls()
  {
    const tbody = this.el("write-rows");

    tbody?.addEventListener("input", (event) => {
      if (event.target.matches("input, select")) {
        this.writeDirty = true;
      }
    });

    tbody?.addEventListener("change", (event) => {
      if (event.target.matches("input, select")) {
        this.writeDirty = true;
      }
    });

    tbody?.addEventListener("click", (event) => {
      const button = event.target.closest("[data-action='remove-row']");
      if (!button) return;
      const index = Number.parseInt(button.dataset.index, 10);
      if (!Number.isInteger(index)) return;

      const rows = this.collectWriteRows();
      if (rows.length <= 1) {
        this.toast.show(this.locale.text("minRowToast"), "error");
        return;
      }
      rows.splice(index, 1);
      this.writeRows = rows;
      this.writeDirty = true;
      this.renderWriteRows();
    });

    this.el("write-add-row")?.addEventListener("click", () => {
      const rows = this.collectWriteRows();
      rows.push({ nama: "", departemen: "", gaji: 0, status: true });
      this.writeRows = rows;
      this.writeDirty = true;
      this.renderWriteRows();
      this.toast.show(this.locale.text("addRowToast"), "info");
    });

    this.el("write-reset")?.addEventListener("click", () => {
      this.writeRows = XlsxDataFactory.writeRows(this.locale);
      this.writeDirty = false;
      this.renderWriteRows();
      this.setWriteStatus("");
      this.toast.show(this.locale.text("resetToast"), "info");
    });

    this.el("write-export-xlsx")?.addEventListener("click", () => this.exportWriteData("xlsx"));
    this.el("write-export-csv")?.addEventListener("click", () => this.exportWriteData("csv"));
    this.el("write-export-html")?.addEventListener("click", () => this.exportWriteData("html"));
    this.el("write-export-json")?.addEventListener("click", () => this.exportWriteData("json"));
  }

  collectWriteRows()
  {
    const tbody = this.el("write-rows");
    if (!tbody) return [...this.writeRows];

    const rows = [];
    Array.from(tbody.querySelectorAll("tr")).forEach((tr) => {
      const readValue = (field) => tr.querySelector(`[data-field="${field}"]`)?.value ?? "";
      rows.push({
        nama: readValue("nama").trim(),
        departemen: readValue("departemen").trim(),
        gaji: Number.parseFloat(readValue("gaji")) || 0,
        status: readValue("status") === "true",
      });
    });
    return rows;
  }

  renderWriteRows()
  {
    const tbody = this.el("write-rows");
    if (!tbody) return;
    tbody.replaceChildren();

    this.writeRows.forEach((row, index) => {
      const tr = document.createElement("tr");

      const nameCell = document.createElement("td");
      const nameInput = document.createElement("input");
      nameInput.type = "text";
      nameInput.className = "ez-xlsx-cell-input";
      nameInput.dataset.field = "nama";
      nameInput.value = row.nama || "";
      nameInput.autocomplete = "off";
      nameInput.setAttribute("aria-label", this.locale.format("rowFieldAria", { field: this.locale.text("nameLabel"), n: index + 1 }));
      nameCell.appendChild(nameInput);
      tr.appendChild(nameCell);

      const departmentCell = document.createElement("td");
      const departmentInput = document.createElement("input");
      departmentInput.type = "text";
      departmentInput.className = "ez-xlsx-cell-input";
      departmentInput.dataset.field = "departemen";
      departmentInput.value = row.departemen || "";
      departmentInput.autocomplete = "off";
      departmentInput.setAttribute("aria-label", this.locale.format("rowFieldAria", { field: this.locale.text("departmentLabel"), n: index + 1 }));
      departmentCell.appendChild(departmentInput);
      tr.appendChild(departmentCell);

      const salaryCell = document.createElement("td");
      const salaryInput = document.createElement("input");
      salaryInput.type = "number";
      salaryInput.min = "0";
      salaryInput.step = "50000";
      salaryInput.className = "ez-xlsx-cell-input ez-xlsx-cell-input--number";
      salaryInput.dataset.field = "gaji";
      salaryInput.value = String(row.gaji ?? 0);
      salaryInput.setAttribute("aria-label", this.locale.format("rowFieldAria", { field: this.locale.text("salaryLabel"), n: index + 1 }));
      salaryCell.appendChild(salaryInput);
      tr.appendChild(salaryCell);

      const statusCell = document.createElement("td");
      const statusSelect = document.createElement("select");
      statusSelect.className = "ez-xlsx-cell-input";
      statusSelect.dataset.field = "status";
      statusSelect.setAttribute("aria-label", this.locale.format("rowFieldAria", { field: this.locale.text("statusLabel"), n: index + 1 }));
      [
        { value: "true", label: this.locale.text("statusActive") },
        { value: "false", label: this.locale.text("statusInactive") },
      ].forEach((optionData) => {
        const option = document.createElement("option");
        option.value = optionData.value;
        option.textContent = optionData.label;
        option.selected = String(Boolean(row.status)) === optionData.value;
        statusSelect.appendChild(option);
      });
      statusCell.appendChild(statusSelect);
      tr.appendChild(statusCell);

      const actionCell = document.createElement("td");
      const removeButton = document.createElement("button");
      removeButton.type = "button";
      removeButton.className = "ez-xlsx-btn is-sm is-danger";
      removeButton.dataset.action = "remove-row";
      removeButton.dataset.index = String(index);
      removeButton.setAttribute("aria-label", this.locale.format("removeRow", { n: index + 1 }));
      removeButton.textContent = this.locale.text("removeButton");
      actionCell.appendChild(removeButton);
      tr.appendChild(actionCell);

      tbody.appendChild(tr);
    });

    this.updateWriteCount();
  }

  updateWriteCount()
  {
    const count = this.el("write-count");
    if (!count) return;
    const total = this.el("write-rows")?.querySelectorAll("tr").length ?? this.writeRows.length;
    count.textContent = this.locale.format("writeCount", { n: total });
  }

  setWriteStatus(message)
  {
    const status = this.el("write-status");
    if (status) status.textContent = message;
  }

  exportWriteData(format)
  {
    try {
      const rows = this.collectWriteRows();
      const cleanRows = rows.filter((row) => row.nama || row.departemen || row.gaji);
      if (!cleanRows.length) {
        this.toast.show(this.locale.text("minRowToast"), "error");
        return;
      }

      const data = cleanRows.map((row) => ({
        [this.locale.text("nameLabel")]: row.nama,
        [this.locale.text("departmentLabel")]: row.departemen,
        [this.locale.text("salaryLabel")]: row.gaji,
        [this.locale.text("statusLabel")]: row.status ? this.locale.text("statusActive") : this.locale.text("statusInactive"),
      }));

      if (format === "json") {
        XlsxExporter.downloadBlob(
          "data-karyawan.json",
          JSON.stringify(data, null, 2),
          "application/json;charset=utf-8;"
        );
      } else {
        const worksheet = window.XLSX.utils.json_to_sheet(data);
        const workbook = window.XLSX.utils.book_new();
        window.XLSX.utils.book_append_sheet(workbook, worksheet, this.locale.text("sheetEmployees"));
        window.XLSX.writeFile(workbook, `data-karyawan.${format}`, { bookType: format });
      }

      const label = format.toUpperCase();
      const message = this.locale.format("writeExportDone", { format: label });
      this.setWriteStatus(message);
      this.toast.show(message, "success");
    } catch (error) {
      console.error("[xlsx] Gagal mengekspor tabel", error);
      this.toast.show(this.locale.text("exportFailed"), "error");
    }
  }

  // ---------------- Buku kerja ----------------
  initializeWorkbook()
  {
    this.workbookSheets = XlsxDataFactory.workbookSheets(this.locale);
    this.workbookIndex = 0;
    this.renderWorkbook();
  }

  bindWorkbookControls()
  {
    const tabs = this.el("workbook-tabs");
    tabs?.addEventListener("click", (event) => {
      const tab = event.target.closest("[role='tab']");
      if (!tab) return;
      const index = Number.parseInt(tab.dataset.index, 10);
      if (!Number.isInteger(index)) return;
      this.workbookIndex = index;
      this.renderWorkbook();
    });

    tabs?.addEventListener("keydown", (event) => {
      if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
      const total = this.workbookSheets.length;
      if (!total) return;
      event.preventDefault();
      const direction = event.key === "ArrowRight" ? 1 : -1;
      this.workbookIndex = (this.workbookIndex + direction + total) % total;
      this.renderWorkbook();
      tabs.querySelector(`[data-index="${this.workbookIndex}"]`)?.focus();
    });

    this.el("workbook-download")?.addEventListener("click", () => this.downloadWorkbook());
  }

  renderWorkbook()
  {
    const tabs = this.el("workbook-tabs");
    const preview = this.el("workbook-preview");
    const meta = this.el("workbook-meta");
    if (!tabs || !preview || !meta) return;

    this.workbookIndex = Math.min(Math.max(this.workbookIndex, 0), Math.max(this.workbookSheets.length - 1, 0));
    tabs.replaceChildren();

    this.workbookSheets.forEach((sheet, index) => {
      const tab = document.createElement("button");
      tab.type = "button";
      tab.className = "ez-xlsx-tab";
      tab.id = `workbook-tab-${index}`;
      tab.dataset.index = String(index);
      tab.setAttribute("role", "tab");
      tab.setAttribute("aria-selected", index === this.workbookIndex ? "true" : "false");
      tab.setAttribute("aria-controls", "workbook-preview");
      tab.textContent = sheet.name;
      if (index === this.workbookIndex) tab.classList.add("is-active");
      tabs.appendChild(tab);
    });

    const active = this.workbookSheets[this.workbookIndex];
    if (!active) {
      this.renderEmpty(preview, this.locale.text("readEmpty"));
      meta.textContent = "";
      return;
    }

    preview.setAttribute("aria-labelledby", `workbook-tab-${this.workbookIndex}`);
    const headers = active.rows[0] || [];
    const rows = active.rows.slice(1);
    preview.replaceChildren(XlsxTable.build(headers, rows));
    meta.textContent = this.locale.format("workbookMeta", {
      sheets: this.workbookSheets.length,
      sheet: active.name,
      rows: rows.length,
    });
  }

  downloadWorkbook()
  {
    try {
      XlsxExporter.writeWorkbook(
        this.workbookSheets.map((sheet) => ({ name: sheet.name, rows: sheet.rows })),
        "laporan-multi-sheet.xlsx",
        "xlsx"
      );
      this.toast.show(this.locale.text("workbookDownloaded"), "success");
    } catch (error) {
      console.error("[xlsx] Gagal mengunduh buku kerja", error);
      this.toast.show(this.locale.text("exportFailed"), "error");
    }
  }

  // ---------------- Konversi JSON ----------------
  initializeConvert()
  {
    const textarea = this.el("convert-json");
    if (textarea) textarea.value = XlsxDataFactory.convertSample();
    this.convertDirty = false;
    this.runConvert(false);
  }

  bindConvertControls()
  {
    const textarea = this.el("convert-json");
    textarea?.addEventListener("input", () => {
      this.convertDirty = true;
    });
    textarea?.addEventListener("keydown", (event) => {
      if ((event.ctrlKey || event.metaKey) && event.key === "Enter") {
        event.preventDefault();
        this.runConvert(true);
      }
    });
    this.el("convert-run")?.addEventListener("click", () => this.runConvert(true));
    this.el("convert-reset")?.addEventListener("click", () => {
      const input = this.el("convert-json");
      if (input) input.value = XlsxDataFactory.convertSample();
      this.convertDirty = false;
      this.runConvert(false);
      this.toast.show(this.locale.text("convertReset"), "info");
    });
  }

  runConvert(showToast = false)
  {
    const textarea = this.el("convert-json");
    const preview = this.el("convert-preview");
    const status = this.el("convert-status");
    if (!textarea || !preview || !status) return;

    try {
      const parsed = JSON.parse(textarea.value);
      if (!Array.isArray(parsed) || !parsed.length || !parsed.every((item) => item && typeof item === "object" && !Array.isArray(item))) {
        throw new Error("Expected an array of objects");
      }

      const worksheet = window.XLSX.utils.json_to_sheet(parsed);
      preview.replaceChildren(XlsxTable.fromWorksheet(worksheet, 20, 10));
      const cols = Object.keys(parsed[0]).length;
      const message = this.locale.format("convertStatus", { rows: parsed.length, cols });
      status.textContent = message;
      status.classList.remove("is-error");
      if (showToast) this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.text("convertInvalid");
      this.renderEmpty(preview, message);
      status.textContent = message;
      status.classList.add("is-error");
      if (showToast) this.toast.show(message, "error");
    }
  }

  // ---------------- Rumus ----------------
  initializeFormula()
  {
    this.renderFormula();
  }

  bindFormulaControls()
  {
    this.el("formula-download")?.addEventListener("click", () => {
      try {
        const data = XlsxDataFactory.formulaWorkbook(this.locale);
        XlsxExporter.writeWorkbook(
          [{ name: this.locale.text("sheetFormula"), worksheet: data.worksheet }],
          "contoh-rumus.xlsx",
          "xlsx"
        );
        this.toast.show(this.locale.text("formulaDownloaded"), "success");
      } catch (error) {
        console.error("[xlsx] Gagal mengunduh contoh rumus", error);
        this.toast.show(this.locale.text("exportFailed"), "error");
      }
    });
  }

  renderFormula()
  {
    const preview = this.el("formula-preview");
    const output = this.el("formula-output");
    const status = this.el("formula-status");
    if (!preview || !output || !status) return;

    const data = XlsxDataFactory.formulaWorkbook(this.locale);
    preview.replaceChildren(XlsxTable.fromWorksheet(data.worksheet, 12, 8));
    output.textContent = data.formulae.join("\n");
    status.textContent = this.locale.format("formulaStatus", { n: data.formulaCount });
  }

  // ---------------- Format sel ----------------
  initializeFormat()
  {
    this.renderFormat();
  }

  bindFormatControls()
  {
    this.el("format-download")?.addEventListener("click", () => {
      try {
        const data = XlsxDataFactory.formatWorkbook(this.locale);
        XlsxExporter.writeWorkbook(
          [{ name: this.locale.text("sheetFormat"), worksheet: data.worksheet }],
          "contoh-format.xlsx",
          "xlsx"
        );
        this.toast.show(this.locale.text("formatDownloaded"), "success");
      } catch (error) {
        console.error("[xlsx] Gagal mengunduh contoh format", error);
        this.toast.show(this.locale.text("exportFailed"), "error");
      }
    });
  }

  renderFormat()
  {
    const preview = this.el("format-preview");
    const output = this.el("format-output");
    const status = this.el("format-status");
    if (!preview || !output || !status) return;

    const data = XlsxDataFactory.formatWorkbook(this.locale);
    preview.replaceChildren(XlsxTable.fromWorksheet(data.worksheet, 12, 6));

    const lines = ["B1", "B2", "B3", "B4"].map((address) => {
      const cell = data.worksheet[address];
      const formatted = window.XLSX.utils.format_cell(cell);
      return `${data.worksheet[address.replace("B", "A")]?.v ?? address}: raw=${JSON.stringify(cell.v)} -> format_cell=${JSON.stringify(formatted)} (z=${JSON.stringify(cell.z)})`;
    });
    output.textContent = lines.join("\n");
    status.textContent = this.locale.format("formatStatus", { n: data.formattedCount });
  }

  // ---------------- Ekspor format ----------------
  initializeExport()
  {
    this.renderExportPreview();
    this.setExportStatus(this.locale.format("exportReady", { rows: XlsxDataFactory.exportRows(this.locale).length }));
    this.bindExportButtons();
  }

  renderExportPreview()
  {
    const preview = this.el("export-preview");
    if (!preview) return;
    const rows = XlsxDataFactory.exportRows(this.locale);
    if (!rows.length) {
      this.renderEmpty(preview, this.locale.text("exportReady"));
      return;
    }
    const headers = Object.keys(rows[0]);
    preview.replaceChildren(XlsxTable.build(headers, rows.map((row) => headers.map((header) => row[header]))));
  }

  setExportStatus(message)
  {
    const status = this.el("export-status");
    if (status) status.textContent = message;
  }

  bindExportButtons()
  {
    document.querySelectorAll("[data-export-format]").forEach((button) => {
      if (button.dataset.exportBound === "true") return;
      button.dataset.exportBound = "true";
      button.addEventListener("click", () => {
        const format = (button.dataset.exportFormat || "xlsx").toLowerCase();
        this.downloadExport(format);
      });
    });
  }

  downloadExport(format)
  {
    try {
      const rows = XlsxDataFactory.exportRows(this.locale);
      const input = this.el("export-filename");
      const base = XlsxExporter.safeFilename(input?.value, "laporan");
      const filename = `${base}.${format}`;

      if (format === "json") {
        XlsxExporter.downloadBlob(filename, JSON.stringify(rows, null, 2), "application/json;charset=utf-8;");
      } else {
        const worksheet = window.XLSX.utils.json_to_sheet(rows);
        const workbook = window.XLSX.utils.book_new();
        window.XLSX.utils.book_append_sheet(workbook, worksheet, this.locale.text("sheetSales"));
        window.XLSX.writeFile(workbook, filename, { bookType: format });
      }

      const message = this.locale.format("exportDone", { format: format.toUpperCase() });
      this.setExportStatus(
        this.locale.format("exportStatus", {
          format: format.toUpperCase(),
          filename,
          rows: rows.length,
        })
      );
      this.toast.show(message, "success");
    } catch (error) {
      console.error("[xlsx] Gagal mengekspor format", error);
      this.toast.show(this.locale.text("exportFailed"), "error");
    }
  }

  // ---------------- CSV ----------------
  initializeCsv()
  {
    const textarea = this.el("csv-input");
    if (textarea) textarea.value = XlsxDataFactory.csvSample(this.locale);
    this.csvDirty = false;
    this.runCsv(false);
  }

  bindCsvControls()
  {
    const textarea = this.el("csv-input");
    textarea?.addEventListener("input", () => {
      this.csvDirty = true;
    });
    this.el("csv-delimiter")?.addEventListener("change", () => {
      this.runCsv(false);
    });
    this.el("csv-run")?.addEventListener("click", () => this.runCsv(true));
    this.el("csv-download")?.addEventListener("click", () => this.downloadCsvAsXlsx());
  }

  parseCsvWorkbook()
  {
    const textarea = this.el("csv-input");
    const delimiter = this.el("csv-delimiter")?.value || "auto";
    const text = textarea?.value || "";
    if (!text.trim()) throw new Error("empty-csv");

    const options = { type: "string" };
    if (delimiter !== "auto") {
      options.FS = delimiter === "tab" ? "\t" : delimiter;
    }
    return window.XLSX.read(text, options);
  }

  runCsv(showToast = false)
  {
    const preview = this.el("csv-preview");
    const status = this.el("csv-status");
    if (!preview || !status) return;

    try {
      const workbook = this.parseCsvWorkbook();
      const worksheet = workbook.Sheets[workbook.SheetNames[0]];
      preview.replaceChildren(XlsxTable.fromWorksheet(worksheet, 30, 10));
      const message = this.locale.format("csvStatus", {
        rows: this.countDataRows(worksheet),
        cols: this.countCols(worksheet),
      });
      status.textContent = message;
      status.classList.remove("is-error");
      if (showToast) this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.text(error?.message === "empty-csv" ? "csvEmpty" : "csvFailed");
      this.renderEmpty(preview, message);
      status.textContent = message;
      status.classList.add("is-error");
      if (showToast) this.toast.show(message, "error");
    }
  }

  downloadCsvAsXlsx()
  {
    try {
      const workbook = this.parseCsvWorkbook();
      const worksheet = workbook.Sheets[workbook.SheetNames[0]];
      XlsxExporter.writeWorkbook(
        [{ name: this.locale.text("sheetEmployees"), worksheet }],
        "data-csv.xlsx",
        "xlsx"
      );
      const message = this.locale.text("csvDownloaded");
      this.el("csv-status").textContent = message;
      this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.text(error?.message === "empty-csv" ? "csvEmpty" : "csvFailed");
      const status = this.el("csv-status");
      if (status) status.textContent = message;
      this.toast.show(message, "error");
    }
  }

  // ---------------- Opsi baca ----------------
  initializeOptions()
  {
    this.renderOptions();
  }

  bindOptionsControls()
  {
    ["options-raw", "options-defval", "options-header"].forEach((id) => {
      this.el(id)?.addEventListener("change", () => this.renderOptions());
    });
  }

  renderOptions()
  {
    const output = this.el("options-output");
    const status = this.el("options-status");
    if (!output || !status) return;

    const worksheet = XlsxDataFactory.optionsWorksheet(this.locale);
    const raw = Boolean(this.el("options-raw")?.checked);
    const defval = Boolean(this.el("options-defval")?.checked);
    const asArray = this.el("options-header")?.value === "array";

    const options = { raw };
    if (!raw) options.dateNF = "yyyy-mm-dd";
    if (defval) options.defval = "";
    if (asArray) options.header = 1;

    const result = window.XLSX.utils.sheet_to_json(worksheet, options);
    output.textContent = JSON.stringify(result, null, 2);
    status.textContent = this.locale.format("optionsStatus", { rows: result.length });
  }

  // ---------------- API utilitas ----------------
  initializeApi()
  {
    this.runApi(false);
  }

  bindApiControls()
  {
    this.el("api-run")?.addEventListener("click", () => this.runApi(true));
    this.el("api-reset")?.addEventListener("click", () => {
      const cellInput = this.el("api-cell-input");
      const rangeInput = this.el("api-range-input");
      if (cellInput) cellInput.value = "C5";
      if (rangeInput) rangeInput.value = "A1:C5";
      this.runApi(false);
      this.toast.show(this.locale.text("apiReset"), "info");
    });
    ["api-cell-input", "api-range-input"].forEach((id) => {
      this.el(id)?.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
          event.preventDefault();
          this.runApi(true);
        }
      });
    });
  }

  runApi(showToast = false)
  {
    const status = this.el("api-status");
    if (!status) return;

    const cellValue = (this.el("api-cell-input")?.value || "").trim().toUpperCase();
    const rangeValue = (this.el("api-range-input")?.value || "").trim().toUpperCase();

    try {
      if (!/^[A-Z]+[1-9]\d*$/.test(cellValue) || !/^[A-Z]+[1-9]\d*(:[A-Z]+[1-9]\d*)?$/.test(rangeValue)) {
        throw new Error("invalid-address");
      }
      const decodedCell = window.XLSX.utils.decode_cell(cellValue);
      const encodedCell = window.XLSX.utils.encode_cell(decodedCell);
      const decodedRange = window.XLSX.utils.decode_range(rangeValue);
      const encodedRange = window.XLSX.utils.encode_range(decodedRange);
      const sampleCell = { t: "n", v: 1234.5, z: "#,##0.00" };

      const setText = (id, value) => {
        const el = this.el(id);
        if (el) el.textContent = value;
      };
      setText("api-encode-cell", encodedCell);
      setText("api-decode-cell", JSON.stringify(decodedCell));
      setText("api-encode-range", encodedRange);
      setText("api-decode-range", JSON.stringify(decodedRange));
      setText("api-format-cell", window.XLSX.utils.format_cell(sampleCell));

      const message = this.locale.format("apiStatus", { cell: encodedCell, range: encodedRange });
      status.textContent = message;
      status.classList.remove("is-error");
      if (showToast) this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.text("apiInvalid");
      status.textContent = message;
      status.classList.add("is-error");
      if (showToast) this.toast.show(message, "error");
    }
  }

  // ---------------- Tema ----------------
  initializeTheme()
  {
    this.renderTheme();
  }

  renderTheme()
  {
    const preview = this.el("theme-preview");
    if (!preview) return;
    const headers = [
      this.locale.text("projectLabel"),
      this.locale.text("ownerLabel"),
      this.locale.text("progressLabel"),
      this.locale.text("statusLabel"),
    ];
    preview.replaceChildren(XlsxTable.build(headers, XlsxDataFactory.themeRows(this.locale)));
    this.updateThemeStatus();
  }

  updateThemeStatus()
  {
    const status = this.el("theme-demo-status");
    if (status) status.textContent = this.locale.text(this.isDark() ? "dark" : "light");
  }

  // ---------------- Bahasa ----------------
  refreshLanguage()
  {
    this.refreshCopyButtonLabels();
    this.updateThemeStatus();

    if (!window.XLSX || !window.XLSX.utils) return;

    if (this.readFromSample || !this.readWorkbook) {
      this.readWorkbook = this.buildSampleWorkbook();
      this.readFileName = this.locale.text("readSampleFilename");
      this.readSheetIndex = 0;
      this.readFromSample = true;
    }
    this.renderReadPreview();

    if (this.writeDirty) {
      this.writeRows = this.collectWriteRows();
    } else {
      this.writeRows = XlsxDataFactory.writeRows(this.locale);
    }
    this.renderWriteRows();
    this.setWriteStatus("");

    this.workbookSheets = XlsxDataFactory.workbookSheets(this.locale);
    this.renderWorkbook();

    if (!this.convertDirty) {
      const convertInput = this.el("convert-json");
      if (convertInput) convertInput.value = XlsxDataFactory.convertSample();
    }
    this.runConvert(false);

    this.renderFormula();
    this.renderFormat();

    this.renderExportPreview();
    this.setExportStatus(this.locale.format("exportReady", { rows: XlsxDataFactory.exportRows(this.locale).length }));

    if (!this.csvDirty) {
      const csvInput = this.el("csv-input");
      if (csvInput) csvInput.value = XlsxDataFactory.csvSample(this.locale);
    }
    this.runCsv(false);

    this.renderOptions();
    this.runApi(false);
    this.renderTheme();

    if (this.el("export-filename") && !this.el("export-filename").value.trim()) {
      this.el("export-filename").value = "laporan-penjualan";
    }
  }

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      if (button.classList.contains("is-copied")) return;
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new XlsxPageController().init());
} else {
  new XlsxPageController().init();
}
