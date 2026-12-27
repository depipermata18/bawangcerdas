<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#173F32">
    <title>BAWANGCERDAS AI — Smart Farming Nganjuk</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bawangcerdas.png') }}">

    <!-- Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Interactive map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('dashboard.css.utama')
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}">
</head>

<body>

    <!-- Mobile Overlay -->
    <div id="overlay" class="overlay hidden fixed inset-0 bg-black/40 z-40 lg:hidden"></div>

    @include('dashboard.sections.navbar')
<!-- Main Content -->
    <main class="lg:ml-[260px] min-h-screen">

        @include('dashboard.sections.header')
<!-- Dashboard Content -->
        <div class="p-5 md:p-8 max-w-[1500px] mx-auto space-y-7">

            @include('dashboard.sections.hero')
@include('dashboard.sections.pilih-tahun')
@include('dashboard.sections.ringkasan')
@include('dashboard.sections.cuaca-analisis')
@include('dashboard.sections.monitoring')
@include('dashboard.sections.sebaran-peta')
@include('dashboard.sections.analitik')
@include('dashboard.sections.ai-insight')
@include('dashboard.sections.footer')



        </div>
    </main>

    <!-- JAVASCRIPT -->
    @include('dashboard.js.dashboard')



    <!-- Cinematic motion layer: visual-only, existing app logic remains intact -->
    







@include('dashboard.js.sidebar-scrollspy-mobile')









@include('dashboard.css.professional-pdf-print')

@include('dashboard.js.professional-pdf-export')
@include('dashboard.js.kesimpulan-pdf')












@include('dashboard.js.bawangcerdas-sticky-glass-header-behavior')














@include('dashboard.js.juara-dropdown-script')

</body>
</html>


