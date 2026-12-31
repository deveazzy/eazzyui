/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const ICONS_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyHeadAria: "Salin contoh pemanggilan aset",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi ikon",
    searchPlaceholder: "Cari ikon (misal: 'home', 'wallet', 'facebook')",
    clearSearchAria: "Hapus pencarian",
    categoryGroupAria: "Filter kategori ikon",
    count: "Menampilkan {shown} dari {total} ikon",
    empty: "Ikon tidak ditemukan dalam kategori mana pun.",
    iconCopied: "Nama ikon disalin!",
    iconCopyError: "Gagal menyalin nama ikon.",
    iconCopyAria: "Salin nama ikon {name}",
    catAll: "Semua",
    catGeneral: "Umum",
    catNavigation: "Navigasi & Arah",
    catData: "Data & File",
    catSecurity: "Pengguna & Keamanan",
    catMedia: "Media & Komunikasi",
    catBusiness: "Bisnis & Keuangan",
    catDevelopment: "Pengembangan & Teknologi",
    catTime: "Waktu & Tanggal",
    catLocation: "Lokasi & Peta",
    catOther: "Lain-lain",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyHeadAria: "Copy asset loading example",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "Icon page table of contents",
    searchPlaceholder: "Search for icons (eg: 'home', 'wallet', 'facebook')",
    clearSearchAria: "Clear search",
    categoryGroupAria: "Icon category filter",
    count: "Showing {shown} of {total} icons",
    empty: "No icons found in any category.",
    iconCopied: "Icon name copied!",
    iconCopyError: "Failed to copy icon name.",
    iconCopyAria: "Copy icon name {name}",
    catAll: "All",
    catGeneral: "General",
    catNavigation: "Navigation & Directions",
    catData: "Data & Files",
    catSecurity: "Users & Security",
    catMedia: "Media & Communications",
    catBusiness: "Business & Finance",
    catDevelopment: "Development & Technology",
    catTime: "Time & Date",
    catLocation: "Location & Map",
    catOther: "Others",
  },
};

