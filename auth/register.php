<?php
require_once __DIR__ . '/../src/controllers/RegisterController.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TaskFlow Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center py-10">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                <img src="../public/assets/images/logo.jpeg" alt="">
            </div>

            <h1 class="text-4xl font-bold text-yellow-500 mt-6">
                Create your account
            </h1>

            <p class="text-gray-500 mt-2">
                Start organizing smarter with TaskFlow
            </p>
        </div>
        <form method="POST" action="">
            <div class="bg-white border rounded-3xl shadow-md p-8">

            <?php if (!empty($message)) { ?>
                <p class="text-center text-green-600 mb-4">
            <?php echo htmlspecialchars($message); ?>
                </p>
            <?php } ?>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700 mb-2">
                        Full name
                    </label>

                    <input type="text" id="name" name="name" placeholder="Alex Morgan" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700 mb-2">
                        Email address
                    </label>

                    <input type="email" placeholder="you@example.com" id="email" name="email" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <div class="grid grid-cols-2 gap-4 mb-3">

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Age
                        </label>

                        <input type="number" placeholder="Your age" id="age" name="age"
                            class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Gender
                        </label>


                        <select id="gender" name="gender"
                            class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            <option value="Prefer not to say">Prefer not to say</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700 mb-2">
                        Region
                    </label>

                    <input type="text" placeholder="City, State, or Region" id="region" name="region"
                        class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input type="password" placeholder="Minimum 8 characters" id="password" name="password" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-gray-700 mb-2">
                        Confirm Password
                    </label>

                    <input type="password" placeholder="Repeat your password" id="cpassword" name="cpassword"
                        class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>

                <button type="submit" name="btnRegister"
                    class="w-full bg-yellow-500 text-white py-3 rounded-xl font-semibold hover:bg-yellow-600">
                    Create Account
                </button>
     
        <div class="flex items-center my-3">
            <hr class="flex-grow">
            <span class="px-3 text-gray-400">or</span>
            <hr class="flex-grow">
        </div>

        <button type="button" class="w-full border py-3 rounded-xl flex justify-center items-center gap-3 hover:bg-gray-50">
            <div class="w-5 h-5 flex items-center justify-center">
                <img src="../public/assets/images/googlelogo.png" alt="">
            </div>
            Continue with Google
        </button>

        <p class="text-center text-gray-600 mt-6">
            Already have an account?
            <a href="login.php" class="text-yellow-500 font-semibold hover:underline">
                Sign in
            </a>
        </p>

    </div>

       </form>

    <div class="text-center mt-6">
        <a href="index.html" class="text-gray-500 hover:text-yellow-500">
            ← Back to Home
        </a>
    </div>

    </div>

</body>

</html>