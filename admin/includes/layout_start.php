<?php
/**
 * Начало layout админ-панели
 * Включает: head, sidebar, topbar, открывает content
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <?php include __DIR__ . '/head.php'; ?>
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="md:ml-64 min-h-screen flex flex-col pb-20 md:pb-0">
        <?php include __DIR__ . '/topbar.php'; ?>

        <main class="flex-1 p-4 md:p-6">
