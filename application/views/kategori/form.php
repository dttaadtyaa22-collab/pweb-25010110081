<h1 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Kategori</h1>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<?= form_open($row ? 'kategori/edit/' . $row->kategori_id : 'kategori/create', ['id' => 'form-kategori']) ?>
  <div class="mb-3">
    <label>Nama Kategori</label>
    <input type="text" name="kategori_name" id="kategori_name" class="form-control"
           value="<?= html_escape($row->kategori_name ?? set_value('kategori_name')) ?>">
  </div>
  <div class="mb-3">
    <label>Keterangan</label>
    <textarea name="kategori_keterangan" class="form-control"><?= html_escape($row->kategori_keterangan ?? set_value('kategori_keterangan')) ?></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="<?= base_url('kategori') ?>" class="btn btn-secondary">Kembali</a>
<?= form_close() ?>

<script>
$(function () {
  $('#form-kategori').validate({
    rules: {
      kategori_name: { required: true, minlength: 3, maxlength: 50 },
      kategori_keterangan: { maxlength: 255 }
    },
    messages: {
      kategori_name: {
        required: 'Nama kategori wajib diisi.',
        minlength: 'Minimal 3 karakter.',
        maxlength: 'Maksimal 50 karakter.'
      },
      kategori_keterangan: { maxlength: 'Maksimal 255 karakter.' }
    },
    errorElement: 'span',
    errorClass: 'text-danger',
    errorPlacement: function (err, el) { err.insertAfter(el); }
  });
});
</script>