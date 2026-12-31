/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const JSPDF_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    libraryMissing: "Library jsPDF belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",
    pageOf: "Halaman {page} dari {total}",

    basicTitleLabel: "Judul dokumen",
    basicTextLabel: "Isi dokumen",
    basicGenerate: "Buat & Unduh PDF",
    basicTitleDefault: "Laporan Sederhana",
    basicTextDefault: "Dokumen PDF pertama dibuat langsung di browser dengan jsPDF.",
    basicSubject: "Dokumen PDF dasar",
    basicReady: "Siap membuat PDF pertama Anda.",
    basicDone: 'PDF "{title}" berhasil diunduh.',
    basicStatusDone: 'PDF "{title}" berhasil diunduh ({pages} halaman).',

    textFontLabel: "Font",
    textStyleLabel: "Gaya",
    textStyleNormal: "Normal",
    textStyleBold: "Tebal",
    textStyleItalic: "Miring",
    textStyleBoldItalic: "Tebal Miring",
    textAlignLabel: "Perataan",
    textAlignLeft: "Kiri",
    textAlignCenter: "Tengah",
    textAlignRight: "Kanan",
    textSizeLabel: "Ukuran",
    textColorLabel: "Warna",
    textContentLabel: "Teks PDF",
    textGenerate: "Unduh PDF Teks",
    textDefault:
      "EazZy UI membantu Anda membuat dokumen PDF yang rapi langsung dari browser. Pilih font, ukuran, warna, dan perataan, lalu unduh hasilnya.",
    textDocTitle: "Teks Bergaya",
    textReady: "Pratinjau teks siap diatur.",
    textDone: "PDF teks berhasil diunduh.",
    textStatusDone: "PDF teks {font} {size} pt berhasil diunduh.",

    paperFormatLabel: "Format kertas",
    paperOrientationLabel: "Orientasi",
    paperPortrait: "Potret",
    paperLandscape: "Lanskap",
    paperUnitLabel: "Satuan",
    paperGenerate: "Unduh PDF Kertas",
    paperStatus: "{format} · {orientation} · {unit} — {width} × {height} {unit}",
    paperTitle: "Ukuran {format} {orientation}",
    paperMeta: "{width} x {height} {unit}",
    paperDone: "PDF {format} {orientation} berhasil diunduh.",

    shapeFillLabel: "Warna isi",
    shapeStrokeLabel: "Warna garis",
    shapeWidthLabel: "Ketebalan garis",
    shapeGenerate: "Unduh PDF Bentuk",
    shapeTitle: "Bentuk Geometri",
    shapeCaption: "Persegi, persegi panjang, lingkaran, elips, garis, dan segitiga.",
    shapeReady: "Atur warna dan ketebalan garis, lalu unduh contoh bentuk.",
    shapeDone: "PDF bentuk berhasil diunduh.",

    imageSourceLabel: "Sumber gambar",
    imageSourceLogo: "Logo EazZy UI",
    imageSourceOg: "Sampul EazZy UI",
    imageWidthLabel: "Lebar gambar (mm)",
    imageOpacityLabel: "Opasitas",
    imageCaptionLabel: "Keterangan gambar",
    imageGenerate: "Unduh PDF Gambar",
    imageCaptionDefault: "Logo resmi EazZy UI",
    imagePreviewAlt: "Pratinjau gambar PDF",
    imageDocTitle: "Gambar PDF",
    imageReady: "Pilih gambar dan atur ukuran sebelum membuat PDF.",
    imageDone: "PDF gambar berhasil diunduh.",
    imageFailed: "Gagal memuat gambar.",

    invoiceAdd: "Tambah Item",
    invoiceReset: "Reset Tabel",
    invoiceTaxLabel: "Pajak (%)",
    descLabel: "Deskripsi",
    qtyLabel: "Qty",
    priceLabel: "Harga",
    subtotalLabel: "Subtotal",
    actionLabel: "Aksi",
    invoiceSubtotal: "Subtotal",
    invoiceTax: "Pajak",
    invoiceTotal: "Total",
    invoiceGenerate: "Unduh PDF Tabel",
    invoiceReady: "Invoice contoh siap diunduh.",
    invoiceDone: "Invoice dengan {n} item berhasil diunduh.",
    itemDesign: "Desain Antarmuka",
    itemFrontend: "Pengembangan Frontend",
    itemQa: "Pengujian QA",
    itemDeploy: "Deployment",
    newItem: "Item Baru",
    invoiceCount: "{n} item siap diekspor",
    invoiceCountSingle: "{n} item siap diekspor",
    invoiceDescAria: "Deskripsi item {n}",
    invoiceQtyAria: "Jumlah item {n}",
    invoicePriceAria: "Harga item {n}",
    invoiceRemoveAria: "Hapus item {n}",
    invoiceAdded: "Item baru ditambahkan.",
    invoiceRemoved: "Item dihapus.",
    invoiceResetToast: "Data invoice dikembalikan ke contoh.",
    invoiceMinToast: "Minimal satu item harus tersedia.",
    invoiceMaxToast: "Maksimal 15 item dalam satu invoice.",
    invoiceDocTitle: "Invoice",
    invoiceTitle: "INVOICE",
    invoiceNumberLabel: "Nomor Invoice",
    invoiceDateLabel: "Tanggal",
    invoiceFrom: "DARI",
    invoiceBillTo: "DITAGIHKAN KEPADA",
    invoiceClient: "PT Contoh Sejahtera",
    invoiceItemFallback: "Item",
    invoiceTaxLine: "Pajak ({rate}%)",

    multipageTitleLabel: "Judul dokumen",
    multipageCountLabel: "Jumlah halaman",
    multipageGenerate: "Unduh PDF Multi-Halaman",
    multipageDefaultTitle: "Panduan Penggunaan EazZy UI",
    multipageSection: "Bagian {n}",
    multipageBody:
      "Ini adalah konten contoh halaman {page} yang dibuat dengan addPage(). Setiap halaman memiliki header dan nomor halaman otomatis.",
    multipageReady: "{n} halaman siap dibuat.",
    multipageReadySingle: "{n} halaman siap dibuat.",
    multipageDone: "PDF {n} halaman berhasil diunduh.",

    securityPasswordLabel: "Kata sandi pengguna",
    securityShowLabel: "Tampilkan kata sandi",
    securityPrintLabel: "Izinkan mencetak",
    securityGenerate: "Unduh PDF Terproteksi",
    securityTitle: "Dokumen Rahasia",
    securityBody:
      "PDF ini dilindungi kata sandi pengguna. Hanya penerima yang mengetahui kata sandi dapat membukanya.",
    securityReady: "Masukkan kata sandi untuk melindungi dokumen PDF.",
    securityEmpty: "Kata sandi tidak boleh kosong.",
    securityShort: "Kata sandi minimal 4 karakter.",
    securityDone: "PDF terproteksi berhasil diunduh.",

    metaTitleLabel: "Judul metadata",
    metaAuthorLabel: "Penulis",
    metaSubjectLabel: "Subjek",
    outputTypeLabel: "Tipe output",
    compressLabel: "Aktifkan kompresi",
    optionsAnalyze: "Analisis Output",
    optionsGenerate: "Unduh PDF",
    metaTitleDefault: "Laporan EazZy UI",
    metaAuthorDefault: "EazZy Studio",
    metaSubjectDefault: "Demo jsPDF",
    optionsBody:
      "Dokumen ini berisi metadata judul, penulis, dan subjek yang diatur melalui setProperties().",
    optionsReady: "Atur metadata lalu analisis output PDF.",
    optionsStatus: "{type} · {size} byte · {pages} halaman",
    optionsAnalyzed: "Analisis output selesai.",
    optionsDone: "PDF dengan metadata berhasil diunduh.",
    resultOutputType: "Tipe output",
    resultSize: "Ukuran",
    resultPages: "Halaman",
    resultCompression: "Kompresi",
    resultVersion: "Versi jsPDF",
    resultMime: "MIME",
    resultEnabled: "Aktif",
    resultDisabled: "Nonaktif",

    apiOperationLabel: "Operasi API",
    apiOpInfo: "Informasi Dokumen",
    apiOpShape: "Gambar Bentuk",
    apiOpPage: "Tambah Halaman",
    apiRun: "Jalankan API",
    apiReady: "Pilih operasi lalu jalankan untuk melihat hasilnya.",
    apiDone: "API jsPDF dijalankan.",
    apiStatus: "Operasi {operation} selesai dijalankan.",
    apiError: "Operasi API tidak dikenali.",

    themeCorporate: "Korporat",
    themeDark: "Gelap",
    themeMinimal: "Minimal",
    themeGenerate: "Unduh PDF Tema",
    themeToggle: "Ubah Tema Situs",
    themePaletteLabel: "Palet {name}",
    themeHeadline: "Contoh penerapan warna pada dokumen PDF.",
    themeSelected: "Palet {name} dipilih.",
    themeDone: "PDF tema {name} berhasil diunduh.",

    fallbackTitle: "Dokumen Tanpa Judul",
    fallbackFilename: "dokumen",
    fallbackAuthor: "Anonim",
    generateError: "Gagal membuat PDF: {message}",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    libraryMissing: "jsPDF library is not loaded yet. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",
    pageOf: "Page {page} of {total}",

    basicTitleLabel: "Document title",
    basicTextLabel: "Document content",
    basicGenerate: "Create & Download PDF",
    basicTitleDefault: "Simple Report",
    basicTextDefault: "Your first PDF document is created directly in the browser with jsPDF.",
    basicSubject: "Basic PDF document",
    basicReady: "Ready to create your first PDF.",
    basicDone: 'PDF "{title}" downloaded successfully.',
    basicStatusDone: 'PDF "{title}" downloaded successfully ({pages} pages).',

    textFontLabel: "Font",
    textStyleLabel: "Style",
    textStyleNormal: "Normal",
    textStyleBold: "Bold",
    textStyleItalic: "Italic",
    textStyleBoldItalic: "Bold Italic",
    textAlignLabel: "Alignment",
    textAlignLeft: "Left",
    textAlignCenter: "Center",
    textAlignRight: "Right",
    textSizeLabel: "Size",
    textColorLabel: "Color",
    textContentLabel: "PDF text",
    textGenerate: "Download Text PDF",
    textDefault:
      "EazZy UI helps you create neat PDF documents right from the browser. Choose a font, size, color, and alignment, then download the result.",
    textDocTitle: "Styled Text",
    textReady: "Text preview is ready to customize.",
    textDone: "Text PDF downloaded successfully.",
    textStatusDone: "Text PDF {font} {size} pt downloaded successfully.",

    paperFormatLabel: "Paper format",
    paperOrientationLabel: "Orientation",
    paperPortrait: "Portrait",
    paperLandscape: "Landscape",
    paperUnitLabel: "Unit",
    paperGenerate: "Download Paper PDF",
    paperStatus: "{format} · {orientation} · {unit} — {width} × {height} {unit}",
    paperTitle: "Paper Size {format} {orientation}",
    paperMeta: "{width} x {height} {unit}",
    paperDone: "{format} {orientation} PDF downloaded successfully.",

    shapeFillLabel: "Fill color",
    shapeStrokeLabel: "Stroke color",
    shapeWidthLabel: "Line width",
    shapeGenerate: "Download Shapes PDF",
    shapeTitle: "Geometric Shapes",
    shapeCaption: "Rectangle, rounded rectangle, circle, ellipse, line, and triangle.",
    shapeReady: "Adjust colors and line width, then download the shape sample.",
    shapeDone: "Shapes PDF downloaded successfully.",

    imageSourceLabel: "Image source",
    imageSourceLogo: "EazZy UI Logo",
    imageSourceOg: "EazZy UI Cover",
    imageWidthLabel: "Image width (mm)",
    imageOpacityLabel: "Opacity",
    imageCaptionLabel: "Image caption",
    imageGenerate: "Download Image PDF",
    imageCaptionDefault: "Official EazZy UI logo",
    imagePreviewAlt: "PDF image preview",
    imageDocTitle: "PDF Image",
    imageReady: "Choose an image and adjust the size before creating the PDF.",
    imageDone: "Image PDF downloaded successfully.",
    imageFailed: "Failed to load image.",

    invoiceAdd: "Add Item",
    invoiceReset: "Reset Table",
    invoiceTaxLabel: "Tax (%)",
    descLabel: "Description",
    qtyLabel: "Qty",
    priceLabel: "Price",
    subtotalLabel: "Subtotal",
    actionLabel: "Action",
    invoiceSubtotal: "Subtotal",
    invoiceTax: "Tax",
    invoiceTotal: "Total",
    invoiceGenerate: "Download Table PDF",
    invoiceReady: "Sample invoice is ready to download.",
    invoiceDone: "Invoice with {n} items downloaded successfully.",
    itemDesign: "Interface Design",
    itemFrontend: "Frontend Development",
    itemQa: "QA Testing",
    itemDeploy: "Deployment",
    newItem: "New Item",
    invoiceCount: "{n} items ready to export",
    invoiceCountSingle: "{n} item ready to export",
    invoiceDescAria: "Item {n} description",
    invoiceQtyAria: "Item {n} quantity",
    invoicePriceAria: "Item {n} price",
    invoiceRemoveAria: "Remove item {n}",
    invoiceAdded: "New item added.",
    invoiceRemoved: "Item removed.",
    invoiceResetToast: "Invoice data restored to sample.",
    invoiceMinToast: "At least one item must remain.",
    invoiceMaxToast: "Maximum 15 items per invoice.",
    invoiceDocTitle: "Invoice",
    invoiceTitle: "INVOICE",
    invoiceNumberLabel: "Invoice Number",
    invoiceDateLabel: "Date",
    invoiceFrom: "FROM",
    invoiceBillTo: "BILLED TO",
    invoiceClient: "PT Contoh Sejahtera",
    invoiceItemFallback: "Item",
    invoiceTaxLine: "Tax ({rate}%)",

    multipageTitleLabel: "Document title",
    multipageCountLabel: "Page count",
    multipageGenerate: "Download Multi-Page PDF",
    multipageDefaultTitle: "EazZy UI Usage Guide",
    multipageSection: "Section {n}",
    multipageBody:
      "This is sample content for page {page} created with addPage(). Each page has a header and automatic page number.",
    multipageReady: "{n} pages ready to create.",
    multipageReadySingle: "{n} page ready to create.",
    multipageDone: "{n}-page PDF downloaded successfully.",

    securityPasswordLabel: "User password",
    securityShowLabel: "Show password",
    securityPrintLabel: "Allow printing",
    securityGenerate: "Download Protected PDF",
    securityTitle: "Confidential Document",
    securityBody:
      "This PDF is protected by a user password. Only recipients who know the password can open it.",
    securityReady: "Enter a password to protect the PDF document.",
    securityEmpty: "Password cannot be empty.",
    securityShort: "Password must be at least 4 characters.",
    securityDone: "Protected PDF downloaded successfully.",

    metaTitleLabel: "Metadata title",
    metaAuthorLabel: "Author",
    metaSubjectLabel: "Subject",
    outputTypeLabel: "Output type",
    compressLabel: "Enable compression",
    optionsAnalyze: "Analyze Output",
    optionsGenerate: "Download PDF",
    metaTitleDefault: "EazZy UI Report",
    metaAuthorDefault: "EazZy Studio",
    metaSubjectDefault: "jsPDF Demo",
    optionsBody:
      "This document contains title, author, and subject metadata configured via setProperties().",
    optionsReady: "Set metadata then analyze the PDF output.",
    optionsStatus: "{type} · {size} bytes · {pages} pages",
    optionsAnalyzed: "Output analysis complete.",
    optionsDone: "PDF with metadata downloaded successfully.",
    resultOutputType: "Output type",
    resultSize: "Size",
    resultPages: "Pages",
    resultCompression: "Compression",
    resultVersion: "jsPDF version",
    resultMime: "MIME",
    resultEnabled: "Enabled",
    resultDisabled: "Disabled",

    apiOperationLabel: "API operation",
    apiOpInfo: "Document Info",
    apiOpShape: "Draw Shapes",
    apiOpPage: "Add Page",
    apiRun: "Run API",
    apiReady: "Choose an operation and run it to see the result.",
    apiDone: "jsPDF API executed.",
    apiStatus: "Operation {operation} completed.",
    apiError: "Unknown API operation.",

    themeCorporate: "Corporate",
    themeDark: "Dark",
    themeMinimal: "Minimal",
    themeGenerate: "Download Theme PDF",
    themeToggle: "Toggle Site Theme",
    themePaletteLabel: "{name} Palette",
    themeHeadline: "Sample color application for PDF documents.",
    themeSelected: "{name} palette selected.",
    themeDone: "{name} theme PDF downloaded successfully.",

    fallbackTitle: "Untitled Document",
    fallbackFilename: "document",
    fallbackAuthor: "Anonymous",
    generateError: "Failed to create PDF: {message}",
  },
};

