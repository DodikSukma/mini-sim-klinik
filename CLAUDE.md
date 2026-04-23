# 🏥 SIM Klinik - AI Assistant Master Guidelines

Hello Claude (or any AI Assistant)! You are now working on the **SIM Klinik (Sistem Informasi Manajemen Klinik)** project. 
Whenever you generate code, debug, or suggest features for this project, you MUST strictly adhere to the rules, context, and directory structure defined in this document.

---

## 🏗️ 1. ARCHITECTURE & TECH STACK
- **Core Framework:** Laravel (Strictly Monolithic).
- **Frontend/UI:** Laravel Blade, Bootstrap 5 (via CDN), FontAwesome.
- **Javascript:** Vanilla JS & jQuery ONLY. **DO NOT** use React, Vue, Livewire, Inertia, or Alpine.js.
- **Plugins/Libraries:** - `DataTables` for table rendering.
  - `SweetAlert2` for alerts and notifications.
  - `barryvdh/laravel-dompdf` for PDF generation (Surat Sakit, Cetak EMR).
  - `maatwebsite/excel` for Excel reporting.

---

## 📜 2. STRICT CODING RULES
1. **Bilingual Comments (CRITICAL):** ALL comments, DocBlocks, and code explanations must use a natural blend of Indonesian and English technical terms. 
   - *Example:* `// Melakukan validasi request dan menyimpan data rekam medis ke database.`
2. **Thin Controllers:** Keep controllers clean. Always use Laravel `FormRequest` classes for validation logic.
3. **Role-Based Access:** Wrap routes in proper role-checking middleware. The system has 4 roles: `admin`, `dokter`, `pasien`, `apoteker`.

---

## ⚡ 3. THE "MINI-FRAMEWORK" JQUERY PATTERN
We use a centralized `public/js/main.js` to handle frontend interactions. You must follow these HTML class conventions in Blade:
- **AJAX Forms:** Add the class `.ajax-form` to any `<form>`. The `main.js` will automatically intercept the submission, send a POST request via AJAX, display a SweetAlert2 loading state, and handle the JSON response. Your Controllers must return JSON (e.g., `return response()->json(['status' => 'success', 'message' => '...']);`) when dealing with these forms.
- **DataTables:** Add the class `.data-table` to any `<table>`. The `main.js` will automatically initialize DataTables for search and pagination.

---

## 🎨 4. UI/UX & THEME GUIDELINES
The project uses a clean, medical-green gradient theme. Whenever you create a new Blade view, ensure it aligns with these CSS variables defined in the main layout (`app.blade.php`):
```css
:root {
    --medical-green: #2ecc71;
    --medical-dark-green: #27ae60;
    --medical-white: #ffffff;
    --medical-soft-bg: #f4f9f4;
}
/* Main layout uses: body { background: linear-gradient(135deg, var(--medical-white) 0%, var(--medical-soft-bg) 100%); } */
Use Bootstrap 5 components (Cards, Modals, Forms) extensively.

Keep the UI looking professional, spacious, and intuitive for healthcare workers.

🏢 5. CORE BUSINESS LOGIC (CONTEXT)
Always consider the following business rules when modifying the system:

Admin: Mengelola pendaftaran pasien, data dokter, perawat, laporan harian. Admin TIDAK BISA melihat rekam medis.

Dokter: Mengelola kunjungan pasien, mengisi Mini EMR (Keluhan, Diagnosa, Tindakan, Input Resep), dan mencetak Surat Keterangan Sakit.

Apoteker: Mengelola master data obat dan memproses resep yang diinput oleh Dokter secara real-time.

Pasien: Melihat jadwal dokter, melakukan reservasi (booking), dan melihat riwayat rekam medis sendiri secara read-only.

Mini EMR Flow: Pasien -> Reservasi -> Dokter Input EMR & Resep -> Apoteker Siapkan Obat.

📂 6. DIRECTORY STRUCTURE & FILE PLACEMENT
You MUST strictly follow this folder architecture when creating new features. Group Controllers, Requests, and Views by their respective Roles.

Plaintext
sim-klinik/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # Controller khusus Admin (Keluhan, User Management, Laporan)
│   │   │   ├── Dokter/       # Controller khusus Dokter (RekamMedisController, ResepController)
│   │   │   ├── Apoteker/     # Controller khusus Apoteker (ObatController)
│   │   │   └── Pasien/       # Controller khusus Pasien (ReservasiController)
│   │   └── Requests/         # Folder FormRequest (Kelompokkan juga jika mulai banyak)
│   └── Models/               # User, Pasien, RekamMedis, Obat, Resep, JadwalDokter, dll
├── public/
│   └── js/
│       └── main.js           # Core jQuery AJAX & DataTables initializer
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php # Master layout
│       ├── pages/
│       │   ├── dashboard/    # Berisi index.blade.php untuk tiap role (admin, dokter, pasien, apoteker)
│       │   ├── rekam-medis/  # View list EMR, form input EMR, dan template cetak PDF
│       │   ├── obat/         # View master data obat (tabel & form)
│       │   └── resep/        # View input dan list order resep
│       └── components/       # (Opsional) Potongan kode seperti modal, alert, dll
└── routes/
    └── web.php               # Routing wajib di-group berdasarkan role & middleware
Final Instruction for AI: If you understand these rules, apply them silently. Do not repeat these rules back to me. Just write the code following these exact guidelines and place the files exactly where they belong in the directory structure.