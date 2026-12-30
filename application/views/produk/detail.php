<h1 class="mb-3">Detail Produk - Toko Elektronik Duta</h1>

<div class="row">
  <div class="col-md-4">
    <img src="<?= gambar_url($row->produk_gambar) ?>"
         class="img-fluid img-thumbnail"
         style="max-height:350px; object-fit:cover;">
  </div>

  <div class="col-md-8">
    <table class="table table-bordered">
      <tr>
        <th width="180">Kode Produk</th>
        <td><?= html_escape($row->produk_kode) ?></td>
      </tr>
      <tr>
        <th>Nama Produk</th>
        <td><?= html_escape($row->produk_name) ?></td>
      </tr>
      <tr>
        <th>Kategori</th>
        <td><?= html_escape($row->kategori_name) ?></td>
      </tr>
      <tr>
        <th>Harga</th>
        <td><?= rupiah($row->produk_harga) ?></td>
      </tr>
      <tr>
        <th>Stok</th>
        <td><?= (int) $row->produk_stok ?></td>
      </tr>
      <tr>
        <th>Kondisi</th>
        <td><?= html_escape($row->produk_kondisi) ?></td>
      </tr>
      <tr>
        <th>Status</th>
        <td>
          <?php if ($row->produk_status == 1): ?>
            <span class="badge bg-success">Dijual</span>
          <?php else: ?>
            <span class="badge bg-secondary">Tidak dijual</span>
          <?php endif; ?>
        </td>
      </tr>
      <tr>
        <th>Deskripsi</th>
        <td><?= $row->produk_deskripsi ?></td>
      </tr>
    </table>

    <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
    <a href="<?= base_url('produk/edit/' . $row->produk_id) ?>" class="btn btn-warning">Ubah</a>
  </div>
</div>