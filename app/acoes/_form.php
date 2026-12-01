<?php
$isEdit = isset($action['id']);
$values = array_merge($action ?? [], array_filter($_POST, 'is_string'));
?>
<?php if (isset($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="row g-4">
        <div class="col-12"><label class="form-label" for="oferta_id">Oferta de curso *</label><select class="form-select<?= isset($errors['oferta_id']) ? ' is-invalid' : '' ?>" id="oferta_id" name="oferta_id" required><option value="">Selecione</option><?php foreach ($offers as $offer): ?><option value="<?= (int) $offer['id'] ?>"<?= selected($values['oferta_id'] ?? $defaultOffer ?? '', $offer['id']) ?>><?= e(course_label($offer['curso']) . ' — ' . $offer['grau_academico'] . ' — ' . $offer['modalidade']) ?></option><?php endforeach; ?></select><div class="invalid-feedback"><?= e($errors['oferta_id'] ?? 'Selecione uma oferta.') ?></div></div>
        <div class="col-12">
            <label class="form-label" for="titulo">Título *</label>
            <input class="form-control<?= isset($errors['titulo']) ? ' is-invalid' : '' ?>" id="titulo" name="titulo" data-max-length="<?= ACTION_TITLE_MAX ?>" aria-describedby="titulo-limite titulo-erro" required value="<?= e($values['titulo'] ?? '') ?>">
            <div id="titulo-limite" class="form-text">Até <?= ACTION_TITLE_MAX ?> caracteres.</div>
            <div id="titulo-erro" class="invalid-feedback"><?= e($errors['titulo'] ?? 'Informe o título.') ?></div>
        </div>
        <div class="col-12">
            <label class="form-label" for="descricao">Descrição *</label>
            <textarea class="form-control<?= isset($errors['descricao']) ? ' is-invalid' : '' ?>" id="descricao" name="descricao" rows="5" data-max-length="<?= ACTION_DESCRIPTION_MAX_BYTES ?>" data-length-unit="bytes" aria-describedby="descricao-limite descricao-erro" required><?= e($values['descricao'] ?? '') ?></textarea>
            <div id="descricao-limite" class="form-text">Até <?= number_format(ACTION_DESCRIPTION_MAX_BYTES, 0, ',', '.') ?> bytes em UTF-8.</div>
            <div id="descricao-erro" class="invalid-feedback"><?= e($errors['descricao'] ?? 'Informe a descrição.') ?></div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="responsavel">Responsável *</label>
            <input class="form-control<?= isset($errors['responsavel']) ? ' is-invalid' : '' ?>" id="responsavel" name="responsavel" data-max-length="<?= ACTION_RESPONSIBLE_MAX ?>" aria-describedby="responsavel-limite responsavel-erro" required value="<?= e($values['responsavel'] ?? '') ?>">
            <div id="responsavel-limite" class="form-text">Até <?= ACTION_RESPONSIBLE_MAX ?> caracteres.</div>
            <div id="responsavel-erro" class="invalid-feedback"><?= e($errors['responsavel'] ?? 'Informe o responsável.') ?></div>
        </div>
        <div class="col-md-3"><label class="form-label" for="prazo">Prazo *</label><input class="form-control<?= isset($errors['prazo']) ? ' is-invalid' : '' ?>" type="date" id="prazo" name="prazo" min="1000-01-01" max="9999-12-31" required value="<?= e($values['prazo'] ?? '') ?>"><div class="invalid-feedback"><?= e($errors['prazo'] ?? 'Informe um prazo válido.') ?></div></div>
        <div class="col-md-3"><label class="form-label" for="situacao">Situação *</label><select class="form-select<?= isset($errors['situacao']) ? ' is-invalid' : '' ?>" id="situacao" name="situacao" required><?php foreach (['Planejada', 'Em andamento', 'Concluída'] as $status): ?><option value="<?= e($status) ?>"<?= selected($values['situacao'] ?? 'Planejada', $status) ?>><?= e($status) ?></option><?php endforeach; ?></select><div class="invalid-feedback"><?= e($errors['situacao'] ?? 'Selecione uma situação.') ?></div></div>
        <div class="col-12"><label class="form-label" for="anexo">Anexo opcional</label><input class="form-control<?= isset($errors['anexo']) ? ' is-invalid' : '' ?>" type="file" id="anexo" name="anexo" accept=".pdf,.png,.jpg,.jpeg,application/pdf,image/png,image/jpeg"><div class="form-text">PDF, PNG, JPG ou JPEG, com no máximo 2 MiB.</div><?php if (isset($errors['anexo'])): ?><div class="invalid-feedback"><?= e($errors['anexo']) ?></div><?php endif; ?></div>
        <?php if ($isEdit && $action['anexo_original']): ?><div class="col-12"><div class="current-attachment"><div><span>Anexo atual</span><strong><?= e($action['anexo_original']) ?></strong></div><a class="btn btn-sm btn-outline-primary" href="<?= e(url('acoes/anexo.php?id=' . $action['id'])) ?>" target="_blank">Abrir</a><div class="form-check"><input class="form-check-input" type="checkbox" name="remover_anexo" value="1" id="remover_anexo"><label class="form-check-label" for="remover_anexo">Remover anexo atual</label></div></div><p class="form-text">Ao selecionar um novo arquivo, o anexo atual será substituído.</p></div><?php endif; ?>
    </div>
    <div class="form-actions"><a class="btn btn-outline-secondary" href="<?= e(url('acoes/index.php')) ?>">Cancelar</a><button class="btn btn-primary" type="submit"><?= $isEdit ? 'Salvar alterações' : 'Cadastrar ação' ?></button></div>
</form>

