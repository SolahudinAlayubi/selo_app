<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul'] ?? 'Our UMKM'; ?></title>
    
    <!-- Bootstrap CSS Grid & Flexbox -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
    <script>
        const BASEURL = '<?= BASEURL; ?>';
    </script>
    <style>
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
        .notification-dropdown { min-width: 300px; max-height: 400px; overflow-y: auto; }
        .notification-item { border-bottom: 1px solid #eee; padding: 10px; font-size: 0.85rem; }
    </style>
</head>
<body>