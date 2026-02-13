<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/home.css">
</head>
<body>

    @include('admin.partials.navbar')


    @include('admin.partials.footer') 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JS untuk Toggle Sidebar -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar.style.marginLeft === '-250px') {
            sidebar.style.marginLeft = '0';
        } else {
            sidebar.style.marginLeft = '-250px';
        }
    }

    // Responsive: tutup sidebar saat layar kecil
    window.addEventListener('resize', function () {
        const sidebar = document.getElementById('sidebar');
        if (window.innerWidth < 992) {
            sidebar.style.marginLeft = '-250px';
        } else {
            sidebar.style.marginLeft = '0';
        }
    });

    // Inisialisasi
    window.dispatchEvent(new Event('resize'));
</script>
</div>
</html>
