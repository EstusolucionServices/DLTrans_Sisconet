<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Revisión App SisCoNet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 15px;
        }

        h1,
        h2,
        h3 {
            color: #0d6efd;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .screenshot {
            width: 100%;
            margin-top: 10px;
            border: 1px solid #ccc;
        }

        p {
            margin: 4px 0;
        }
    </style>
</head>

<body>
    <h1>App SisCoNet – DLTrans</h1>

    <h2>1. Resumen Técnico y Funcional</h2>
    <p><?= nl2br($summary_text) ?></p>

    <h2>2. Estado de la App</h2>
    <table>
        <tr>
            <th>Punto</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($status_table as $row): ?>
            <tr>
                <td><?= $row['point'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>3. Capturas de Pantalla</h2>
    <?php foreach ($screenshots as $img): ?>
        <p><?= basename($img) ?></p>
        <img src="<?= $img ?>" class="screenshot">
    <?php endforeach; ?>

    <h2>4. Notas GDPR / Privacidad</h2>
    <p><?= nl2br($gdpr_notes) ?></p>

    <h2>5. Soporte / Documentación</h2>
    <p><?= nl2br($support_notes) ?></p>
</body>

</html>