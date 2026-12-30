<h1 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Kategori - Toko Elektronik Duta</h1>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<div class="card">
  <div class="card-body">
    <?= form_open($row ? 'kategori/edit/' . $row->kategori_id : 'kategori/create', ['id' => 'formKategori']) ?>

      <div class="mb-3">
        <label for="kategori_name" class="form-label">Nama Kategori</label>
        <input type="text"
               name="kategori_name"
               id="kategori_name"
               class="form-control"
               value="<?= html_escape($row->kategori_name ?? set_value('kategori_name')) ?>">
      </div>

      <div class="mb-3">
        <label for="kategori_keterangan" class="form-label">Keterangan</label>
        <textarea name="kategori_keterangan"
                  id="kategori_keterangan"
                  class="form-control"
                  rows="3"><?= html_escape($row->kategori_keterangan ?? set_value('kategori_keterangan')) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="<?= base_url('kategori') ?>" class="btn btn-secondary">Kembali</a>

    <?= form_close() ?>
  </div>
</div>

<script>
$(function () {
  $('#formKategori').validate({
    rules: {
      kategori_name: {
        required: true,
        minlength: 3,
        maxlength: 50
      },
      kategori_keterangan: {
        maxlength: 255
      }
    },
    messages: {
      kategori_name: {
        required: 'Nama kategori wajib diisi.',
        minlength: 'Nama kategori minimal 3 karakter.',
        maxlength: 'Nama kategori maksimal 50 karakter.'
      },
      kategori_keterangan: {
        maxlength: 'Keterangan maksimal 255 karakter.'
      }
    },
    errorElement: 'span',
    errorClass: 'text-danger',
    errorPlacement: function (error, element) {
      error.insertAfter(element);
    }
  });
});
</script>