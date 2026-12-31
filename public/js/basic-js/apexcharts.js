/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
*/

const APEX_CHART_IDS = [
  "chart-pendapatan-bulanan",
  "chart-contoh-anda",
  "lineChartNew",
  "columnChart",
  "barChartNew",
  "mixedChart",
  "rangeBarChart",
  "rangeAreaChart",
  "boxPlotChartNew",
  "bubbleChartNew",
  "scatterChartNew",
  "heatmapChartNew",
  "treemapChartNew",
  "slopeChart",
  "radialBarChartNew",
  "gaugeChart",
  "radarChartNew",
  "polarAreaChartNew",
  "pieChart",
  "candlestickChart",
  "apiChart",
  "themeChart",
];

const APEX_TEXT = {
  id: {
    monthsShort: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
    daysShort: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
    totalLabel: "Total",
    month: "Bulan",
    revenue: "Pendapatan (Juta Rp)",
    revenueShort: "Pendapatan",
    revenueTooltip: "Rp {val} Juta",
    revenueRandomized: "Data pendapatan diacak.",
    chartTypeChanged: "Tipe grafik diubah ke {type}.",
    chartTypeArea: "Area",
    chartTypeLine: "Garis",
    teamLabel: "Tim {letter}",
    temperature: "Suhu (°C)",
    averageTemperature: "Suhu Rata-rata",
    sales: "Penjualan",
    totalSales: "Jumlah Penjualan",
    satisfaction: "Tingkat Kepuasan",
    satisfactionAxis: "Tingkat Kepuasan (%)",
    category: "Kategori",
    satisfactionCategories: ["Sangat Puas", "Puas", "Cukup Puas", "Kurang Puas", "Tidak Puas"],
    profit: "Laba",
    total: "Jumlah",
    unitSuffix: "unit",
    taskTimeline: "Linimasa Tugas",
    taskLabel: "Tugas {n}",
    date: "Tanggal",
    priceRange: "Rentang Harga",
    price: "Harga",
    rangeTooltip: "Min: {min}, Max: {max}",
    groupLabel: "Kategori {n}",
    groupData: "Grup Data",
    value: "Nilai",
    departmentLabel: "Departemen {n}",
    workHours: "Jam Kerja",
    weeklyWorkHours: "Jam Kerja Mingguan",
    points: "Poin",
    performancePoints: "Poin Kinerja",
    tasksDone: "Tugas Selesai",
    dataSetA: "Data Set A",
    dataSetB: "Data Set B",
    variableX: "Variabel X",
    variableY: "Variabel Y",
    partMorning: "Pagi",
    partNoon: "Siang",
    partAfternoon: "Sore",
    partEvening: "Malam",
    hourLabel: "{n} Jam",
    timeHours: "Waktu (Jam)",
    partOfDay: "Bagian Hari",
    heatLow: "Rendah",
    heatMedium: "Sedang",
    heatHigh: "Tinggi",
    heatVeryHigh: "Sangat Tinggi",
    fileDocument: "Dokumen",
    fileImage: "Gambar",
    fileVideo: "Video",
    fileAudio: "Audio",
    fileApplication: "Aplikasi",
    fileOther: "Lainnya",
    fileSizeTitle: "Ukuran File Berdasarkan Kategori",
    productLabel: "Produk {letter}",
    rankLabel: "Peringkat {n}",
    slopeTooltip: "{category}: Peringkat {rank} pada {year}",
    radialDesign: "Desain",
    radialDevelopment: "Pengembangan",
    radialTesting: "Pengujian",
    radialImplementation: "Implementasi",
    customerSatisfaction: "Kepuasan Pelanggan",
    score: "Skor",
    playerA: "Pemain A",
    playerB: "Pemain B",
    radarCategories: ["Kecepatan", "Kekuatan", "Ketahanan", "Agility", "Akurasi", "Kerja Sama"],
    polarElectronics: "Elektronik",
    polarClothing: "Pakaian",
    polarFood: "Makanan",
    polarAutomotive: "Otomotif",
    polarOther: "Lainnya",
    trafficOrganic: "Organik",
    trafficSocial: "Sosial",
    trafficDirect: "Langsung",
    trafficReferral: "Rujukan",
    trafficAds: "Iklan",
    stockPrice: "Harga Saham",
    visitors: "Pengunjung",
    conversions: "Konversi",
    day: "Hari",
    activeSeries: "{n} seri aktif",
    dataUpdated: "Data grafik diperbarui.",
    legendHidden: "Legenda disembunyikan.",
    legendShown: "Legenda ditampilkan.",
    hideLegend: "Sembunyikan Legenda",
    showLegend: "Tampilkan Legenda",
    exportedPng: "Grafik PNG berhasil diunduh.",
    exportedCsv: "Data CSV berhasil diunduh.",
    exportFailed: "Gagal mengekspor grafik.",
    resetDone: "Grafik dikembalikan ke data awal.",
    light: "Terang",
    dark: "Gelap",
    target: "Target",
    themeYAxis: "Penjualan (Juta Rp)",
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
  },
  en: {
    monthsShort: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
    daysShort: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
    totalLabel: "Total",
    month: "Month",
    revenue: "Revenue (Million IDR)",
    revenueShort: "Revenue",
    revenueTooltip: "IDR {val} Million",
    revenueRandomized: "Revenue data randomized.",
    chartTypeChanged: "Chart type changed to {type}.",
    chartTypeArea: "Area",
    chartTypeLine: "Line",
    teamLabel: "Team {letter}",
    temperature: "Temperature (°C)",
    averageTemperature: "Average Temperature",
    sales: "Sales",
    totalSales: "Total Sales",
    satisfaction: "Satisfaction Level",
    satisfactionAxis: "Satisfaction Level (%)",
    category: "Category",
    satisfactionCategories: ["Very Satisfied", "Satisfied", "Neutral", "Dissatisfied", "Very Dissatisfied"],
    profit: "Profit",
    total: "Total",
    unitSuffix: "units",
    taskTimeline: "Task Timeline",
    taskLabel: "Task {n}",
    date: "Date",
    priceRange: "Price Range",
    price: "Price",
    rangeTooltip: "Min: {min}, Max: {max}",
    groupLabel: "Category {n}",
    groupData: "Data Group",
    value: "Value",
    departmentLabel: "Department {n}",
    workHours: "Work Hours",
    weeklyWorkHours: "Weekly Working Hours",
    points: "Points",
    performancePoints: "Performance Points",
    tasksDone: "Tasks Completed",
    dataSetA: "Data Set A",
    dataSetB: "Data Set B",
    variableX: "Variable X",
    variableY: "Variable Y",
    partMorning: "Morning",
    partNoon: "Noon",
    partAfternoon: "Afternoon",
    partEvening: "Evening",
    hourLabel: "{n} Hours",
    timeHours: "Time (Hours)",
    partOfDay: "Day Part",
    heatLow: "Low",
    heatMedium: "Medium",
    heatHigh: "High",
    heatVeryHigh: "Very High",
    fileDocument: "Document",
    fileImage: "Image",
    fileVideo: "Video",
    fileAudio: "Audio",
    fileApplication: "Application",
    fileOther: "Others",
    fileSizeTitle: "File Size Based on Category",
    productLabel: "Product {letter}",
    rankLabel: "Rank {n}",
    slopeTooltip: "{category}: Rank {rank} in {year}",
    radialDesign: "Design",
    radialDevelopment: "Development",
    radialTesting: "Testing",
    radialImplementation: "Implementation",
    customerSatisfaction: "Customer Satisfaction",
    score: "Score",
    playerA: "Player A",
    playerB: "Player B",
    radarCategories: ["Speed", "Strength", "Endurance", "Agility", "Accuracy", "Cooperation"],
    polarElectronics: "Electronics",
    polarClothing: "Clothing",
    polarFood: "Food",
    polarAutomotive: "Automotive",
    polarOther: "Others",
    trafficOrganic: "Organic",
    trafficSocial: "Social",
    trafficDirect: "Direct",
    trafficReferral: "Referral",
    trafficAds: "Ads",
    stockPrice: "Stock Price",
    visitors: "Visitors",
    conversions: "Conversions",
    day: "Day",
    activeSeries: "{n} active series",
    dataUpdated: "Chart data updated.",
    legendHidden: "Legend hidden.",
    legendShown: "Legend shown.",
    hideLegend: "Hide Legend",
    showLegend: "Show Legend",
    exportedPng: "PNG chart downloaded.",
    exportedCsv: "CSV data downloaded.",
    exportFailed: "Failed to export chart.",
    resetDone: "Chart reset to initial data.",
    light: "Light",
    dark: "Dark",
    target: "Target",
    themeYAxis: "Sales (Million IDR)",
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
  },
};