class JspdfLocale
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
    const table = JSPDF_TEXT[this.lang] || JSPDF_TEXT.id;
    return table[key] ?? JSPDF_TEXT.id[key] ?? key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class JspdfToast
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
    this.region.className = "ez-jspdf-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-jspdf-toast";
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

class JspdfClipboard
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

class JspdfTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-jspdf-toc-link")).filter((link) => {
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

class JspdfDataFactory
{
  static invoiceItems(locale)
  {
    return [
      { desc: locale.text("itemDesign"), qty: 1, price: 1500000 },
      { desc: locale.text("itemFrontend"), qty: 1, price: 2500000 },
      { desc: locale.text("itemQa"), qty: 2, price: 750000 },
      { desc: locale.text("itemDeploy"), qty: 1, price: 500000 },
    ];
  }

  static palettes()
  {
    return {
      corporate: { bg: "#ffffff", primary: "#be123c", accent: "#f59e0b", text: "#0f172a" },
      dark: { bg: "#0f172a", primary: "#f43f5e", accent: "#fbbf24", text: "#f8fafc" },
      minimal: { bg: "#ffffff", primary: "#0f172a", accent: "#64748b", text: "#0f172a" },
    };
  }

  static paletteKey(palette)
  {
    if (palette === "dark") return "themeDark";
    if (palette === "minimal") return "themeMinimal";
    return "themeCorporate";
  }

  static formatCurrency(value, locale)
  {
    const amount = Math.max(0, Math.round(Number(value) || 0));
    const formatted = new Intl.NumberFormat(locale.lang === "en" ? "en-US" : "id-ID").format(amount);
    return `Rp ${formatted}`;
  }

  static formatDimension(value, unit)
  {
    if (unit === "in") return value.toFixed(2);
    return String(Math.round(value));
  }

  static paperDimensionsMm(format)
  {
    const map = {
      a4: [210, 297],
      letter: [215.9, 279.4],
      a5: [148, 210],
      a3: [297, 420],
    };
    return map[format] || map.a4;
  }
}