const ICON_CATEGORIES = [{"key": "general", "labelKey": "catGeneral", "icons": ["home", "info", "alert-circle", "check", "x", "search", "settings", "bell", "star", "heart", "help-circle", "calendar"]}, {"key": "navigation", "labelKey": "catNavigation", "icons": ["arrow-right", "arrow-left", "chevron-down", "menu", "plus", "minus", "arrow-up", "arrow-down", "arrow-left-circle", "arrow-right-circle"]}, {"key": "data", "labelKey": "catData", "icons": ["file", "folder", "database", "download", "upload", "archive", "clipboard", "book", "paperclip"]}, {"key": "security", "labelKey": "catSecurity", "icons": ["user", "users", "lock", "unlock", "key", "fingerprint", "shield", "user-check", "user-plus"]}, {"key": "media", "labelKey": "catMedia", "icons": ["camera", "mic", "play", "pause", "volume-2", "message-circle", "mail", "phone", "video", "image"]}, {"key": "business", "labelKey": "catBusiness", "icons": ["banknote", "credit-card", "dollar-sign", "pie-chart", "bar-chart", "briefcase", "piggy-bank", "receipt"]}, {"key": "development", "labelKey": "catDevelopment", "icons": ["code", "terminal", "bug", "git-branch", "settings-2", "cpu", "server", "laptop", "monitor"]}, {"key": "time", "labelKey": "catTime", "icons": ["clock", "hourglass", "calendar-days", "timer", "sunrise", "sunset"]}, {"key": "location", "labelKey": "catLocation", "icons": ["map-pin", "map", "compass", "globe", "route", "navigation"]}, {"key": "other", "labelKey": "catOther", "icons": ["a-arrow-down", "a-arrow-up", "a-large-small", "accessibility", "activity", "air-vent", "airplay", "alarm-clock-check", "alarm-clock-minus", "alarm-clock-off", "alarm-clock-plus", "alarm-clock", "alarm-smoke", "album", "align-center-horizontal", "align-center-vertical", "align-center", "align-end-horizontal", "align-end-vertical", "align-horizontal-distribute-center", "align-horizontal-distribute-end", "align-horizontal-distribute-start", "align-horizontal-justify-center", "align-horizontal-justify-end", "align-horizontal-justify-start", "align-horizontal-space-around", "align-horizontal-space-between", "align-justify", "align-left", "align-right", "align-start-horizontal", "align-start-vertical", "align-vertical-distribute-center", "align-vertical-distribute-end", "align-vertical-distribute-start", "align-vertical-justify-center", "align-vertical-justify-end", "align-vertical-justify-start", "align-vertical-space-around", "align-vertical-space-between", "ambulance", "ampersand", "ampersands", "anchor", "angry", "annoyed", "antenna", "anvil", "aperture", "app-window", "apple", "archive-restore", "archive-x", "archive", "area-chart", "armchair", "arrow-big-down-dash", "arrow-big-down", "arrow-big-left-dash", "arrow-big-left", "arrow-big-right-dash", "arrow-big-right", "arrow-big-up-dash", "arrow-big-up", "arrow-down-0-1", "arrow-down-1-0", "arrow-down-a-z", "arrow-down-circle", "arrow-down-from-line", "arrow-down-left", "arrow-down-narrow-wide", "arrow-down-right", "arrow-down-square", "arrow-down-to-dot", "arrow-down-to-line", "arrow-down-up", "arrow-down-wide-narrow", "arrow-down-z-a", "arrows-up-from-line", "asterisk", "at-sign", "atom", "audio-lines", "audio-waveform", "award", "axe", "axis-3d", "baby", "backpack", "badge-alert", "badge-cent", "badge-check", "badge-dollar-sign", "badge-euro", "badge-help", "badge-indian-rupee", "badge-info", "badge-japanese-yen", "badge-minus", "badge-percent", "badge-plus", "badge-pound-sterling", "badge-russian-ruble", "badge-swiss-franc", "badge-x", "badge", "baggage-claim", "ban", "banana", "banknote", "bar-chart-2", "bar-chart-3", "bar-chart-4", "bar-chart-big", "bar-chart-horizontal-big", "bar-chart-horizontal", "bar-chart", "baseline", "bath", "battery-charging", "battery-full", "battery-low", "battery-medium", "battery-warning", "battery", "beaker", "bean-off", "bean", "bed-double", "bed-single", "bed", "beef", "beer", "bell-dot", "bell-minus", "bell-off", "bell-plus", "bell-ring", "between-horizontal-end", "between-horizontal-start", "between-vertical-end", "between-vertical-start", "bike", "binary", "biohazard", "bird", "bitcoin", "blend", "blinds", "blocks", "bluetooth-connected", "bluetooth-off", "bluetooth-searching", "bluetooth", "bold", "bomb", "bone", "book-a", "book-audio", "book-check", "book-copy", "book-dashed", "book-down", "book-headphones", "book-heart", "book-image", "book-key", "book-lock", "book-marked", "book-minus", "book-open-check", "book-open-text", "book-open", "book-plus", "book-text", "book-type", "book-up-2", "book-up", "book-user", "book-x", "book", "bookmark-check", "bookmark-minus", "bookmark-plus", "bookmark-x", "bookmark", "bot", "box-select", "box", "boxes", "braces", "brackets", "brain-circuit", "brain-cog", "brain", "brick-wall", "briefcase", "bring-to-front", "brush", "bug-off", "bug-play", "bug", "building-2", "building", "bus-front", "bus", "cable-car", "cable", "cake-slice", "cake", "calculator", "calendar-check-2", "calendar-check", "calendar-clock", "calendar-days", "calendar-heart", "calendar-minus", "calendar-off", "calendar-plus", "calendar-range", "calendar-search", "calendar-x-2", "calendar-x", "camera-off", "candlestick-chart", "candy-cane", "candy-off", "candy", "car-front", "car-taxi-front", "car", "carrot", "case-lower", "case-sensitive", "case-upper", "cassette-tape", "cast", "castle", "cat", "check-check", "check-circle-2", "check-circle", "check-square", "check", "chef-hat", "cherry", "chevron-down-circle", "chevron-down-square", "chevron-down", "chevron-first", "chevron-last", "chevron-left-circle", "chevron-left-square", "chevron-left", "chevron-right-circle", "chevron-right-square", "chevron-right", "chevron-up-circle", "chevron-up-square", "chevron-up", "chevrons-down-up", "chevrons-down", "chevrons-left-right", "chevrons-left", "chevrons-right-left", "chevrons-right", "chevrons-up-down", "chevrons-up", "chrome", "church", "cigarette-off", "cigarette", "circle-dashed", "circle-dollar-sign", "circle-dot-dashed", "circle-dot", "circle-ellipsis", "circle-equal", "circle-fading-plus", "circle-off", "circle-slash-2", "circle-slash", "circle-user-round", "circle-user", "circle", "circuit-board", "citrus", "clapperboard", "clipboard-check", "clipboard-copy", "clipboard-edit", "clipboard-list", "clipboard-minus", "clipboard-paste", "clipboard-plus", "clipboard-signature", "clipboard-type", "clipboard-x", "clipboard", "clock-1", "clock-10", "clock-11", "clock-12", "clock-2", "clock-3", "clock-4", "clock-5", "clock-6", "clock-7", "clock-8", "clock-9", "clock", "cloud-cog", "cloud-drizzle", "cloud-fog", "cloud-hail", "cloud-lightning", "cloud-moon-rain", "cloud-moon", "cloud-off", "cloud-rain-wind", "cloud-rain", "cloud-snow", "cloud-sun-rain", "cloud-sun", "cloud", "cloudy", "clover", "club", "code-2", "code", "codepen", "codesandbox", "coffee", "cog", "coins", "columns", "combine", "command", "compass", "component", "computer", "concierge-bell", "construction", "contact-2", "contact", "container", "contrast", "cookie", "cooking-pot", "copy-check", "copy-minus", "copy-plus", "copy-slash", "copy-x", "copy", "copyleft", "copyright", "corner-down-left", "corner-down-right", "corner-left-down", "corner-left-up", "corner-right-down", "corner-right-up", "corner-up-left", "corner-up-right", "cpu", "creative-commons", "credit-card", "croissant", "crop", "cross", "crosshair", "crown", "cuboid", "cup-soda", "currency", "database-backup", "database-zap", "database", "delete", "dessert", "diamond", "dice-1", "dice-2", "dice-3", "dice-4", "dice-5", "dice-6", "dices", "diff", "disc-2", "disc-3", "disc", "divide-circle", "divide-square", "divide", "dna-off", "dna", "dog", "dollar-sign", "donut", "door-closed", "door-open", "dot", "download-cloud", "download", "drafting-compass", "drama", "dribbble", "drill", "droplet", "droplets", "drumstick", "dumbbell", "ear-off", "ear", "egg-fried", "egg-off", "egg", "equal-not", "equal", "eraser", "euro", "expand", "external-link", "eye-off", "eye", "facebook", "factory", "fan", "fast-forward", "feather", "figma", "file-archive", "file-audio-2", "file-audio", "file-axis-3d", "file-badge-2", "file-badge", "file-bar-chart-2", "file-bar-chart", "file-box", "file-check-2", "file-check", "file-clock", "file-code-2", "file-code", "file-cog", "file-diff", "file-digit", "file-down", "file-edit", "file-heart", "file-image", "file-input", "file-json-2", "file-json", "file-key-2", "file-key", "file-line-chart", "file-lock-2", "file-lock", "file-minus-2", "file-minus", "file-output", "file-pie-chart", "file-plus-2", "file-plus", "file-question", "file-scan", "file-search-2", "file-search", "file-signature", "file-spreadsheet", "file-symlink", "file-terminal", "file-text", "file-type-2", "file-type", "file-up", "file-video-2", "file-video", "file-volume-2", "file-volume", "file-warning", "file-x-2", "file-x", "file", "files", "film", "filter-x", "filter", "fingerprint", "fish-off", "fish-symbol", "fish", "flag-off", "flag-triangle-left", "flag-triangle-right", "flag", "flame-kindling", "flame", "flashlight-off", "flashlight", "flask-conical-off", "flask-conical", "flask-round", "flip-horizontal-2", "flip-horizontal", "flip-vertical-2", "flip-vertical", "flower-2", "flower", "focus", "fold-horizontal", "fold-vertical", "folder-archive", "folder-check", "folder-clock", "folder-closed", "folder-cog", "folder-dot", "folder-down", "folder-edit", "folder-git-2", "folder-git", "folder-heart", "folder-input", "folder-key", "folder-lock", "folder-minus", "folder-open-dot", "folder-open", "folder-output", "folder-plus", "folder-kanban", "folder-root", "folder-search-2", "folder-search", "folder-symlink", "folder-sync", "folder-tree", "folder-up", "folder-x", "folder", "folders", "footprints", "forward", "frame", "framer", "frown", "fuel", "fullscreen", "function-square", "gallery-horizontal-end", "gallery-horizontal", "gallery-thumbnails", "gallery-vertical-end", "gallery-vertical", "gamepad-2", "gamepad", "gantt-chart-square", "gantt-chart", "gauge-circle", "gauge", "gavel", "gem", "ghost", "gift", "git-branch-plus", "git-branch", "git-commit-horizontal", "git-commit-vertical", "git-compare-arrows", "git-compare", "git-fork", "git-merge", "git-pull-request-arrow", "git-pull-request-closed", "git-pull-request-create-arrow", "git-pull-request-create", "git-pull-request-draft", "git-pull-request", "github", "gitlab", "glass-water", "glasses", "globe-2", "globe", "goal", "grab", "graduation-cap", "grape", "grid-2x2", "grid-3x3", "grid", "grip-horizontal", "grip-vertical", "grip", "group", "hammer", "hand-metal", "hand", "hard-drive-download", "hard-drive-upload", "hard-drive", "hard-hat", "hash", "haze", "hdmi-port", "heading-1", "heading-2", "heading-3", "heading-4", "heading-5", "heading-6", "heading", "headphones", "heart-crack", "heart-handshake", "heart-off", "heart-pulse", "helping-hand", "hexagon", "highlighter", "history", "hop-off", "hop", "hotel", "hourglass", "ice-cream-2", "ice-cream", "image-down", "image-minus", "image-off", "image-plus", "image", "images", "import", "inbox", "indent", "indian-rupee", "infinity", "inspect", "instagram", "italic", "iteration-ccw", "iteration-cw", "japanese-yen", "joystick", "key-round", "key-square", "key", "keyboard", "lamp-ceiling", "lamp-desk", "lamp-floor", "lamp-wall-down", "lamp-wall-up", "lamp", "land-plot", "landmark", "languages", "laptop-2", "laptop", "lasso-select", "lasso", "laugh", "layers-2", "layers-3", "layers", "layout-dashboard", "layout-grid", "layout-list", "layout-template", "leaf", "leafy-green", "library-big", "library-square", "library", "life-buoy", "ligature", "lightbulb-off", "lightbulb", "line-chart", "link-2-off", "link-2", "link", "linkedin", "list-checks", "list-end", "list-filter", "list-minus", "list-music", "list-ordered", "list-plus", "list-restart", "list-start", "list-todo", "list-tree", "list-video", "list-x", "list", "loader-2", "loader", "locate-fixed", "locate-off", "locate", "lock-keyhole", "lock", "log-in", "log-out", "lollipop", "luggage", "m-square", "magnet", "mail-check", "mail-minus", "mail-open", "mail-plus", "mail-question", "mail-search", "mail-warning", "mail-x", "mail", "mailbox", "mails", "map-pinned", "map", "martini", "maximize-2", "maximize", "medal", "megaphone-off", "megaphone", "meh", "memory-stick", "menu-square", "menu", "merge", "message-circle-code", "message-circle-dashed", "message-circle-heart", "message-circle-more", "message-circle-off", "message-circle-plus", "message-circle-question", "message-circle-reply", "message-circle-warning", "message-circle-x", "message-circle", "message-square-code", "message-square-dashed", "message-square-diff", "message-square-dot", "message-square-heart", "message-square-more", "message-square-off", "message-square-plus", "message-square-quote", "message-square-reply", "message-square-share", "message-square-text", "message-square-warning", "message-square-x", "message-square", "mic-2", "mic-off", "mic-vocal", "mic", "microscope", "microwave", "milestone", "milk-off", "milk", "minus-circle", "minus-square", "minus", "monitor-check", "monitor-dot", "monitor-down", "monitor-off", "monitor-pause", "monitor-play", "monitor-smartphone", "monitor-speaker", "monitor-stop", "monitor-up", "monitor-x", "monitor", "moon-star", "moon", "more-horizontal", "more-vertical", "mountain-snow", "mountain", "mouse-pointer-2", "mouse-pointer-click", "mouse-pointer-square-dashed", "mouse-pointer", "mouse", "move-3d", "move-diagonal-2", "move-diagonal", "move-down-left", "move-down-right", "move-down", "move-horizontal", "move-left", "move-right", "move-up-left", "move-up-right", "move-up", "move-vertical", "music-2", "music-3", "music-4", "music", "navigation-2-off", "navigation-2", "navigation-off", "navigation", "network", "newspaper", "nfc", "notebook-pen", "notebook-tabs", "notebook-text", "notebook", "notepad-text-dashed", "notepad-text", "nut-off", "nut", "octagon", "option", "orbit", "outdent", "package-2", "package-check", "package-minus", "package-open", "package-plus", "package-search", "package-x", "package", "paint-bucket", "paint-roller", "paintbrush-2", "paintbrush", "palette", "palmtree", "panel-bottom-close", "panel-bottom-dashed", "panel-bottom-open", "panel-bottom", "panel-left-close", "panel-left-dashed", "panel-left-open", "panel-left", "panel-right-close", "panel-right-dashed", "panel-right-open", "panel-right", "panel-top-close", "panel-top-dashed", "panel-top-open", "panel-top", "paperclip", "parentheses", "parking-circle-off", "parking-circle", "parking-meter", "parking-square-off", "parking-square", "party-popper", "pause-circle", "pause-octagon", "pause", "paw-print", "pc-case", "pen-line", "pen-square", "pen-tool", "pen", "pencil-line", "pencil-ruler", "pencil", "percent-circle", "percent-diamond", "percent-square", "percent", "person-standing", "phone-call", "phone-forwarded", "phone-incoming", "phone-missed", "phone-off", "phone-outgoing", "phone", "pi-square", "pi", "picture-in-picture-2", "picture-in-picture", "pie-chart", "piggy-bank", "pilcrow-square", "pilcrow", "pill", "pin-off", "pin", "pipette", "pizza", "plane-landing", "plane-takeoff", "plane", "play-circle", "play-square", "play", "plug-2", "plug-zap-2", "plug-zap", "plug", "plus-circle", "plus-square", "plus", "pocket-knife", "pocket", "podcast", "pointer", "pound-sterling", "power-off", "power", "printer", "projector", "puzzle", "qr-code", "quote", "rabbit", "radar", "radiation", "radio-receiver", "radio-tower", "radio", "rat", "receipt", "rectangle-horizontal", "rectangle-vertical", "recycle", "redo-2", "redo-dot", "redo", "refresh-ccw-dot", "refresh-ccw", "refresh-cw", "refrigerator", "regex", "remove-formatting", "repeat-1", "repeat-2", "repeat", "replace-all", "replace", "reply-all", "reply", "rewind", "rocket", "rocking-chair", "roller-coaster", "rotate-3d", "rotate-ccw", "rotate-cw", "route-off", "route", "router", "rows", "rss", "ruler", "russian-ruble", "sailboat", "salad", "sandwich", "satellite-dish", "satellite", "save-all", "save", "scale-3d", "scale", "scaling", "scan-barcode", "scan-eye", "scan-face", "scan-line", "scan-search", "scan-text", "scan", "scatter-chart", "school-2", "school", "scissors-line-dashed", "scissors-square", "scissors", "screen-share-off", "screen-share", "scroll-text", "scroll", "search-check", "search-code", "search-slash", "search-x", "search", "send-to-back", "send", "separator-horizontal", "separator-vertical", "server-cog", "server-crash", "server-off", "server", "settings-2", "settings", "shapes", "share-2", "share", "sheet", "shell", "shield-alert", "shield-ban", "shield-check", "shield-ellipsis", "shield-half", "shield-minus", "shield-off", "shield-plus", "shield-question", "shield-x", "shield", "ship-wheel", "ship", "shirt", "shopping-bag", "shopping-basket", "shopping-cart", "shovel", "shower-head", "shrink", "shrub", "shuffle", "sigma-square", "sigma", "signal-high", "signal-low", "signal-medium", "signal-zero", "signal", "signpost-big", "signpost", "siren", "skip-back", "skip-forward", "skull", "slack", "slash", "slice", "sliders-horizontal", "sliders", "smartphone-charging", "smartphone-nfc", "smartphone", "smile-plus", "smile", "snail", "snowflake", "sofa", "soup", "space", "spade", "sparkle", "sparkles", "speaker", "speech", "spell-check-2", "spell-check", "spline", "split-square-horizontal", "split-square-vertical", "split", "spray-can", "sprout", "square-dashed-bottom-code", "square-dashed-bottom", "square-dot", "square-equal", "square-function", "square-kanban", "square-m", "square-pen", "square-pi", "square-pilcrow", "square-plus", "square-power", "square-radical", "square-sigma", "square-slash", "square-split-horizontal", "square-split-vertical", "square-stack", "square-terminal", "square-user-round", "square-user", "square", "squircle", "squirrel", "stamp", "star-half", "star-off", "star", "step-back", "step-forward", "stethoscope", "sticker", "sticky-note", "stop-circle", "store", "stretch-horizontal", "stretch-vertical", "strikethrough", "subtitles", "sun-dim", "sun-medium", "sun-moon", "sun-snow", "sun", "sunrise", "sunset", "swiss-franc", "switch-camera", "sword", "swords", "syringe", "table-2", "table-properties", "table", "tablet-smartphone", "tablet", "tablets", "tag", "tags", "tally-1", "tally-2", "tally-3", "tally-4", "tally-5", "target", "tent-tree", "tent", "terminal-square", "terminal", "test-tube-2", "test-tube", "test-tubes", "text-cursor-input", "text-cursor", "text-quote", "text-select", "text", "theater", "thermometer-snowflake", "thermometer-sun", "thermometer", "thumbs-down", "thumbs-up", "ticket", "timer-off", "timer-reset", "timer", "toggle-left", "toggle-right", "tornado", "tower-control", "toy-brick", "tractor", "traffic-cone", "train-front-tunnel", "train-front", "train-track", "tram-front", "trash-2", "trash", "tree-deciduous", "tree-pine", "trees", "trello", "trending-down", "trending-up", "triangle-right", "triangle", "trophy", "truck", "turtle", "tv-2", "tv", "twitch", "twitter", "type", "umbrella", "underline", "undo-2", "undo-dot", "undo", "unfold-horizontal", "unfold-vertical", "ungroup", "unlink-2", "unlink", "unlock-keyhole", "unlock", "unplug", "upload-cloud", "upload", "usb", "user-check", "user-cog", "user-minus", "user-plus", "user-round-check", "user-round-cog", "user-round-minus", "user-round-plus", "user-round-search", "user-round-x", "user-round", "user-search", "user-x", "user", "users-round", "users", "utensils-crossed", "utensils", "utility-pole", "variable", "vegan", "venetian-mask", "vibrate-off", "vibrate", "video-off", "video", "view", "voicemail", "volume-1", "volume-2", "volume-x", "volume", "vote", "wallet-2", "wallet-cards", "wallet", "wallpaper", "wand-2", "wand", "warehouse", "washing-machine", "watch", "waves", "waypoints", "webcam", "webhook", "weight", "wheat-off", "wheat", "whole-word", "wifi-off", "wifi", "wind", "wine-off", "wine", "workflow", "wrap-text", "wrench", "x-circle", "x-octagon", "x-square", "x", "youtube", "zap-off", "zap", "zoom-in", "zoom-out"]}];

