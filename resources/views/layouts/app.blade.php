<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel User Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN for quick styling (optional, very modern) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


    <style>
        /* Basic fallback for older browsers without Tailwind */
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            margin: 0;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        a {
            text-decoration: none;
            color: #2563eb;
        }
        button {
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 4px;
        }
        .min-h-screen{
            width: 1631px;
            
        }
        /* .shadow{
            width: 1224px;
        }
     .bg-gray-900{
         width: 1224px;
     }
     .bg-gray-100{
        width: 1466px;
     } */

    </style>
</head>
<body class="bg-gray-100 min-h-screen" style="overflow-x: hidden">
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- ================= MAIN CONTENT ================= --}}
  
        <div class=" mx-auto bg-white rounded shadow p-6">


            @yield('content')
       
    </main>

</body>
</html>