class JspdfExporter
{
  static safeFilename(value, fallback = "dokumen")
  {
    const cleaned = String(value || "")
      .trim()
      .replace(/\.pdf$/i, "")
      .replace(/[\\/:*?"<>|\u0000-\u001f]+/g, "-")
      .replace(/\s+/g, "-")
      .replace(/-+/g, "-")
      .replace(/^-+|-+$/g, "")
      .slice(0, 80)
      .replace(/^-+|-+$/g, "");
    return cleaned || fallback;
  }

  static truncate(value, maxLength)
  {
    const text = String(value || "").replace(/\s+/g, " ").trim();
    if (text.length <= maxLength) return text;
    return `${text.slice(0, Math.max(1, maxLength - 3)).trimEnd()}...`;
  }

  static loadImage(src)
  {
    return new Promise((resolve, reject) => {
      const image = new Image();
      image.decoding = "async";
      image.onload = () => {
        try {
          const canvas = document.createElement("canvas");
          canvas.width = image.naturalWidth || image.width;
          canvas.height = image.naturalHeight || image.height;
          const context = canvas.getContext("2d");
          context.drawImage(image, 0, 0, canvas.width, canvas.height);
          resolve({
            dataUrl: canvas.toDataURL("image/png"),
            width: canvas.width,
            height: canvas.height,
          });
        } catch (error) {
          reject(error);
        }
      };
      image.onerror = () => reject(new Error("Image failed to load"));
      image.src = src;
    });
  }

  static drawPageNumbers(doc, locale)
  {
    const total = doc.getNumberOfPages();
    for (let page = 1; page <= total; page += 1) {
      doc.setPage(page);
      const width = doc.internal.pageSize.getWidth();
      const height = doc.internal.pageSize.getHeight();
      doc.setFont("helvetica", "normal");
      doc.setFontSize(8);
      doc.setTextColor("#94a3b8");
      doc.text(locale.format("pageOf", { page, total }), width / 2, height - 10, { align: "center" });
    }
  }
}

class JspdfDocumentBuilder
{
  static create(options)
  {
    const { jsPDF } = window.jspdf;
    return new jsPDF(options);
  }

  static buildBasic(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4", orientation: "portrait" });
    const title = String(data.title || "").trim() || locale.text("fallbackTitle");
    const text = String(data.text || "").trim() || locale.text("basicTextDefault");

    doc.setProperties({
      title,
      author: "EazZy Studio",
      subject: locale.text("basicSubject"),
      creator: "EazZy UI",
    });

    doc.setFillColor("#e11d48");
    doc.rect(0, 0, 210, 8, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(22);
    doc.setTextColor("#0f172a");
    doc.text(title, 20, 34);
    doc.setDrawColor("#fda4af");
    doc.setLineWidth(0.6);
    doc.line(20, 41, 190, 41);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.setTextColor("#334155");
    const lines = doc.splitTextToSize(text, 170);
    doc.text(lines, 20, 54, { lineHeightFactor: 1.6 });

    const filename = `${JspdfExporter.safeFilename(data.title, locale.text("fallbackFilename"))}.pdf`;
    return { doc, filename, title, pages: doc.getNumberOfPages() };
  }

  static buildText(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4" });
    const content = String(data.content || "").trim() || locale.text("textDefault");
    const font = ["helvetica", "times", "courier"].includes(data.font) ? data.font : "helvetica";
    const style = ["normal", "bold", "italic", "bolditalic"].includes(data.style) ? data.style : "normal";
    const align = ["left", "center", "right"].includes(data.align) ? data.align : "left";
    const size = Math.min(72, Math.max(8, Number(data.size) || 20));
    const color = /^#[0-9a-fA-F]{6}$/.test(data.color || "") ? data.color : "#be123c";

    doc.setProperties({
      title: locale.text("textDocTitle"),
      author: "EazZy Studio",
      subject: locale.text("textDocTitle"),
      creator: "EazZy UI",
    });

    const pageWidth = doc.internal.pageSize.getWidth();
    doc.setFillColor("#e11d48");
    doc.rect(0, 0, pageWidth, 5, "F");
    doc.setFont(font, style);
    doc.setFontSize(size);
    doc.setTextColor(color);
    const lines = doc.splitTextToSize(content, pageWidth - 40);
    const x = align === "center" ? pageWidth / 2 : align === "right" ? pageWidth - 20 : 20;
    doc.text(lines, x, 40, { align, lineHeightFactor: 1.5 });

    return { doc, filename: "teks-gaya.pdf", font, style, align, size, color };
  }

  static buildPaper(locale, data)
  {
    const format = ["a4", "letter", "a5", "a3"].includes(data.format) ? data.format : "a4";
    const orientation = data.orientation === "landscape" ? "landscape" : "portrait";
    const unit = ["mm", "pt", "in"].includes(data.unit) ? data.unit : "mm";
    const doc = this.create({ unit, format, orientation });
    const width = doc.internal.pageSize.getWidth();
    const height = doc.internal.pageSize.getHeight();
    const margin = unit === "mm" ? 10 : unit === "pt" ? 28.35 : 0.39;
    const orientationLabel = locale.text(orientation === "landscape" ? "paperLandscape" : "paperPortrait");
    const formatLabel = format.toUpperCase();

    doc.setProperties({
      title: locale.format("paperTitle", { format: formatLabel, orientation: orientationLabel }),
      author: "EazZy Studio",
      creator: "EazZy UI",
    });

    doc.setDrawColor("#e11d48");
    doc.setLineWidth(0.5);
    doc.rect(margin, margin, width - margin * 2, height - margin * 2);
    const boxWidth = Math.min(width - margin * 2 - 8, unit === "mm" ? 100 : unit === "pt" ? 280 : 4);
    const boxHeight = unit === "mm" ? 36 : unit === "pt" ? 102 : 1.42;
    doc.setFillColor("#fff1f2");
    doc.roundedRect((width - boxWidth) / 2, height / 2 - boxHeight / 2, boxWidth, boxHeight, 4, 4, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(16);
    doc.setTextColor("#be123c");
    doc.text(`${formatLabel} - ${orientationLabel}`, width / 2, height / 2 - 1, { align: "center" });
    doc.setFont("helvetica", "normal");
    doc.setFontSize(10);
    doc.setTextColor("#475569");
    doc.text(
      locale.format("paperMeta", {
        width: JspdfDataFactory.formatDimension(width, unit),
        height: JspdfDataFactory.formatDimension(height, unit),
        unit,
      }),
      width / 2,
      height / 2 + 8,
      { align: "center" }
    );

    return {
      doc,
      filename: `kertas-${format}-${orientation}.pdf`,
      format: formatLabel,
      orientation: orientationLabel,
      unit,
      width,
      height,
    };
  }

  static buildShapes(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4" });
    const fill = /^#[0-9a-fA-F]{6}$/.test(data.fill || "") ? data.fill : "#e11d48";
    const stroke = /^#[0-9a-fA-F]{6}$/.test(data.stroke || "") ? data.stroke : "#0f172a";
    const lineWidth = Math.min(20, Math.max(0.5, Number(data.width) || 2));

    doc.setProperties({
      title: locale.text("shapeTitle"),
      author: "EazZy Studio",
      subject: locale.text("shapeTitle"),
      creator: "EazZy UI",
    });

    doc.setFillColor(fill);
    doc.setDrawColor(stroke);
    doc.setLineWidth(lineWidth);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(16);
    doc.setTextColor("#0f172a");
    doc.text(locale.text("shapeTitle"), 20, 18);
    doc.rect(20, 28, 60, 35, "FD");
    doc.roundedRect(95, 28, 70, 35, 6, 6, "FD");
    doc.circle(45, 95, 18, "FD");
    doc.ellipse(130, 95, 32, 18, "FD");
    doc.line(20, 130, 180, 130);
    doc.triangle(60, 150, 85, 190, 35, 190, "FD");
    doc.setFont("helvetica", "normal");
    doc.setFontSize(9);
    doc.setTextColor("#64748b");
    doc.text(locale.text("shapeCaption"), 20, 205);

    return { doc, filename: "bentuk-geometri.pdf", fill, stroke, lineWidth };
  }

  static buildImage(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4" });
    const width = Math.min(150, Math.max(20, Number(data.width) || 60));
    const opacity = Math.min(1, Math.max(0.2, Number(data.opacity) || 1));
    const ratio = data.image.height / Math.max(1, data.image.width);
    const height = Math.min(220, width * ratio);
    const pageWidth = doc.internal.pageSize.getWidth();
    const x = (pageWidth - width) / 2;
    const y = 38;
    const caption = String(data.caption || "").trim() || locale.text("imageCaptionDefault");

    doc.setProperties({
      title: locale.text("imageDocTitle"),
      author: "EazZy Studio",
      subject: caption,
      creator: "EazZy UI",
    });

    doc.setFont("helvetica", "bold");
    doc.setFontSize(16);
    doc.setTextColor("#0f172a");
    doc.text(locale.text("imageDocTitle"), pageWidth / 2, 24, { align: "center" });
    doc.setDrawColor("#e2e8f0");
    doc.setLineWidth(0.4);
    doc.roundedRect(x - 3, y - 3, width + 6, height + 6, 3, 3, "S");

    let usedOpacity = false;
    try {
      if (opacity < 1 && typeof doc.GState === "function") {
        doc.saveGraphicsState();
        doc.setGState(new doc.GState({ opacity }));
        usedOpacity = true;
      }
      doc.addImage(data.image.dataUrl, "PNG", x, y, width, height);
    } finally {
      if (usedOpacity) doc.restoreGraphicsState();
    }

    doc.setFont("helvetica", "normal");
    doc.setFontSize(11);
    doc.setTextColor("#334155");
    doc.text(doc.splitTextToSize(caption, 170), pageWidth / 2, y + height + 13, {
      align: "center",
      lineHeightFactor: 1.4,
    });

    return { doc, filename: "gambar-pdf.pdf", width, height, opacity, caption };
  }

  static buildInvoice(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4" });
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const taxRate = Math.min(100, Math.max(0, Number(data.taxRate) || 0));
    const left = 15;
    const right = 195;
    const tableWidth = right - left;

    doc.setProperties({
      title: locale.text("invoiceDocTitle"),
      author: "EazZy Studio",
      subject: locale.text("invoiceDocTitle"),
      creator: "EazZy UI",
    });

    doc.setFillColor("#be123c");
    doc.rect(0, 0, 210, 6, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(22);
    doc.setTextColor("#0f172a");
    doc.text(locale.text("invoiceTitle"), left, 26);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(9);
    doc.setTextColor("#64748b");
    const dateLabel = new Intl.DateTimeFormat(locale.lang === "en" ? "en-GB" : "id-ID", {
      day: "2-digit",
      month: "long",
      year: "numeric",
    }).format(new Date());
    doc.text(`${locale.text("invoiceNumberLabel")}: INV-2026-001`, right, 21, { align: "right" });
    doc.text(`${locale.text("invoiceDateLabel")}: ${dateLabel}`, right, 26.5, { align: "right" });

    doc.setFont("helvetica", "bold");
    doc.setFontSize(8);
    doc.setTextColor("#be123c");
    doc.text(locale.text("invoiceFrom"), left, 42);
    doc.text(locale.text("invoiceBillTo"), 105, 42);
    doc.setFontSize(11);
    doc.setTextColor("#0f172a");
    doc.text("EazZy Studio", left, 48);
    doc.text(locale.text("invoiceClient"), 105, 48);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(8.5);
    doc.setTextColor("#64748b");
    doc.text("Jakarta, Indonesia", left, 53);
    doc.text("finance@eaz-zy.site", 105, 53);

    const drawTableHead = (top) => {
      doc.setFillColor("#be123c");
      doc.rect(left, top, tableWidth, 9, "F");
      doc.setFont("helvetica", "bold");
      doc.setFontSize(8.5);
      doc.setTextColor("#ffffff");
      doc.text(locale.text("descLabel"), left + 4, top + 5.8);
      doc.text(locale.text("qtyLabel"), 108, top + 5.8, { align: "right" });
      doc.text(locale.text("priceLabel"), 158, top + 5.8, { align: "right" });
      doc.text(locale.text("subtotalLabel"), right - 4, top + 5.8, { align: "right" });
      return top + 9;
    };

    let y = drawTableHead(66);
    let subtotal = 0;
    doc.setFont("helvetica", "normal");
    doc.setFontSize(8.5);

    rows.forEach((row, index) => {
      if (y + 10 > 252) {
        doc.addPage();
        y = drawTableHead(20);
        doc.setFont("helvetica", "normal");
        doc.setFontSize(8.5);
      }
      if (index % 2 === 1) {
        doc.setFillColor("#fff1f2");
        doc.rect(left, y, tableWidth, 10, "F");
      }
      const qty = Math.max(0, Number(row.qty) || 0);
      const price = Math.max(0, Number(row.price) || 0);
      const lineTotal = qty * price;
      subtotal += lineTotal;
      doc.setTextColor("#0f172a");
      const description = JspdfExporter.truncate(row.desc || locale.text("invoiceItemFallback"), 44);
      doc.text(description, left + 4, y + 6.3);
      doc.text(String(qty), 108, y + 6.3, { align: "right" });
      doc.text(JspdfDataFactory.formatCurrency(price, locale), 158, y + 6.3, { align: "right" });
      doc.text(JspdfDataFactory.formatCurrency(lineTotal, locale), right - 4, y + 6.3, {
        align: "right",
      });
      doc.setDrawColor("#e2e8f0");
      doc.setLineWidth(0.2);
      doc.line(left, y + 10, right, y + 10);
      y += 10;
    });

    const tax = (subtotal * taxRate) / 100;
    const total = subtotal + tax;
    if (y + 48 > 275) {
      doc.addPage();
      y = 22;
    } else {
      y += 10;
    }

    doc.setFont("helvetica", "normal");
    doc.setFontSize(9);
    doc.setTextColor("#475569");
    doc.text(locale.text("invoiceSubtotal"), 150, y + 5, { align: "right" });
    doc.text(JspdfDataFactory.formatCurrency(subtotal, locale), right, y + 5, { align: "right" });
    doc.text(locale.format("invoiceTaxLine", { rate: taxRate }), 150, y + 12, { align: "right" });
    doc.text(JspdfDataFactory.formatCurrency(tax, locale), right, y + 12, { align: "right" });
    doc.setDrawColor("#be123c");
    doc.setLineWidth(0.6);
    doc.line(120, y + 16, right, y + 16);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(11);
    doc.setTextColor("#be123c");
    doc.text(locale.text("invoiceTotal"), 150, y + 23, { align: "right" });
    doc.text(JspdfDataFactory.formatCurrency(total, locale), right, y + 23, { align: "right" });

    JspdfExporter.drawPageNumbers(doc, locale);

    return {
      doc,
      filename: "invoice-tabel.pdf",
      count: rows.length,
      subtotal,
      tax,
      total,
      pages: doc.getNumberOfPages(),
    };
  }

  static buildMultiPage(locale, data)
  {
    const doc = this.create({ unit: "mm", format: "a4" });
    const title = String(data.title || "").trim() || locale.text("multipageDefaultTitle");
    const total = Math.min(8, Math.max(1, Math.round(Number(data.count) || 1)));

    doc.setProperties({
      title,
      author: "EazZy Studio",
      subject: title,
      creator: "EazZy UI",
    });

    for (let page = 1; page <= total; page += 1) {
      if (page > 1) doc.addPage();
      doc.setFillColor("#be123c");
      doc.rect(0, 0, 210, 5, "F");
      doc.setFont("helvetica", "bold");
      doc.setFontSize(16);
      doc.setTextColor("#0f172a");
      doc.text(title, 20, 24);
      doc.setDrawColor("#fda4af");
      doc.setLineWidth(0.4);
      doc.line(20, 30, 190, 30);
      doc.setFont("helvetica", "bold");
      doc.setFontSize(12);
      doc.setTextColor("#be123c");
      doc.text(locale.format("multipageSection", { n: page }), 20, 46);
      doc.setFont("helvetica", "normal");
      doc.setFontSize(11);
      doc.setTextColor("#334155");
      const body = locale.format("multipageBody", { page, total });
      doc.text(doc.splitTextToSize(body, 170), 20, 56, { lineHeightFactor: 1.6 });
      doc.setFontSize(9);
      doc.setTextColor("#94a3b8");
      doc.text(locale.format("pageOf", { page, total }), 190, 285, { align: "right" });
    }

    return { doc, filename: "multi-halaman.pdf", count: total, title };
  }

  static buildSecurity(locale, data)
  {
    const password = String(data.password || "");
    const doc = this.create({
      unit: "mm",
      format: "a4",
      encryption: {
        userPassword: password,
        ownerPassword: "pemilik-2026",
        userPermissions: data.allowPrint ? ["print"] : [],
      },
    });

    doc.setProperties({
      title: locale.text("securityTitle"),
      author: "EazZy Studio",
      subject: locale.text("securityTitle"),
      creator: "EazZy UI",
    });

    doc.setFillColor("#0f172a");
    doc.rect(0, 0, 210, 8, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(18);
    doc.setTextColor("#be123c");
    doc.text(locale.text("securityTitle"), 20, 36);
    doc.setDrawColor("#fda4af");
    doc.setLineWidth(0.5);
    doc.line(20, 43, 190, 43);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(11);
    doc.setTextColor("#334155");
    doc.text(doc.splitTextToSize(locale.text("securityBody"), 170), 20, 56, {
      lineHeightFactor: 1.6,
    });

    return { doc, filename: "dokumen-aman.pdf" };
  }

  static buildOptions(locale, data)
  {
    const title = String(data.title || "").trim() || locale.text("fallbackTitle");
    const author = String(data.author || "").trim() || locale.text("fallbackAuthor");
    const subject = String(data.subject || "").trim() || locale.text("metaSubjectDefault");
    const doc = this.create({
      unit: "mm",
      format: "a4",
      compress: Boolean(data.compress),
    });

    doc.setProperties({
      title,
      author,
      subject,
      creator: "EazZy UI",
      keywords: "jsPDF, EazZy UI",
    });

    doc.setFillColor("#e11d48");
    doc.rect(0, 0, 210, 8, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(20);
    doc.setTextColor("#0f172a");
    doc.text(title, 20, 32);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(10);
    doc.setTextColor("#64748b");
    doc.text(`${locale.text("metaAuthorLabel")}: ${author}`, 20, 42);
    doc.text(`${locale.text("metaSubjectLabel")}: ${subject}`, 20, 48);
    doc.setDrawColor("#fda4af");
    doc.setLineWidth(0.5);
    doc.line(20, 54, 190, 54);
    doc.setFontSize(11);
    doc.setTextColor("#334155");
    doc.text(doc.splitTextToSize(locale.text("optionsBody"), 170), 20, 65, {
      lineHeightFactor: 1.6,
    });

    return { doc, filename: "laporan-eazzy-ui.pdf", meta: { title, author, subject } };
  }

  static buildTheme(locale, data)
  {
    const paletteKey = ["corporate", "dark", "minimal"].includes(data.palette)
      ? data.palette
      : "corporate";
    const palettes = JspdfDataFactory.palettes();
    const palette = palettes[paletteKey] || palettes.corporate;
    const paletteName = locale.text(JspdfDataFactory.paletteKey(paletteKey));
    const doc = this.create({ unit: "mm", format: "a4" });

    doc.setProperties({
      title: locale.format("themePaletteLabel", { name: paletteName }),
      author: "EazZy Studio",
      subject: locale.text("themeHeadline"),
      creator: "EazZy UI",
    });

    doc.setFillColor(palette.bg);
    doc.rect(0, 0, 210, 297, "F");
    doc.setFillColor(palette.primary);
    doc.roundedRect(16, 20, 178, 46, 4, 4, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(22);
    doc.setTextColor("#ffffff");
    doc.text(locale.format("themePaletteLabel", { name: paletteName }), 26, 47);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.setTextColor(palette.text);
    doc.text(doc.splitTextToSize(locale.text("themeHeadline"), 158), 26, 88, {
      lineHeightFactor: 1.6,
    });
    doc.setFillColor(palette.accent);
    doc.rect(26, 104, 42, 3, "F");
    doc.setFillColor(palette.primary);
    doc.roundedRect(26, 122, 42, 24, 3, 3, "F");
    doc.setFillColor(palette.accent);
    doc.roundedRect(76, 122, 42, 24, 3, 3, "F");
    doc.setFillColor(palette.text);
    doc.roundedRect(126, 122, 42, 24, 3, 3, "F");
    doc.setFontSize(9);
    doc.setTextColor(paletteKey === "dark" ? "#94a3b8" : "#64748b");
    doc.text(
      `${locale.text("themeCorporate")} · ${locale.text("themeDark")} · ${locale.text("themeMinimal")}`,
      16,
      282
    );

    return { doc, filename: `tema-${paletteKey}.pdf`, paletteKey, paletteName };
  }
}

class JspdfPageController
{
  constructor()
  {
    this.locale = new JspdfLocale();
    this.root = document.querySelector("main.ez-jspdf");
    this.toast = new JspdfToast(this.root);
    this.tocSpy = new JspdfTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-jspdf-copy-btn"));

    this.rows = [];
    this.taxRate = 11;
    this.palette = "corporate";
    this.lastAnalysis = null;
    this.lastApiOperation = null;

    this.basicDirty = false;
    this.textDirty = false;
    this.imageCaptionDirty = false;
    this.invoiceDirty = false;
    this.multipageDirty = false;
    this.metaDirty = false;

    this.ready = false;
  }

  async init()
  {
    window.jspdfController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControlEvents();
    this.rows = JspdfDataFactory.invoiceItems(this.locale);
    this.taxRate = Number(this.el("pdf-tax-rate")?.value) || 11;
    this.refreshLanguageView();

    const libraryReady = await this.waitForLibrary();
    if (!libraryReady) {
      this.toast.show(this.locale.text("libraryMissing"), "error");
    } else {
      this.updatePaperStatus();
    }
    this.ready = true;
  }

  waitForLibrary(timeoutMs = 6000)
  {
    if (window.jspdf && window.jspdf.jsPDF) return Promise.resolve(true);

    return new Promise((resolve) => {
      const startedAt = Date.now();
      const timer = window.setInterval(() => {
        if (window.jspdf && window.jspdf.jsPDF) {
          window.clearInterval(timer);
          resolve(true);
        } else if (Date.now() - startedAt >= timeoutMs) {
          window.clearInterval(timer);
          resolve(false);
        }
      }, 50);
    });
  }

  ensureLibrary()
  {
    if (window.jspdf && window.jspdf.jsPDF) return true;
    this.toast.show(this.locale.text("libraryMissing"), "error");
    return false;
  }

  el(id)
  {
    return document.getElementById(id);
  }

  hasLibrary()
  {
    return Boolean(window.jspdf && window.jspdf.jsPDF);
  }

  // ---------------- Clipboard & Toast ----------------
  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const targetId = button.getAttribute("data-copy-target");
        const target = targetId ? document.getElementById(targetId) : null;
        const label = button.querySelector("[data-copy-label]");
        const text = target ? target.textContent : "";
        if (!text) return;

        try {
          await JspdfClipboard.write(text);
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

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      if (button.classList.contains("is-copied")) return;
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
    });
  }

  // ---------------- Global Events ----------------
  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.refreshLanguageView();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Controls ----------------
  bindControlEvents()
  {
    const on = (id, eventName, handler) => {
      const element = this.el(id);
      if (element) element.addEventListener(eventName, handler);
    };

    // Basic
    on("pdf-basic-title", "input", () => {
      this.basicDirty = true;
      this.updateBasicPreview();
    });
    on("pdf-basic-text", "input", () => {
      this.basicDirty = true;
      this.updateBasicPreview();
    });
    on("pdf-basic-generate", "click", () => this.generateBasic());

    // Text
    ["pdf-text-font", "pdf-text-style", "pdf-text-align", "pdf-text-size", "pdf-text-color"].forEach(
      (id) => {
        on(id, "input", () => this.updateTextPreview());
        on(id, "change", () => this.updateTextPreview());
      }
    );
    on("pdf-text-content", "input", () => {
      this.textDirty = true;
      this.updateTextPreview();
    });
    on("pdf-text-generate", "click", () => this.generateText());

    // Paper
    ["pdf-paper-format", "pdf-paper-orientation", "pdf-paper-unit"].forEach((id) => {
      on(id, "change", () => this.updatePaperStatus());
    });
    on("pdf-paper-generate", "click", () => this.generatePaper());

    // Shapes
    ["pdf-shape-fill", "pdf-shape-stroke", "pdf-shape-width"].forEach((id) => {
      on(id, "input", () => this.updateShapePreview());
    });
    on("pdf-shape-generate", "click", () => this.generateShapes());

    // Image
    on("pdf-image-source", "change", () => this.updateImagePreview());
    on("pdf-image-width", "input", () => this.clampImageWidth());
    on("pdf-image-opacity", "input", () => this.updateImagePreview());
    on("pdf-image-caption", "input", () => {
      this.imageCaptionDirty = true;
    });
    on("pdf-image-generate", "click", () => this.generateImage());

    // Invoice table
    on("pdf-table-add", "click", () => this.addInvoiceRow());
    on("pdf-table-reset", "click", () => this.resetInvoiceRows());
    on("pdf-table-generate", "click", () => this.generateInvoice());
    on("pdf-tax-rate", "input", () => {
      const value = Number(this.el("pdf-tax-rate")?.value);
      this.taxRate = Number.isFinite(value) ? Math.min(100, Math.max(0, value)) : 0;
      this.invoiceDirty = true;
      this.updateInvoiceTotals();
    });
    const tbody = this.el("pdf-invoice-rows");
    if (tbody) {
      tbody.addEventListener("input", (event) => this.onInvoiceInput(event));
      tbody.addEventListener("click", (event) => {
        const button = event.target.closest('[data-action="remove"]');
        if (button) this.removeInvoiceRow(Number(button.dataset.index));
      });
    }

    // Multi-page
    on("pdf-multipage-title", "input", () => {
      this.multipageDirty = true;
    });
    on("pdf-multipage-count", "input", () => this.updateMultiPageStatus());
    on("pdf-multipage-generate", "click", () => this.generateMultiPage());

    // Security
    on("pdf-security-show", "change", () => this.togglePasswordVisibility());
    on("pdf-security-generate", "click", () => this.generateSecurity());

    // Options
    ["pdf-meta-title", "pdf-meta-author", "pdf-meta-subject"].forEach((id) => {
      on(id, "input", () => {
        this.metaDirty = true;
      });
    });
    on("pdf-options-analyze", "click", () => this.analyzeOptions());
    on("pdf-options-generate", "click", () => this.generateOptions());

    // API
    on("pdf-api-run", "click", () => this.runApi());

    // Theme
    document.querySelectorAll("[data-pdf-palette]").forEach((button) => {
      button.addEventListener("click", () => {
        this.palette = button.dataset.pdfPalette || "corporate";
        this.renderPalette();
      });
    });
    on("pdf-theme-generate", "click", () => this.generateTheme());
    on("pdf-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const root = document.documentElement;
        const dark = root.getAttribute("data-theme") === "dark";
        root.setAttribute("data-theme", dark ? "light" : "dark");
        root.classList.toggle("dark", !dark);
        this.updateThemeSiteStatus();
      }
    });
  }

  // ---------------- Defaults & Locale view ----------------
  applyDefaultInputs()
  {
    if (!this.basicDirty) {
      const title = this.el("pdf-basic-title");
      const text = this.el("pdf-basic-text");
      if (title) title.value = this.locale.text("basicTitleDefault");
      if (text) text.value = this.locale.text("basicTextDefault");
    }
    if (!this.textDirty) {
      const content = this.el("pdf-text-content");
      if (content) content.value = this.locale.text("textDefault");
    }
    if (!this.imageCaptionDirty) {
      const caption = this.el("pdf-image-caption");
      if (caption) caption.value = this.locale.text("imageCaptionDefault");
    }
    if (!this.multipageDirty) {
      const title = this.el("pdf-multipage-title");
      if (title) title.value = this.locale.text("multipageDefaultTitle");
    }
    if (!this.metaDirty) {
      const title = this.el("pdf-meta-title");
      const author = this.el("pdf-meta-author");
      const subject = this.el("pdf-meta-subject");
      if (title) title.value = this.locale.text("metaTitleDefault");
      if (author) author.value = this.locale.text("metaAuthorDefault");
      if (subject) subject.value = this.locale.text("metaSubjectDefault");
    }
  }

  applyStaticText()
  {
    document.querySelectorAll("[data-jspdf-text]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.jspdfText);
    });
    document.querySelectorAll("[data-jspdf-option]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.jspdfOption);
    });
  }

  refreshLanguageView()
  {
    this.applyStaticText();
    this.refreshCopyButtonLabels();
    this.applyDefaultInputs();

    if (!this.invoiceDirty) {
      this.rows = JspdfDataFactory.invoiceItems(this.locale);
    }
    this.renderInvoiceRows();
    this.updateInvoiceTotals();

    this.updateBasicPreview();
    this.updateTextPreview();
    this.updatePaperStatus();
    this.updateShapePreview();
    this.updateImagePreview();
    this.updateMultiPageStatus();
    this.updateThemeSiteStatus();
    this.renderPalette();

    this.setStatus("pdf-basic-status", this.locale.text("basicReady"));
    this.setStatus("pdf-text-status", this.locale.text("textReady"));
    this.setStatus("pdf-shape-status", this.locale.text("shapeReady"));
    this.setStatus("pdf-image-status", this.locale.text("imageReady"));
    this.setStatus("pdf-table-status", this.locale.text("invoiceReady"));
    this.setStatus("pdf-security-status", this.locale.text("securityReady"));
    this.setStatus("pdf-theme-status", this.locale.format("themeSelected", {
      name: this.locale.text(JspdfDataFactory.paletteKey(this.palette)),
    }));

    if (this.lastAnalysis) {
      this.renderOptionsResult();
      this.setStatus(
        "pdf-options-status",
        this.locale.format("optionsStatus", {
          type: this.lastAnalysis.type,
          size: new Intl.NumberFormat(this.locale.lang === "en" ? "en-US" : "id-ID").format(
            this.lastAnalysis.size
          ),
          pages: this.lastAnalysis.pages,
        })
      );
    } else {
      this.setStatus("pdf-options-status", this.locale.text("optionsReady"));
      this.el("pdf-options-result")?.replaceChildren();
    }

    if (this.lastApiOperation) {
      const opKey = { info: "apiOpInfo", shape: "apiOpShape", page: "apiOpPage" }[this.lastApiOperation];
      this.setStatus(
        "pdf-api-status",
        this.locale.format("apiStatus", { operation: this.locale.text(opKey) })
      );
    } else {
      this.setStatus("pdf-api-status", this.locale.text("apiReady"));
    }

    const image = this.el("pdf-image-preview");
    if (image) image.setAttribute("alt", this.locale.text("imagePreviewAlt"));
  }

  setStatus(id, message, isError = false)
  {
    const element = this.el(id);
    if (!element) return;
    element.textContent = message;
    element.classList.toggle("is-error", Boolean(isError));
  }

  // ---------------- Basic ----------------
  updateBasicPreview()
  {
    const titleValue = this.el("pdf-basic-title")?.value || "";
    const textValue = this.el("pdf-basic-text")?.value || "";
    const title = titleValue.trim() || this.locale.text("fallbackTitle");
    const text = textValue.trim() || this.locale.text("basicTextDefault");
    const previewTitle = this.el("pdf-basic-preview-title");
    const previewText = this.el("pdf-basic-preview-text");
    if (previewTitle) previewTitle.textContent = title;
    if (previewText) previewText.textContent = text;
  }

  generateBasic()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = {
        title: this.el("pdf-basic-title")?.value || "",
        text: this.el("pdf-basic-text")?.value || "",
      };
      const result = JspdfDocumentBuilder.buildBasic(this.locale, data);
      result.doc.save(result.filename);
      this.setStatus(
        "pdf-basic-status",
        this.locale.format("basicStatusDone", { title: result.title, pages: result.pages })
      );
      this.toast.show(this.locale.format("basicDone", { title: result.title }), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-basic-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Text ----------------
  updateTextPreview()
  {
    const font = this.el("pdf-text-font")?.value || "helvetica";
    const style = this.el("pdf-text-style")?.value || "normal";
    const align = this.el("pdf-text-align")?.value || "left";
    const size = Math.min(36, Math.max(12, Number(this.el("pdf-text-size")?.value) || 20));
    const color = this.el("pdf-text-color")?.value || "#be123c";
    const content = this.el("pdf-text-content")?.value || "";

    const sizeOutput = this.el("pdf-text-size-value");
    if (sizeOutput) sizeOutput.textContent = `${size} pt`;
    const colorOutput = this.el("pdf-text-color-value");
    if (colorOutput) colorOutput.textContent = color;

    const preview = this.el("pdf-text-preview");
    if (!preview) return;
    const fontFamily =
      font === "times"
        ? '"Times New Roman", Times, serif'
        : font === "courier"
          ? '"Courier New", Courier, monospace'
          : "Helvetica, Arial, sans-serif";
    const fontWeight = style === "bold" || style === "bolditalic" ? "700" : "400";
    const fontStyle = style === "italic" || style === "bolditalic" ? "italic" : "normal";

    preview.style.fontFamily = fontFamily;
    preview.style.fontSize = `${size}px`;
    preview.style.color = color;
    preview.style.textAlign = align;
    preview.style.fontWeight = fontWeight;
    preview.style.fontStyle = fontStyle;
    preview.textContent = content.trim() || this.locale.text("textDefault");
  }

  generateText()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = {
        font: this.el("pdf-text-font")?.value,
        style: this.el("pdf-text-style")?.value,
        align: this.el("pdf-text-align")?.value,
        size: this.el("pdf-text-size")?.value,
        color: this.el("pdf-text-color")?.value,
        content: this.el("pdf-text-content")?.value,
      };
      const result = JspdfDocumentBuilder.buildText(this.locale, data);
      result.doc.save(result.filename);
      this.setStatus(
        "pdf-text-status",
        this.locale.format("textStatusDone", { font: result.font, size: result.size })
      );
      this.toast.show(this.locale.text("textDone"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-text-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Paper ----------------
  updatePaperStatus()
  {
    const format = this.el("pdf-paper-format")?.value || "a4";
    const orientation = this.el("pdf-paper-orientation")?.value || "portrait";
    const unit = this.el("pdf-paper-unit")?.value || "mm";

    let width = 0;
    let height = 0;
    if (this.hasLibrary()) {
      const doc = new window.jspdf.jsPDF({ unit, format, orientation });
      width = doc.internal.pageSize.getWidth();
      height = doc.internal.pageSize.getHeight();
    } else {
      const dims = JspdfDataFactory.paperDimensionsMm(format);
      let [w, h] = dims;
      if (orientation === "landscape") [w, h] = [h, w];
      const factor = unit === "pt" ? 72 / 25.4 : unit === "in" ? 1 / 25.4 : 1;
      width = w * factor;
      height = h * factor;
    }

    const orientationLabel = this.locale.text(
      orientation === "landscape" ? "paperLandscape" : "paperPortrait"
    );
    const message = this.locale.format("paperStatus", {
      format: format.toUpperCase(),
      orientation: orientationLabel,
      unit,
      width: JspdfDataFactory.formatDimension(width, unit),
      height: JspdfDataFactory.formatDimension(height, unit),
    });
    this.setStatus("pdf-paper-status", message);
  }

  generatePaper()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = {
        format: this.el("pdf-paper-format")?.value,
        orientation: this.el("pdf-paper-orientation")?.value,
        unit: this.el("pdf-paper-unit")?.value,
      };
      const result = JspdfDocumentBuilder.buildPaper(this.locale, data);
      result.doc.save(result.filename);
      const message = this.locale.format("paperDone", {
        format: result.format,
        orientation: result.orientation,
      });
      this.setStatus("pdf-paper-status", message);
      this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-paper-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Shapes ----------------
  updateShapePreview()
  {
    const fill = this.el("pdf-shape-fill")?.value || "#e11d48";
    const stroke = this.el("pdf-shape-stroke")?.value || "#0f172a";
    const width = Math.min(10, Math.max(0.5, Number(this.el("pdf-shape-width")?.value) || 2));

    const fillOutput = this.el("pdf-shape-fill-value");
    if (fillOutput) fillOutput.textContent = fill;
    const strokeOutput = this.el("pdf-shape-stroke-value");
    if (strokeOutput) strokeOutput.textContent = stroke;
    const widthOutput = this.el("pdf-shape-width-value");
    if (widthOutput) widthOutput.textContent = `${width} pt`;

    const preview = this.el("pdf-shape-preview");
    if (!preview) return;
    preview.style.setProperty("--ez-pdf-shape-fill", fill);
    preview.style.setProperty("--ez-pdf-shape-stroke", stroke);
    preview.style.setProperty("--ez-pdf-shape-line", `${width}px`);
  }

  generateShapes()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = {
        fill: this.el("pdf-shape-fill")?.value,
        stroke: this.el("pdf-shape-stroke")?.value,
        width: this.el("pdf-shape-width")?.value,
      };
      const result = JspdfDocumentBuilder.buildShapes(this.locale, data);
      result.doc.save(result.filename);
      this.setStatus("pdf-shape-status", this.locale.text("shapeDone"));
      this.toast.show(this.locale.text("shapeDone"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-shape-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Image ----------------
  imageSourcePath()
  {
    const source = this.el("pdf-image-source")?.value || "logo";
    return source === "og" ? "/assets/images/og-home.png" : "/assets/images/logo-512.png";
  }

  clampImageWidth()
  {
    const input = this.el("pdf-image-width");
    if (!input) return;
    if (input.value === "") return;
    const value = Number(input.value);
    if (!Number.isFinite(value)) return;
    const clamped = Math.min(150, Math.max(20, value));
    if (String(clamped) !== input.value) input.value = String(clamped);
  }

  updateImagePreview()
  {
    const image = this.el("pdf-image-preview");
    if (image) {
      image.src = this.imageSourcePath();
      image.setAttribute("alt", this.locale.text("imagePreviewAlt"));
      const opacity = Math.min(1, Math.max(0.2, Number(this.el("pdf-image-opacity")?.value) || 1));
      image.style.opacity = String(opacity);
    }
    const opacityOutput = this.el("pdf-image-opacity-value");
    if (opacityOutput) {
      const opacity = Math.min(1, Math.max(0.2, Number(this.el("pdf-image-opacity")?.value) || 1));
      opacityOutput.textContent = `${Math.round(opacity * 100)}%`;
    }
  }

  async generateImage()
  {
    if (!this.ensureLibrary()) return;
    const source = this.el("pdf-image-source")?.value || "logo";
    const width = Math.min(150, Math.max(20, Number(this.el("pdf-image-width")?.value) || 60));
    const opacity = Math.min(1, Math.max(0.2, Number(this.el("pdf-image-opacity")?.value) || 1));
    const caption = this.el("pdf-image-caption")?.value || "";
    try {
      const image = await JspdfExporter.loadImage(this.imageSourcePath());
      const result = JspdfDocumentBuilder.buildImage(this.locale, {
        image,
        width,
        opacity,
        caption,
      });
      result.doc.save(result.filename);
      this.setStatus("pdf-image-status", this.locale.text("imageDone"));
      this.toast.show(this.locale.text("imageDone"), "success");
    } catch (error) {
      const message = this.locale.text("imageFailed");
      this.setStatus("pdf-image-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Invoice table ----------------
  countLabel(count)
  {
    return count === 1
      ? this.locale.format("invoiceCountSingle", { n: count })
      : this.locale.format("invoiceCount", { n: count });
  }

  renderInvoiceRows()
  {
    const tbody = this.el("pdf-invoice-rows");
    if (!tbody) return;
    tbody.replaceChildren();

    this.rows.forEach((row, index) => {
      const tr = document.createElement("tr");
      tr.dataset.index = String(index);

      const descCell = document.createElement("td");
      const descInput = document.createElement("input");
      descInput.type = "text";
      descInput.className = "ez-jspdf-input ez-jspdf-table-input";
      descInput.value = row.desc;
      descInput.dataset.field = "desc";
      descInput.dataset.index = String(index);
      descInput.setAttribute("aria-label", this.locale.format("invoiceDescAria", { n: index + 1 }));
      descCell.appendChild(descInput);

      const qtyCell = document.createElement("td");
      const qtyInput = document.createElement("input");
      qtyInput.type = "number";
      qtyInput.min = "1";
      qtyInput.step = "1";
      qtyInput.className = "ez-jspdf-input ez-jspdf-table-input ez-jspdf-table-input--number";
      qtyInput.value = String(row.qty);
      qtyInput.dataset.field = "qty";
      qtyInput.dataset.index = String(index);
      qtyInput.setAttribute("aria-label", this.locale.format("invoiceQtyAria", { n: index + 1 }));
      qtyCell.appendChild(qtyInput);

      const priceCell = document.createElement("td");
      const priceInput = document.createElement("input");
      priceInput.type = "number";
      priceInput.min = "0";
      priceInput.step = "1000";
      priceInput.className = "ez-jspdf-input ez-jspdf-table-input ez-jspdf-table-input--number";
      priceInput.value = String(row.price);
      priceInput.dataset.field = "price";
      priceInput.dataset.index = String(index);
      priceInput.setAttribute("aria-label", this.locale.format("invoicePriceAria", { n: index + 1 }));
      priceCell.appendChild(priceInput);

      const subtotalCell = document.createElement("td");
      subtotalCell.className = "ez-jspdf-row-subtotal";
      subtotalCell.textContent = JspdfDataFactory.formatCurrency(
        (Number(row.qty) || 0) * (Number(row.price) || 0),
        this.locale
      );

      const actionCell = document.createElement("td");
      const removeButton = document.createElement("button");
      removeButton.type = "button";
      removeButton.className = "ez-jspdf-row-remove";
      removeButton.dataset.action = "remove";
      removeButton.dataset.index = String(index);
      removeButton.setAttribute("aria-label", this.locale.format("invoiceRemoveAria", { n: index + 1 }));
      removeButton.innerHTML =
        '<i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>';
      actionCell.appendChild(removeButton);

      tr.append(descCell, qtyCell, priceCell, subtotalCell, actionCell);
      tbody.appendChild(tr);
    });

    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  onInvoiceInput(event)
  {
    const input = event.target.closest("input[data-field]");
    if (!input) return;
    const index = Number(input.dataset.index);
    const row = this.rows[index];
    if (!row) return;

    const field = input.dataset.field;
    if (field === "desc") {
      row.desc = input.value;
    } else if (field === "qty") {
      row.qty = Math.max(0, Number(input.value) || 0);
    } else if (field === "price") {
      row.price = Math.max(0, Number(input.value) || 0);
    }
    this.invoiceDirty = true;
    this.updateInvoiceTotals();
  }

  updateInvoiceTotals()
  {
    let subtotal = 0;
    const tbody = this.el("pdf-invoice-rows");
    this.rows.forEach((row, index) => {
      const qty = Math.max(0, Number(row.qty) || 0);
      const price = Math.max(0, Number(row.price) || 0);
      const lineTotal = qty * price;
      subtotal += lineTotal;
      const tr = tbody?.querySelector(`tr[data-index="${index}"]`);
      const cell = tr?.querySelector(".ez-jspdf-row-subtotal");
      if (cell) cell.textContent = JspdfDataFactory.formatCurrency(lineTotal, this.locale);
    });
    const tax = (subtotal * this.taxRate) / 100;
    const total = subtotal + tax;
    const subtotalEl = this.el("pdf-table-subtotal");
    const taxEl = this.el("pdf-table-tax");
    const totalEl = this.el("pdf-table-total");
    const countEl = this.el("pdf-table-count");
    if (subtotalEl) subtotalEl.textContent = JspdfDataFactory.formatCurrency(subtotal, this.locale);
    if (taxEl) taxEl.textContent = JspdfDataFactory.formatCurrency(tax, this.locale);
    if (totalEl) totalEl.textContent = JspdfDataFactory.formatCurrency(total, this.locale);
    if (countEl) countEl.textContent = this.countLabel(this.rows.length);
  }

  addInvoiceRow()
  {
    if (this.rows.length >= 15) {
      this.toast.show(this.locale.text("invoiceMaxToast"), "error");
      return;
    }
    this.rows.push({ desc: this.locale.text("newItem"), qty: 1, price: 100000 });
    this.invoiceDirty = true;
    this.renderInvoiceRows();
    this.updateInvoiceTotals();
    this.toast.show(this.locale.text("invoiceAdded"), "success");
    const newInput = this.el("pdf-invoice-rows")?.querySelector(
      `tr[data-index="${this.rows.length - 1}"] input[data-field="desc"]`
    );
    newInput?.focus();
  }

  removeInvoiceRow(index)
  {
    if (this.rows.length <= 1) {
      this.toast.show(this.locale.text("invoiceMinToast"), "error");
      return;
    }
    if (!Number.isInteger(index) || index < 0 || index >= this.rows.length) return;
    this.rows.splice(index, 1);
    this.invoiceDirty = true;
    this.renderInvoiceRows();
    this.updateInvoiceTotals();
    this.toast.show(this.locale.text("invoiceRemoved"), "success");
  }

  resetInvoiceRows()
  {
    this.rows = JspdfDataFactory.invoiceItems(this.locale);
    this.taxRate = 11;
    const taxInput = this.el("pdf-tax-rate");
    if (taxInput) taxInput.value = "11";
    this.invoiceDirty = false;
    this.renderInvoiceRows();
    this.updateInvoiceTotals();
    this.setStatus("pdf-table-status", this.locale.text("invoiceReady"));
    this.toast.show(this.locale.text("invoiceResetToast"), "success");
  }

  generateInvoice()
  {
    if (!this.ensureLibrary()) return;
    try {
      const rows = this.rows.map((row) => ({
        desc: row.desc,
        qty: row.qty,
        price: row.price,
      }));
      const result = JspdfDocumentBuilder.buildInvoice(this.locale, {
        rows,
        taxRate: this.taxRate,
      });
      result.doc.save(result.filename);
      const message = this.locale.format("invoiceDone", { n: result.count });
      this.setStatus("pdf-table-status", message);
      this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-table-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Multi-page ----------------
  multiPageCount()
  {
    const raw = Number(this.el("pdf-multipage-count")?.value);
    return Number.isFinite(raw) ? Math.min(8, Math.max(1, Math.round(raw))) : 1;
  }

  updateMultiPageStatus()
  {
    const count = this.multiPageCount();
    const outline = this.el("pdf-multipage-outline");
    if (outline) {
      outline.replaceChildren();
      for (let page = 1; page <= count; page += 1) {
        const li = document.createElement("li");
        li.textContent = `${this.locale.format("multipageSection", { n: page })} · ${this.locale.format("pageOf", { page, total: count })}`;
        outline.appendChild(li);
      }
    }
    const message =
      count === 1
        ? this.locale.format("multipageReadySingle", { n: count })
        : this.locale.format("multipageReady", { n: count });
    this.setStatus("pdf-multipage-status", message);
  }

  generateMultiPage()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = {
        title: this.el("pdf-multipage-title")?.value || "",
        count: this.multiPageCount(),
      };
      const result = JspdfDocumentBuilder.buildMultiPage(this.locale, data);
      result.doc.save(result.filename);
      const message = this.locale.format("multipageDone", { n: result.count });
      this.setStatus("pdf-multipage-status", message);
      this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-multipage-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Security ----------------
  togglePasswordVisibility()
  {
    const input = this.el("pdf-security-password");
    const checkbox = this.el("pdf-security-show");
    if (input && checkbox) input.type = checkbox.checked ? "text" : "password";
  }

  generateSecurity()
  {
    if (!this.ensureLibrary()) return;
    const password = this.el("pdf-security-password")?.value || "";
    if (!password.trim()) {
      const message = this.locale.text("securityEmpty");
      this.setStatus("pdf-security-status", message, true);
      this.toast.show(message, "error");
      return;
    }
    if (password.length < 4) {
      const message = this.locale.text("securityShort");
      this.setStatus("pdf-security-status", message, true);
      this.toast.show(message, "error");
      return;
    }
    try {
      const allowPrint = Boolean(this.el("pdf-security-print")?.checked);
      const result = JspdfDocumentBuilder.buildSecurity(this.locale, { password, allowPrint });
      result.doc.save(result.filename);
      this.setStatus("pdf-security-status", this.locale.text("securityDone"));
      this.toast.show(this.locale.text("securityDone"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-security-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Options ----------------
  optionsMeta()
  {
    return {
      title: this.el("pdf-meta-title")?.value || "",
      author: this.el("pdf-meta-author")?.value || "",
      subject: this.el("pdf-meta-subject")?.value || "",
      compress: Boolean(this.el("pdf-compress")?.checked),
      outputType: this.el("pdf-output-type")?.value || "blob",
    };
  }

  measureOutput(doc, outputType)
  {
    if (outputType === "arraybuffer") {
      const buffer = doc.output("arraybuffer");
      return {
        type: "ArrayBuffer",
        size: buffer.byteLength,
        mime: "application/pdf",
      };
    }
    if (outputType === "datauristring") {
      const dataUri = doc.output("datauristring");
      const base64 = dataUri.split(",")[1] || "";
      const padding = base64.endsWith("==") ? 2 : base64.endsWith("=") ? 1 : 0;
      const size = Math.floor((base64.length * 3) / 4) - padding;
      return {
        type: "Data URI",
        size,
        mime: "application/pdf",
      };
    }
    const blob = doc.output("blob");
    return {
      type: "Blob",
      size: blob.size,
      mime: blob.type || "application/pdf",
    };
  }

  analyzeOptions()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = this.optionsMeta();
      const result = JspdfDocumentBuilder.buildOptions(this.locale, data);
      const measured = this.measureOutput(result.doc, data.outputType);
      this.lastAnalysis = {
        type: measured.type,
        size: measured.size,
        pages: result.doc.getNumberOfPages(),
        compressed: Boolean(data.compress),
        version: window.jspdf.jsPDF.version,
        mime: measured.mime,
      };
      this.renderOptionsResult();
      const message = this.locale.format("optionsStatus", {
        type: measured.type,
        size: new Intl.NumberFormat(this.locale.lang === "en" ? "en-US" : "id-ID").format(
          measured.size
        ),
        pages: this.lastAnalysis.pages,
      });
      this.setStatus("pdf-options-status", message);
      this.toast.show(this.locale.text("optionsAnalyzed"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-options-status", message, true);
      this.toast.show(message, "error");
    }
  }

  renderOptionsResult()
  {
    const container = this.el("pdf-options-result");
    if (!container || !this.lastAnalysis) return;
    const items = [
      ["resultOutputType", this.lastAnalysis.type],
      ["resultSize", `${new Intl.NumberFormat(this.locale.lang === "en" ? "en-US" : "id-ID").format(this.lastAnalysis.size)} byte`],
      ["resultPages", String(this.lastAnalysis.pages)],
      [
        "resultCompression",
        this.locale.text(this.lastAnalysis.compressed ? "resultEnabled" : "resultDisabled"),
      ],
      ["resultVersion", this.lastAnalysis.version],
      ["resultMime", this.lastAnalysis.mime],
    ];
    container.replaceChildren();
    items.forEach(([labelKey, value]) => {
      const item = document.createElement("div");
      item.className = "ez-jspdf-api-item";
      const dt = document.createElement("dt");
      dt.textContent = this.locale.text(labelKey);
      const dd = document.createElement("dd");
      dd.textContent = value;
      item.append(dt, dd);
      container.appendChild(item);
    });
  }

  generateOptions()
  {
    if (!this.ensureLibrary()) return;
    try {
      const data = this.optionsMeta();
      const result = JspdfDocumentBuilder.buildOptions(this.locale, data);
      result.doc.save(result.filename);
      this.setStatus("pdf-options-status", this.locale.text("optionsDone"));
      this.toast.show(this.locale.text("optionsDone"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-options-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- API ----------------
  runApi()
  {
    if (!this.ensureLibrary()) return;
    const operation = this.el("pdf-api-operation")?.value || "info";
    const output = this.el("pdf-api-output");
    try {
      const { jsPDF } = window.jspdf;
      let result;
      let opKey;
      if (operation === "shape") {
        opKey = "apiOpShape";
        const doc = new jsPDF({ unit: "mm", format: "a4" });
        doc.setFillColor("#e11d48");
        doc.setDrawColor("#0f172a");
        doc.setLineWidth(1.5);
        doc.rect(20, 25, 60, 35, "FD");
        doc.roundedRect(95, 25, 70, 35, 6, 6, "FD");
        doc.circle(45, 95, 18, "FD");
        doc.ellipse(130, 95, 32, 18, "FD");
        doc.line(20, 130, 180, 130);
        doc.triangle(60, 150, 85, 190, 35, 190, "FD");
        result = {
          operation: "shape",
          shapes: ["rect", "roundedRect", "circle", "ellipse", "line", "triangle"],
          fillColor: "#e11d48",
          strokeColor: "#0f172a",
          lineWidth: 1.5,
          drawn: true,
          pageWidth: Number(doc.internal.pageSize.getWidth().toFixed(2)),
          pageHeight: Number(doc.internal.pageSize.getHeight().toFixed(2)),
        };
      } else if (operation === "page") {
        opKey = "apiOpPage";
        const doc = new jsPDF({ unit: "mm", format: "a4" });
        const pagesBefore = doc.getNumberOfPages();
        doc.addPage();
        doc.addPage();
        result = {
          operation: "addPage",
          pagesBefore,
          pagesAfter: doc.getNumberOfPages(),
          currentPage: doc.internal.getCurrentPageInfo().pageNumber,
          pageWidth: Number(doc.internal.pageSize.getWidth().toFixed(2)),
          pageHeight: Number(doc.internal.pageSize.getHeight().toFixed(2)),
        };
      } else if (operation === "info") {
        opKey = "apiOpInfo";
        const doc = new jsPDF({ unit: "mm", format: "a4" });
        result = {
          version: jsPDF.version,
          pages: doc.getNumberOfPages(),
          pageWidth: Number(doc.internal.pageSize.getWidth().toFixed(2)),
          pageHeight: Number(doc.internal.pageSize.getHeight().toFixed(2)),
          unit: "mm",
          format: "a4",
          fonts: Object.keys(doc.getFontList()),
        };
      } else {
        const message = this.locale.text("apiError");
        this.setStatus("pdf-api-status", message, true);
        this.toast.show(message, "error");
        return;
      }

      this.lastApiOperation = operation;
      if (output) output.textContent = JSON.stringify(result, null, 2);
      const message = this.locale.format("apiStatus", {
        operation: this.locale.text(opKey),
      });
      this.setStatus("pdf-api-status", message);
      this.toast.show(this.locale.text("apiDone"), "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-api-status", message, true);
      this.toast.show(message, "error");
    }
  }

  // ---------------- Theme ----------------
  isDarkSite()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  updateThemeSiteStatus()
  {
    const themeLabel = this.locale.text(this.isDarkSite() ? "dark" : "light");
    this.setStatus("pdf-theme-site", this.locale.format("themeSiteLabel", { theme: themeLabel }));
  }

  renderPalette()
  {
    document.querySelectorAll("[data-pdf-palette]").forEach((button) => {
      const isActive = button.dataset.pdfPalette === this.palette;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
    });
    const preview = this.el("pdf-theme-preview");
    if (preview) preview.setAttribute("data-palette", this.palette);
    const name = this.locale.text(JspdfDataFactory.paletteKey(this.palette));
    this.setStatus("pdf-theme-status", this.locale.format("themeSelected", { name }));
  }

  generateTheme()
  {
    if (!this.ensureLibrary()) return;
    try {
      const result = JspdfDocumentBuilder.buildTheme(this.locale, { palette: this.palette });
      result.doc.save(result.filename);
      const message = this.locale.format("themeDone", { name: result.paletteName });
      this.setStatus("pdf-theme-status", message);
      this.toast.show(message, "success");
    } catch (error) {
      const message = this.locale.format("generateError", { message: error.message || String(error) });
      this.setStatus("pdf-theme-status", message, true);
      this.toast.show(message, "error");
    }
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new JspdfPageController().init());
} else {
  new JspdfPageController().init();
}
