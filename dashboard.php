

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ريان باك - لوحة إدارة الأسعار</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#2E75B6;--dark:#1F3864;--green:#1F9E6E;--red:#e74c3c;--orange:#f39c12;
  --bg:#f0f3f7;--white:#fff;--border:#d0dce8;--text:#1a1a2e;--muted:#6b7a99;
  --sidebar:260px;
}
body{font-family:'Cairo',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column}

/* TOP BAR */
.topbar{background:var(--dark);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:sticky;top:0;z-index:200;box-shadow:0 2px 12px rgba(0,0,0,0.2)}
.topbar-logo{color:#fff;font-size:18px;font-weight:900;display:flex;align-items:center;gap:8px}
.topbar-logo span{color:#4FC3F7}
.topbar-actions{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:9px 18px;border-radius:8px;border:none;font-family:'Cairo',sans-serif;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all .15s}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:#1a5fa0}
.btn-success{background:var(--green);color:#fff}
.btn-success:hover{background:#157a52}
.btn-danger{background:var(--red);color:#fff}
.btn-danger:hover{background:#c0392b}
.btn-outline{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.25)}
.btn-outline:hover{background:rgba(255,255,255,.2)}
.btn-sm{padding:6px 12px;font-size:12px}

/* LAYOUT */
.layout{display:flex;flex:1}
.sidebar{width:var(--sidebar);background:var(--white);border-left:1px solid var(--border);display:flex;flex-direction:column;position:sticky;top:57px;height:calc(100vh - 57px);overflow-y:auto}
.main-content{flex:1;padding:20px;overflow-y:auto;min-height:calc(100vh - 57px)}

/* SIDEBAR */
.sidebar-header{padding:16px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700;color:var(--muted)}
.sidebar-search{padding:10px 12px;border-bottom:1px solid var(--border)}
.sidebar-search input{width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:'Cairo',sans-serif;font-size:13px;outline:none}
.sidebar-search input:focus{border-color:var(--blue)}
.section-item{padding:11px 16px;cursor:pointer;font-size:13px;font-weight:600;color:var(--muted);border-bottom:1px solid rgba(208,220,232,.4);transition:all .15s;display:flex;align-items:center;justify-content:space-between}
.section-item:hover{background:#f5f8fc;color:var(--blue)}
.section-item.active{background:#EBF3FB;color:var(--blue);border-right:3px solid var(--blue)}
.section-item .badge-count{background:var(--blue);color:#fff;border-radius:20px;padding:1px 7px;font-size:11px;font-weight:700}

/* STATS BAR */
.stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px}
.stat-card{background:var(--white);border-radius:10px;padding:16px 18px;border:1px solid var(--border)}
.stat-label{font-size:12px;color:var(--muted);font-weight:600;margin-bottom:4px}
.stat-value{font-size:22px;font-weight:700;color:var(--dark)}
.stat-value.green{color:var(--green)}
.stat-value.orange{color:var(--orange)}
.stat-value.red{color:var(--red)}

/* TABLE WRAPPER */
.table-wrap{background:var(--white);border-radius:12px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px}
.table-header{padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.table-title{font-size:14px;font-weight:700;color:var(--dark)}
.cat-filter{display:flex;gap:8px;flex-wrap:wrap}
.cat-tag{padding:4px 12px;border-radius:20px;background:#f0f3f7;color:var(--muted);font-size:12px;font-weight:600;cursor:pointer;border:1px solid var(--border);transition:all .15s}
.cat-tag:hover,.cat-tag.active{background:var(--blue);color:#fff;border-color:var(--blue)}

/* TABLE */
table{width:100%;border-collapse:collapse}
th{background:var(--dark);color:#fff;padding:10px 14px;font-size:12px;font-weight:700;text-align:right;white-space:nowrap}
td{padding:9px 14px;font-size:12px;border-bottom:1px solid var(--border);text-align:right;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:#f8fbff}
.price-cell{position:relative}
.price-input{width:90px;padding:5px 8px;border:1px solid var(--border);border-radius:6px;font-family:'Cairo',sans-serif;font-size:12px;font-weight:700;color:var(--dark);text-align:center;transition:border .15s}
.price-input:focus{outline:none;border-color:var(--blue);background:#f0f7ff}
.price-input.changed{border-color:var(--orange);background:#fff9f0}
.price-input.saved{border-color:var(--green);background:#f0faf5}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700}
.badge-متاح{background:#e8f8f0;color:var(--green)}
.badge-غير{background:#fde8e8;color:var(--red)}
.badge-قريبا{background:#fef5e4;color:var(--orange)}
.badge-بالطلب{background:#eef3ff;color:#3b82f6}
.status-select{padding:4px 8px;border:1px solid var(--border);border-radius:6px;font-family:'Cairo',sans-serif;font-size:11px;font-weight:700;background:#fff;cursor:pointer}
.status-select:focus{outline:none;border-color:var(--blue)}

/* CHANGED INDICATOR */
.change-dot{width:8px;height:8px;border-radius:50%;background:var(--orange);display:inline-block;margin-left:4px;animation:pulse 1s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}

/* BULK ACTIONS */
.bulk-bar{background:#fff9f0;border:1px solid #f6c76a;border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:16px;display:none}
.bulk-bar.show{display:flex}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:16px;padding:24px;width:480px;max-width:95vw;max-height:85vh;overflow-y:auto}
.modal-title{font-size:16px;font-weight:700;margin-bottom:16px;color:var(--dark)}
.modal-field{margin-bottom:14px}
.modal-field label{display:block;font-size:12px;font-weight:700;color:var(--muted);margin-bottom:5px}
.modal-field input,.modal-field select,.modal-field textarea{width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:'Cairo',sans-serif;font-size:13px;outline:none}
.modal-field input:focus,.modal-field select:focus{border-color:var(--blue)}
.modal-actions{display:flex;gap:10px;margin-top:18px;justify-content:flex-end}

/* TOAST */
.toast-container{position:fixed;bottom:20px;left:20px;z-index:999;display:flex;flex-direction:column;gap:8px}
.toast{padding:12px 18px;border-radius:10px;color:#fff;font-size:13px;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.2);animation:toastIn .3s ease;display:flex;align-items:center;gap:8px}
.toast-success{background:var(--green)}
.toast-warning{background:var(--orange)}
.toast-info{background:var(--blue)}
@keyframes toastIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

/* SEARCH HIGHLIGHT */
mark{background:#fff176;border-radius:2px;padding:0 1px}

/* EMPTY */
.empty{text-align:center;padding:40px;color:var(--muted);font-size:14px}

/* PRICE CHANGE % */
.pct-badge{font-size:10px;font-weight:700;padding:2px 5px;border-radius:4px;margin-right:4px}
.pct-up{background:#fde8e8;color:var(--red)}
.pct-down{background:#e8f8f0;color:var(--green)}

@media(max-width:768px){
  .stats-bar{grid-template-columns:repeat(2,1fr)}
  .layout{flex-direction:column}
  .sidebar{width:100%;height:auto;position:relative;top:0}
}
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-logo">ريان <span>باك</span> 📦 <span style="font-size:12px;opacity:.6;font-weight:400;margin-right:8px">لوحة الإدارة</span></div>
  <div class="topbar-actions">
    <span id="changesIndicator" style="color:#ffd700;font-size:13px;font-weight:700;display:none;align-items:center;gap:6px">
      <span class="change-dot"></span><span id="changesCount">0</span> تعديل غير محفوظ
    </span>
    <button class="btn btn-outline btn-sm" onclick="resetChanges()">↺ تراجع عن التعديلات</button>
    <button class="btn btn-success btn-sm" onclick="saveAllChanges()">✓ حفظ التعديلات</button>
    <button class="btn btn-primary btn-sm" onclick="exportHTML()">⬇ تصدير قائمة الأسعار</button>
    <button class="btn btn-outline btn-sm" onclick="openAddProduct()">+ منتج جديد</button>
  </div>
</div>

<!-- LAYOUT -->
<div class="layout">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-header">الأقسام (<span id="totalSections">0</span>)</div>
    <div class="sidebar-search"><input type="text" placeholder="بحث في الأصناف..." id="globalSearch" oninput="doGlobalSearch(this.value)"></div>
    <div id="sidebarSections"></div>
  </div>

  <!-- MAIN -->
  <div class="main-content">
    <!-- STATS -->
    <div class="stats-bar">
      <div class="stat-card"><div class="stat-label">إجمالي المنتجات</div><div class="stat-value" id="statTotal">0</div></div>
      <div class="stat-card"><div class="stat-label">منتجات متاحة</div><div class="stat-value green" id="statAvail">0</div></div>
      <div class="stat-card"><div class="stat-label">غير متاح / قريباً</div><div class="stat-value orange" id="statUnavail">0</div></div>
      <div class="stat-card"><div class="stat-label">بدون سعر</div><div class="stat-value red" id="statNoPrice">0</div></div>
    </div>

    <!-- BULK -->
    <div class="bulk-bar" id="bulkBar">
      <span id="bulkCount" style="font-weight:700;font-size:13px">0 منتج محدد</span>
      <span style="color:var(--muted);font-size:13px">زيادة/خفض الأسعار بنسبة:</span>
      <input type="number" id="bulkPct" placeholder="%" style="width:70px;padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-family:Cairo,sans-serif;font-size:13px;text-align:center">
      <button class="btn btn-primary btn-sm" onclick="applyBulkChange(1)">↑ زيادة</button>
      <button class="btn btn-danger btn-sm" onclick="applyBulkChange(-1)">↓ خفض</button>
      <button class="btn btn-sm" style="background:#f0f3f7;color:var(--muted)" onclick="clearSelection()">✕ إلغاء</button>
    </div>

    <!-- CONTENT -->
    <div id="mainContent"></div>
  </div>
</div>

<!-- ADD/EDIT PRODUCT MODAL -->
<div class="modal-overlay" id="productModal">
  <div class="modal">
    <div class="modal-title" id="modalTitle">إضافة منتج جديد</div>
    <div class="modal-field"><label>القسم</label><select id="mSection"></select></div>
    <div class="modal-field"><label>الفئة</label><input type="text" id="mCategory" placeholder="اسم الفئة" list="catList"><datalist id="catList"></datalist></div>
    <div class="modal-field"><label>اسم الصنف</label><input type="text" id="mName" placeholder="اسم المنتج"></div>
    <div class="modal-field"><label>العدد / التعبئة</label><input type="text" id="mQty" placeholder="مثال: 1000"></div>
    <div class="modal-field"><label>سعر البيع</label><input type="number" id="mPrice" placeholder="السعر بالجنيه"></div>
    <div class="modal-field"><label>الحالة</label>
      <select id="mStatus">
        <option value="متاح">متاح</option>
        <option value="غير متاح">غير متاح</option>
        <option value="قريبا">قريبا</option>
        <option value="بالطلب فقط">بالطلب فقط</option>
      </select>
    </div>
    <div class="modal-actions">
      <button class="btn" style="background:#f0f3f7;color:var(--muted)" onclick="closeModal()">إلغاء</button>
      <button class="btn btn-primary" onclick="saveProduct()">حفظ</button>
    </div>
  </div>
</div>

<!-- TOAST CONTAINER -->
<div class="toast-container" id="toastContainer"></div>

<script>
// ============================================================
// DATA
// ============================================================
const RAW_DATA = [{"section": "الاسترتش", "categories": [{"name": "الاسترتش الغذائي / المنزلي / الصناعي", "items": [{"الصنف": "كينج 30 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "كينج 35 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "كينج 40 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "كينج جامبو 30 سم", "العدد": "1 رول", "الحالة": "متاح"}, {"الصنف": "كينج جامبو 35 سم", "العدد": "1 رول", "الحالة": "متاح"}, {"الصنف": "كينج جامبو 40 سم", "العدد": "1 رول", "الحالة": "متاح"}, {"الصنف": "لورد 30 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "لورد 35 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "لورد 40 سم", "العدد": "2 رول", "الحالة": "متاح"}, {"الصنف": "لورد حامبو 30 سم", "العدد": "رول 1", "الحالة": "متاح"}, {"الصنف": "لورد جامبو 35 سم", "العدد": "رول1", "الحالة": "متاح"}, {"الصنف": "لورد جامبو 40 سم", "العدد": "رول 1", "الحالة": "متاح"}, {"الصنف": "تفاحه جامبو 30سم", "العدد": "1 رول", "الحالة": "متاح"}, {"الصنف": "تفاحه جامبو35سم", "العدد": "رول 1", "الحالة": "متاح"}]}, {"name": "الاسترتش المنزلي", "items": [{"الصنف": "منزلي 450 جرام", "العدد": "20 رول", "الحالة": "غير متاح"}, {"الصنف": "منزلي 650 جرام", "العدد": "20 رول", "الحالة": "غير متاح"}]}, {"name": "الاسترتش الصناعي", "items": [{"الصنف": "قريبا-------", "الحالة": "غير متاح"}, {"الصنف": "قريبا-------", "الحالة": "غير متاح"}, {"الصنف": "قريبا-------", "الحالة": "غير متاح"}]}]}, {"section": "الاكواب الورقية", "categories": [{"name": "اكواب ورقية", "items": [{"الصنف": "كوب 4 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 4 سينا باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 4 فايف ستار", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 4 تراي باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 6.5 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب6.5 سينا باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 6.5  فايف ستار", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 6.5 تراي باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 7 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 7 سينا باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 7 فايف ستار", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 7 تراي باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 7 اوزون", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 8 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 8 سينا باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 8 فايف ستار", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 8 تراي باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 8 اوزون", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 9 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 9 سينا باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 9 تراي باك", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 9 اوزون", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 12 البدايه", "العدد": "1000", "الحالة": "متاح"}, {"الصنف": "كوب 12 فايف ستار", "العدد": "1000", "الحالة": "متاح"}]}]}, {"section": "الشوربة", "categories": [{"name": "عبوات الشوربة / غطاء", "items": [{"الصنف": "شوربه 390 (12 اونز ) الروان", "العدد": "1000", "سعر البيع": "900", "الحالة": "متاح"}, {"الصنف": "شوربه 520 (16 اونز ) الروان", "العدد": "1000", "سعر البيع": "970", "الحالة": "متاح"}, {"الصنف": "شوربه 15 اونز", "العدد": "600", "سعر البيع": "940", "الحالة": "متاح"}, {"الصنف": "شوربه 20 اونز (500 مللي)", "العدد": "600", "سعر البيع": "1000", "الحالة": "متاح"}, {"الصنف": "شوربه 25 اونز", "العدد": "600", "سعر البيع": "1100", "الحالة": "متاح"}, {"الصنف": "شوربه 30 اونز (750 مللي)", "العدد": "600", "سعر البيع": "1150", "الحالة": "متاح"}, {"الصنف": "علبه 36 اونز (1100 مللي)", "العدد": "600", "سعر البيع": "1400", "الحالة": "متاح"}, {"الصنف": "شوربه 40 اونز", "العدد": "300", "سعر البيع": "980", "الحالة": "متاح"}, {"الصنف": "غطاء مقاس 15/20/25/30", "العدد": "600", "سعر البيع": "685", "الحالة": "متاح"}, {"الصنف": "غطاء مقاس 390", "العدد": "1000", "سعر البيع": "675", "الحالة": "متاح"}, {"الصنف": "غطاء مقاس 520", "العدد": "1000", "سعر البيع": "695", "الحالة": "متاح"}, {"الصنف": "غطاء مقاس 36", "العدد": "600", "سعر البيع": "860", "الحالة": "متاح"}, {"الصنف": "غطاء مقاس 40", "العدد": "300", "سعر البيع": "695", "الحالة": "متاح"}]}]}, {"section": "المعالق والشوك", "categories": [{"name": "معالق", "items": [{"الصنف": "معلقة تركي ابيض كرنو", "العدد": "3000", "سعر البيع": "915", "الحالة": "متاح"}, {"الصنف": "معلقة تركي شفاف كرنو", "العدد": "3000", "سعر البيع": "915", "الحالة": "متاح"}, {"الصنف": "معلقه تركي الوان كرنو", "العدد": "3000", "سعر البيع": "915", "الحالة": "بالطلب فقط"}, {"الصنف": "معلقه حلو تركي الوان", "العدد": "6000", "سعر البيع": "1050", "الحالة": "بالطلب فقط"}, {"الصنف": "معلقه حلو تركي ابيض", "العدد": "6000", "سعر البيع": "1050", "الحالة": "متاح"}, {"الصنف": "معلقه حلو تركي شفاف", "العدد": "6000", "سعر البيع": "1050", "الحالة": "متاح"}, {"الصنف": "معلقه حلو تصدير ابيض", "العدد": "3000", "سعر البيع": "425", "الحالة": "متاح"}, {"الصنف": "معلقه حلو تصدير شفاف", "العدد": "3000", "سعر البيع": "425", "الحالة": "متاح"}, {"الصنف": "معلقه اللوتس ابيض / شفاف", "العدد": "3000", "سعر البيع": "1025", "الحالة": "متاح"}, {"الصنف": "معلقه الماني ابيض / اسود /شفاف", "العدد": "3000", "سعر البيع": "1435", "الحالة": "متاح"}, {"الصنف": "معلقه ايطالي", "العدد": "3000", "سعر البيع": "1545", "الحالة": "متاح"}, {"الصنف": "معلقه سياحي PS  ابيض /اسود", "العدد": "1000", "سعر البيع": "740", "الحالة": "متاح"}, {"الصنف": "حلو سياحي PS ابيض / اسود", "العدد": "1000", "سعر البيع": "640", "الحالة": "متاح"}, {"الصنف": "معلقه سياحي لوتس ابيض/اسود", "العدد": "1000", "سعر البيع": "585", "الحالة": "متاح"}, {"الصنف": "معلقه سياحي PP  ابيض/ اسود", "العدد": "1000", "سعر البيع": "590", "الحالة": "متاح"}, {"الصنف": "ايس جاروف الوان", "العدد": "10ك", "سعر البيع": "1050", "الحالة": "بالطلب فقط"}, {"الصنف": "ايس جاروف شفاف", "العدد": "6000", "سعر البيع": "1165", "الحالة": "بالطلب فقط"}, {"الصنف": "باسكن الوان بالكيلو", "العدد": "10ك", "سعر البيع": "1050", "الحالة": "متاح"}, {"الصنف": "باسكن شفاف", "العدد": "6000", "سعر البيع": "1080", "الحالة": "متاح"}, {"الصنف": "ايس كريم عصفورة الوان", "العدد": "10ك", "سعر البيع": "1050", "الحالة": "بالطلب فقط"}, {"الصنف": "ايس كريم عصفورة شفاف", "العدد": "6000", "سعر البيع": "650", "الحالة": "بالطلب فقط"}, {"الصنف": "معلقه كنتاكي", "العدد": "3000", "سعر البيع": "970", "الحالة": "متاح"}]}, {"name": "شوك", "items": [{"الصنف": "شوكه تركي ابيض / شفاف", "العدد": "3000", "سعر البيع": "835", "الحالة": "متاح"}, {"الصنف": "شوكه تركي الوان", "العدد": "3000", "سعر البيع": "835", "الحالة": "بالطلب فقط"}, {"الصنف": "شوكه الماني ابيض / شفاف", "العدد": "3000", "سعر البيع": "1300", "الحالة": "بالطلب فقط"}, {"الصنف": "شوكه ايطالي", "العدد": "3000", "سعر البيع": "1135", "الحالة": "بالطلب فقط"}, {"الصنف": "شوكه سياحي PS  ابيض / اسود", "العدد": "1000", "سعر البيع": "640", "الحالة": "متاح"}, {"الصنف": "شوكه سياحي لوتس ابيض / اسود", "العدد": "1000", "سعر البيع": "530", "الحالة": "متاح"}, {"الصنف": "شوكه سياحيي PP ابيض / اسود", "العدد": "1000", "سعر البيع": "500", "الحالة": "متاح"}]}, {"name": "سكينة", "items": [{"الصنف": "سكينه تركي بيض / شفاف", "العدد": "3000", "سعر البيع": "835", "الحالة": "متاح"}, {"الصنف": "سكينه سياحي PP ابيض / اسود", "العدد": "1000", "سعر البيع": "565", "الحالة": "متاح"}, {"الصنف": "سكينه سياحي PS  ابيض / اسود", "العدد": "1000", "سعر البيع": "695", "الحالة": "متاح"}, {"الصنف": "سكينه سياحي لوتس ابيض / اسود", "العدد": "1000", "سعر البيع": "530", "الحالة": "متاح"}]}]}, {"section": "تيك اووي", "categories": [{"name": "تيك اووي", "items": [{"الصنف": "كوفير 4*1", "العدد": "1000", "سعر البيع": "1000", "الحالة": "متاح"}, {"الصنف": "كوفير 1/6", "العدد": "1000", "سعر البيع": "1120", "الحالة": "متاح"}, {"الصنف": "كوفير 4*1 سياحي", "العدد": "1000", "سعر البيع": "1270", "الحالة": "متاح"}, {"الصنف": "كوفير 6*1 سياحي", "العدد": "1000", "سعر البيع": "1500", "الحالة": "متاح"}, {"الصنف": "علبه فشار", "العدد": "1000", "سعر البيع": "220", "الحالة": "متاح"}, {"الصنف": "حامل اكوب 2 عين", "العدد": "1000", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "حامل اكواب 4 عين", "العدد": "1000", "سعر البيع": "325", "الحالة": "متاح"}, {"الصنف": "كوستر", "العدد": "2000", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "جردل تشيكن", "العدد": "2500", "سعر البيع": "700", "الحالة": "متاح"}, {"الصنف": "جونتي طبي", "العدد": "2500", "سعر البيع": "1000", "الحالة": "متاح"}, {"الصنف": "جونتي بلاستيك ثقيل", "العدد": "2500", "سعر البيع": "550", "الحالة": "متاح"}, {"الصنف": "جونتي بلاستيك خفيف", "العدد": "1000", "سعر البيع": "140", "الحالة": "متاح"}, {"الصنف": "استيلر خشب", "العدد": "1000", "سعر البيع": "275", "الحالة": "متاح"}, {"الصنف": "مناديل فوكس", "العدد": "1000", "سعر البيع": "400", "الحالة": "متاح"}, {"الصنف": "مناديل حمام", "العدد": "1000", "سعر البيع": "1000", "الحالة": "متاح"}, {"الصنف": "مناديل سحب", "العدد": "800", "سعر البيع": "850", "الحالة": "متاح"}, {"الصنف": "مناديل سفره", "العدد": "150", "سعر البيع": "950", "الحالة": "متاح"}, {"الصنف": "مناديل مطبخ", "العدد": "300", "سعر البيع": "100", "الحالة": "متاح"}, {"الصنف": "رول مقرش 1ك", "العدد": "100", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "رول مفرش 1/2ك", "العدد": "100", "سعر البيع": "300", "الحالة": "متاح"}, {"الصنف": "رول ورق زبده", "العدد": "20", "سعر البيع": "350", "الحالة": "متاح"}, {"الصنف": "باكت ورق زبده", "العدد": "2000", "سعر البيع": "410", "الحالة": "متاح"}, {"الصنف": "خله اسنان عاديه (عدد 1000)", "العدد": "2000", "سعر البيع": "260", "الحالة": "متاح"}, {"الصنف": "خله اسنان مغلفه", "العدد": "1000", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "اكياس حراري 2/3/4/5", "العدد": "100", "سعر البيع": "400", "الحالة": "متاح"}, {"الصنف": "اكياس ربع ك", "العدد": "1ك", "سعر البيع": "380", "الحالة": "متاح"}, {"الصنف": "اكياس نصف ك", "العدد": "1ك", "سعر البيع": "195", "الحالة": "متاح"}, {"الصنف": "اكياس ك", "العدد": "1ك", "سعر البيع": "235", "الحالة": "متاح"}, {"الصنف": "اكياس 2ك", "العدد": "1ك", "سعر البيع": "290", "الحالة": "متاح"}, {"الصنف": "شنط  زيرو ابيض/اسود", "العدد": "1ك", "سعر البيع": "350", "الحالة": "متاح"}, {"الصنف": "شنط 30  ابيض /اسود", "العدد": "1ك", "سعر البيع": "200", "الحالة": "متاح"}, {"الصنف": "شنط 40  ابيض اسود", "العدد": "1ك", "سعر البيع": "825", "الحالة": "متاح"}, {"الصنف": "شنط وسط ابيض /اسود", "العدد": "1ك", "سعر البيع": "700", "الحالة": "متاح"}, {"الصنف": "شنط 35*60 ابيض/اسود", "العدد": "1ك", "سعر البيع": "400", "الحالة": "متاح"}, {"الصنف": "شنط زيرو شفاف", "العدد": "1ك", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "شنط 30 شفاف", "العدد": "1ك", "سعر البيع": "340", "الحالة": "متاح"}, {"الصنف": "شتط 40 شفاف", "العدد": "1ك", "سعر البيع": "165", "الحالة": "متاح"}, {"الصنف": "شنط وسط شفاف", "العدد": "1ك", "سعر البيع": "310", "الحالة": "متاح"}, {"الصنف": "شنط 35*60 شفاف", "العدد": "1ك", "سعر البيع": "355", "الحالة": "متاح"}, {"الصنف": "زباله صغير اسود /ابيض /ازرق", "العدد": "1ك", "سعر البيع": "295", "الحالة": "متاح"}, {"الصنف": "زباله وسط ابيض /اسود /ازارق", "العدد": "1ك", "سعر البيع": "135", "الحالة": "متاح"}, {"الصنف": "زباله كبير ابيض /اسود /ازرق", "العدد": "1ك", "سعر البيع": "155", "الحالة": "متاح"}, {"الصنف": "زباله جامبو اسود / ابيض", "العدد": "1ك", "سعر البيع": "178", "الحالة": "متاح"}, {"الصنف": "باكت بطاطس", "العدد": "1000", "سعر البيع": "275", "الحالة": "متاح"}, {"الصنف": "اوفرهيد", "العدد": "1000", "سعر البيع": "325", "الحالة": "متاح"}, {"الصنف": "كريب كرافت كبير", "العدد": "1000", "سعر البيع": "280", "الحالة": "متاح"}, {"الصنف": "كريب كرافت صغير", "العدد": "1000", "سعر البيع": "180", "الحالة": "متاح"}, {"الصنف": "كريب كبير مسلفن كيس", "العدد": "1000", "سعر البيع": "380", "الحالة": "متاح"}, {"الصنف": "كريب كبير مسلفن كرتونه", "العدد": "1000", "سعر البيع": "410", "الحالة": "متاح"}, {"الصنف": "ايس كريم 1/2 بولة", "العدد": "1000", "سعر البيع": "320", "الحالة": "متاح"}, {"الصنف": "ايس كريم 1 بولة", "العدد": "1000", "سعر البيع": "220", "الحالة": "متاح"}, {"الصنف": "ايس كريم 2 بولة", "العدد": "1000", "سعر البيع": "600", "الحالة": "متاح"}, {"الصنف": "سكر باكت", "العدد": "10ك", "سعر البيع": "700", "الحالة": "متاح"}, {"الصنف": "سكر بني", "العدد": "10ك", "سعر البيع": "35", "الحالة": "متاح"}, {"الصنف": "مناديل معطر", "العدد": "1000", "سعر البيع": "100", "الحالة": "متاح"}]}]}, {"section": "الطباق الألومنيوم", "categories": [{"name": "مصنع تراي باك", "items": [{"الصنف": "اطبق 630", "العدد": "1000", "سعر البيع": "1720", "الحالة": "قريبا"}, {"الصنف": "طبق 685", "العدد": "1000", "سعر البيع": "2095", "الحالة": "قريبا"}, {"الصنف": "طبق 685 ايكو", "العدد": "1000", "سعر البيع": "1960", "الحالة": "قريبا"}, {"الصنف": "طبق 824", "العدد": "600", "سعر البيع": "1975", "الحالة": "قريبا"}, {"الصنف": "طبق 1135", "العدد": "600", "سعر البيع": "2495", "الحالة": "قريبا"}, {"الصنف": "طبق 1850", "العدد": "300", "سعر البيع": "2090", "الحالة": "قريبا"}, {"الصنف": "طبق 1980", "العدد": "300", "سعر البيع": "2150", "الحالة": "قريبا"}, {"الصنف": "طبق 3587", "العدد": "200", "سعر البيع": "2125", "الحالة": "قريبا"}]}, {"name": "مصنع الروان", "items": [{"الصنف": "طبق 630", "العدد": "100", "سعر البيع": "1730", "الحالة": "متاح"}, {"الصنف": "طبق 685", "العدد": "1000", "سعر البيع": "1930", "الحالة": "متاح"}, {"الصنف": "طبق 824", "العدد": "600", "سعر البيع": "1835", "الحالة": "متاح"}, {"الصنف": "طبق 1035", "العدد": "600", "سعر البيع": "2260", "الحالة": "متاح"}, {"الصنف": "طبق 300/44", "العدد": "1000", "سعر البيع": "1150", "الحالة": "متاح"}, {"الصنف": "طبق 300/45", "العدد": "1000", "سعر البيع": "1250", "الحالة": "متاح"}, {"الصنف": "طبق 1850", "العدد": "300", "سعر البيع": "1935", "الحالة": "متاح"}, {"الصنف": "طبق 3587", "العدد": "200", "سعر البيع": "1900", "الحالة": "متاح"}, {"الصنف": "طبق 3241", "العدد": "400", "سعر البيع": "2560", "الحالة": "متاح"}]}, {"name": "مصنع مميزون", "items": [{"الصنف": "طبق 130", "العدد": "3000", "سعر البيع": "2750", "الحالة": "متاح"}, {"الصنف": "طبق 190", "العدد": "1000", "سعر البيع": "1035", "الحالة": "متاح"}, {"الصنف": "طبق 230", "العدد": "1000", "سعر البيع": "1190", "الحالة": "متاح"}, {"الصنف": "طبق 250", "العدد": "1000", "سعر البيع": "1210", "الحالة": "متاح"}, {"الصنف": "طبق 300/44", "العدد": "1000", "سعر البيع": "1135", "الحالة": "متاح"}, {"الصنف": "طبق 300/45", "العدد": "1000", "سعر البيع": "1330", "الحالة": "متاح"}, {"الصنف": "طبق 420", "العدد": "1000", "سعر البيع": "1760", "الحالة": "متاح"}, {"الصنف": "طبق 600", "العدد": "600", "سعر البيع": "1385", "الحالة": "متاح"}, {"الصنف": "طبق 630", "العدد": "1000", "سعر البيع": "1800", "الحالة": "متاح"}, {"الصنف": "طبق 670", "العدد": "500", "سعر البيع": "1320", "الحالة": "متاح"}, {"الصنف": "طبق 685", "العدد": "1000", "سعر البيع": "1955", "الحالة": "متاح"}, {"الصنف": "طبق مستطيل 3عين 800", "العدد": "600", "سعر البيع": "2835", "الحالة": "متاح"}, {"الصنف": "طبق 824", "العدد": "600", "سعر البيع": "1975", "الحالة": "متاح"}, {"الصنف": "طبق 860", "العدد": "600", "سعر البيع": "2345", "الحالة": "متاح"}, {"الصنف": "طبق 1060", "العدد": "600", "سعر البيع": "2590", "الحالة": "متاح"}, {"الصنف": "طبق 1135", "العدد": "600", "سعر البيع": "2435", "الحالة": "متاح"}, {"الصنف": "طبق 1850", "العدد": "300", "سعر البيع": "2065", "الحالة": "متاح"}, {"الصنف": "طبق 1980", "العدد": "300", "سعر البيع": "2135", "الحالة": "متاح"}, {"الصنف": "طبق2400", "العدد": "200", "سعر البيع": "1880", "الحالة": "متاح"}, {"الصنف": "طبق 3241", "العدد": "400", "سعر البيع": "2965", "الحالة": "متاح"}, {"الصنف": "طبق 3587", "العدد": "200", "سعر البيع": "2115", "الحالة": "متاح"}, {"الصنف": "طبق 5400", "العدد": "810", "سعر البيع": "25", "الحالة": "متاح"}, {"الصنف": "طبق 6130", "العدد": "940", "سعر البيع": "25", "الحالة": "متاح"}, {"الصنف": "طبق 7550", "العدد": "705", "سعر البيع": "200", "الحالة": "متاح"}, {"الصنف": "طبق 7586", "العدد": "1035", "سعر البيع": "100", "الحالة": "متاح"}, {"الصنف": "طبق 75180", "العدد": "1375", "سعر البيع": "100", "الحالة": "متاح"}, {"الصنف": "طبق 75220", "العدد": "50", "سعر البيع": "1690", "الحالة": "متاح"}, {"الصنف": "طبق 1060", "العدد": "600", "سعر البيع": "2590", "الحالة": "متاح"}, {"الصنف": "حله & وغطاء 2000", "العدد": "25", "سعر البيع": "655", "الحالة": "متاح"}]}]}, {"section": "غطاء اطباق واكواب", "categories": [{"name": "غطاء اطباق / اكواب / عبوات", "items": [{"الصنف": "غطاء 4 اونز كرتون", "العدد": "1000", "سعر البيع": "210", "الحالة": "متاح"}, {"الصنف": "غطاء 8 اونز كرتون", "العدد": "1000", "سعر البيع": "230", "الحالة": "متاح"}, {"الصنف": "غطاء 12 اونز كرتون", "العدد": "1000", "سعر البيع": "250", "الحالة": "متاح"}, {"الصنف": "غطاء 300", "العدد": "1000", "سعر البيع": "150", "الحالة": "متاح"}, {"الصنف": "غطاء 420", "العدد": "1000", "سعر البيع": "140", "الحالة": "متاح"}, {"الصنف": "غطاء 600", "العدد": "600", "سعر البيع": "145", "الحالة": "متاح"}, {"الصنف": "غطاء 670", "العدد": "1000", "سعر البيع": "150", "الحالة": "متاح"}, {"الصنف": "غطاء 824", "العدد": "600", "سعر البيع": "165", "الحالة": "متاح"}, {"الصنف": "غطاء 860", "العدد": "600", "سعر البيع": "150", "الحالة": "متاح"}, {"الصنف": "غطاء 1035", "العدد": "600", "سعر البيع": "170", "الحالة": "متاح"}, {"الصنف": "غطاء 1060", "العدد": "600", "سعر البيع": "155", "الحالة": "متاح"}, {"الصنف": "غطاء 1425", "العدد": "300", "سعر البيع": "180", "الحالة": "متاح"}, {"الصنف": "غطاء 1635", "العدد": "500", "سعر البيع": "160", "الحالة": "متاح"}, {"الصنف": "غطاء 1850", "العدد": "300", "سعر البيع": "135", "الحالة": "متاح"}, {"الصنف": "غطاء 1980", "العدد": "300", "سعر البيع": "175", "الحالة": "متاح"}, {"الصنف": "غطاء 2400/3587", "العدد": "200", "سعر البيع": "145", "الحالة": "متاح"}, {"الصنف": "غطاء 3241", "العدد": "400", "سعر البيع": "175", "الحالة": "متاح"}, {"الصنف": "غطاء كوستا الشمس", "العدد": "1000", "سعر البيع": "330", "الحالة": "متاح"}]}]}, {"section": "الفويل والفوم", "categories": [{"name": "الفويل", "items": [{"الصنف": "3 متر", "العدد": "20", "سعر البيع": "195", "الحالة": "متاح"}, {"الصنف": "3 متر فعلي", "العدد": "20", "سعر البيع": "قريبا", "الحالة": "متاح"}, {"الصنف": "5 متر", "العدد": "20", "سعر البيع": "265", "الحالة": "متاح"}, {"الصنف": "5 متر فعلي", "العدد": "20", "سعر البيع": "360", "الحالة": "متاح"}, {"الصنف": "10 متر", "العدد": "20", "سعر البيع": "355", "الحالة": "متاح"}, {"الصنف": "10 متر فعلي", "العدد": "20", "سعر البيع": "600", "الحالة": "متاح"}, {"الصنف": "20 متر", "العدد": "20", "سعر البيع": "710", "الحالة": "متاح"}, {"الصنف": "20 متر فعلي", "العدد": "20", "سعر البيع": "1085", "الحالة": "متاح"}]}, {"name": "الفوم (مصنع كرنو)", "items": [{"الصنف": "فوم ك كرنو", "العدد": "500", "سعر البيع": "190", "الحالة": "متاح"}, {"الصنف": "فوم 1/2 كرنو", "العدد": "500", "سعر البيع": "280", "الحالة": "متاح"}, {"الصنف": "فوم 1/4 كرنو", "العدد": "500", "سعر البيع": "355", "الحالة": "متاح"}, {"الصنف": "فوم 1/8 كرنو", "العدد": "1000", "سعر البيع": "560", "الحالة": "متاح"}, {"الصنف": "فوم الوان كرنو", "العدد": "500", "سعر البيع": "140", "الحالة": "متاح"}, {"الصنف": "فوم مقسم كرنو", "الحالة": "غير متاح"}, {"الصنف": "فوم 3/4 كرنو", "الحالة": "غير متاح"}]}]}];

// ============================================================
// STATE
// ============================================================
let DATA = JSON.parse(JSON.stringify(RAW_DATA));
let originalData = JSON.parse(JSON.stringify(RAW_DATA));
let currentSection = 0;
let changedCells = new Set();
let selectedItems = new Set();
let editingProduct = null;

// Helper: get price field from item
function getPriceField(item) {
  return Object.keys(item).find(k => k.includes('سعر') || k === 'السعر') || null;
}

function getQtyField(item) {
  return Object.keys(item).find(k => ['العدد','التعبئة','محتوى الكرتونة'].includes(k)) || null;
}

// ============================================================
// STATS
// ============================================================
function updateStats() {
  let total=0, avail=0, unavail=0, noPrice=0;
  DATA.forEach(sec => sec.categories.forEach(cat => cat.items.forEach(item => {
    total++;
    const st = item['الحالة'] || '';
    if(st.includes('متاح') && !st.includes('غير')) avail++;
    else unavail++;
    const pf = getPriceField(item);
    if(!pf || !item[pf] || item[pf]==='قريبا' || item[pf]==='-') noPrice++;
  })));
  document.getElementById('statTotal').textContent = total;
  document.getElementById('statAvail').textContent = avail;
  document.getElementById('statUnavail').textContent = unavail;
  document.getElementById('statNoPrice').textContent = noPrice;
}

// ============================================================
// SIDEBAR
// ============================================================
function buildSidebar() {
  const container = document.getElementById('sidebarSections');
  container.innerHTML = '';
  document.getElementById('totalSections').textContent = DATA.length;
  DATA.forEach((sec, idx) => {
    const count = sec.categories.reduce((a,c) => a+c.items.length, 0);
    const el = document.createElement('div');
    el.className = 'section-item' + (idx===currentSection?' active':'');
    el.innerHTML = `${sec.section}<span class="badge-count">${count}</span>`;
    el.onclick = () => { currentSection=idx; buildSidebar(); renderMain(); clearSelection(); };
    container.appendChild(el);
  });
}

// ============================================================
// MAIN RENDER
// ============================================================
function renderMain(searchQ) {
  const container = document.getElementById('mainContent');
  if(!searchQ) searchQ='';
  const sec = DATA[currentSection];
  
  let html = `<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:8px">
    <div>
      <div style="font-size:18px;font-weight:700;color:var(--dark)">${sec.section}</div>
      <div style="font-size:12px;color:var(--muted);margin-top:2px">${sec.categories.reduce((a,c)=>a+c.items.length,0)} صنف في ${sec.categories.length} فئة</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <button class="btn btn-sm" style="background:#f0f3f7;color:var(--muted)" onclick="openAddProduct()">+ إضافة صنف</button>
      <button class="btn btn-primary btn-sm" onclick="bulkSelectAll()">☑ تحديد الكل</button>
    </div>
  </div>`;

  sec.categories.forEach((cat, ci) => {
    let items = cat.items;
    if(searchQ) {
      items = items.filter(it => Object.values(it).some(v => String(v).toLowerCase().includes(searchQ.toLowerCase())));
      if(!items.length) return;
    }

    html += `<div class="table-wrap">
      <div class="table-header">
        <div class="table-title">${cat.name}</div>
        <button class="btn btn-sm" style="background:#f0f3f7;color:var(--muted);font-size:11px" onclick="addItemToCategory(${ci})">+ صنف</button>
      </div>
      <table>
        <thead><tr>
          <th style="width:30px"><input type="checkbox" onchange="toggleCategorySelect(${ci},this.checked)"></th>
          <th>الصنف</th>
          <th>العدد/التعبئة</th>
          <th>سعر البيع</th>
          <th>الحالة</th>
          <th style="width:60px">حذف</th>
        </tr></thead>
        <tbody>`;
    
    items.forEach((item, ii) => {
      const realIdx = cat.items.indexOf(item);
      const pf = getPriceField(item);
      const qf = getQtyField(item);
      const itemKey = `${currentSection}-${ci}-${realIdx}`;
      const isSelected = selectedItems.has(itemKey);
      const isChanged = changedCells.has(itemKey);
      const priceVal = pf ? (item[pf]||'') : '';
      const qtyVal = qf ? (item[qf]||'') : '';
      const status = item['الحالة']||'';
      
      let badgeCls = 'badge';
      if(status.includes('غير')) badgeCls += ' badge-غير';
      else if(status.includes('قريب')) badgeCls += ' badge-قريبا';
      else if(status.includes('بالطلب')) badgeCls += ' badge-بالطلب';
      else if(status.includes('متاح')) badgeCls += ' badge-متاح';

      let nameDisplay = item['الصنف']||'-';
      if(searchQ) nameDisplay = nameDisplay.replace(new RegExp(`(${searchQ})`,'gi'),'<mark>$1</mark>');

      html += `<tr style="${isSelected?'background:#f0f7ff':''}">
        <td><input type="checkbox" ${isSelected?'checked':''} onchange="toggleItemSelect('${itemKey}',this.checked)"></td>
        <td style="font-weight:600;max-width:180px">${nameDisplay}${isChanged?'<span class="change-dot" style="margin-right:4px"></span>':''}</td>
        <td style="color:var(--muted)">${qtyVal}</td>
        <td class="price-cell">
          <input type="number" class="price-input ${isChanged?'changed':''}" 
            value="${priceVal!=='قريبا'?priceVal:''}" 
            placeholder="${priceVal==='قريبا'?'قريباً':''}"
            data-key="${itemKey}" data-pf="${pf||''}"
            onchange="onPriceChange(this,'${itemKey}','${pf||''}')"
            oninput="onPriceChange(this,'${itemKey}','${pf||''}')">
        </td>
        <td>
          <select class="status-select ${badgeCls}" onchange="onStatusChange(this,'${itemKey}')">
            <option ${status==='متاح'?'selected':''}>متاح</option>
            <option ${status.includes('غير')?'selected':''}>غير متاح</option>
            <option ${status.includes('قريب')?'selected':''}>قريبا</option>
            <option ${status.includes('بالطلب')?'selected':''}>بالطلب فقط</option>
          </select>
        </td>
        <td><button onclick="deleteItem(${ci},${realIdx})" style="background:none;border:none;color:var(--red);cursor:pointer;font-size:14px;padding:4px 8px">✕</button></td>
      </tr>`;
    });

    html += `</tbody></table></div>`;
  });

  if(!html.includes('<tbody>')) {
    html += `<div class="empty">لا توجد نتائج للبحث عن "${searchQ}"</div>`;
  }

  container.innerHTML = html;
}

// ============================================================
// PRICE CHANGE
// ============================================================
function onPriceChange(input, key, pf) {
  const parts = key.split('-').map(Number);
  const [si, ci, ii] = parts;
  if(pf) {
    DATA[si].categories[ci].items[ii][pf] = input.value;
  } else {
    const priceFields = ['سعر البيع','سعر الكرتونة','السعر'];
    for(const f of priceFields) {
      if(DATA[si].categories[ci].items[ii].hasOwnProperty(f)) {
        DATA[si].categories[ci].items[ii][f] = input.value;
        break;
      }
    }
  }
  changedCells.add(key);
  input.className = 'price-input changed';
  updateChangesIndicator();
}

function onStatusChange(select, key) {
  const parts = key.split('-').map(Number);
  DATA[parts[0]].categories[parts[1]].items[parts[2]]['الحالة'] = select.value;
  changedCells.add(key);
  updateChangesIndicator();
  updateStats();
}

function updateChangesIndicator() {
  const ind = document.getElementById('changesIndicator');
  const cnt = document.getElementById('changesCount');
  if(changedCells.size > 0) {
    ind.style.display = 'flex';
    cnt.textContent = changedCells.size;
  } else {
    ind.style.display = 'none';
  }
}

// ============================================================
// SAVE / RESET
// ============================================================
function saveAllChanges() {
  originalData = JSON.parse(JSON.stringify(DATA));
  changedCells.clear();
  updateChangesIndicator();
  // Mark all inputs as saved
  document.querySelectorAll('.price-input.changed').forEach(el => {
    el.className = 'price-input saved';
    setTimeout(() => el.className = 'price-input', 2000);
  });
  showToast('✓ تم حفظ جميع التعديلات', 'success');
  updateStats();
}

function resetChanges() {
  if(!changedCells.size) return;
  DATA = JSON.parse(JSON.stringify(originalData));
  changedCells.clear();
  updateChangesIndicator();
  renderMain();
  showToast('↺ تم التراجع عن جميع التعديلات', 'warning');
}

// ============================================================
// BULK ACTIONS
// ============================================================
function toggleItemSelect(key, checked) {
  if(checked) selectedItems.add(key); else selectedItems.delete(key);
  updateBulkBar();
}

function toggleCategorySelect(ci, checked) {
  const sec = DATA[currentSection];
  sec.categories[ci].items.forEach((_, ii) => {
    const key = `${currentSection}-${ci}-${ii}`;
    if(checked) selectedItems.add(key); else selectedItems.delete(key);
  });
  updateBulkBar();
  renderMain();
}

function bulkSelectAll() {
  const sec = DATA[currentSection];
  sec.categories.forEach((cat,ci) => cat.items.forEach((_,ii) => selectedItems.add(`${currentSection}-${ci}-${ii}`)));
  updateBulkBar();
  renderMain();
}

function clearSelection() {
  selectedItems.clear();
  updateBulkBar();
  renderMain();
}

function updateBulkBar() {
  const bar = document.getElementById('bulkBar');
  const cnt = document.getElementById('bulkCount');
  if(selectedItems.size > 0) { bar.classList.add('show'); cnt.textContent = `${selectedItems.size} منتج محدد`; }
  else { bar.classList.remove('show'); }
}

function applyBulkChange(dir) {
  const pctInput = document.getElementById('bulkPct');
  const pct = parseFloat(pctInput.value);
  if(!pct || pct<=0) { showToast('أدخل نسبة صحيحة', 'warning'); return; }
  
  selectedItems.forEach(key => {
    const [si,ci,ii] = key.split('-').map(Number);
    const item = DATA[si].categories[ci].items[ii];
    const pf = getPriceField(item);
    if(!pf) return;
    const oldPrice = parseFloat(item[pf]);
    if(isNaN(oldPrice)) return;
    const newPrice = Math.round(oldPrice * (1 + dir * pct/100));
    item[pf] = String(newPrice);
    changedCells.add(key);
  });
  
  updateChangesIndicator();
  updateStats();
  renderMain();
  showToast(`✓ تم ${dir>0?'زيادة':'خفض'} ${selectedItems.size} منتج بنسبة ${pct}%`, 'success');
  clearSelection();
  pctInput.value='';
}

// ============================================================
// DELETE
// ============================================================
function deleteItem(ci, ii) {
  if(!confirm('حذف هذا الصنف؟')) return;
  DATA[currentSection].categories[ci].items.splice(ii,1);
  updateStats(); buildSidebar(); renderMain();
  showToast('تم حذف الصنف', 'warning');
}

// ============================================================
// ADD / EDIT PRODUCT
// ============================================================
function openAddProduct() {
  editingProduct = null;
  document.getElementById('modalTitle').textContent = 'إضافة صنف جديد';
  document.getElementById('mName').value = '';
  document.getElementById('mPrice').value = '';
  document.getElementById('mQty').value = '';
  document.getElementById('mStatus').value = 'متاح';
  
  const secSel = document.getElementById('mSection');
  secSel.innerHTML = '';
  DATA.forEach((s,i) => { const o=document.createElement('option'); o.value=i; o.textContent=s.section; if(i===currentSection)o.selected=true; secSel.appendChild(o); });
  
  updateCatList();
  secSel.onchange = updateCatList;
  
  document.getElementById('productModal').classList.add('show');
}

function addItemToCategory(ci) {
  openAddProduct();
  setTimeout(() => {
    const sec = DATA[currentSection];
    document.getElementById('mCategory').value = sec.categories[ci]?.name || '';
  }, 50);
}

function updateCatList() {
  const si = parseInt(document.getElementById('mSection').value);
  const dl = document.getElementById('catList');
  dl.innerHTML = '';
  DATA[si].categories.forEach(c => { const o=document.createElement('option'); o.value=c.name; dl.appendChild(o); });
}

function saveProduct() {
  const si = parseInt(document.getElementById('mSection').value);
  const catName = document.getElementById('mCategory').value.trim();
  const name = document.getElementById('mName').value.trim();
  const price = document.getElementById('mPrice').value.trim();
  const qty = document.getElementById('mQty').value.trim();
  const status = document.getElementById('mStatus').value;
  
  if(!name) { showToast('أدخل اسم الصنف', 'warning'); return; }
  
  let cat = DATA[si].categories.find(c => c.name === catName);
  if(!cat) { cat = {name: catName, items:[]}; DATA[si].categories.push(cat); }
  
  cat.items.push({'الصنف':name,'العدد':qty,'سعر البيع':price,'الحالة':status});
  closeModal();
  currentSection = si;
  updateStats(); buildSidebar(); renderMain();
  showToast('✓ تمت إضافة الصنف', 'success');
}

function closeModal() { document.getElementById('productModal').classList.remove('show'); }

// ============================================================
// SEARCH
// ============================================================
function doGlobalSearch(q) {
  if(!q) { renderMain(); return; }
  renderMain(q);
}

// ============================================================
// EXPORT HTML
// ============================================================
function exportHTML() {
  showToast('جاري تجهيز ملف الأسعار...', 'info');
  
  const exportData = JSON.stringify(DATA);
  
  // We'll embed the current DATA into the original template
  const priceListHTML = generatePriceListHTML(exportData);
  
  const blob = new Blob([priceListHTML], {type:'text/html;charset=utf-8'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `rayan-pack-pricelist-${new Date().toISOString().split('T')[0]}.html`;
  a.click();
  URL.revokeObjectURL(a.href);
  showToast('✓ تم تصدير قائمة الأسعار بنجاح!', 'success');
}

function generatePriceListHTML(dataJson) {
  return `<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ريان باك - قائمة الأسعار</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  :root{--blue:#2E75B6;--green:#1F9E6E;--light-blue:#EBF3FB;--dark:#1F3864;--white:#fff;--gray:#f5f7fa;--border:#d0dce8;--text:#222;--muted:#666}
  body{font-family:'Cairo',sans-serif;background:var(--gray);color:var(--text);min-height:100vh}
  .header{background:var(--dark);padding:18px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:sticky;top:0;z-index:100;box-shadow:0 2px 12px rgba(0,0,0,0.18)}
  .header-logo{color:white;font-size:20px;font-weight:900}.header-logo span{color:#4FC3F7}
  .search-wrap{flex:1;max-width:480px;position:relative}
  .search-wrap svg{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#4FC3F7;pointer-events:none}
  #searchInput{width:100%;padding:11px 44px 11px 16px;border:2px solid rgba(255,255,255,.15);border-radius:10px;background:rgba(255,255,255,.12);color:white;font-family:'Cairo',sans-serif;font-size:15px;outline:none;transition:border .2s,background .2s}
  #searchInput::placeholder{color:rgba(255,255,255,.5)}#searchInput:focus{border-color:#4FC3F7;background:rgba(255,255,255,.18)}
  #searchCount{color:rgba(255,255,255,.6);font-size:13px;white-space:nowrap}
  .contact-bar{background:var(--blue);padding:10px 20px;display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap}
  .contact-bar a{color:white;text-decoration:none;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;opacity:.92;transition:opacity .2s}
  .contact-bar a:hover{opacity:1}.contact-bar .sep{color:rgba(255,255,255,.3)}
  .tabs-wrap{background:var(--white);border-bottom:2px solid var(--border);overflow-x:auto;position:sticky;top:65px;z-index:90;scrollbar-width:none}
  .tabs-wrap::-webkit-scrollbar{display:none}.tabs{display:flex;gap:0;padding:0 16px;min-width:max-content}
  .tab-btn{padding:14px 20px;border:none;background:none;font-family:'Cairo',sans-serif;font-size:14px;font-weight:600;color:var(--muted);cursor:pointer;border-bottom:3px solid transparent;margin-bottom:-2px;transition:color .2s,border-color .2s;white-space:nowrap}
  .tab-btn:hover{color:var(--blue)}.tab-btn.active{color:var(--blue);border-bottom-color:var(--blue)}
  .main{padding:20px 16px 40px;max-width:1100px;margin:0 auto}
  .section{display:none}.section.active{display:block}
  #searchResults{display:none}#searchResults.active{display:block}
  .category{background:white;border-radius:12px;overflow:hidden;margin-bottom:16px;box-shadow:0 1px 6px rgba(0,0,0,.07)}
  .category-title{background:var(--green);color:white;padding:12px 18px;font-size:15px;font-weight:700}
  table{width:100%;border-collapse:collapse}
  th{background:var(--blue);color:white;padding:10px 14px;font-size:13px;font-weight:700;text-align:right}
  td{padding:10px 14px;font-size:13px;border-bottom:1px solid var(--border);text-align:right}
  tr:last-child td{border-bottom:none}tr:nth-child(even) td{background:var(--light-blue)}tr:hover td{background:#ddeeff}
  .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700}
  .badge-متاح{background:#e8f8f0;color:#1F9E6E}.badge-غير{background:#fde8e8;color:#e74c3c}
  .badge-قريبا{background:#fef5e4;color:#f39c12}.badge-بالطلب{background:#eef3ff;color:#3b82f6}
  .price{font-weight:700;color:var(--dark)}
  .no-results{text-align:center;padding:60px 20px;color:var(--muted);font-size:16px}
  mark{background:#fff176;color:inherit;border-radius:2px;padding:0 1px}
  .footer{background:var(--dark);color:rgba(255,255,255,.7);text-align:center;padding:28px 20px;font-size:13px;margin-top:40px}
  .footer-links{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-bottom:16px}
  .footer-links a{color:white;text-decoration:none;display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;background:rgba(255,255,255,.1);padding:10px 18px;border-radius:30px;transition:background .2s}
  .footer-links a:hover{background:rgba(255,255,255,.2)}.footer-links a.whatsapp{background:#25D366}.footer-links a.whatsapp:hover{background:#1ebe5d}
  .footer-links a.facebook{background:#1877F2}.footer-links a.facebook:hover{background:#0d6eea}
  .footer-phones{display:flex;justify-content:center;gap:16px;flex-wrap:wrap;margin-bottom:12px}
  .footer-phones a{color:#4FC3F7;text-decoration:none;font-size:14px;font-weight:700;direction:ltr}
  .footer-copy{font-size:12px;opacity:.5;margin-top:8px}
  @media(max-width:600px){.header{flex-wrap:wrap}.header-logo{font-size:16px}th,td{padding:8px 10px;font-size:12px}.tab-btn{padding:12px 14px;font-size:13px}}
</style>
</head>
<body>
<header class="header">
  <div class="header-logo">ريان <span>باك</span> 📦</div>
  <div class="search-wrap">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="text" id="searchInput" placeholder="ابحث عن أي منتج...">
  </div>
  <div id="searchCount"></div>
</header>
<div class="contact-bar">
  <a href="tel:01555611536">📞 01555611536</a><span class="sep">|</span>
  <a href="tel:01211145111">📞 01211145111</a><span class="sep">|</span>
  <a href="tel:01100328631">📞 01100328631</a><span class="sep">|</span>
  <a href="mailto:backrayan@gmail.com">✉️ backrayan@gmail.com</a><span class="sep">|</span>
  <a href="https://alrayanpack.com/" target="_blank">🌐 alrayanpack.com</a>
</div>
<div class="tabs-wrap"><div class="tabs" id="tabsContainer"></div></div>
<main class="main"><div id="searchResults"></div><div id="sectionsContainer"></div></main>
<script>
const DATA=${dataJson};
function getBadgeClass(val){if(!val)return '';const v=String(val);if(v.includes('غير'))return 'badge-غير';if(v.includes('قريب'))return 'badge-قريبا';if(v.includes('بالطلب'))return 'badge-بالطلب';if(v.includes('متاح'))return 'badge-متاح';return ''}
function renderValue(key,val,hl){if(!val)return '-';let v=String(val);if(hl)v=v.replace(new RegExp(\`(\${hl})\`,'gi'),'<mark>$1</mark>');if(key==='الحالة'){const cls=getBadgeClass(val);return \`<span class="badge \${cls}">\${v}</span>\`}const isP=key.includes('سعر')||key==='السعر';if(isP&&val!=='قريبا'&&val!=='-')return \`<span class="price">\${v} ج</span>\`;return v}
function getHeaders(items){const k=new Set();items.forEach(i=>Object.keys(i).forEach(k2=>k.add(k2)));return[...k]}
function buildTable(items,hl){if(!items.length)return '';const h=getHeaders(items);let html='<table><thead><tr>';h.forEach(hh=>html+=\`<th>\${hh}</th>\`);html+='</tr></thead><tbody>';items.forEach(item=>{html+='<tr>';h.forEach(hh=>{html+=\`<td>\${renderValue(hh,item[hh]||'',hl)}</td>\`});html+='</tr>'});html+='</tbody></table>';return html}
function buildSection(section){let html='';section.categories.forEach(cat=>{if(!cat.items.length)return;html+=\`<div class="category">\`;if(cat.name)html+=\`<div class="category-title">\${cat.name}</div>\`;html+=buildTable(cat.items,null);html+='</div>'});return html}
const tabsC=document.getElementById('tabsContainer');const sectC=document.getElementById('sectionsContainer');
DATA.forEach((section,idx)=>{const btn=document.createElement('button');btn.className='tab-btn'+(idx===0?' active':'');btn.textContent=section.section;btn.onclick=()=>switchTab(idx);tabsC.appendChild(btn);const div=document.createElement('div');div.className='section'+(idx===0?' active':'');div.id=\`section-\${idx}\`;div.innerHTML=buildSection(section);sectC.appendChild(div)});
function switchTab(idx){document.querySelectorAll('.tab-btn').forEach((b,i)=>b.classList.toggle('active',i===idx));document.querySelectorAll('.section').forEach((s,i)=>s.classList.toggle('active',i===idx));document.getElementById('searchResults').classList.remove('active');document.getElementById('searchResults').innerHTML='';document.getElementById('searchInput').value='';document.getElementById('searchCount').textContent=''}
const si=document.getElementById('searchInput');const sr=document.getElementById('searchResults');const sc=document.getElementById('searchCount');
si.addEventListener('input',function(){const q=this.value.trim();if(!q){sr.classList.remove('active');sr.innerHTML='';sc.textContent='';document.querySelectorAll('.section').forEach((s,i)=>s.classList.toggle('active',i===0));document.querySelectorAll('.tab-btn').forEach((b,i)=>b.classList.toggle('active',i===0));return}document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));sr.classList.add('active');let total=0,html='';DATA.forEach(section=>{let sh='';section.categories.forEach(cat=>{const matched=cat.items.filter(item=>Object.values(item).some(v=>String(v).toLowerCase().includes(q.toLowerCase())));if(!matched.length)return;total+=matched.length;sh+=\`<div class="category"><div class="category-title">\${section.section} › \${cat.name}</div>\${buildTable(matched,q)}</div>\`});html+=sh});if(!total)html=\`<div class="no-results">مفيش نتائج لـ "\${q}"</div>\`;sr.innerHTML=html;sc.textContent=total?\`\${total} نتيجة\`:'';});
<\/script>
<footer class="footer">
  <div class="footer-links">
    <a href="https://wa.me/201555611536" target="_blank" class="whatsapp">واتساب</a>
    <a href="https://www.facebook.com/share/1DrFwn8Uhm/?mibextid=wwXIfr" target="_blank" class="facebook">فيسبوك</a>
    <a href="https://alrayanpack.com/" target="_blank">🌐 الموقع الإلكتروني</a>
  </div>
  <div class="footer-phones">
    <a href="tel:01555611536">01555611536</a><span style="color:rgba(255,255,255,.3)">|</span>
    <a href="tel:01211145111">01211145111</a><span style="color:rgba(255,255,255,.3)">|</span>
    <a href="tel:01100328631">01100328631</a>
  </div>
  <a href="mailto:backrayan@gmail.com" style="color:#4FC3F7;text-decoration:none;display:block;margin-top:8px">backrayan@gmail.com</a>
  <div class="footer-copy">© ريان باك للتعبئة والتغليف - الأسعار غير ثابتة وقابلة للتغيير</div>
</footer>
</body></html>`;
}

// ============================================================
// TOAST
// ============================================================
function showToast(msg, type='info') {
  const c = document.getElementById('toastContainer');
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.textContent = msg;
  c.appendChild(t);
  setTimeout(() => t.remove(), 3000);
}

// ============================================================
// INIT
// ============================================================
updateStats();
buildSidebar();
renderMain();

// Close modal on overlay click
document.getElementById('productModal').addEventListener('click', function(e){ if(e.target===this) closeModal(); });
</script>
</body>
</html>