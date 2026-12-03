<?php
/**
 * Tabla de multiplicar en PHP (del 1 al 10)
 * Permite cambiar el número por parámetro GET (?num=7) o línea de comandos (php tabla_multiplicar.php 7)
 */

// Obtener el número desde CLI, GET o usar 5 por defecto
$numero = 5;
if (php_sapi_name() === 'cli' && isset($argv[1]) && is_numeric($argv[1])) {
    $numero = (int) $argv[1];
} elseif (isset($_GET['num']) && is_numeric($_GET['num'])) {
    $numero = (int) $_GET['num'];
}

$esCli = (php_sapi_name() === 'cli');

if ($esCli) {
    echo "=== Tabla de multiplicar del {$numero} ===\n";
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "{$numero} x {$i} = {$resultado}\n";
    }
} else {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Multiplicar del <?= htmlspecialchars((string)$numero) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 400px; margin: 40px auto; padding: 0 16px; }
        form { margin-bottom: 20px; display: flex; gap: 8px; }
        input[type="number"] { padding: 8px; width: 100px; font-size: 16px; }
        button { padding: 8px 16px; font-size: 16px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 12px; border-bottom: 1px solid #ddd; text-align: center; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Tabla del <?= htmlspecialchars((string)$numero) ?></h2>
    <form method="get">
        <input type="number" name="num" value="<?= htmlspecialchars((string)$numero) ?>" required>
        <button type="submit">Calcular</button>
    </form>
    <table>
        <tbody>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <tr>
                    <td><?= $numero ?> &times; <?= $i ?></td>
                    <td>=</td>
                    <td><strong><?= $numero * $i ?></strong></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>
</body>
</html>
<?php
}
