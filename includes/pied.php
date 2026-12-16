</main>
<footer class="pied-page mt-auto py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
            <p class="mb-0 fw-semibold text-white">
                <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>
                Plateforme des pharmacies de garde de Diamniadio
            </p>
            <nav aria-label="Pied de page" class="d-flex gap-3">
                <a href="<?= $cheminBase ?? '/' ?>index.php">Accueil</a>
                <a href="<?= $cheminBase ?? '/' ?>index.php#liste-pharmacies">Pharmacies</a>
                <?php if (!empty($_SESSION['utilisateur']['role'])): ?>
                    <a href="<?= $cheminBase ?? '/' ?><?= ($_SESSION['utilisateur']['role'] === 'administrateur' ? 'admin' : $_SESSION['utilisateur']['role']) ?>/tableau_bord.php">Mon espace</a>
                <?php else: ?>
                    <a href="<?= $cheminBase ?? '/' ?>connexion.php">Connexion</a>
                <?php endif; ?>
            </nav>
        </div>
        <p class="small text-center text-md-start mt-3 mb-0 opacity-75">
            Pharmacie de garde de la semaine, adresses et propriétaires — Commune de Diamniadio © <?= date('Y') ?>
        </p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
