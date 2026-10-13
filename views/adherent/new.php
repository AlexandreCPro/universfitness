<div class="container" style="max-width: 600px;">
    <h2>Nouvel Adhérent</h2>
    <div style="background: var(--card-bg); padding: 30px; border-radius: 4px; border: 1px solid #222; margin-top: 20px;">
        <form method="POST" action="<?= url('/adherent/store') ?>">
            <div class="form-group">
                <label>Numéro Adhérent</label>
                <input type="number" name="num" class="form-control" required>
            </div>
            <div class="form-group">
                <label>ID Statut</label>
                <input type="number" name="idStatut" class="form-control" required>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                <button type="submit" class="btn-neon">Enregistrer</button>
                <a href="<?= url('/adherent') ?>" style="color: var(--text-gray); text-decoration: none;">Annuler</a>
            </div>
        </form>
    </div>
</div>
