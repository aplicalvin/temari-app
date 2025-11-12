<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-3">Editor Halaman "About Us"</h1>

<div class="card shadow-sm">
    <div class="card-body">
        
        <?php if (session()->get('message')) : ?>
            <div class="alert alert-success" role="alert">
                <?= session()->get('message') ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/about/save') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="wysiwyg-editor" class="form-label">Konten Halaman</label>
                
                <textarea id="wysiwyg-editor" name="about_content" rows="15">
                    <?= old('about_content', $content ?? '') // 'old()' lebih baik untuk repopulasi ?>
                </textarea>
                </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 2. Inisialisasi editor pada <textarea> Anda (Kode Anda sudah benar)
        ClassicEditor
            .create( document.querySelector( '#wysiwyg-editor' ), {
                // 3. (Opsional) Konfigurasi toolbar
                toolbar: [ 
                    'heading', '|', 
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', '|', 
                    'outdent', 'indent', '|',
                    'blockQuote', 'insertTable', '|', 
                    'undo', 'redo' 
                ]
            } )
            .catch( error => {
                console.error( error );
            } );
    });
</script>
<?= $this->endSection() ?>