class ApexChartLocale
{
  constructor(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  text(key)
  {
    const value = APEX_TEXT[this.lang][key];
    return Array.isArray(value) ? [...value] : value;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }

  hourLabel(hour)
  {
    if (this.lang === "en") {
      return hour === 1 ? "1 Hour" : `${hour} Hours`;
    }
    return this.format("hourLabel", { n: hour });
  }
}

class ApexChartState
{
  constructor()
  {
    this.revenueType = "area";
    this.revenueData = [120, 155, 130, 180, 160, 210, 240, 220, 250, 280, 310, 300];
    this.apiLegendVisible = true;
    this.apiData = this.defaultApiData();
  }

  defaultApiData()
  {
    return {
      visitors: [820, 932, 901, 934, 1290, 1330, 1320],
      conversions: [120, 132, 101, 134, 290, 230, 220],
    };
  }

  resetApiData()
  {
    this.apiData = this.defaultApiData();
    this.apiLegendVisible = true;
  }
}

class ApexChartDataFactory
{
  static rangeAreaSeries()
  {
    const base = new Date("2024-01-01").getTime();
    return Array.from({ length: 30 }, (_, index) => {
      const low = 118 + Math.round(Math.sin(index / 3) * 12) + (index % 5) * 2;
      const high = low + 18 + (index % 4) * 4;
      return {
        x: base + index * 86400000,
        y: [low, high],
      };
    });
  }

  static boxPlotSeries(locale)
  {
    return Array.from({ length: 7 }, (_, index) => {
      const min = 12 + index * 3;
      const q1 = min + 10;
      const median = q1 + 9 + (index % 3);
      const q3 = median + 10;
      const max = q3 + 11 + (index % 2) * 2;
      return {
        x: locale.format("groupLabel", { n: index + 1 }),
        y: [min, q1, median, q3, max],
      };
    });
  }

  static bubbleSeries(locale)
  {
    const buildPoints = (offset, minY) => {
      return Array.from({ length: 8 }, (_, index) => [
        8 + index * 7 + (offset % 3),
        minY + ((index * 29 + offset * 17) % 85),
        12 + ((index * 13 + offset * 9) % 36),
      ]);
    };

    return [
      { name: locale.format("departmentLabel", { n: 1 }), data: buildPoints(1, 50) },
      { name: locale.format("departmentLabel", { n: 2 }), data: buildPoints(2, 62) },
      { name: locale.format("departmentLabel", { n: 3 }), data: buildPoints(3, 74) },
    ];
  }

