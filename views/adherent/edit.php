<div class="container" style="max-width: 600px;">
    <h2>Modifier l'Adhérent n°<?= $item->getNumAdh() ?></h2>
    <div style="background: var(--card-bg); padding: 30px; border-radius: 4px; border: 1px solid #222; margin-top: 20px;">
        <form method="POST" action="<?= url('/adherent/update') ?>">
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= $item->getIdPer() ?>">
            <div class="form-group">
                <label>Numéro Adhérent</label>
                <input type="number" name="num" value="<?= $item->getNumAdh() ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= e($item->getNomAdh()) ?>" class="form-control" maxlength="50" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= e($item->getPrenomAdh()) ?>" class="form-control" maxlength="50" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($item->getEmailAdh()) ?>" class="form-control" maxlength="50">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="tel" value="<?= e($item->getTelAdh()) ?>" class="form-control" maxlength="15">
            </div>
            <div class="form-group">
                <label>Date d'inscription</label>
                <input type="text" name="dateIns" value="<?= e($item->getDateInsAdhFr()) ?>" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA" required>
            </div>
            <div class="form-group">
                <label>Date de fin d'abonnement</label>
                <input type="text" name="dateFin" value="<?= e($item->getDateFinAdhFr()) ?>" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA">
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="idStatut" class="form-control" required>
                    <option value="">-- Choisir un statut --</option>
                    <?php foreach (Adherent::getStatuts() as $s): ?>
                        <option value="<?= (int)$s['Id_StatutAdh'] ?>" <?= (int)$s['Id_StatutAdh'] === $item->getIdStatutAdh() ? 'selected' : '' ?>><?= e($s['Libelle_StatutAdh'] ?? '') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                <button type="submit" class="btn-neon">Enregistrer les modifications</button>
                <a href="<?= url('/adherent') ?>" style="color: var(--text-gray); text-decoration: none;">Annuler</a>
            </div>
        </form>
    </div>
</div>
