<?php
$assetBase = BASE_URL !== '' ? rtrim(BASE_URL, '/') : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($assetBase === '/' || $assetBase === '.') $assetBase = '';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Praktikum 11 — Autentikasi PHP</title><link rel="stylesheet" href="<?= h($assetBase . '/assets/style.css') ?>?v=2"></head><body><header class="top"><a class="brand" href="<?= h(url(Auth::check()?'dashboard/index':'auth/login')) ?>">Lab10Web <span>Praktikum 11</span></a><span>Autentikasi & Manajemen Sesi</span></header><main class="layout">