  static heatmapSeries(locale)
  {
    const parts = [
      locale.text("partMorning"),
      locale.text("partNoon"),
      locale.text("partAfternoon"),
      locale.text("partEvening"),
    ];

    return parts.map((name, rowIndex) => ({
      name,
      data: Array.from({ length: 12 }, (_, index) => ({
        x: locale.hourLabel(index + 1),
        y: 12 + ((rowIndex * 17 + index * 23 + 11) % 84),
      })),
    }));
  }

  static slopeSeries(locale)
  {
    const ranks = [
      [3, 1],
      [5, 2],
      [2, 4],
      [4, 5],
      [1, 3],
    ];

    return ranks.map((values, index) => ({
      name: locale.format("productLabel", { letter: ["A", "B", "C", "D", "E"][index] }),
      data: [
        { x: "2023", y: values[0] },
        { x: "2024", y: values[1] },
      ],
    }));
  }

  static candlestickSeries()
  {
    const base = new Date("2024-01-01").getTime();
    let previousClose = 100;

    return Array.from({ length: 20 }, (_, index) => {
      const open = previousClose + (((index * 7) % 9) - 4);
      const close = open + (((index * 5) % 13) - 6);
      const high = Math.max(open, close) + 3 + (index % 4);
      const low = Math.min(open, close) - 3 - (index % 3);
      previousClose = close;

      return {
        x: base + index * 86400000,
        y: [open, high, low, close].map((value) => Number(value.toFixed(2))),
      };
    });
  }

  static rangeBarSeries(locale)
  {
    const base = new Date("2024-01-01").getTime();
    const ranges = [
      [0, 4],
      [3, 8],
      [7, 12],
      [10, 15],
      [14, 19],
    ];

    return ranges.map(([start, end], index) => ({
      x: locale.format("taskLabel", { n: index + 1 }),
      y: [base + start * 86400000, base + end * 86400000],
    }));
  }
}

class ApexChartThemeFactory
{
  constructor(dark)
  {
    this.dark = Boolean(dark);
    this.colors = ["#0284c7", "#6366f1", "#06b6d4", "#8b5cf6", "#f59e0b", "#10b981", "#ec4899", "#64748b"];
    this.foreColor = this.dark ? "#cbd5e1" : "#334155";
    this.mutedColor = this.dark ? "#94a3b8" : "#64748b";
    this.gridColor = this.dark ? "#1e293b" : "#e2e8f0";
    this.axisColor = this.dark ? "#334155" : "#cbd5e1";
    this.legendColor = this.dark ? "#cbd5e1" : "#475569";
    this.surface = this.dark ? "#0f172a" : "#ffffff";
  }

  base()
  {
    return {
      chart: {
        background: "transparent",
        foreColor: this.foreColor,
        fontFamily: "Inter, ui-sans-serif, system-ui, -apple-system, sans-serif",
        toolbar: {
          show: true,
          tools: {
            download: true,
            selection: true,
            zoom: true,
            zoomin: true,
            zoomout: true,
            pan: true,
            reset: true,
            customIcons: [],
          },
        },
      },
      theme: {
        mode: this.dark ? "dark" : "light",
      },
      colors: [...this.colors],
      stroke: { width: 2, curve: "smooth" },
      dataLabels: {
        style: { colors: ["#ffffff"] },
        dropShadow: { enabled: true, top: 1, left: 1, blur: 1, opacity: 0.45 },
      },
      markers: {
        size: 4,
        strokeWidth: 0,
        hover: { sizeOffset: 3 },
      },
      tooltip: { theme: "dark" },
      legend: {
        position: "top",
        horizontalAlign: "left",
        fontSize: "13px",
        fontFamily: "inherit",
        fontWeight: 500,
        labels: { colors: this.legendColor },
        markers: { width: 12, height: 12, strokeWidth: 0, radius: 12 },
        itemMargin: { horizontal: 10, vertical: 5 },
      },
      grid: {
        borderColor: this.gridColor,
        strokeDashArray: 4,
      },
    };
  }

  cartesian()
  {
    const base = this.base();
    return {
      ...base,
      xaxis: {
        labels: { style: { colors: this.mutedColor, fontSize: "12px" } },
        axisBorder: { color: this.axisColor },
        axisTicks: { color: this.axisColor },
        title: { style: { fontSize: "12px", fontWeight: 600, color: this.foreColor } },
      },
      yaxis: {
        labels: { style: { colors: this.mutedColor, fontSize: "12px" } },
        title: { style: { fontSize: "12px", fontWeight: 600, color: this.foreColor } },
      },
    };
  }
}

class ApexChartOptionBuilder
{
  constructor({ locale, theme, state })
  {
    this.locale = locale;
    this.theme = theme;
    this.state = state;
  }

  build(id)
  {
    const builders = {
      "chart-pendapatan-bulanan": () => this.revenue(),
      "chart-contoh-anda": () => this.donut(),
      "lineChartNew": () => this.line(),
      "columnChart": () => this.column(),
      "barChartNew": () => this.horizontalBar(),
      "mixedChart": () => this.mixed(),
      "rangeBarChart": () => this.rangeBar(),
      "rangeAreaChart": () => this.rangeArea(),
      "boxPlotChartNew": () => this.boxPlot(),
      "bubbleChartNew": () => this.bubble(),
      "scatterChartNew": () => this.scatter(),
      "heatmapChartNew": () => this.heatmap(),
      "treemapChartNew": () => this.treemap(),
      "slopeChart": () => this.slope(),
      "radialBarChartNew": () => this.radialBar(),
      "gaugeChart": () => this.gauge(),
      "radarChartNew": () => this.radar(),
      "polarAreaChartNew": () => this.polarArea(),
      "pieChart": () => this.pie(),
      "candlestickChart": () => this.candlestick(),
      "apiChart": () => this.api(),
      "themeChart": () => this.themeChart(),
    };

    return typeof builders[id] === "function" ? builders[id]() : null;
  }

