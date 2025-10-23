<?php
// layout.php — minimal layout + navbar
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>A5 Maintenance</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 2rem; }
    header { display:flex; gap:1rem; align-items:center; margin-bottom:1.5rem; }
    nav a { margin-right: 0.75rem; text-decoration:none; padding: .4rem .6rem; border-radius:.5rem; border:1px solid #ccc; }
    nav a:hover { background:#f6f6f6; }
    form { display:grid; gap:.6rem; max-width: 560px; }
    label { font-weight:600; margin-top:.2rem; }
    input, select { padding:.45rem; border:1px solid #ccc; border-radius:.4rem; }
    button { padding:.55rem .8rem; border-radius:.6rem; border:1px solid #999; cursor:pointer; }
    .ok { color: #0a7a25; font-weight:600; }
    .err { color: #b30000; font-weight:600; white-space: pre-wrap; }
    .card { border:1px solid #e4e4e4; padding:1rem; border-radius: .8rem; box-shadow:0 .5rem 1rem rgba(0,0,0,0.03); }
    footer { margin-top:2rem; font-size:.9rem; color:#666; }
  </style>
</head>
<body>
<header>
  <strong>A5 – Maintenance</strong>
  <nav>
    <a href="/index.php">Maintenance</a>
  </nav>
</header>
<div class="content">
