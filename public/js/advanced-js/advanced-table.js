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
import { exportToCsv, exportToXlsx } from "../modules/export/export-excel.js";
import { exportToPdf } from "../modules/export/export-pdf.js";

const ADVANCED_TABLE_TEXT = {
  id: {
    alert: "Aksi '{action}' untuk ID: {id}",
    tabulator: {
      groups: {
        item: "item",
        items: "item",
      },
      columns: {},
      data: {
        loading: "Memuat",
        error: "Galat",
      },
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
      headerFilters: {
        default: "saring kolom...",
        columns: {},
      },
    },
  },
  en: {
    alert: "Action '{action}' for ID: {id}",
    tabulator: {
      groups: {
        item: "item",
        items: "items",
      },
      columns: {},
      data: {
        loading: "Loading",
        error: "Error",
      },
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
      headerFilters: {
        default: "filter column...",
        columns: {},
      },
    },
  },
};

class AdvancedTableLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  pack()
  {
    return ADVANCED_TABLE_TEXT[this.lang] || ADVANCED_TABLE_TEXT.id;
  }

  text(key, vars = {})
  {
    const pack = this.pack();
    const template = Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : ADVANCED_TABLE_TEXT.id[key] || key;
    return String(template).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(vars, name) ? String(vars[name]) : match;
    });
  }

  alert(action, id)
  {
    return this.text("alert", { action, id });
  }

  tabulatorLangs()
  {
    return {
      id: ADVANCED_TABLE_TEXT.id.tabulator,
      en: ADVANCED_TABLE_TEXT.en.tabulator,
    };
  }
}

class AdvancedActionPopup
{
  constructor(root, locale)
  {
    this.root = root;
    this.locale = locale;
    this.popupTitle = root ? root.querySelector("#popup-title") : null;
    this.popupActions = root ? root.querySelector("#popup-actions") : null;
    this.closeButton = root ? root.querySelector("#close-popup-btn") : null;
    this.backdrop = root ? root.querySelector("#popup-backdrop") : null;
    this.activeRow = null;
  }

  init()
  {
    if (!this.root) return;
    this.setAriaHidden(true);

    if (this.closeButton) {
      this.closeButton.addEventListener("click", () => this.close());
    }

    if (this.backdrop) {
      this.backdrop.addEventListener("click", () => this.close());
    }

    this.root.addEventListener("click", (event) => {
      if (event.target === this.root) this.close();
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && this.isOpen()) {
        event.preventDefault();
        this.close();
      }
    });
  }

  isOpen()
  {
    return this.root ? !this.root.classList.contains("hidden") : false;
  }

  setAriaHidden(hidden)
  {
    if (!this.root) return;
    this.root.setAttribute("aria-hidden", hidden ? "true" : "false");
  }

  renderActions(rowData)
  {
    if (!this.popupTitle || !this.popupActions) return;

    const name =
      rowData.nama_perusahaan || rowData.nama_cabang || rowData.nama_produk;
    const id = rowData.id_perusahaan || rowData.id_cabang || rowData.sku_produk;

    this.popupTitle.textContent = `Aksi untuk: ${name}`;
    this.popupActions.innerHTML = `
        <button type="button" data-action="read" class="ez-at-popup-action ez-at-popup-action--read">
            <i data-lucide="eye" aria-hidden="true"></i><span>Lihat Detail</span>
        </button>
        <button type="button" data-action="update" class="ez-at-popup-action ez-at-popup-action--update">
            <i data-lucide="edit-3" aria-hidden="true"></i><span>Ubah Data</span>
        </button>
        <button type="button" data-action="delete" class="ez-at-popup-action ez-at-popup-action--delete">
            <i data-lucide="trash-2" aria-hidden="true"></i><span>Hapus Data</span>
        </button>
    `;

    this.popupActions.querySelectorAll("button").forEach((button) => {
      button.addEventListener("click", () => {
        const action = button.dataset.action;
        window.alert(this.locale.alert(action.toUpperCase(), id));
        this.close();
      });
    });

    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons({ container: this.popupActions });
    }
  }

  open(rowData)
  {
    if (!this.root) return;
    this.activeRow = rowData;
    this.renderActions(rowData);
    this.root.classList.remove("hidden");
    this.setAriaHidden(false);
  }

  close()
  {
    if (!this.root) return;
    this.root.classList.add("hidden");
    this.setAriaHidden(true);
    this.activeRow = null;
  }
}

