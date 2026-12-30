<h1 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Produk - Toko Elektronik Duta</h1>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<?php if (!empty($upload_error)): ?>
  <div class="alert alert-danger"><?= html_escape($upload_error) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <?= form_open_multipart($row ? 'produk/edit/' . $row->produk_id : 'produk/create', ['id' => 'formProduk']) ?>

      <div class="mb-3">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select name="kategori_id" id="kategori_id" class="form-control select2">
          <option value="">-- Pilih Kategori --</option>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= $k->kategori_id ?>"
              <?= ($row && $row->kategori_id == $k->kategori_id) || set_value('kategori_id') == $k->kategori_id ? 'selected' : '' ?>>
              <?= html_escape($k->kategori_name) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="produk_kode" class="form-label">Kode Produk</label>
        <input type="text" name="produk_kode" id="produk_kode" class="form-control" maxlength="10"
               value="<?= html_escape($row->produk_kode ?? set_value('produk_kode')) ?>">
      </div>

      <div class="mb-3">
        <label for="produk_name" class="form-label">Nama Produk</label>
        <input type="text" name="produk_name" id="produk_name" class="form-control"
               value="<?= html_escape($row->produk_name ?? set_value('produk_name')) ?>">
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="produk_harga" class="form-label">Harga (Rp)</label>
          <input type="number" name="produk_harga" id="produk_harga" class="form-control" min="1"
                 value="<?= html_escape($row->produk_harga ?? set_value('produk_harga')) ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label for="produk_stok" class="form-label">Stok</label>
          <input type="number" name="produk_stok" id="produk_stok" class="form-control" min="0"
                 value="<?= html_escape($row->produk_stok ?? set_value('produk_stok', 0)) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="d-block form-label">Kondisi</label>
        <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_baru" value="baru"
          <?= (!$row && set_value('produk_kondisi') !== 'bekas') || ($row && $row->produk_kondisi === 'baru') ? 'checked' : '' ?>>
        <label class="btn btn-outline-primary" for="kondisi_baru">Baru</label>

        <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_bekas" value="bekas"
          <?= ($row && $row->produk_kondisi === 'bekas') || set_value('produk_kondisi') === 'bekas' ? 'checked' : '' ?>>
        <label class="btn btn-outline-primary" for="kondisi_bekas">Bekas</label>
      </div>

      <div class="mb-3 form-check form-switch">
        <input type="hidden" name="produk_status" value="0">
        <input class="form-check-input" type="checkbox" name="produk_status" id="produk_status" value="1"
          <?= (!$row && set_value('produk_status') !== '0') || ($row && $row->produk_status == 1) || set_value('produk_status') == '1' ? 'checked' : '' ?>>
        <label class="form-check-label" for="produk_status">Dijual</label>
      </div>

      <div class="mb-3">
        <label for="produk_deskripsi" class="form-label">Deskripsi</label>
        <textarea name="produk_deskripsi" id="produk_deskripsi" class="form-control"><?= html_escape($row->produk_deskripsi ?? set_value('produk_deskripsi')) ?></textarea>
      </div>

      <div class="mb-3">
        <label for="file_gambar" class="form-label">Gambar Produk (JPG/PNG, maks 2 MB)</label>
        <input type="file" id="file_gambar" name="produk_gambar" accept="image/jpeg,image/png" class="form-control">

        <div class="mt-2">
          <img id="preview"
               src="<?= $row ? gambar_url($row->produk_gambar) : base_url('assets/img/produk/default.png') ?>"
               class="img-thumbnail"
               style="max-height:150px; object-fit:cover;">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>

    <?= form_close() ?>
  </div>
</div>

<!-- Modal Cropper -->
<div class="modal fade" id="modalCropper" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Potong Gambar 1:1</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div>
          <img id="cropper_image" style="max-width:100%; display:block;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btn_crop">Potong &amp; Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
$(function () {
  $('.select2').select2({ width: '100%' });
  $('#produk_deskripsi').summernote({ height: 200 });

  $.validator.addMethod('alpha_numeric', function (value, element) {
    return this.optional(element) || /^[a-z0-9]+$/i.test(value);
  }, 'Hanya boleh huruf dan angka.');

  $('#formProduk').validate({
    rules: {
      kategori_id: { required: true },
      produk_kode: { required: true, alpha_numeric: true, maxlength: 10 },
      produk_name: { required: true, minlength: 3, maxlength: 100 },
      produk_harga: { required: true, number: true, min: 1 },
      produk_stok: { required: true, number: true, min: 0 },
      produk_kondisi: { required: true },
      produk_deskripsi: { maxlength: 5000 },
      produk_status: { required: true }
    },
    messages: {
      kategori_id: { required: 'Kategori wajib dipilih.' },
      produk_kode: { required: 'Kode produk wajib diisi.', maxlength: 'Kode produk maksimal 10 karakter.' },
      produk_name: { required: 'Nama produk wajib diisi.', minlength: 'Nama produk minimal 3 karakter.', maxlength: 'Nama produk maksimal 100 karakter.' },
      produk_harga: { required: 'Harga wajib diisi.', number: 'Harga harus berupa angka.', min: 'Harga harus lebih besar dari 0.' },
      produk_stok: { required: 'Stok wajib diisi.', number: 'Stok harus berupa angka.', min: 'Stok tidak boleh negatif.' },
      produk_kondisi: { required: 'Pilih kondisi produk.' },
      produk_deskripsi: { maxlength: 'Deskripsi maksimal 5000 karakter.' }
    },
    errorElement: 'span',
    errorClass: 'text-danger',
    errorPlacement: function (error, element) { error.insertAfter(element); }
  });

  // Cropper 1:1
  var cropper = null;
  var fileInput = document.getElementById('file_gambar');
  var modalEl = document.getElementById('modalCropper');
  var modal = new bootstrap.Modal(modalEl);

  fileInput.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
      Swal.fire('Gagal', 'Ukuran gambar maksimal 2 MB.', 'error');
      fileInput.value = '';
      return;
    }

    var reader = new FileReader();
    reader.onload = function (ev) {
      var img = document.getElementById('cropper_image');
      img.src = ev.target.result;
      modal.show();
    };
    reader.readAsDataURL(file);
  });

  modalEl.addEventListener('shown.bs.modal', function () {
    var img = document.getElementById('cropper_image');
    if (cropper) cropper.destroy();
    cropper = new Cropper(img, { aspectRatio: 1, viewMode: 1 });
  });

  document.getElementById('btn_crop').addEventListener('click', function () {
    if (!cropper) return;
    cropper.getCroppedCanvas({ width: 600, height: 600 }).toBlob(function (blob) {
      var dt = new DataTransfer();
      dt.items.add(new File([blob], 'crop.png', { type: 'image/png' }));
      fileInput.files = dt.files;
      document.getElementById('preview').src = URL.createObjectURL(blob);
      modal.hide();
    }, 'image/png');
  });
});
</script>