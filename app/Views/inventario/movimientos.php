<?= $this->extend('inventario/layout') ?>

<?= $this->section('content') ?>
<section class="panel">
    <form class="filters" method="get" action="<?= site_url('inventario/movimientos') ?>">
        <label>
            <span>Buscar</span>
            <input type="search" name="q" value="<?= esc($busqueda) ?>" placeholder="Producto, SKU o motivo">
        </label>
        <label>
            <span>Tipo</span>
            <select name="tipo">
                <option value="">Todos</option>
                <option value="Entrada" <?= $tipo === 'Entrada' ? 'selected' : '' ?>>Entrada</option>
                <option value="Salida" <?= $tipo === 'Salida' ? 'selected' : '' ?>>Salida</option>
                <option value="Ajuste" <?= $tipo === 'Ajuste' ? 'selected' : '' ?>>Ajuste</option>
            </select>
        </label>
        <label>
            <span>Desde</span>
            <input type="date" name="desde" value="<?= esc($desde) ?>">
        </label>
        <label>
            <span>Hasta</span>
            <input type="date" name="hasta" value="<?= esc($hasta) ?>">
        </label>
        <button class="button" type="submit">Filtrar</button>
        <a class="button button-outline" href="<?= site_url('inventario/movimientos') ?>">Limpiar</a>
    </form>
    <?php if ($movimientos === []): ?>
        <p class="empty-state">No hay movimientos de inventario registrados.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Fecha</th><th>Tipo</th><th>Producto</th><th>Motivo</th><th>Cantidad</th><th>Antes</th><th>Después</th><th>Usuario</th></tr></thead>
            <tbody><?php foreach ($movimientos as $movimiento): ?>
                <tr>
                    <td><?= esc($movimiento['creado_en']) ?></td><td><?= esc($movimiento['tipo']) ?></td>
                    <td><strong><?= esc($movimiento['producto']) ?></strong><small class="cell-subtitle"><?= esc($movimiento['sku']) ?></small></td>
                    <td><?= esc($movimiento['motivo']) ?></td>
                    <td><?= number_format((float) $movimiento['cantidad'], 3) ?> <?= esc($movimiento['unidad_medida']) ?></td>
                    <td><?= number_format((float) $movimiento['stock_anterior'], 3) ?></td>
                    <td><?= number_format((float) $movimiento['stock_nuevo'], 3) ?></td>
                    <td><?= esc(trim($movimiento['usuario'] . ' ' . $movimiento['apellido_usuario'])) ?></td>
                </tr>
            <?php endforeach ?></tbody>
        </table></div>
        <div class="pager-wrap"><?= $pager ?></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