class IconsLocale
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

  text(key)
  {
    const pack = ICONS_TEXT[this.lang] || ICONS_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return ICONS_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class IconsClipboard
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

class IconsToast
{
  constructor(element, locale)
  {
    this.element = element;
    this.locale = locale;
    this.timer = null;
    this.currentKey = "iconCopied";
    this.currentParams = {};
    this.visible = false;
  }

  init()
  {
    if (!this.element) return;
    this.refresh();
  }

  show(key, params = {}, duration = 2000)
  {
    if (!this.element) return;
    this.currentKey = key;
    this.currentParams = params;
    this.visible = true;
    this.refresh();
    this.element.classList.add("is-visible");
    window.clearTimeout(this.timer);
    this.timer = window.setTimeout(() => {
      this.visible = false;
      this.element.classList.remove("is-visible");
    }, duration);
  }

  refresh()
  {
    if (!this.element) return;
    this.element.textContent = this.locale.format(this.currentKey, this.currentParams);
  }
}

class IconsTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-ic-toc-link")).filter((link) => {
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
        { rootMargin: "-20% 0px -65% 0px", threshold: [0, 0.2, 0.5] }
      );
      this.sectionMap.forEach((link, section) => observer.observe(section));
    }

    return this;
  }

  setActiveLink(activeLink)
  {
    this.links.forEach((link) => {
      const isActive = link === activeLink;
      link.classList.toggle("is-active", isActive);
      if (isActive) link.setAttribute("aria-current", "location");
      else link.removeAttribute("aria-current");
    });
  }
}

