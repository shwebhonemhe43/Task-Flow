<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-50">

    <div class="flex min-h-screen">

        <aside class="fixed left-0 top-0 w-64 h-screen bg-white border-r flex flex-col">

            <div class="p-6 border-b flex items-center gap-3">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                    <img src="..```````````````````/public/assets/images/logo.jpeg" alt="">
                </div>
                <h1 class="text-xl font-bold">TaskFlow</h1>
            </div>

            <nav class="p-4 flex-1 space-y-2">

                <a href="#" class="block bg-yellow-100 text-yellow-600 p-3 rounded-xl font-medium">
                    <i class="bi bi-house-door pe-2"></i>
                    Dashboard
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-clipboard-check pe-2"></i>
                    My Tasks
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-folder pe-2"></i>
                    Categories
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-calendar pe-2"></i>
                    Calendar
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-lightning-charge pe-2"></i>
                    Focus Mode
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-download pe-2"></i>
                    Export
                </a>

                <a href="#" class="block p-3 rounded-xl hover:bg-gray-100">
                    <i class="bi bi-person pe-2"></i>
                    Profile
                </a>

            </nav>

            <div class="p-4 ms-3 border-t">
                <a href="#" class="text-red-500 hover:text-red-600">
                    <i class="bi bi-box-arrow-right pe-2"></i>
                    Logout
                </a>
            </div>

        </aside>

        <main class="flex-1 ml-64">

            <header class="fixed top-0 left-64 right-0 bg-white border-b p-5 flex justify-between items-center z-50">

                <input type="text" placeholder="Search tasks..." class="border rounded-xl px-4 py-2 w-80">

                <div class="flex items-center gap-4">

                    <button><i class="bi bi-moon"></i></button>
                    <button><i class="bi bi-bell"></i></button>

                    <div class="w-10 h-10 rounded-full bg-yellow-500 text-white flex items-center justify-center">
                        AM
                    </div>

                    <div>
                        <h3 class="font-semibold">
                            Alex Morgan
                        </h3>
                        <p class="text-sm text-gray-500">
                            Free Plan
                        </p>
                    </div>

                </div>

            </header>

            <section class="p-6 pt-24">

                <div>
                    <h2 class="text-xl font-bold">
                        Good Morning, Alex 👋
                    </h2>

                    <p class="text-gray-500 mt-2">
                        You have 4 tasks that need attention.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-5 mt-8">

                    <div class="bg-white p-6 rounded-2xl border">
                        <h3 class="text-4xl font-bold">10</h3>
                        <p class="text-gray-500 mt-2">Total Tasks</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border">
                        <h3 class="text-4xl font-bold text-green-500">3</h3>
                        <p class="text-gray-500 mt-2">Completed</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border">
                        <h3 class="text-4xl font-bold text-yellow-500">2</h3>
                        <p class="text-gray-500 mt-2">In Progress</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border">
                        <h3 class="text-4xl font-bold text-red-500">2</h3>
                        <p class="text-gray-500 mt-2">Overdue</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border">
                        <h3 class="text-4xl font-bold text-blue-500">2</h3>
                        <p class="text-gray-500 mt-2">Productivity</p>
                    </div>

                </div>

                <div class="grid lg:grid-cols-3 gap-6 mt-8">

                    <div class="lg:col-span-2 bg-white rounded-2xl border p-6">

                        <div class="flex justify-between mb-6">

                            <div>
                                <h3 class="text-xl font-semibold">
                                    Weekly Productivity
                                </h3>

                                <p class="text-gray-500">
                                    Task completion rate by day
                                </p>
                            </div>

                            <div class="flex items-center">
                                <span class="bg-yellow-50 text-yellow-600 px-3 py-1 rounded-full text-sm">
                                    Aug 14 - 20
                                </span>
                            </div>

                        </div>

                        <canvas id="weeklyChart"></canvas>

                    </div>

                    <div class="bg-white rounded-2xl border p-6">

                        <h3 class="text-xl font-semibold mb-6">
                            Overall Progress
                        </h3>

                        <div class="w-48 mx-auto">
                            <canvas id="progressChart"></canvas>
                        </div>

                        <div class="text-center mt-4">
                            <h2 class="text-3xl font-bold text-yellow-500">
                                30%
                            </h2>

                            <p class="text-gray-500">
                                3 of 10 tasks completed
                            </p>
                        </div>

                        <div class="mt-8 space-y-3">

                            <div class="flex justify-between">
                                <span class="text-green-500">
                                    Completed
                                </span>
                                <span>3</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-yellow-500">
                                    In Progress
                                </span>
                                <span>2</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-red-500">
                                    Overdue
                                </span>
                                <span>2</span>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="bg-white rounded-2xl border p-6 mt-8">

                    <div class="flex justify-between items-center mb-6">

                        <h3 class="text-xl font-semibold">
                            Recent Tasks
                        </h3>

                        <a href="#" class="text-yellow-500">
                            View All
                        </a>

                    </div>

                    <div class="space-y-5">

                        <div class="flex justify-between border-b pb-4">
                            <div>
                                <h4 class="font-semibold">
                                    Redesign onboarding flow
                                </h4>
                                <p class="text-gray-500">
                                    Due Aug 22, 2026
                                </p>
                            </div>

                            <div class="flex items-center">
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full">
                                    In Progress
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between border-b pb-4">
                            <div>
                                <h4 class="font-semibold">
                                    Q3 Financial Review
                                </h4>
                                <p class="text-gray-500">
                                    Due Aug 18, 2026
                                </p>
                            </div>

                            <div class="flex items-center">
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full">
                                    Overdue
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between border-b pb-4">
                            <div>
                                <h4 class="font-semibold">
                                    Morning Workout
                                </h4>
                                <p class="text-gray-500">
                                    Due Today
                                </p>
                            </div>

                            <div class="flexx items-center">
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full">
                                    Completed
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between">
                            <div>
                                <h4 class="font-semibold">
                                    Read Clean Architecture
                                </h4>
                                <p class="text-gray-500">
                                    Due Aug 25, 2026
                                </p>
                            </div>

                            <div class="flex items-center">
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full">
                                    In Progress
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>

    <script>
        const weeklyCtx = document.getElementById('weeklyChart');

        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    data: [72, 88, 61, 94, 78, 45, 30],
                    backgroundColor: [
                        '#f59e0b',
                        '#22c55e',
                        '#f59e0b',
                        '#22c55e',
                        '#f59e0b',
                        '#d1d5db',
                        '#3b82f6'
                    ],
                    borderRadius: 12
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        const progressCtx = document.getElementById('progressChart');

        new Chart(progressCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [30, 70],
                    backgroundColor: [
                        '#3b82f6',
                        '#e5e7eb'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>

</body>

</html>