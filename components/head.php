<?php
// Variables reçues : $translations, $title (facultatif), $description (facultatif)
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/styles.css">

    <title><?= htmlspecialchars($title ?? 'site4night') ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? $translations['site_description']) ?>">
</head>
