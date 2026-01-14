<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan - Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Daftar Pesanan</h3>
                <a href="/admin/orders/create" class="btn btn-primary fw-bold">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Pesanan
                </a>
            </div>

            <div id="alertPlaceholder"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID (UUID)</th>
                            <th>Nama</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="orderTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function loadOrders() {
        $.get('/api/orders', function(data) {
            let rows = '';
            data.forEach(order => {
                rows += `<tr>
                    <td><small class="text-muted text-uppercase" style="font-size: 0.7rem;">${order.id}</small></td>
                    <td><span class="fw-semibold">${order.nama_pemesan}</span></td>
                    <td>${order.nama_produk} (x${order.jumlah})</td>
                    <td>
                        <select class="form-select form-select-sm w-auto" onchange="updateStatus('${order.id}', this.value)">
                            <option value="baru" ${order.status == 'baru' ? 'selected' : ''}>Baru</option>
                            <option value="diproses" ${order.status == 'diproses' ? 'selected' : ''}>Diproses</option>
                            <option value="selesai" ${order.status == 'selesai' ? 'selected' : ''}>Selesai</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <button onclick="deleteOrder('${order.id}')" class="btn btn-outline-danger btn-sm border-0">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>`;
            });
            $('#orderTableBody').html(rows);
        });
    }

    function updateStatus(id, newStatus) {
        $.ajax({
            url: '/api/orders',
            type: 'PUT',
            data: { id: id, status: newStatus, _token: '{{ csrf_token() }}' },
            success: function(response) {
                showNotify(response.message, 'info');
                loadOrders();
            }
        });
    }

    function deleteOrder(id) {
        if(confirm('Hapus pesanan ini?')) {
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
        $('#alertPlaceholder').html(`<div class="alert alert-${type} alert-dismissible fade show">${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
    }

    $(document).ready(loadOrders);
</script>
</body>
</html>
