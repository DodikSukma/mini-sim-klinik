/**
 * ==========================================================================
 *  SIM KLINIK - Core Frontend Mini-Framework (jQuery)
 * --------------------------------------------------------------------------
 *  File ini adalah "jantung" interaksi frontend seluruh aplikasi SIM Klinik.
 *  Prinsip: setiap form dan table standar cukup diberi class tertentu,
 *  maka script ini akan otomatis meng-handle AJAX submit, loading state,
 *  notifikasi SweetAlert2, dan DataTables initialization.
 *
 *  Convention (WAJIB diikuti di Blade):
 *    - <form class="ajax-form"> ........ Auto AJAX submit + SweetAlert
 *    - <table class="data-table"> ...... Auto DataTables init
 *    - <button class="btn-confirm-delete" data-url="..."> .. Konfirmasi hapus
 * ==========================================================================
 */

$(document).ready(function () {

    // 1) CSRF Token Setup - Wajib untuk request AJAX POST/PUT/DELETE
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    });

    // 2) DataTables Global Initializer
    //
    // Kenapa ada pengecekan isEmptyState?
    // Banyak blade view kita merender empty-state sebagai <tr><td colspan="N">...</td></tr>.
    // Kalau tabel benar-benar kosong, tbody cuma berisi 1 row dengan colspan, sedangkan
    // thead punya N kolom. DataTables akan throw warning "Incorrect column count (tn/18)".
    // Solusinya: skip inisialisasi DataTables saat tabel kosong — fitur search/pagination
    // memang tidak relevan kalau belum ada data.
    if ($.fn.DataTable) {
        $('.data-table').each(function () {
            const tbl      = this;
            const $table   = $(tbl);
            const $rows    = $table.children('tbody').children('tr');
            const emptyRow = $rows.length <= 1 && $rows.find('> td[colspan]').length > 0;

            if (emptyRow) return;                           // Tabel kosong → jangan init
            if ($.fn.DataTable.isDataTable(tbl)) return;    // Sudah ter-init → skip

            // Sanity check: pastikan jumlah kolom di thead == tbody data row.
            // Kalau tidak cocok, log ke console dan tetap skip agar tidak crash UI.
            const theadCols = $table.find('> thead > tr:first-child > th').length;
            const firstBodyCols = $rows.first().children('td').length;
            if (theadCols && firstBodyCols && theadCols !== firstBodyCols) {
                console.warn('[DataTables] Column mismatch, skip init:', tbl,
                             `thead=${theadCols}, tbody=${firstBodyCols}`);
                return;
            }

            $table.DataTable({
                pageLength: 10,
                order: [],                                   // biarkan urutan dari server
                language: {
                    search:       "Cari:",
                    lengthMenu:   "Tampilkan _MENU_ data per halaman",
                    zeroRecords:  "Data tidak ditemukan",
                    info:         "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty:    "Tidak ada data tersedia",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" }
                }
            });
        });
    }

    // =========================================================================
    // HELPER: Bersihkan semua modal backdrop yang menumpuk (orphan backdrops)
    // =========================================================================
    function cleanupModalBackdrops() {
        // Hapus semua backdrop yang tersisa
        $('.modal-backdrop').remove();
        // Reset body state
        $('body').removeClass('modal-open').css({
            overflow: '',
            paddingRight: ''
        });
    }

    // 3) AJAX Form Global Interceptor
    $(document).on('submit', 'form.ajax-form', function (e) {
        e.preventDefault();

        const $form   = $(this);
        const url     = $form.attr('action');
        const method  = ($form.attr('method') || 'POST').toUpperCase();
        const data    = $form.serialize();
        const $submit = $form.find('[type="submit"]');

        $submit.prop('disabled', true);

        Swal.fire({
            title: 'Memproses...',
            text: 'Mohon tunggu sebentar, data sedang dikirim ke server.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.ajax({
            url: url,
            type: method,
            data: data,
            dataType: 'json',
            success: function (response) {
                Swal.close();
                $submit.prop('disabled', false);

                if (response.status === 'success') {
                    // Tutup SEMUA modal yang sedang terbuka sebelum navigate
                    $('.modal.show').each(function () {
                        const instance = bootstrap.Modal.getInstance(this);
                        if (instance) {
                            instance.hide();
                        }
                    });

                    // Bersihkan backdrop yang menumpuk
                    cleanupModalBackdrops();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data berhasil disimpan.',
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => {
                        $form[0].reset();

                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message || 'Terjadi kesalahan.'
                    });
                }
            },
            error: function (xhr) {
                Swal.close();
                $submit.prop('disabled', false);

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let htmlList = '<ul class="text-start mb-0">';
                    $.each(errors, function (field, messages) {
                        htmlList += `<li>${messages[0]}</li>`;
                    });
                    htmlList += '</ul>';

                    Swal.fire({ icon: 'warning', title: 'Validasi Gagal', html: htmlList });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Server',
                        text: xhr.responseJSON?.message || 'Tidak dapat menghubungi server. Silakan coba lagi.'
                    });
                }
            }
        });
    });

    // 4) Konfirmasi Hapus (Delete Confirmation)
    $(document).on('click', '.btn-confirm-delete', function (e) {
        e.preventDefault();
        const url = $(this).data('url');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: response.message || 'Data berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => window.location.reload());
                    },
                    error: function () {
                        Swal.fire('Gagal', 'Terjadi kesalahan saat menghapus data.', 'error');
                    }
                });
            }
        });
    });

    // 5) Auto-dismiss flash alerts
    setTimeout(function () { $('.alert-dismissible').fadeOut('slow'); }, 4000);

    // 6) Cleanup: saat modal tersembunyi, pastikan backdrop tidak orphan
    $(document).on('hidden.bs.modal', '.modal', function () {
        // Kalau tidak ada modal lain yang terbuka, bersihkan backdrop
        if ($('.modal.show').length === 0) {
            cleanupModalBackdrops();
        }
    });
});
