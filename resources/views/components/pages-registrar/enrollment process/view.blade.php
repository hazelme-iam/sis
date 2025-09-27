<x-app-layout>
    <!-- Main Container -->
    <div x-data="{ showForm: false }" class="bg-white rounded-md shadow-sm border p-6 w-full space-y-8">

        <!-- Header -->
        <div class="border-b pb-4">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">
                <i class="bi bi-journal-plus"></i> Enrollment Process
            </h1>
            <p class="text-gray-500">Manage student enrollments here.</p>
        </div>

        <!-- Student Search / Add -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <!-- Search Bar -->
            <div class="w-full sm:w-2/3">
                <div class="relative">
                    <input type="text" 
                           placeholder="🔍 Search student by name or ID..." 
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 px-4 py-2">
                </div>
            </div>
            <!-- Add Student Button -->
            <button @click="showForm = !showForm" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow">
                <i class="bi bi-person-plus"></i> 
                <span x-text="showForm ? 'Close Form' : 'Add New Student'"></span>
            </button>
        </div>

        <!-- Enrollment Form (Toggle) -->
        <div x-show="showForm" 
             x-transition 
             class="bg-gray-50 border rounded-lg p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">
                <i class="bi bi-file-earmark-text"></i> Enrollment Form
            </h2>

            <form class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Personal Info -->
                <div>
                    <label class="block text-gray-600 mb-1">Full Name</label>
                    <input type="text" class="w-full border-gray-300 rounded-lg px-3 py-2 shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Contact Number</label>
                    <input type="text" class="w-full border-gray-300 rounded-lg px-3 py-2 shadow-sm">
                </div>

                <!-- Academic Info -->
                <div>
                    <label class="block text-gray-600 mb-1">Year Level</label>
                    <select class="w-full border-gray-300 rounded-lg px-3 py-2 shadow-sm">
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Course / Section</label>
                    <input type="text" class="w-full border-gray-300 rounded-lg px-3 py-2 shadow-sm">
                </div>

                <!-- Required Documents -->
                <div class="col-span-2">
                    <label class="block text-gray-600 mb-2">Required Documents</label>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="rounded text-indigo-600">
                            Form 137
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="rounded text-indigo-600">
                            Birth Certificate
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="rounded text-indigo-600">
                            Good Moral Certificate
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="col-span-2 flex justify-end">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow">
                        <i class="bi bi-check-circle"></i> Submit Enrollment
                    </button>
                </div>
            </form>
        </div>

        <!-- Enrollment Status Table -->
        <div>
            <h2 class="text-xl font-semibold text-gray-700 mb-4">
                <i class="bi bi-table"></i> Enrollment Status
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full border rounded-lg shadow-sm">
                    <thead class="bg-gray-100 text-gray-700 text-sm">
                        <tr>
                            <th class="px-4 py-2 text-left border">Student Name</th>
                            <th class="px-4 py-2 text-left border">Year</th>
                            <th class="px-4 py-2 text-left border">Course / Section</th>
                            <th class="px-4 py-2 text-center border">Status</th>
                            <th class="px-4 py-2 text-center border">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600">
                        <tr>
                            <td class="px-4 py-2 border">Juan Dela Cruz</td>
                            <td class="px-4 py-2 border">2nd Year</td>
                            <td class="px-4 py-2 border">BSIT - 2A</td>
                            <td class="px-4 py-2 text-center border">
                                <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">Pending</span>
                            </td>
                            <td class="px-4 py-2 text-center border space-x-2">
                                <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                    Approve
                                </button>
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                    Reject
                                </button>
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
