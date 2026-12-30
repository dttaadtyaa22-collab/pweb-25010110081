<h1 class="mb-3">Kategori - Toko Elektronik Duta</h1>

<a href="<?= base_url('kategori/create') ?>" class="btn btn-primary mb-3">Tambah Kategori</a>

<div class="card">
  <div class="card-body">
    <table id="tabelKategori" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Keterangan</th>
          <th>Jumlah Produk</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kategori as $i => $k): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= html_escape($k->kategori_name) ?></td>
          <td><?= html_escape($k->kategori_keterangan ?? '-') ?></td>
          <td><?= (int) $k->jumlah_produk ?></td>
          <td>
            <a href="<?= base_url('kategori/edit/' . $k->kategori_id) ?>" class="btn btn-sm btn-warning">
              Ubah
            </a>

            <?= form_open('kategori/delete/' . $k->kategori_id, ['class' => 'form-hapus d-inline']) ?>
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
  $('#tabelKategori').DataTable();

  $('.form-hapus').on('submit', function (e) {
    e.preventDefault();
    var form = this;

    Swal.fire({
      title: 'Yakin hapus kategori?',
      text: 'Data yang dihapus tidak bisa dikembalikan.',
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