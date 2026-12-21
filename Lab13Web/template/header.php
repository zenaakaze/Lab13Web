<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header { background: #1f3a5f; color: #fff; padding: 12px 20px; }
        header h1 { margin: 0; font-size: 1.4rem; }
        .layout { display: flex; min-height: 70vh; }
        aside { width: 200px; background: #eef2f7; padding: 16px; }
        aside nav a { display: block; margin-bottom: 8px; color: #1f3a5f; text-decoration: none; }
        main { flex: 1; padding: 20px; }
        footer { background: #eef2f7; text-align: center; padding: 10px; }
        label { display: inline-block; margin-top: 8px; }
        table { border-collapse: collapse; }
        article { border-bottom: 1px solid #ccc; padding: 8px 0; }
    </style>
</head>
<body>
<header><h1>Lab10Web</h1></header>
<div class="layout">
<aside>
<?php include __DIR__ . "/sidebar.php"; ?>
</aside>
<main>
