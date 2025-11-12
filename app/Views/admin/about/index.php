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
                <label for="wysiwyg-editor" class="form-label">Konten Halaman:</label>
                <textarea id="wysiwyg-editor" name="about_content" rows="15">
                    <?= esc($content) // 'esc' aman di sini karena editor akan me-render HTML-nya ?>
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
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        tinymce.init({
            selector: '#wysiwyg-editor',
            plugins: 'lists link image table code help wordcount autoresize',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image | table | code',
            height: 500,
            skin: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide'),
            content_css: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default')
        });
    });
</script>
<?= $this->endSection() ?>