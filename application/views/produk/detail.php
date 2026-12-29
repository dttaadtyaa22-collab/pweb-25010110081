<h1 class="mb-3">Detail Produk</h1>
<div class="row">
  <div class="col-md-4">
    <img src="<?= gambar_url($row->produk_gambar) ?>" class="img-fluid" style="max-height:300px;object-fit:cover">
  </div>
  <div class="col-md-8">
    <table class="table">
      <tr><th>Kode</th><td><?= html_escape($row->produk_kode) ?></td></tr>
      <tr><th>Nama</th><td><?= html_escape($row->produk_name) ?></td></tr>
      <tr><th>Kategori</th><td><?= html_escape($row->kategori_name) ?></td></tr>
      <tr><th>Harga</th><td><?= rupiah($row->produk_harga) ?></td></tr>
      <tr><th>Stok</th><td><?= (int) $row->produk_stok ?></td></tr>
      <tr><th>Kondisi</th><td><?= html_escape($row->produk_kondisi) ?></td></tr>
      <tr><th>Status</th><td><?= $row->produk_status ? 'Dijual' : 'Tidak dijual' ?></td></tr>
      <tr><th>Deskripsi</th><td><?= $row->produk_deskripsi ?></td></tr>
    </table>
    <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
  </div>
</div>