class IconsStickySearch
{
  constructor(section, placeholder)
  {
    this.section = section;
    this.placeholder = placeholder;
    this.parent = section ? section.parentElement : null;
    this.active = false;
    this.ticking = false;
    this.onScroll = this.onScroll.bind(this);
    this.onResize = this.onResize.bind(this);
  }

  init()
  {
    if (!this.section || !this.placeholder || !this.parent) return this;
    window.addEventListener("scroll", this.onScroll, { passive: true });
    window.addEventListener("resize", this.onResize);
    this.update();
    return this;
  }

  headerHeight()
  {
    const header = document.querySelector("header");
    if (!header) return 72;
    const rect = header.getBoundingClientRect();
    const height = rect.height || header.offsetHeight || 72;
    return Math.round(height);
  }

  onScroll()
  {
    if (this.ticking) return;
    this.ticking = true;
    window.requestAnimationFrame(() => {
      this.ticking = false;
      this.update();
    });
  }

  onResize()
  {
    this.update();
  }

  update()
  {
    if (!this.section || !this.placeholder || !this.parent) return;
    const top = this.headerHeight();
    const parentRect = this.parent.getBoundingClientRect();
    const sectionHeight = this.section.offsetHeight;
    const shouldStick = parentRect.top <= top && parentRect.bottom >= top + sectionHeight + 8;

    if (shouldStick) {
      this.placeholder.style.height = sectionHeight + "px";
      this.placeholder.style.display = "block";
      this.section.style.top = top + "px";
      this.section.style.left = parentRect.left + "px";
      this.section.style.width = parentRect.width + "px";
      if (!this.active) {
        this.active = true;
        this.section.classList.add("is-sticky");
      }
      return;
    }

    this.active = false;
    this.section.classList.remove("is-sticky");
    this.section.style.top = "";
    this.section.style.left = "";
    this.section.style.width = "";
    this.placeholder.style.height = "";
    this.placeholder.style.display = "none";
  }

