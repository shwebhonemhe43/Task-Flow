<?php
require_once __DIR__ . '/../src/controllers/LoginController.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">
        <div class="text-center mb-5 mt-8">
            <div class="w-16 h-16 bg-yellow-500 text-white text-3xl font-bold rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                <img src="/public/assets/images/logo.jpeg" alt="">
            </div>

            <h1 class="text-4xl font-bold mt-3 text-gray-900">
                Welcome back
            </h1>

            <p class="text-gray-500 mt-2">
                Sign in to your TaskFlow account
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow-md border p-8">
            <form method="POST" action="">
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">
                        Email address
                    </label>

                    <input type="email" id="email" name="email" required placeholder="alex.morgan@example.com" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        Password
                    </label>

                    <input type="password" placeholder="••••••••" id="password" name="password" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500"
                    >
                </div>

                <div class="flex justify-between items-center my-5">

                    <a href="#" class="text-yellow-500 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" name="btnLogin" class="w-full bg-yellow-500 text-white py-3 rounded-xl font-semibold hover:bg-yellow-600">
                    Sign In
                </button>

                <div class="flex items-center my-3">
                    <hr class="flex-grow">
                    <span class="px-3 text-gray-400">or</span>
                    <hr class="flex-grow">
                </div>

                <button class="w-full border py-3 rounded-xl flex items-center justify-center gap-3 hover:bg-gray-50">
                    <!-- <span class="text-red-500 font-bold">G</span> -->
                    <div class="w-5 h-5 flex items-center justify-center">
                        <img src="/public/assets/images/googlelogo.png" alt="">
                    </div>
                    Continue with Google
                </button>

                <p class="text-center mt-6 text-gray-600">
                    Don't have an account?
                    <a href="register.php" class="text-yellow-500 font-semibold hover:underline">
                        Create one
                    </a>
                </p>
            </form>

        </div>

        <div class="text-center mt-6">
            <a href="index.html" class="text-gray-500 hover:text-yellow-500">
                ← Back to Home
            </a>
        </div>

    </div>

</body>
</html>