  revenue()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();
    const type = this.state.revenueType === "line" ? "line" : "area";

    return {
      ...cart,
      series: [{
        name: locale.text("revenue"),
        data: [...this.state.revenueData],
      }],
      chart: { ...cart.chart, type, height: 340 },
      dataLabels: { enabled: false },
      stroke: { ...cart.stroke, curve: "smooth", width: 2 },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("monthsShort"),
        title: { ...cart.xaxis.title, text: locale.text("month") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("revenue") },
      },
      tooltip: {
        ...cart.tooltip,
        x: { format: "MMMM" },
        y: {
          formatter: (value) => locale.format("revenueTooltip", { val: value }),
        },
      },
      fill: type === "area"
        ? {
            type: "gradient",
            gradient: {
              shadeIntensity: 1,
              opacityFrom: 0.7,
              opacityTo: 0.2,
              stops: [0, 90, 100],
            },
          }
        : { opacity: 1 },
    };
  }

  donut()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [44, 55, 13, 33],
      labels: ["A", "B", "C", "D"].map((letter) => locale.format("teamLabel", { letter })),
      chart: { ...base.chart, type: "donut", height: 300 },
      stroke: { ...base.stroke, colors: [this.theme.surface] },
      plotOptions: {
        pie: {
          donut: {
            labels: {
              show: true,
              name: {
                show: true,
                offsetY: -10,
                fontSize: "14px",
                color: this.theme.legendColor,
              },
              value: {
                show: true,
                offsetY: 10,
                fontSize: "22px",
                fontWeight: 700,
                color: this.theme.foreColor,
                formatter: (value) => value,
              },
              total: {
                show: true,
                label: locale.text("totalLabel"),
                color: this.theme.legendColor,
                formatter: (w) => w.globals.seriesTotals.reduce((sum, value) => sum + value, 0),
              },
            },
          },
        },
      },
      dataLabels: {
        ...base.dataLabels,
        enabled: true,
        formatter: (value) => value.toFixed(1) + "%",
      },
      legend: { ...base.legend, position: "bottom", horizontalAlign: "center" },
    };
  }

  line()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("temperature"),
        data: [25, 26, 27, 26, 28, 29, 27, 25, 26, 28, 29, 30],
      }],
      chart: { ...cart.chart, type: "line", height: 340 },
      stroke: { ...cart.stroke, curve: "smooth", width: 3 },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("monthsShort"),
        title: { ...cart.xaxis.title, text: locale.text("month") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("averageTemperature") },
      },
      tooltip: {
        ...cart.tooltip,
        y: { formatter: (value) => `${value} °C` },
      },
    };
  }

  column()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("sales"),
        data: [76, 85, 101, 98, 87, 105, 91, 114, 94],
      }],
      chart: { ...cart.chart, type: "bar", height: 340 },
      plotOptions: {
        bar: { horizontal: false, columnWidth: "55%", borderRadius: 5 },
      },
      stroke: { show: true, width: 2, colors: ["transparent"] },
      dataLabels: { enabled: false },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("monthsShort").slice(1, 10),
        title: { ...cart.xaxis.title, text: locale.text("month") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("totalSales") },
      },
    };
  }

  horizontalBar()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("satisfaction"),
        data: [85, 90, 78, 92, 88],
      }],
      chart: { ...cart.chart, type: "bar", height: 340 },
      plotOptions: {
        bar: { horizontal: true, columnWidth: "70%", borderRadius: 5 },
      },
      stroke: { show: true, width: 2, colors: ["transparent"] },
      dataLabels: {
        enabled: true,
        formatter: (value) => `${value}%`,
        style: { colors: ["#ffffff"], fontSize: "11px", fontWeight: 600 },
      },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("satisfactionCategories"),
        title: { ...cart.xaxis.title, text: locale.text("satisfactionAxis") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("category") },
      },
    };
  }

  mixed()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();
    const dates = Array.from({ length: 12 }, (_, index) => {
      const day = String(index + 1).padStart(2, "0");
      return `${day}/01/2003`;
    });

    return {
      ...cart,
      series: [
        {
          name: locale.text("sales"),
          type: "column",
          data: [23, 11, 22, 27, 13, 22, 37, 21, 44, 22, 30, 18],
        },
        {
          name: locale.text("profit"),
          type: "line",
          data: [30, 25, 36, 30, 45, 35, 64, 52, 59, 36, 39, 51],
        },
      ],
      chart: { ...cart.chart, type: "line", height: 340, stacked: false },
      stroke: { ...cart.stroke, width: [0, 2] },
      plotOptions: { bar: { columnWidth: "50%" } },
      fill: {
        opacity: [0.85, 1],
        gradient: {
          inverseColors: false,
          shade: "light",
          type: "vertical",
          opacityFrom: 0.85,
          opacityTo: 0.55,
          stops: [0, 100, 100, 100],
        },
      },
      labels: dates,
      xaxis: {
        ...cart.xaxis,
        type: "datetime",
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("total") },
        min: 0,
      },
      tooltip: {
        ...cart.tooltip,
        shared: true,
        intersect: false,
        y: {
          formatter: (value) => {
            if (typeof value === "undefined") return value;
            return `${value.toFixed(0)} ${locale.text("unitSuffix")}`;
          },
        },
      },
    };
  }

  rangeBar()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("taskTimeline"),
        data: ApexChartDataFactory.rangeBarSeries(locale),
      }],
      chart: { ...cart.chart, type: "rangeBar", height: 340 },
      plotOptions: { bar: { horizontal: true, borderRadius: 5 } },
      xaxis: {
        ...cart.xaxis,
        type: "datetime",
        title: { ...cart.xaxis.title, text: locale.text("date") },
      },
      yaxis: {
        ...cart.yaxis,
        labels: {
          ...cart.yaxis.labels,
          formatter: (value) => value,
        },
      },
      dataLabels: {
        ...this.theme.base().dataLabels,
        enabled: true,
        formatter: (value, { seriesIndex, dataPointIndex, w }) => {
          const entry = w.config.series[seriesIndex]?.data?.[dataPointIndex];
          return entry?.x || "";
        },
        style: { colors: ["#ffffff"], fontSize: "11px", fontWeight: 600 },
      },
      tooltip: {
        ...cart.tooltip,
        x: { format: "dd MMM" },
      },
    };
  }

  rangeArea()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("priceRange"),
        data: ApexChartDataFactory.rangeAreaSeries(),
      }],
      chart: { ...cart.chart, type: "rangeArea", height: 340 },
      stroke: { ...cart.stroke, curve: "smooth", width: 2 },
      xaxis: {
        ...cart.xaxis,
        type: "datetime",
        title: { ...cart.xaxis.title, text: locale.text("date") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("price") },
      },
      tooltip: {
        ...cart.tooltip,
        x: { format: "dd MMM" },
        y: {
          formatter: (value) => locale.format("rangeTooltip", { min: value[0], max: value[1] }),
        },
      },
    };
  }

  boxPlot()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();
    const series = ApexChartDataFactory.boxPlotSeries(locale);

    return {
      ...cart,
      series: [{
        type: "boxPlot",
        data: series,
      }],
      chart: { ...cart.chart, type: "boxPlot", height: 340 },
      plotOptions: {
        boxPlot: {
          colors: {
            upper: "#0ea5e9",
            lower: "#6366f1",
          },
        },
      },
      xaxis: {
        ...cart.xaxis,
        categories: series.map((entry) => entry.x),
        title: { ...cart.xaxis.title, text: locale.text("groupData") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("value") },
      },
    };
  }

  bubble()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: ApexChartDataFactory.bubbleSeries(locale),
      chart: { ...cart.chart, type: "bubble", height: 340 },
      dataLabels: { enabled: false },
      plotOptions: { bubble: { zScaling: true } },
      xaxis: {
        ...cart.xaxis,
        type: "numeric",
        tickAmount: 10,
        labels: {
          ...cart.xaxis.labels,
          formatter: (value) => `${Number(value).toFixed(0)} ${locale.text("workHours")}`,
        },
        title: { ...cart.xaxis.title, text: locale.text("weeklyWorkHours") },
      },
      yaxis: {
        ...cart.yaxis,
        labels: {
          ...cart.yaxis.labels,
          formatter: (value) => `${Number(value).toFixed(0)} ${locale.text("points")}`,
        },
        title: { ...cart.yaxis.title, text: locale.text("performancePoints") },
      },
      tooltip: {
        ...cart.tooltip,
        y: { formatter: (value) => `${value} ${locale.text("points")}` },
        z: { formatter: (value) => `${value} ${locale.text("tasksDone")}` },
      },
    };
  }

  scatter()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [
        {
          name: locale.text("dataSetA"),
          data: [[5.4, 170], [6.2, 175], [7.1, 180], [8.0, 185], [8.9, 190], [9.8, 195], [10.7, 200], [11.6, 205], [12.5, 210]],
        },
        {
          name: locale.text("dataSetB"),
          data: [[5.0, 160], [5.8, 165], [6.7, 170], [7.6, 175], [8.5, 180], [9.4, 185], [10.3, 190], [11.2, 195], [12.1, 200]],
        },
      ],
      chart: { ...cart.chart, type: "scatter", height: 340 },
      markers: {
        ...cart.markers,
        size: 6,
        strokeWidth: 1,
        hover: { sizeOffset: 4 },
      },
      xaxis: {
        ...cart.xaxis,
        tickAmount: 10,
        labels: {
          ...cart.xaxis.labels,
          formatter: (value) => `${Number(value).toFixed(1)} X`,
        },
        title: { ...cart.xaxis.title, text: locale.text("variableX") },
      },
      yaxis: {
        ...cart.yaxis,
        labels: {
          ...cart.yaxis.labels,
          formatter: (value) => `${Number(value).toFixed(0)} Y`,
        },
        title: { ...cart.yaxis.title, text: locale.text("variableY") },
      },
    };
  }

  heatmap()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();
    const hours = Array.from({ length: 12 }, (_, index) => locale.hourLabel(index + 1));

    return {
      ...cart,
      series: ApexChartDataFactory.heatmapSeries(locale),
      chart: { ...cart.chart, type: "heatmap", height: 340 },
      dataLabels: { ...cart.dataLabels, enabled: false },
      plotOptions: {
        heatmap: {
          enableShades: true,
          shadeIntensity: 0.5,
          colorScale: {
            ranges: [
              { from: 0, to: 25, name: locale.text("heatLow"), color: "#f59e0b" },
              { from: 26, to: 50, name: locale.text("heatMedium"), color: "#10b981" },
              { from: 51, to: 75, name: locale.text("heatHigh"), color: "#3b82f6" },
              { from: 76, to: 100, name: locale.text("heatVeryHigh"), color: "#8b5cf6" },
            ],
          },
        },
      },
      xaxis: {
        ...cart.xaxis,
        categories: hours,
        title: { ...cart.xaxis.title, text: locale.text("timeHours") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("partOfDay") },
      },
    };
  }

  treemap()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [{
        data: [
          { x: locale.text("fileDocument"), y: 400 },
          { x: locale.text("fileImage"), y: 300 },
          { x: locale.text("fileVideo"), y: 250 },
          { x: locale.text("fileAudio"), y: 150 },
          { x: locale.text("fileApplication"), y: 100 },
          { x: locale.text("fileOther"), y: 50 },
        ],
      }],
      chart: { ...base.chart, type: "treemap", height: 340 },
      title: {
        text: locale.text("fileSizeTitle"),
        align: "center",
        style: {
          fontSize: "15px",
          fontWeight: 700,
          color: this.theme.foreColor,
        },
      },
      plotOptions: {
        treemap: {
          distributed: true,
          enableShades: true,
          shadeIntensity: 0.6,
        },
      },
      legend: { ...base.legend, show: false },
    };
  }

  slope()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: ApexChartDataFactory.slopeSeries(locale),
      chart: {
        ...cart.chart,
        type: "line",
        height: 340,
        zoom: { enabled: false },
      },
      stroke: { ...cart.stroke, curve: "straight", width: 3 },
      markers: {
        ...cart.markers,
        size: 6,
        strokeWidth: 2,
        hover: { sizeOffset: 4 },
      },
      xaxis: {
        ...cart.xaxis,
        type: "category",
        categories: ["2023", "2024"],
        labels: {
          ...cart.xaxis.labels,
          formatter: (value) => value,
        },
        axisBorder: { show: false },
        axisTicks: { show: false },
        tooltip: { enabled: false },
      },
      yaxis: {
        ...cart.yaxis,
        reversed: true,
        min: 1,
        max: 10,
        tickAmount: 9,
        labels: {
          ...cart.yaxis.labels,
          formatter: (value) => locale.format("rankLabel", { n: Math.round(value) }),
        },
      },
      grid: {
        ...cart.grid,
        xaxis: { lines: { show: true } },
        yaxis: { lines: { show: true } },
      },
      tooltip: {
        ...cart.tooltip,
        shared: false,
        intersect: true,
        x: { show: false },
        y: {
          formatter: (value, { seriesIndex, dataPointIndex, w }) => {
            const category = w.config.series[seriesIndex].name;
            const year = w.config.xaxis.categories[dataPointIndex];
            return locale.format("slopeTooltip", {
              category,
              rank: Math.round(value),
              year,
            });
          },
        },
      },
      legend: { ...cart.legend, position: "right", offsetY: 40 },
    };
  }

  radialBar()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [85, 70, 60, 95],
      labels: [
        locale.text("radialDesign"),
        locale.text("radialDevelopment"),
        locale.text("radialTesting"),
        locale.text("radialImplementation"),
      ],
      chart: { ...base.chart, type: "radialBar", height: 340 },
      plotOptions: {
        radialBar: {
          hollow: { size: "50%" },
          dataLabels: {
            show: true,
            name: {
              show: true,
              fontSize: "15px",
              offsetY: -10,
              color: this.theme.legendColor,
            },
            value: {
              show: true,
              fontSize: "22px",
              color: this.theme.foreColor,
              formatter: (value) => `${value}%`,
            },
            total: {
              show: true,
              label: locale.text("totalLabel"),
              color: this.theme.legendColor,
              formatter: (w) => {
                const total = w.globals.seriesTotals.reduce((sum, value) => sum + value, 0);
                return `${total / w.globals.series.length}%`;
              },
            },
          },
        },
      },
      legend: { ...base.legend, show: false },
    };
  }

  gauge()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [72],
      labels: [locale.text("customerSatisfaction")],
      chart: { ...base.chart, type: "radialBar", height: 340 },
      plotOptions: {
        radialBar: {
          startAngle: -90,
          endAngle: 90,
          hollow: { size: "60%" },
          dataLabels: {
            show: true,
            name: {
              show: true,
              fontSize: "14px",
              offsetY: -5,
              color: this.theme.legendColor,
            },
            value: {
              show: true,
              fontSize: "28px",
              color: this.theme.foreColor,
              formatter: (value) => `${value}%`,
            },
            total: {
              show: true,
              label: locale.text("score"),
              color: this.theme.legendColor,
              formatter: (w) => `${w.globals.series[0]}%`,
            },
          },
        },
      },
      legend: { ...base.legend, show: false },
    };
  }

  radar()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [
        { name: locale.text("playerA"), data: [70, 80, 65, 90, 75, 85] },
        { name: locale.text("playerB"), data: [60, 75, 80, 70, 85, 90] },
      ],
      chart: { ...base.chart, type: "radar", height: 340 },
      xaxis: {
        categories: locale.text("radarCategories"),
        labels: { style: { colors: this.theme.mutedColor, fontSize: "12px" } },
      },
      yaxis: {
        tickAmount: 5,
        labels: {
          style: { colors: this.theme.mutedColor, fontSize: "11px" },
          formatter: (value) => Number(value).toFixed(0),
        },
      },
      fill: { opacity: 0.2 },
      stroke: { ...base.stroke, width: 2 },
      markers: { ...base.markers, size: 4 },
      plotOptions: {
        radar: {
          polygons: {
            strokeColors: this.theme.gridColor,
            connectorColors: this.theme.gridColor,
          },
        },
      },
    };
  }

  polarArea()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [42, 30, 15, 8, 5],
      labels: [
        locale.text("polarElectronics"),
        locale.text("polarClothing"),
        locale.text("polarFood"),
        locale.text("polarAutomotive"),
        locale.text("polarOther"),
      ],
      chart: { ...base.chart, type: "polarArea", height: 340 },
      stroke: { ...base.stroke, colors: [this.theme.surface] },
      fill: { opacity: 0.8 },
      plotOptions: {
        polarArea: {
          rings: { strokeWidth: 1, strokeColor: this.theme.axisColor },
          spokes: { strokeWidth: 1, connectorColors: this.theme.axisColor },
        },
      },
      legend: { ...base.legend, position: "bottom", horizontalAlign: "center" },
    };
  }

  pie()
  {
    const locale = this.locale;
    const base = this.theme.base();

    return {
      ...base,
      series: [35, 25, 20, 12, 8],
      labels: [
        locale.text("trafficOrganic"),
        locale.text("trafficSocial"),
        locale.text("trafficDirect"),
        locale.text("trafficReferral"),
        locale.text("trafficAds"),
      ],
      chart: { ...base.chart, type: "pie", height: 340 },
      stroke: { ...base.stroke, colors: [this.theme.surface] },
      dataLabels: {
        ...base.dataLabels,
        enabled: true,
        formatter: (value) => value.toFixed(1) + "%",
      },
      legend: { ...base.legend, position: "bottom", horizontalAlign: "center" },
    };
  }

  candlestick()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [{
        name: locale.text("stockPrice"),
        data: ApexChartDataFactory.candlestickSeries(),
      }],
      chart: { ...cart.chart, type: "candlestick", height: 340 },
      plotOptions: {
        candlestick: {
          colors: { upward: "#10b981", downward: "#ef4444" },
          wick: { useFillColor: true },
        },
      },
      xaxis: {
        ...cart.xaxis,
        type: "datetime",
        title: { ...cart.xaxis.title, text: locale.text("date") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("price") },
      },
      tooltip: {
        ...cart.tooltip,
        x: { format: "dd MMM" },
      },
    };
  }

  api()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [
        { name: locale.text("visitors"), data: [...this.state.apiData.visitors] },
        { name: locale.text("conversions"), data: [...this.state.apiData.conversions] },
      ],
      chart: { ...cart.chart, type: "line", height: 340 },
      stroke: { ...cart.stroke, curve: "smooth", width: [3, 3] },
      markers: { ...cart.markers, size: 4, hover: { sizeOffset: 4 } },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("daysShort"),
        title: { ...cart.xaxis.title, text: locale.text("day") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("total") },
      },
      legend: { ...cart.legend, show: this.state.apiLegendVisible },
      tooltip: { ...cart.tooltip, shared: true, intersect: false },
    };
  }

  themeChart()
  {
    const locale = this.locale;
    const cart = this.theme.cartesian();

    return {
      ...cart,
      series: [
        { name: locale.text("revenueShort"), data: [44, 55, 57, 56, 61, 58] },
        { name: locale.text("target"), data: [50, 52, 55, 58, 60, 62] },
      ],
      chart: { ...cart.chart, type: "bar", height: 340 },
      plotOptions: {
        bar: { horizontal: false, columnWidth: "55%", borderRadius: 4 },
      },
      stroke: { show: true, width: 2, colors: ["transparent"] },
      dataLabels: { enabled: false },
      xaxis: {
        ...cart.xaxis,
        categories: locale.text("monthsShort").slice(0, 6),
        title: { ...cart.xaxis.title, text: locale.text("month") },
      },
      yaxis: {
        ...cart.yaxis,
        title: { ...cart.yaxis.title, text: locale.text("themeYAxis") },
      },
      legend: { ...cart.legend, show: true },
    };
  }
}

