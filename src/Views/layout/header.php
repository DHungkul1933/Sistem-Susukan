<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Susukan Girang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/all.min.css">
    <style>
        :root { --sidebar-bg: #1e293b; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .sidebar { height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; width: 260px; z-index: 1000; overflow-y: auto; }
        .main-content { margin-left: 260px; padding: 20px; min-height: 100vh; transition: 0.3s; }
        .nav-link { color: #94a3b8; padding: 12px 20px; border-radius: 10px; margin: 5px 15px; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
    </style>
</head>
<body>