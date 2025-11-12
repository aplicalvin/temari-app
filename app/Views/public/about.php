<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="text-center mb-4">
                    <h1 class="display-4">Tentang Kami</h1>
                    <hr class="w-25 mx-auto">
                </div>
                
                <div class="lead">
                    <?= $content ?>
                </div>

            </div>
        </div>
    </div>

<?= $this->endSection() ?>