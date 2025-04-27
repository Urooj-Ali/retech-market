<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReTech-Market | Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #bfdbfe, #bbf7d0); /* Updated background */
        }
        .btn-primary {
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.25);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }
        .btn-secondary {
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(34, 197, 94, 0.25);
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(34, 197, 94, 0.3);
        }
    </style>
</head>
<body class="relative min-h-screen">
<!-- Background Pattern -->
<div class="absolute inset-0 bg-[radial-gradient(#edf2f7_1px,transparent_1px)] [background-size:16px_16px] opacity-5"></div>


<!-- Main Content -->
<div class="relative min-h-screen flex flex-col items-center justify-center p-6 max-w-4xl mx-auto">
    <!-- Logo Section Using Component -->
    <div class="mb-10 text-center">
        <x-logo size="xl" class="mx-auto mb-6" />
        <h1 class="text-4xl font-bold text-gray-800 mb-3">ReTech-Market</h1>
        <p class="text-lg text-gray-600 max-w-lg">
            A peer-to-peer marketplace for used electronics.<br>
            <span class="font-medium text-blue-600">No middleman fees - connect directly with sellers.</span>
        </p>
    </div>

    <!-- Auth Buttons -->
    <div class="flex flex-col sm:flex-row gap-5 mb-14 w-full sm:w-auto">
        <a href="/login" class="btn-primary px-10 py-4 bg-blue-600 text-white rounded-lg font-medium text-center text-lg">
            Login
        </a>
        <a href="/register" class="btn-secondary px-10 py-4 bg-green-500 text-white rounded-lg font-medium text-center text-lg">
            Register
        </a>
    </div>

    <!-- Navigation -->
    <div class="absolute top-6 right-0 flex gap-4">
        <a href="/about" class="text-blue-600 hover:text-blue-800 font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
            About Us
        </a>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-6 left-0 right-0 text-center">
        <p class="text-sm text-gray-500">
            ♻️ Reducing e-waste since 2025
        </p>
    </div>
</div>
</body>
</html>