  refresh()
  {
    if (this.active && this.parent && this.section) {
      const parentRect = this.parent.getBoundingClientRect();
      this.placeholder.style.height = this.section.offsetHeight + "px";
      this.section.style.left = parentRect.left + "px";
      this.section.style.width = parentRect.width + "px";
    }
    this.update();
  }
}

class IconsController
{
  constructor()
  {
    this.root = document.querySelector(".ez-icons");
    this.locale = new IconsLocale();
    this.toast = null;
    this.tocSpy = null;
    this.grid = null;
    this.searchInput = null;
    this.clearButton = null;
    this.countElement = null;
    this.chipGroup = null;
    this.copyButtons = [];
    this.gridBound = false;
    this.searchTimer = null;
    this.visibleCount = 0;
    this.totalIcons = ICON_CATEGORIES.reduce((total, category) => total + category.icons.length, 0);
    this.state = {
      query: "",
      category: "all",
    };
    this.ready = false;
  }

  init()
  {
    if (!this.root) return;

    this.toast = new IconsToast(document.getElementById("copy-notification"), this.locale);
    this.toast.init();
    this.tocSpy = new IconsTocSpy();
    this.tocSpy.init();
    this.stickySearch = new IconsStickySearch(
      document.getElementById("sticky-search-section"),
      document.getElementById("sticky-placeholder")
    );
    this.stickySearch.init();

    this.grid = document.getElementById("icon-grid");
    this.searchInput = document.getElementById("icon-search");
    this.clearButton = document.getElementById("icon-search-clear");
    this.countElement = document.getElementById("icon-count");
    this.chipGroup = document.getElementById("icon-category-group");
    this.copyButtons = Array.from(document.querySelectorAll(".ez-ic-copy-btn"));

    if (this.searchInput) {
      this.state.query = this.searchInput.value || "";
      this.searchInput.addEventListener("input", () => {
        this.state.query = this.searchInput.value || "";
        this.updateClearButton();
        window.clearTimeout(this.searchTimer);
        this.searchTimer = window.setTimeout(() => this.renderGallery(), 80);
      });
      this.searchInput.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && this.searchInput.value) {
          this.searchInput.value = "";
          this.state.query = "";
          this.updateClearButton();
          window.clearTimeout(this.searchTimer);
          this.renderGallery();
        }
      });
    }

    if (this.clearButton) {
      this.clearButton.addEventListener("click", () => {
        if (this.searchInput) {
          this.searchInput.value = "";
          this.searchInput.focus();
        }
        this.state.query = "";
        this.updateClearButton();
        window.clearTimeout(this.searchTimer);
        this.renderGallery();
      });
    }

    if (this.grid) {
      this.grid.addEventListener("click", (event) => {
        const button = event.target.closest(".ez-ic-item");
        if (!button) return;
        this.copyIcon(button.dataset.icon || "", button);
      });
      this.gridBound = true;
    }

    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.renderCategoryChips();
    this.updateClearButton();
    this.refreshLocale();
    this.renderGallery();
    this.ready = true;
  }

  el(id)
  {
    return document.getElementById(id);
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.refreshLocale();
    });
  }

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
          await IconsClipboard.write(text);
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
          this.toast.show("codeCopied");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
          this.toast.show("copyError");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  copyButtonAria(button)
  {
    return button.closest("#pemasangan") ? "copyHeadAria" : "copyCodeAria";
  }

  refreshCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      const label = button.querySelector("[data-copy-label]");
      if (label && !button.classList.contains("is-copied")) {
        label.textContent = this.locale.text("copyLabel");
      }
      button.setAttribute("aria-label", this.locale.text(this.copyButtonAria(button)));
    });
  }

  updateClearButton()
  {
    if (!this.clearButton) return;
    const hasQuery = this.state.query.trim().length > 0;
    this.clearButton.hidden = !hasQuery;
    this.clearButton.setAttribute("aria-label", this.locale.text("clearSearchAria"));
  }

  renderCategoryChips()
  {
    if (!this.chipGroup) return;
    this.chipGroup.replaceChildren();

    const addChip = (key, label, count) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "ez-ic-chip";
      button.dataset.category = key;
      button.setAttribute("aria-pressed", key === this.state.category ? "true" : "false");
      if (key === this.state.category) button.classList.add("is-active");

      const text = document.createElement("span");
      text.textContent = label;
      button.appendChild(text);

      const badge = document.createElement("span");
      badge.className = "ez-ic-chip-count";
      badge.textContent = String(count);
      button.appendChild(badge);

      button.addEventListener("click", () => {
        if (this.state.category === key) return;
        this.state.category = key;
        this.renderCategoryChips();
        this.renderGallery();
      });

      this.chipGroup.appendChild(button);
    };

    addChip("all", this.locale.text("catAll"), this.totalIcons);
    ICON_CATEGORIES.forEach((category) => {
      addChip(category.key, this.locale.text(category.labelKey), category.icons.length);
    });
  }

  filteredCategories()
  {
    const query = this.state.query.trim().toLowerCase();
    const selected = this.state.category;

    return ICON_CATEGORIES.map((category) => {
      const icons = category.icons.filter((name) => {
        if (selected !== "all" && category.key !== selected) return false;
        if (!query) return true;
        return name.toLowerCase().includes(query);
      });
      return { category, icons };
    }).filter((entry) => entry.icons.length > 0);
  }

  formatNumber(value)
  {
    try {
      return new Intl.NumberFormat(this.locale.lang === "en" ? "en-US" : "id-ID").format(value);
    } catch (error) {
      return String(value);
    }
  }

  updateCount()
  {
    if (!this.countElement) return;
    const total = this.totalIcons;
    this.countElement.textContent = this.locale.format("count", {
      shown: this.formatNumber(this.visibleCount),
      total: this.formatNumber(total),
    });
  }

  createIconCard(name)
  {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "ez-ic-item";
    button.dataset.icon = name;
    button.setAttribute("title", name);
    button.setAttribute("aria-label", this.locale.format("iconCopyAria", { name }));

    const icon = document.createElement("i");
    icon.setAttribute("data-lucide", name);
    icon.className = "h-6 w-6";
    icon.setAttribute("aria-hidden", "true");

    const label = document.createElement("span");
    label.className = "ez-ic-name";
    label.textContent = name;

    button.appendChild(icon);
    button.appendChild(label);
    return button;
  }

  renderGallery()
  {
    if (!this.grid) return;
    const groups = this.filteredCategories();
    this.visibleCount = groups.reduce((total, entry) => total + entry.icons.length, 0);
    this.grid.replaceChildren();

    if (groups.length === 0) {
      const empty = document.createElement("p");
      empty.className = "ez-ic-empty";
      empty.textContent = this.locale.text("empty");
      this.grid.appendChild(empty);
    } else {
      groups.forEach(({ category, icons }) => {
        const section = document.createElement("section");
        section.className = "ez-ic-group";
        section.setAttribute("aria-labelledby", "icon-group-" + category.key);

        const heading = document.createElement("h3");
        heading.id = "icon-group-" + category.key;
        heading.className = "ez-ic-group-title";

        const headingText = document.createElement("span");
        headingText.dataset.categoryLabel = category.key;
        headingText.textContent = this.locale.text(category.labelKey);

        const headingCount = document.createElement("span");
        headingCount.className = "ez-ic-group-count";
        headingCount.textContent = String(icons.length);
        headingCount.setAttribute("translate", "no");

        heading.appendChild(headingText);
        heading.appendChild(headingCount);

        const grid = document.createElement("div");
        grid.className = "ez-ic-grid grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6";
        icons.forEach((name) => grid.appendChild(this.createIconCard(name)));

        section.appendChild(heading);
        section.appendChild(grid);
        this.grid.appendChild(section);
      });
    }

    this.updateCount();
    this.updateActiveGroupAria();
    this.refreshLucide();
  }

  updateActiveGroupAria()
  {
    if (!this.chipGroup) return;
    this.chipGroup.querySelectorAll(".ez-ic-chip").forEach((chip) => {
      const active = chip.dataset.category === this.state.category;
      chip.setAttribute("aria-pressed", active ? "true" : "false");
      chip.classList.toggle("is-active", active);
    });
  }

  refreshLucide()
  {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  refreshLocale()
  {
    if (this.searchInput) {
      this.searchInput.setAttribute("placeholder", this.locale.text("searchPlaceholder"));
    }

    const toc = document.querySelector(".ez-ic-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));

    if (this.chipGroup) {
      this.chipGroup.setAttribute("aria-label", this.locale.text("categoryGroupAria"));
    }

    if (this.clearButton) {
      this.clearButton.setAttribute("aria-label", this.locale.text("clearSearchAria"));
    }

    this.renderCategoryChips();

    if (this.grid) {
      this.grid.querySelectorAll("[data-category-label]").forEach((label) => {
        const key = label.dataset.categoryLabel;
        const category = ICON_CATEGORIES.find((item) => item.key === key);
        if (category) label.textContent = this.locale.text(category.labelKey);
      });
      this.grid.querySelectorAll(".ez-ic-item").forEach((item) => {
        const name = item.dataset.icon || "";
        item.setAttribute("aria-label", this.locale.format("iconCopyAria", { name }));
      });
      const empty = this.grid.querySelector(".ez-ic-empty");
      if (empty) empty.textContent = this.locale.text("empty");
    }

    this.refreshCopyButtons();
    this.toast.refresh();
    this.updateCount();
    if (this.stickySearch) this.stickySearch.refresh();
  }

  async copyIcon(name, button)
  {
    if (!name) return;
    try {
      await IconsClipboard.write(name);
      button.classList.add("is-copied");
      window.clearTimeout(button._copiedTimer);
      button._copiedTimer = window.setTimeout(() => button.classList.remove("is-copied"), 1500);
      this.toast.show("iconCopied");
    } catch (error) {
      this.toast.show("iconCopyError");
    }
  }
}

function initIconsPage()
{
  const controller = new IconsController();
  window.iconsController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initIconsPage);
} else {
  initIconsPage();
}
