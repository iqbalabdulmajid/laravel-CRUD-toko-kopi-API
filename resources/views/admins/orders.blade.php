<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Pesanan - Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .table thead { background-color: #f1f3f5; }
        .btn-action { border-radius: 8px; transition: 0.3s; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0 text-dark">Daftar Pesanan</h3>
                    <p class="text-muted small mb-0">Kelola semua pesanan kopi pelanggan di sini.</p>
                </div>
                <a href="/admin/orders/create" class="btn btn-primary fw-bold btn-action">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Pesanan
                </a>
            </div>

            <div id="alertPlaceholder"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th>ID (UUID)</th>
                            <th>Nama Pemesan</th>
                            <th>Produk & Jumlah</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="orderTableBody">
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="editModalLabel text-dark">Edit Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editOrderForm">
                @csrf
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label fw-bold small">NAMA PEMESAN</label>
                        <input type="text" name="nama_pemesan" id="edit_nama" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">WHATSAPP</label>
                            <input type="text" name="nomor_wa" id="edit_wa" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">EMAIL</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">NAMA PRODUK</label>
                        <input type="text" name="nama_produk" id="edit_produk" class="form-control" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">JUMLAH</label>
                            <input type="number" name="jumlah" id="edit_jumlah" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">STATUS</label>
                            <select name="status" id="edit_status" class="form-select fw-bold text-primary">
                                <option value="baru">Baru</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold btn-action">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. READ: Load data secara dinamis
    function loadOrders() {
        $.get('/api/orders', function(data) {
            let rows = '';
            data.forEach(order => {
                rows += `
                <tr>
                    <td><small class="text-muted" style="font-size: 11px;">${order.id}</small></td>
                    <td><div class="fw-bold text-dark">${order.nama_pemesan}</div><small class="text-muted">${order.email}</small></td>
                    <td><span class="badge bg-light text-dark border">${order.nama_produk}</span> <span class="ms-1">x${order.jumlah}</span></td>
                    <td>
                        <span class="badge ${getStatusBadge(order.status)}">${order.status.toUpperCase()}</span>
                    </td>
                    <td class="text-center">
                        <button onclick='openEditModal(${JSON.stringify(order).replace(/'/g, "&apos;")})' class="btn btn-outline-primary btn-sm border-0 btn-action me-1">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button onclick="deleteOrder('${order.id}')" class="btn btn-outline-danger btn-sm border-0 btn-action">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>`;
            });
            $('#orderTableBody').html(rows);
        });
    }

    function getStatusBadge(status) {
        if (status === 'baru') return 'bg-warning text-dark';
        if (status === 'diproses') return 'bg-info text-white';
        return 'bg-success text-white';
    }

    // 2. OPEN MODAL: Isi form dengan data terpilih
    function openEditModal(order) {
        $('#edit_id').val(order.id);
        $('#edit_nama').val(order.nama_pemesan);
        $('#edit_wa').val(order.nomor_wa);
        $('#edit_email').val(order.email);
        $('#edit_produk').val(order.nama_produk);
        $('#edit_jumlah').val(order.jumlah);
        $('#edit_status').val(order.status);
        $('#editModal').modal('show');
    }

    // 3. UPDATE: Kirim data via AJAX PUT
    $('#editOrderForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/api/orders',
            type: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editModal').modal('hide');
                showNotify(response.message, 'success');
                loadOrders();
            },
            error: function() {
                alert('Gagal memperbarui data!');
            }
        });
    });

    // 4. DELETE: Hapus data
    function deleteOrder(id) {
        if(confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
            $.ajax({
                url: '/api/orders',
                type: 'DELETE',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    showNotify(response.message, 'danger');
                    loadOrders();
                }
            });
        }
    }

    function showNotify(msg, type) {
        $('#alertPlaceholder').html(`
            <div class="alert alert-${type} alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-info-circle me-2"></i> ${msg}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
    }

    $(document).ready(loadOrders);
</script>
</body>
</html>