class AdvancedTableGrid
{
  constructor(root, locale, popup)
  {
    this.root = root;
    this.locale = locale;
    this.popup = popup;
    this.table = null;
  }

  init()
  {
    if (!this.root) return null;

    const paginationElement = document.getElementById("my-example-table-pagination");

    this.table = new Tabulator("#my-example-table", {
      height: "400px",
      data: tableData,
      layout: "fitColumns",
      locale: this.locale.lang,
      langs: this.locale.tabulatorLangs(),
      dataTree: true,
      dataTreeStartExpanded: false,
      pagination: "local",
      paginationSize: 10,
      paginationSizeSelector: [5, 10, 20, 50, 100],
      paginationElement: paginationElement,
      responsiveLayout: "collapse",
      responsiveLayoutCollapseBtn: (cell, toggle) => this.createCollapseButton(cell, toggle),
      rowFormatter: (row) => this.formatRow(row),
      columns: this.createColumns(),
    });

    this.table.on("dataTreeRowExpanded", (row) => this.renderRowDetails(row));
    this.table.on("dataTreeRowCollapsed", (row) => this.clearRowDetails(row));
    this.table.on("renderComplete", () => this.refreshIcons());

    return this.table;
  }

  createColumns()
  {
    return [
      {
        title: "Nama",
        field: "nama_perusahaan",
        width: 300,
        frozen: true,
        responsive: 0,
        formatter: (cell) =>
          cell.getRow().getData().nama_perusahaan ||
          cell.getRow().getData().nama_cabang ||
          cell.getRow().getData().nama_produk ||
          "",
      },
      {
        title: "ID",
        field: "id_perusahaan",
        width: 150,
        responsive: 1,
        formatter: (cell) =>
          cell.getRow().getData().id_perusahaan ||
          cell.getRow().getData().id_cabang ||
          cell.getRow().getData().sku_produk ||
          "",
      },
      {
        title: "Deskripsi",
        field: "bidang_usaha",
        minWidth: 200,
        responsive: 2,
        formatter: (cell) =>
          cell.getRow().getData().bidang_usaha ||
          cell.getRow().getData().tipe_cabang ||
          cell.getRow().getData().deskripsi_produk ||
          "",
      },
      {
        title: "Lokasi",
        field: "lokasi_perusahaan",
        minWidth: 150,
        responsive: 3,
        formatter: (cell) =>
          cell.getRow().getData().lokasi_perusahaan ||
          cell.getRow().getData().lokasi_kota ||
          cell.getRow().getData().lokasi_produk ||
          "",
      },
      {
        title: "Aksi",
        width: 80,
        hozAlign: "center",
        headerSort: false,
        frozen: true,
        responsive: 0,
        formatter: (cell, formatterParams, onRendered) =>
          this.createActionButton(cell, onRendered),
      },
    ];
  }

