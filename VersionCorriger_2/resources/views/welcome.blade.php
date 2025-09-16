<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MyAssur</title>

        <!-- Favicon -->
        <link rel="shortcut icon" href="assets/img/favicon.png">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">

        <!-- Font family -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Fontawesome CSS -->
        <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">

        <!-- Feather CSS -->
        <link rel="stylesheet" href="{{asset('assets/plugins/feather/feather.css')}}">

        <!-- Datepicker CSS -->
        <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">

        <!-- Datatables CSS -->
        <link rel="stylesheet" href="{{asset('assets/plugins/datatables/datatables.min.css')}}">

        <!-- Layout JS -->
        <script src="{{asset('assets/js/layout.js')}}"></script>

        <!-- Main CSS -->
        <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
        
        <!-- Dashboard Custom CSS -->
        <link rel="stylesheet" href="{{asset('resources/css/dashboard-custom.css')}}">

        <style>
            body {
                font-family: "Inter", sans-serif !important;
                font-size: 14px !important;
                color: #878A99 !important;
                line-height: 1.5 !important;
                background-color: #F7F8F9 !important;
            }
            
            /* Améliorations supplémentaires */
            .card {
                border: none;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                transition: all 0.3s ease;
            }
            
            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            }
            
            .table th {
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
                border-bottom: 2px solid #dee2e6;
            }
            
            .badge {
                font-weight: 500;
                padding: 0.5rem 0.75rem;
            }
            
            .btn {
                font-weight: 500;
                transition: all 0.2s ease;
            }
            
            .btn:hover {
                transform: translateY(-1px);
            }
        </style>

        @vite(['resources/js/app.js'])

    </head>
    <body>
        <div id="app" class="body"></div>

        <!-- jQuery -->
        <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>

        <!-- Bootstrap Core JS -->
        <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>

        <!-- Feather Icon JS -->
        <script src="{{asset('assets/js/feather.min.js')}}"></script>

        <!-- Slimscroll JS -->
        <script src="{{asset('assets/plugins/slimscroll/jquery.slimscroll.min.js')}}"></script>

        <!-- Chart JS -->
        {{-- <script src="assets/plugins/apexchart/apexcharts.min.js"></script>
        <script src="assets/plugins/apexchart/chart-data.js"></script> --}}

        <!-- Theme Settings JS -->
        <script src="{{asset('assets/js/theme-settings.js')}}"></script>
        <script src="{{asset('assets/js/greedynav.js')}}"></script>

        <!-- Custom JS -->
        <script src="{{asset('assets/js/script.js')}}"></script>

    </body>
</html>
