<h1 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Produk</h1>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<?= form_open_multipart($row ? 'produk/edit/' . $row->produk_id : 'produk/create', ['id' => 'form-produk']) ?>

  <div class="mb-3">
    <label>Kategori</label>
    <select name="kategori_id" id="kategori_id" class="form-control select2">
      <option value="">-- Pilih Kategori --</option>
      <?php foreach ($kategori as $k): ?>
        <option value="<?= $k->kategori_id ?>" <?= ($row && $row->kategori_id == $k->kategori_id) ? 'selected' : '' ?>>
          <?= html_escape($k->kategori_name) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Kode Produk</label>
    <input type="text" name="produk_kode" id="produk_kode" class="form-control"
           value="<?= html_escape($row->produk_kode ?? set_value('produk_kode')) ?>">
  </div>

  <div class="mb-3">
    <label>Nama Produk</label>
    <input type="text" name="produk_name" id="produk_name" class="form-control"
           value="<?= html_escape($row->produk_name ?? set_value('produk_name')) ?>">
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label>Harga</label>
      <input type="number" name="produk_harga" id="produk_harga" class="form-control"
             value="<?= html_escape($row->produk_harga ?? set_value('produk_harga')) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label>Stok</label>
      <input type="number" name="produk_stok" id="produk_stok" class="form-control"
             value="<?= html_escape($row->produk_stok ?? set_value('produk_stok', 0)) ?>">
    </div>
  </div>

  <div class="mb-3">
    <label class="d-block">Kondisi</label>
    <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_baru" value="baru"
           <?= (!$row || $row->produk_kondisi === 'baru') ? 'checked' : '' ?>>
    <label class="btn btn-outline-primary" for="kondisi_baru">Baru</label>

    <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_bekas" value="bekas"
           <?= ($row && $row->produk_kondisi === 'bekas') ? 'checked' : '' ?>>
    <label class="btn btn-outline-primary" for="kondisi_bekas">Bekas</label>
  </div>

  <div class="mb-3 form-check form-switch">
    <input type="hidden" name="produk_status" value="0">
    <input class="form-check-input" type="checkbox" name="produk_status" id="produk_status" value="1"
           <?= (!$row || $row->produk_status == 1) ? 'checked' : '' ?>>
    <label class="form-check-label" for="produk_status">Dijual</label>
  </div>

  <div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="produk_deskripsi" id="produk_deskripsi" class="form-control"><?= html_escape($row->produk_deskripsi ?? set_value('produk_deskripsi')) ?></textarea>
  </div>

  <div class="mb-3">
    <label>Gambar Produk (JPG/PNG, maks 2 MB)</label>
    <input type="file" id="file_gambar" name="produk_gambar" accept="image/jpeg,image/png" class="form-control">
    <div class="mt-2">
      <img id="preview" src="<?= $row ? gambar_url($row->produk_gambar) : base_url('assets/img/produk/default.png') ?>"
           style="max-height:150px" class="img-thumbnail">
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
<?= form_close() ?>

<!-- Modal Cropper -->
<div class="modal fade" id="modalCropper" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Potong Gambar 1:1</h5></div>
      <div class="modal-body">
        <div><img id="cropper_image" style="max-width:100%"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btn_crop">Potong & Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
// Select2
$('.select2').select2({ width: '100%' });

// Summernote
$('#produk_deskripsi').summernote({ height: 200 });

// Validasi jQuery + custom alpha_numeric
$.validator.addMethod('alpha_numeric', function (value, element) {
  return this.optional(element) || /^[a-z0-9]+$/i.test(value);
}, 'Hanya huruf dan angka.');

$('#form-produk').validate({
  rules: {
    kategori_id: { required: true },
    produk_kode: { required: true, alpha_numeric: true, maxlength: 10 },
    produk_name: { required: true, minlength: 3, maxlength: 100 },
    produk_harga: { required: true, number: true, min: 1 },
    produk_stok: { required: true, number: true, min: 0 },
    produk_kondisi: { required: true },
    produk_deskripsi: { maxlength: 5000 }
  },
  messages: {
    kategori_id: { required: 'Pilih kategori.' },
    produk_kode: { required: 'Kode wajib diisi.', maxlength: 'Maksimal 10 karakter.' },
    produk_name: { required: 'Nama wajib diisi.', minlength: 'Minimal 3 karakter.' },
    produk_harga: { required: 'Harga wajib diisi.', min: 'Harga harus lebih dari 0.' },
    produk_stok: { required: 'Stok wajib diisi.', min: 'Stok tidak boleh negatif.' }
  },
  errorElement: 'span',
  errorClass: 'text-danger',
  errorPlacement: function (err, el) { err.insertAfter(el); }
});

// Cropper
var cropper = null;
var fileInput = document.getElementById('file_gambar');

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
    var modal = new bootstrap.Modal(document.getElementById('modalCropper'));
    modal.show();
    document.getElementById('modalCropper').addEventListener('shown.bs.modal', function () {
      if (cropper) cropper.destroy();
      cropper = new Cropper(img, { aspectRatio: 1, viewMode: 1 });
    }, { once: true });
  };
  reader.readAsDataURL(file);
});

document.getElementById('btn_crop').addEventListener('click', function () {
  if (!cropper) return;
  cropper.getCroppedCanvas({ width: 600, height: 600 }).toBlob(function (blob) {
    var dt = new DataTransfer();
    dt.items.add(new File([blob], 'crop.png', { type: 'image/png' }));
    fileInput.files = dt.files;

    document.getElementById('preview').src = URL.createObjectURL(blob);
    bootstrap.Modal.getInstance(document.getElementById('modalCropper')).hide();
  }, 'image/png');
});
</script>