  createActionButton(cell, onRendered)
  {
    const button = document.createElement("button");
    button.type = "button";
    button.classList.add("ez-at-row-action");
    button.setAttribute("aria-label", "Aksi baris");
    button.innerHTML = `<i data-lucide='more-vertical' class='w-5 h-5' aria-hidden='true'></i>`;

    button.addEventListener("click", (event) => {
      event.stopPropagation();
      if (this.popup) this.popup.open(cell.getRow().getData());
    });

    onRendered(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons({ container: button });
      }
    });

    return button;
  }

  createCollapseButton(cell, toggle)
  {
    const button = document.createElement("span");
    button.classList.add("ez-at-collapse-btn");

    const isExpanded = cell.getRow().isTreeExpanded();
    button.innerHTML = `<i data-lucide='${isExpanded ? "minus" : "plus"}'></i>`;

    button.onclick = (event) => {
      event.stopPropagation();
      toggle();

      const icon = button.querySelector("i");
      if (!icon) return;
      const currentIcon = icon.getAttribute("data-lucide");
      icon.setAttribute("data-lucide", currentIcon === "plus" ? "minus" : "plus");
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
    };

    window.setTimeout(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons({ container: button });
      }
    }, 0);

    return button;
  }

  formatRow(row)
  {
    const element = row.getElement();
    if (!element.querySelector(".dynamic-details-container")) {
      const detailsContainer = document.createElement("div");
      detailsContainer.classList.add("dynamic-details-container", "ez-at-details-container");
      detailsContainer.style.display = "none";
      element.appendChild(detailsContainer);
    }
  }

  statusFormatter(value)
  {
    if (!value) return "";
    const isActive = value === "Aktif" || value === "Operasional";
    return `<span class="ez-at-status ez-at-status--${isActive ? "active" : "inactive"}">${value}</span>`;
  }

  currencyFormatter(value)
  {
    if (value === null || value === undefined) return "";
    return `Rp ${new Intl.NumberFormat("id-ID").format(value)}`;
  }

  renderRowDetails(row)
  {
    const rowData = row.getData();
    const detailsContainer = row
      .getElement()
      .querySelector(".dynamic-details-container");
    if (!detailsContainer) return;

    let detailsHtml =
      '<div class="ez-at-details"><ul class="ez-at-details-list">';
    let hasDetails = false;

    if (rowData.status_perusahaan) {
      detailsHtml += `<li><strong>Status:</strong> ${this.statusFormatter(
        rowData.status_perusahaan
      )}</li>`;
      hasDetails = true;
    }
    if (rowData.status_cabang) {
      detailsHtml += `<li><strong>Status:</strong> ${this.statusFormatter(
        rowData.status_cabang
      )}</li>`;
      hasDetails = true;
    }
    if (rowData.kepala_cabang) {
      detailsHtml += `<li><strong>Kepala Cabang:</strong> ${rowData.kepala_cabang}</li>`;
      hasDetails = true;
    }
    if (rowData.kategori_produk) {
      detailsHtml += `<li><strong>Kategori:</strong> ${rowData.kategori_produk}</li>`;
      hasDetails = true;
    }
    if (rowData.harga) {
      detailsHtml += `<li><strong>Harga:</strong> ${this.currencyFormatter(
        rowData.harga
      )}</li>`;
      hasDetails = true;
    }
    detailsHtml += "</ul></div>";

    if (hasDetails) {
      detailsContainer.innerHTML = detailsHtml;
      detailsContainer.style.display = "block";
    }
  }

  clearRowDetails(row)
  {
    const detailsContainer = row
      .getElement()
      .querySelector(".dynamic-details-container");
    if (!detailsContainer) return;
    detailsContainer.innerHTML = "";
    detailsContainer.style.display = "none";
  }

  refreshIcons()
  {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }
}

class AdvancedTableController
{
  constructor()
  {
    this.root = document.querySelector(".ez-advanced-table");
    this.locale = new AdvancedTableLocale();
    this.popup = null;
    this.grid = null;
    this.ready = false;
  }

  init()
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

    this.popup = new AdvancedActionPopup(
      this.root.querySelector("#action-popup"),
      this.locale
    );
    this.popup.init();

    this.grid = new AdvancedTableGrid(
      this.root.querySelector("#my-example-table"),
      this.locale,
      this.popup
    );
    this.grid.init();

    this.bindExports();
    this.bindLanguageEvents();
    this.ready = true;
  }

  bindExports()
  {
    const table = this.grid ? this.grid.table : null;
    if (!table) return;

    const csvButton = this.root.querySelector("#export-csv-btn");
    const xlsxButton = this.root.querySelector("#export-xlsx-btn");
    const pdfButton = this.root.querySelector("#export-pdf-btn");

    if (csvButton) csvButton.addEventListener("click", () => exportToCsv(table));
    if (xlsxButton) xlsxButton.addEventListener("click", () => exportToXlsx(table));
    if (pdfButton) pdfButton.addEventListener("click", () => exportToPdf(table));
  }

  bindLanguageEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );

      const table = this.grid ? this.grid.table : null;
      if (table && typeof table.setLocale === "function") {
        table.setLocale(this.locale.lang);
      }
    });
  }
}

function initAdvancedTablePage()
{
  if (window.advancedTableController) return;
  const controller = new AdvancedTableController();
  window.advancedTableController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initAdvancedTablePage);
} else {
  initAdvancedTablePage();
}
