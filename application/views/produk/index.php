<h1 class="mb-3">Produk - Toko Elektronik Duta</h1>

<a href="<?= base_url('produk/create') ?>" class="btn btn-primary mb-3">Tambah Produk</a>

<div class="card">
  <div class="card-body">
    <table id="tabelProduk" class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Gambar</th>
          <th>Kode</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produk as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <img src="<?= gambar_url($p->produk_gambar) ?>"
                 width="60" height="60"
                 style="object-fit:cover"
                 class="img-thumbnail">
          </td>
          <td><?= html_escape($p->produk_kode) ?></td>
          <td><?= html_escape($p->produk_name) ?></td>
          <td><?= html_escape($p->kategori_name) ?></td>
          <td><?= rupiah($p->produk_harga) ?></td>
          <td><?= (int) $p->produk_stok ?></td>
          <td>
            <?php if ($p->produk_status == 1): ?>
              <span class="badge bg-success">Dijual</span>
            <?php else: ?>
              <span class="badge bg-secondary">Tidak dijual</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="<?= base_url('produk/detail/' . $p->produk_id) ?>" class="btn btn-sm btn-info">Detail</a>
            <a href="<?= base_url('produk/edit/' . $p->produk_id) ?>" class="btn btn-sm btn-warning">Ubah</a>

            <?= form_open('produk/delete/' . $p->produk_id, ['class' => 'form-hapus d-inline']) ?>
              <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            <?= form_close() ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
$(function () {
  $('#tabelProduk').DataTable();

  $('.form-hapus').on('submit', function (e) {
    e.preventDefault();
    var form = this;

    Swal.fire({
      title: 'Yakin hapus produk?',
      text: 'File gambar produk juga akan dihapus.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then(function (result) {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
});
</script>