class ApexChartsToast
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
    this.region.className = "ez-apexcharts-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-apexcharts-toast";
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

class ApexChartsClipboard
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

class ApexChartsTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-apexcharts-toc-link")).filter((link) => {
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

class ApexChartsPageController
{
  constructor()
  {
    this.root = document.querySelector(".ez-apexcharts");
    this.toast = new ApexChartsToast(this.root);
    this.state = new ApexChartState();
    this.locale = new ApexChartLocale(this.currentLocale());
    this.theme = new ApexChartThemeFactory(this.isDark());
    this.builder = this.createBuilder();
    this.charts = new Map();
    this.copyButtons = [];
    this.toc = null;
  }

  init()
  {
    if (!this.root) return;

    this.toast.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-apexcharts-copy-btn[data-copy-target]"));
    this.toc = new ApexChartsTocSpy().init();

    this.bindCopyButtons();
    this.bindControls();
    this.bindGlobalEvents();
    this.refreshDynamicLabels();

    window.apexchartsController = this;
    this.whenApexReady(() => {
      this.rebuildAllCharts();
    });
  }

  createBuilder()
  {
    return new ApexChartOptionBuilder({
      locale: this.locale,
      theme: this.theme,
      state: this.state,
    });
  }

  currentLocale()
  {
    return document.documentElement.getAttribute("lang") === "en" ? "en" : "id";
  }

