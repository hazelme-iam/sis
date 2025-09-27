<x-app-layout>
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 p-4">
            Welcome back, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span>!
        </h1>
    </div>
    
    <!-- White container wrapping all dashboard content -->
    <div class="bg-white rounded-md shadow-sm border p-6 w-full">

        <!-- Overview Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-4 lg:grid-cols-4 gap-6 pb-2 pt-2">

            <!-- Total Students -->
            <div class="card border-primary1 border-opacity-100 p-5 rounded-lg shadow flex justify-between items-center">
                <div>
                    <p class="text-gray-500">Total Students</p>
                    <p class="text-2xl font-semibold">1,250</p>
                </div>
                <div class="flex-shrink-0 bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center">
                    <i class="bi bi-people text-2xl text-blue-500"></i>
                </div>
            </div>

            <!-- Total Faculty -->
            <div class="card border-primary2 border-opacity-100 p-5 rounded-lg shadow flex justify-between items-center">
                <div>
                    <p class="text-gray-500">Total Faculty</p>
                    <p class="text-2xl font-semibold">85</p>
                </div>
                <div class="flex-shrink-0 bg-green-100 rounded-full w-12 h-12 flex items-center justify-center">
                    <i class="bi bi-person-bounding-box text-2xl text-green-500"></i>
                </div>
            </div>

            <!-- Current Enrollment Count -->
            <div class="card border-primary3 border-opacity-100 p-5 rounded-lg shadow flex justify-between items-center">
                <div>
                    <p class="text-gray-500">Current Enrollments</p>
                    <p class="text-2xl font-semibold">480</p>
                </div>
                <div class="flex-shrink-0 bg-yellow-100 rounded-full w-12 h-12 flex items-center justify-center">
                    <i class="bi bi-journal-check text-2xl text-yellow-500"></i>
                </div>
            </div>

            <!-- Active Courses / Sections -->
            <div class="card border-primary1 border-opacity-50 p-5 rounded-lg shadow flex justify-between items-center ">
                <div>
                    <p class="text-gray-500">Active Courses / Sections</p>
                    <p class="text-2xl font-semibold">32</p>
                </div>
                <div class="flex-shrink-0 bg-purple-100 rounded-full w-12 h-12 flex items-center justify-center">
                    <i class="bi bi-layers text-2xl text-purple-500"></i>
                </div>
            </div>

        </div>
        </div>
        
        <div class="p-2"></div>
        <div class="bg-white rounded-md shadow-sm border p-6 w-full">
        <!-- Charts / Graphs Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <!-- Enrollment Trends -->
            <div class="bg-white p-5 rounded-lg shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Enrollment Trends</h2>
                <canvas id="enrollmentTrendsChart" class="w-full h-64"></canvas>
            </div>

            <!-- Course Popularity -->
            <div class="bg-white p-5 rounded-lg shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Course Popularity</h2>
                <canvas id="coursePopularityChart" class="w-full h-64"></canvas>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="mt-6 flex flex-wrap gap-4">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Add Student</button>
            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Enroll Student</button>
            <button class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700 transition">Manage Users</button>
        </div>

        <!-- Notifications / Recent Activities -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Enrollments -->
            <div class="bg-white p-5 rounded-lg shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Recent Enrollments</h2>
                <ul class="divide-y divide-gray-200">
                    <li class="py-2 flex justify-between items-center">
                        <span>John Doe</span>
                        <span class="text-sm text-gray-500">Enrolled in Math 101</span>
                    </li>
                    <li class="py-2 flex justify-between items-center">
                        <span>Jane Smith</span>
                        <span class="text-sm text-gray-500">Enrolled in Science 102</span>
                    </li>
                    <!-- Add more dynamically -->
                </ul>
            </div>

            <!-- Pending Approvals -->
            <div class="bg-white p-5 rounded-lg shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Pending Approvals</h2>
                <ul class="divide-y divide-gray-200">
                    <li class="py-2 flex justify-between items-center">
                        <span>Mark Wilson</span>
                        <span class="text-sm text-red-500">Awaiting enrollment approval</span>
                    </li>
                    <li class="py-2 flex justify-between items-center">
                        <span>Emily Davis</span>
                        <span class="text-sm text-red-500">Awaiting enrollment approval</span>
                    </li>
                    <!-- Add more dynamically -->
                </ul>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Enrollment Trends Chart
        const ctxEnrollment = document.getElementById('enrollmentTrendsChart').getContext('2d');
        const enrollmentTrendsChart = new Chart(ctxEnrollment, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Enrollments',
                    data: [120, 150, 180, 200, 170, 220],
                    borderColor: '#6366F1',
                    backgroundColor: 'rgba(99, 102, 241, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true }
        });

        // Course Popularity Chart
        const ctxCourse = document.getElementById('coursePopularityChart').getContext('2d');
        const coursePopularityChart = new Chart(ctxCourse, {
            type: 'bar',
            data: {
                labels: ['Math 101', 'Science 102', 'History 103', 'Art 104'],
                datasets: [{
                    label: 'Students Enrolled',
                    data: [50, 70, 30, 40],
                    backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6']
                }]
            },
            options: { responsive: true }
        });
    </script>
</x-app-layout>