  isDark()
  {
    return (
      document.documentElement.getAttribute("data-theme") === "dark" ||
      document.documentElement.classList.contains("dark")
    );
  }

  whenApexReady(callback)
  {
    if (window.ApexCharts) {
      callback();
      return;
    }

    let attempts = 0;
    const timer = window.setInterval(() => {
      attempts += 1;
      if (window.ApexCharts) {
        window.clearInterval(timer);
        callback();
      } else if (attempts > 120) {
        window.clearInterval(timer);
      }
    }, 50);
  }

  refreshContext()
  {
    this.locale = new ApexChartLocale(this.currentLocale());
    this.theme = new ApexChartThemeFactory(this.isDark());
    this.builder = this.createBuilder();
  }

  rebuildAllCharts()
  {
    if (!window.ApexCharts) return;

    this.refreshContext();
    this.destroyCharts();

    APEX_CHART_IDS.forEach((id) => this.renderChart(id));
    this.refreshDynamicLabels();
  }

  destroyCharts()
  {
    this.charts.forEach((chart, id) => {
      try {
        chart.destroy();
      } catch (error) {
        // biarkan elemen dibersihkan di bawah bila instance belum siap
      }
      const container = document.getElementById(id);
      if (container) container.innerHTML = "";
    });
    this.charts.clear();
  }

  renderChart(id)
  {
    const container = document.getElementById(id);
    if (!container || !window.ApexCharts || !this.builder) return null;

    const existing = this.charts.get(id);
    if (existing) {
      try {
        existing.destroy();
      } catch (error) {
        // abaikan instance lama yang belum selesai dirender
      }
      container.innerHTML = "";
      this.charts.delete(id);
    } else {
      container.innerHTML = "";
    }

    const options = this.builder.build(id);
    if (!options) return null;

    try {
      const chart = new window.ApexCharts(container, options);
      chart.render();
      this.charts.set(id, chart);
      return chart;
    } catch (error) {
      console.error(`[apexcharts] Gagal merender grafik #${id}`, error);
      return null;
    }
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", () => {
      this.rebuildAllCharts();
    });

    document.addEventListener("eaz:themechange", () => {
      this.rebuildAllCharts();
    });
  }

  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const target = document.getElementById(button.dataset.copyTarget);
        if (!target) return;

        const label = button.querySelector("[data-copy-label]");
        try {
          await ApexChartsClipboard.write(target.innerText ?? target.textContent ?? "");
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  bindControls()
  {
    document.getElementById("revenue-randomize")?.addEventListener("click", () => {
      this.state.revenueData = this.state.revenueData.map(() => Math.floor(100 + Math.random() * 220));
      this.renderChart("chart-pendapatan-bulanan");
      this.toast.show(this.locale.text("revenueRandomized"), "success");
    });

    document.getElementById("revenue-type-toggle")?.addEventListener("click", () => {
      this.state.revenueType = this.state.revenueType === "area" ? "line" : "area";
      this.renderChart("chart-pendapatan-bulanan");
      this.updateRevenueStatus();
      const typeLabel = this.locale.text(
        this.state.revenueType === "area" ? "chartTypeArea" : "chartTypeLine"
      );
      this.toast.show(this.locale.format("chartTypeChanged", { type: typeLabel }), "info");
    });

    document.getElementById("api-randomize")?.addEventListener("click", () => {
      const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
      const { visitors, conversions } = this.state.apiData;
      this.state.apiData = {
        visitors: visitors.map((value) => clamp(value + Math.floor(Math.random() * 440) - 180, 400, 1800)),
        conversions: conversions.map((value) => clamp(value + Math.floor(Math.random() * 180) - 70, 50, 520)),
      };
      this.renderChart("apiChart");
      this.updateApiStatus();
      this.toast.show(this.locale.text("dataUpdated"), "success");
    });

    document.getElementById("api-toggle-legend")?.addEventListener("click", () => {
      this.state.apiLegendVisible = !this.state.apiLegendVisible;
      this.renderChart("apiChart");
      this.updateApiLegendLabel();
      this.toast.show(
        this.locale.text(this.state.apiLegendVisible ? "legendShown" : "legendHidden"),
        "info"
      );
    });

    document.getElementById("api-export-png")?.addEventListener("click", async () => {
      const chart = this.charts.get("apiChart");
      if (!chart) return;

      try {
        const result = await chart.dataURI();
        const link = document.createElement("a");
        link.href = result.imgURI;
        link.download = "apexcharts-api.png";
        document.body.appendChild(link);
        link.click();
        link.remove();
        this.toast.show(this.locale.text("exportedPng"), "success");
      } catch (error) {
        this.toast.show(this.locale.text("exportFailed"), "error");
      }
    });

    document.getElementById("api-export-csv")?.addEventListener("click", () => {
      const locale = this.locale;
      const days = locale.text("daysShort");
      const rows = [
        [locale.text("day"), locale.text("visitors"), locale.text("conversions")],
        ...days.map((day, index) => [
          day,
          this.state.apiData.visitors[index] ?? "",
          this.state.apiData.conversions[index] ?? "",
        ]),
      ];
      const csv = "\uFEFF" + rows
        .map((row) => row.map((cell) => `"${String(cell).replace(/"/g, '""')}"`).join(","))
        .join("\n");

      try {
        const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = "apexcharts-api.csv";
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        this.toast.show(locale.text("exportedCsv"), "success");
      } catch (error) {
        this.toast.show(locale.text("exportFailed"), "error");
      }
    });

    document.getElementById("api-reset")?.addEventListener("click", () => {
      this.state.resetApiData();
      this.renderChart("apiChart");
      this.updateApiStatus();
      this.updateApiLegendLabel();
      this.toast.show(this.locale.text("resetDone"), "info");
    });

    document.getElementById("theme-demo-toggle")?.addEventListener("click", () => {
      const headerToggle = document.getElementById("theme-toggle");
      if (headerToggle) {
        headerToggle.click();
      }
    });
  }

  refreshDynamicLabels()
  {
    this.updateThemeStatus();
    this.updateRevenueStatus();
    this.updateApiStatus();
    this.updateApiLegendLabel();
    this.updateCopyButtonLabels();
  }

  updateThemeStatus()
  {
    const status = document.getElementById("theme-demo-status");
    if (!status) return;
    status.textContent = this.locale.text(this.isDark() ? "dark" : "light");
  }

  updateRevenueStatus()
  {
    const status = document.getElementById("revenue-type-status");
    if (!status) return;
    const key = this.state.revenueType === "line" ? "chartTypeLine" : "chartTypeArea";
    status.textContent = this.locale.text(key);
  }

  updateApiStatus()
  {
    const status = document.getElementById("api-status");
    if (!status) return;
    status.textContent = this.locale.format("activeSeries", { n: 2 });
  }

  updateApiLegendLabel()
  {
    const label = document.querySelector("[data-api-legend-label]");
    if (!label) return;
    label.textContent = this.locale.text(this.state.apiLegendVisible ? "hideLegend" : "showLegend");
  }

  updateCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      if (button.classList.contains("is-copied")) return;
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
    });
  }
}

document.addEventListener("DOMContentLoaded", () => new ApexChartsPageController().init());
