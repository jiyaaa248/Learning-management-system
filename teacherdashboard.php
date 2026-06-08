<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect - Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s;
        }
        .sidebar-collapsed {
            width: 70px;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .logo-text {
            display: none;
        }
        .content-expanded {
            margin-left: 70px;
        }
        .video-thumbnail:hover .play-icon {
            opacity: 1;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-indigo-800 text-white h-screen fixed top-0 left-0 w-64 p-4 flex flex-col">
            <div class="flex items-center mb-10">
                <img src="https://placehold.co/40x40" alt="EduConnect logo with graduation cap icon" class="mr-2">
                <span class="logo-text text-xl font-bold">EduConnect</span>
            </div>
            <button id="toggleSidebar" class="mb-6 text-left hover:bg-indigo-700 p-2 rounded-lg">
                <i class="fas fa-bars"></i>
                <span class="sidebar-text ml-2">Collapse Menu</span>
            </button>
            <div class="mb-8">
                <div class="text-xs uppercase text-indigo-300 font-bold mb-4 sidebar-text">Main Menu</div>
                <ul>
                    <li class="mb-2">
                        <a href="#" class="flex items-center p-2 rounded-lg bg-indigo-700">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="sidebar-text ml-2">Dashboard</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="flex items-center p-2 rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span class="sidebar-text ml-2">My Courses</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="flex items-center p-2 rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-graduation-cap"></i>
                            <span class="sidebar-text ml-2">Students</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="flex items-center p-2 rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-tasks"></i>
                            <span class="sidebar-text ml-2">Assignments</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="mt-auto">
                <div class="flex items-center p-2 hover:bg-indigo-700 rounded-lg cursor-pointer">
                    <img src="https://placehold.co/40x40" alt="Teacher profile picture" class="rounded-full w-8 h-8">
                    <div class="ml-2 sidebar-text">
                        <div class="font-medium">Dr. Sarah Johnson</div>
                        <div class="text-xs text-indigo-300">Math Department</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div id="mainContent" class="content-expanded ml-64 p-6 w-full">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Teacher Dashboard</h1>
                <div class="flex items-center">
                    <div class="relative mr-4">
                        <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        New Course
                    </button>
                </div>
            </header>

            <!-- Dashboard Tabs -->
            <div class="bg-white rounded-lg shadow-lg mb-6">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <button class="tab-button active py-4 px-6 border-b-2 border-indigo-500 font-medium text-indigo-600" data-tab="overview">
                            Overview
                        </button>
                        <button class="tab-button py-4 px-6 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="courses">
                            Courses
                        </button>
                        <button class="tab-button py-4 px-6 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="students">
                            Students
                        </button>
                        <button class="tab-button py-4 px-6 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="resources">
                            Resources
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Tab Contents -->
            <div id="overview" class="tab-content active">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-800">Active Courses</h3>
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">5</span>
                        </div>
                        <p class="text-gray-600">You currently have 5 active courses running</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 mt-4 inline-flex items-center">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-800">Students Enrolled</h3>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">127</span>
                        </div>
                        <p class="text-gray-600">Total students enrolled in your courses</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 mt-4 inline-flex items-center">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-800">Pending Assignments</h3>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">23</span>
                        </div>
                        <p class="text-gray-600">Assignments waiting for your review</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 mt-4 inline-flex items-center">
                            Review Now <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Recent Activities</h2>
                    <div class="space-y -4">
                        <div class="flex items-start border-b pb-4">
                            <div class="flex-shrink-0 mr-3">
                                <div class="bg-indigo-100 text-indigo-800 rounded-full p-2">
                                    <i class="fas fa-video"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-medium">You uploaded a new video to "Advanced Calculus"</p>
                                <p class="text-sm text-gray-500">2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-start border-b pb-4">
                            <div class="flex-shrink-0 mr-3">
                                <div class="bg-green-100 text-green-800 rounded-full p-2">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-medium">5 students submitted "Week 3 Assignment"</p>
                                <p class="text-sm text-gray-500">Yesterday</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <div class="bg-blue-100 text-blue-800 rounded-full p-2">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-medium">New student enrolled in your "Linear Algebra" course</p>
                                <p class="text-sm text-gray-500">2 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Tab -->
            <div id="courses" class="tab-content">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">My Courses</h2>
                        <button id="createCourseBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Create New Course
                        </button>
                    </div>

                    <!-- Course Creation Modal (hidden by default) -->
                    <div id="courseCreationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium">Create New Course</h3>
                                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-500">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <form id="courseForm">
                                <div class="mb-4">
                                    <label for="courseTitle" class="block text-sm font-medium text-gray-700 mb-1">Course Title</label>
                                    <input type="text" id="courseTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                </div>
                                <div class="mb-4">
                                    <label for="courseDescription" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea id="courseDescription" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                                </div>
                                <div class="mb-4">
                                    <label for="courseCategory" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                    <select id="courseCategory" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                        <option value="math">Mathematics</option>
                                        <option value="science">Science</option>
                                        <option value="history">History</option>
                                        <option value="language">Language</option>
                                    </select>
                                </div>
                                <div class="mt-6">
                                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700">
                                        Create Course
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Course Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Course Card 1 -->
                        <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="relative">
                                <img src="https://placehold.co/600x400" alt="Advanced Calculus course cover image showing mathematical equations" class="w-full h-48 object-cover">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent text-white p-4">
                                    <h3 class="font-bold text-lg">Advanced Calculus</h3>
                                    <p class="text-sm">32 students enrolled</p>
                                </div>
                            </div>
                            <div class="p-4 bg-white">
                                <p class="text-gray-600 mb-4">Master advanced calculus concepts with real-world applications</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-indigo-600">
                                        <i class="fas fa-video mr-1"></i> 12 Lectures
                                    </span>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 2 -->
                        <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="relative">
                                <img src="https://placehold.co/600x400" alt="Linear Algebra course cover image showing matrices and vectors" class="w-full h-48 object-cover">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent text-white p-4">
                                    <h3 class="font-bold text-lg">Linear Algebra</h3>
                                    <p class="text-sm">28 students enrolled</p>
                                </div>
                            </div>
                            <div class="p-4 bg-white">
                                <p class="text-gray-600 mb-4">Fundamentals of linear algebra and its practical applications</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-indigo-600">
                                        <i class="fas fa-video mr-1"></i> 8 Lectures
                                    </span>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 3 -->
                        <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="relative">
                                <img src="https://placehold.co/600x400" alt="Data Structures course cover image showing code and abstract data visualization" class="w-full h-48 object-cover">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent text-white p-4">
                                    <h3 class="font-bold text-lg">Data Structures</h3>
                                    <p class="text-sm">45 students enrolled</p>
                                </div>
                            </div>
                            <div class="p-4 bg-white">
                                <p class="text-gray-600 mb-4">Essential data structures and algorithms with hands-on coding</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-indigo-600">
                                        <i class="fas fa-video mr-1"></i> 15 Lectures
                                    </span>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Management Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-6">Course Content Management</h2>
                    
                    <!-- Course Selection -->
                    <div class="mb-6">
                        <label for="courseSelect" class="block text-sm font-medium text-gray-700 mb-1">Select Course</label>
                        <select id="courseSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">-- Select Course --</option>
                            <option value="calc">Advanced Calculus</option>
                            <option value="algebra">Linear Algebra</option>
                            <option value="ds">Data Structures</option>
                        </select>
                    </div>

                    <!-- Content Management Tabs -->
                    <div class="border-b border-gray-200 mb-6">
                        <nav class="flex -mb-px">
                            <button class="content-tab-button active py-3 px-4 border-b-2 border-indigo-500 font-medium text-indigo-600" data-section="videos">
                                Videos
                            </button>
                            <button class="content-tab-button py-3 px-4 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-section="assignments">
                                Assignments
                            </button>
                            <button class="content-tab-button py-3 px-4 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-section="resources">
                                Resources
                            </button>
                            <button class="content-tab-button py-3 px-4 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-section="students">
                                Students
                            </button>
                        </nav>
                    </div>

                    <!-- Videos Section -->
                    <div id="videos" class="content-section active">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium">Course Videos</h3>
                            <button id="uploadVideoBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                                <i class="fas fa-upload mr-2"></i>
                                Upload Video
                            </button>
                        </div>

                        <!-- Video Upload Modal -->
                        <div id="videoUploadModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-medium">Upload Video</h3>
                                    <button id="closeVideoModalBtn" class="text-gray-400 hover:text-gray-500">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <form id="videoUploadForm">
                                    <div class="mb-4">
                                        <label for="videoTitle" class="block text-sm font-medium text-gray-700 mb-1">Video Title</label>
                                        <input type="text" id="videoTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                    </div>
                                    <div class="mb-4">
                                        <label for="videoDescription" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea id="videoDescription" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label for="videoFile" class="block text-sm font-medium text-gray-700 mb-1">Video File</label>
                                        <div class="mt-1 flex items-center">
                                            <label for="videoFile" class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-md text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50">
                                                <span>Choose file</span>
                                                <input id="videoFile" type="file" class="sr-only">
                                            </label>
                                            <span class="ml-2 text-sm text-gray-500">MP4, MOV, or AVI</span>
                                        </div>
                                    </div>
                                    <div class="mt-6">
                                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700">
                                            Upload Video
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Video List -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Video Item 1 -->
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                <div class="relative">
                                    <img src="https://placehold.co/600x400" alt="Video thumbnail for Advanced Calculus - Limits and Continuity" class="w-full h-40 object-cover">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="play-icon bg-black bg-opacity-50 rounded-full p-3 text-white opacity-0 transition-opacity duration-300">
                                            <i class="fas fa-play text-2xl"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4 bg-white">
                                    <h4 class="font-medium mb-1">Limits and Continuity</h4>
                                    <p class="text-sm text-gray-500 mb-2">Uploaded: 3 days ago</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-indigo-600">
                                            <i class="fas fa-eye mr-1"></i> 120 views
                                        </span>
                                        <div class="flex space-x-2">
                                            <button class="text-gray-600 hover:text-gray-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Video Item 2 -->
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                <div class="relative">
                                    <img src="https://placehold.co/600x400" alt="Video thumbnail for Advanced Calculus - Derivatives" class="w-full h-40 object-cover">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="play-icon bg-black bg-opacity-50 rounded-full p-3 text-white opacity-0 transition-opacity duration-300">
                                            <i class="fas fa-play text-2xl"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4 bg-white">
                                    <h4 class="font-medium mb-1">Derivatives</h4>
                                    <p class="text-sm text-gray-500 mb-2">Uploaded: 1 week ago</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-indigo-600">
                                            <i class="fas fa-eye mr-1"></i> 95 views
                                        </span>
                                        <div class="flex space-x-2">
                                            <button class="text-gray-600 hover:text-gray-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Video Item 3 -->
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                <div class="relative">
                                    <img src="https://placehold.co/600x400" alt="Video thumbnail for Advanced Calculus - Integration Techniques" class="w-full h-40 object-cover">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="play-icon bg-black bg-opacity-50 rounded-full p-3 text-white opacity-0 transition-opacity duration-300">
                                            <i class="fas fa-play text-2xl"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4 bg-white">
                                    <h4 class="font-medium mb-1">Integration Techniques</h4>
                                    <p class="text-sm text-gray-500 mb-2">Uploaded: 2 weeks ago</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-indigo-600">
                                            <i class="fas fa-eye mr-1"></i> 150 views
                                        </span>
                                        <div class="flex space-x-2">
                                            <button class="text-gray-600 hover:text-gray-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assignments Section -->
                    <div id="assignments" class="content-section">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium">Course Assignments</h3>
                            <button id="createAssignmentBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Create Assignment
                            </button>
                        </div>

                        <!-- Assignment Creation Modal -->
                        <div id="assignmentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-medium">Create Assignment</h3>
                                    <button id="closeAssignmentModalBtn" class="text-gray-400 hover:text-gray-500">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <form id="assignmentForm">
                                    <div class="mb-4">
                                        <label for="assignmentTitle" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                        <input type="text" id="assignmentTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                    </div>
                                    <div class="mb-4">
                                        <label for="assignmentDesc" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea id="assignmentDesc" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label for="assignmentDue" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                                        <input type="date" id="assignmentDue" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                    </div>
                                    <div class="mb-4">
                                        <label for="assignmentPoints" class="block text-sm font-medium text-gray-700 mb-1">Points</label>
                                        <input type="number" id="assignmentPoints" class="w-full px-3 py-2 border border-gray-300 rounded-md" value="100">
                                    </div>
                                    <div class="mb-4">
                                        <label for="assignmentFile" class="block text-sm font-medium text-gray-700 mb-1">Instructions File (Optional)</label>
                                        <div class="mt-1 flex items-center">
                                            <label for="assignmentFile" class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-md text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50">
                                                <span>Choose file</span>
                                                <input id="assignmentFile" type="file" class="sr-only">
                                            </label>
                                            <span class="ml-2 text-sm text-gray-500">PDF, DOCX</span>
                                        </div>
                                    </div>
                                    <div class="mt-6">
                                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700">
                                            Create Assignment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Assignment List -->
                        <div class="space-y-4">
                            <!-- Assignment 1 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium">Week 1: Limits and Continuity</h4>
                                        <p class="text-sm text-gray-500 mb-2">Due: May 15, 2023</p>
                                        <p class="text-gray-600 mb-3">Complete exercises 1-20 from chapter 2. Show all work.</p>
                                        <div class="flex items-center text-sm">
                                            <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded mr-3">
                                                <i class="fas fa-file-pdf mr-1"></i> instructions.pdf
                                            </span>
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded">
                                                25 of 32 submitted
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800 p-2">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Assignment 2 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium">Week 2: Derivatives</h4>
                                        <p class="text-sm text-gray-500 mb-2">Due: May 22, 2023</p>
                                        <p class="text-gray-600 mb-3">Problem set covering differentiation rules and applications</p>
                                        <div class="flex items-center text-sm">
                                            <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded mr-3">
                                                <i class="fas fa-file-pdf mr-1"></i> derivatives_problems.pdf
                                            </span>
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded">
                                                28 of 32 submitted
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800 p-2">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Assignment 3 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium">Week 3: Integration</h4>
                                        <p class="text-sm text-gray-500 mb-2">Due: May 29, 2023</p>
                                        <p class="text-gray-600 mb-3">Antiderivatives and the Fundamental Theorem of Calculus</p>
                                        <div class="flex items-center text-sm">
                                            <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded mr-3">
                                                <i class="fas fa-file-word mr-1"></i> integration.docx
                                            </span>
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                                5 of 32 submitted
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800 p-2">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resources Section -->
                    <div id="resources" class="content-section">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium">Course Resources</h3>
                            <button id="addResourceBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Add Resource
                            </button>
                        </div>

                        <!-- Resource List -->
                        <div class="space-y-4">
                            <!-- Resource 1 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 text-indigo-600 text-xl mr-4 mt-1">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="font-medium mb-1">Calculus Textbook (Chapter 1-5)</h4>
                                        <p class="text-sm text-gray-500 mb-2">PDF document</p>
                                        <p class="text-gray-600 mb-3">Essential reading for the first half of the course</p>
                                        <div class="flex items-center text-sm">
                                            <button class="text-indigo-600 hover:text-indigo-800 mr-4">
                                                <i class="fas fa-download mr-1"></i> Download (4.2MB)
                                            </button>
                                            <span class="text-gray-500">
                                                <i class="fas fa-eye mr-1"></i> Viewed by 28 students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2 ml-2">
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Resource 2 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 text-indigo-600 text-xl mr-4 mt-1">
                                        <i class="fas fa-chalkboard"></i>
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="font-medium mb-1">Lecture Slides (Weeks 1-4)</h4>
                                        <p class="text-sm text-gray-500 mb-2">PowerPoint presentation</p>
                                        <p class="text-gray-600 mb-3">All slides used in lectures so far</p>
                                        <div class="flex items-center text-sm">
                                            <button class="text-indigo-600 hover:text-indigo-800 mr-4">
                                                <i class="fas fa-download mr-1"></i> Download (8.5MB)
                                            </button>
                                            <span class="text-gray-500">
                                                <i class="fas fa-eye mr-1"></i> Viewed by 30 students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2 ml-2">
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Resource 3 -->
                            <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 text-indigo-600 text-xl mr-4 mt-1">
                                        <i class="fas fa-list-alt"></i>
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="font-medium mb-1">Practice Problems</h4>
                                        <p class="text-sm text-gray-500 mb-2">PDF document</p>
                                        <p class="text-gray-600 mb-3">Additional exercises for exam preparation</p>
                                        <div class="flex items-center text-sm">
                                            <button class="text-indigo-600 hover:text-indigo-800 mr-4">
                                                <i class="fas fa-download mr-1"></i> Download (2.8MB)
                                            </button>
                                            <span class="text-gray-500">
                                                <i class="fas fa-eye mr-1"></i> Viewed by 18 students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2 ml-2">
                                        <button class="text-gray-600 hover:text-gray-800 p-2">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Students Section -->
                    <div id="students" class="content-section">
                        <div class="mb-6">
                            <h3 class="text-lg font-medium mb-4">Enrolled Students</h3>
                            <div class="flex justify-between items-center">
                                <p class="text-gray-600">32 students enrolled in this course</p>
                                <button id="exportStudentsBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                                    <i class="fas fa-file-export mr-2"></i>
                                    Export List
                                </button>
                            </div>
                        </div>

                        <!-- Students List -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Active</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignments</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <img src="https://placehold.co/40x40" alt="Student profile picture - Alex Chen" class="w-10 h-10 rounded-full mr-3">
                                                <div>
                                                    <div class="font-medium">Alex Chen</div>
                                                    <div class="text-sm text-gray-500">#10245</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">alex.chen@example.com</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Today</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-green-600 h-2.5 rounded-full" style="width: 100%"></div>
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">3/3</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <img src="https://placehold.co/40x40" alt="Student profile picture - Maria Garcia" class="w-10 h-10 rounded-full mr-3">
                                                <div>
                                                    <div class="font-medium">Maria Garcia</div>
                                                    <div class="text-sm text-gray-500">#10246</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">maria.garcia@example.com</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 days ago</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-green-600 h-2.5 rounded-full" style="width: 66%"></div>
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">2/3</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <img src="https://placehold.co/40x40" alt="Student profile picture - John Kim" class="w-10 h-10 rounded-full mr-3">
                                                <div>
                                                    <div class="font-medium">John Kim</div>
                                                    <div class="text-sm text-gray-500">#10247</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">john.kim@example.com</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1 week ago</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-yellow-500 h-2.5 rounded-full" style="width: 33%"></div>
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">1/3</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle functionality
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('sidebar-collapsed');
            mainContent.classList.toggle('content-expanded');
            
            if (sidebar.classList.contains('sidebar-collapsed')) {
                this.querySelector('.sidebar-text').textContent = 'Expand Menu';
            } else {
                this.querySelector('.sidebar-text').textContent = 'Collapse Menu';
            }
        });

        // Tab switching functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active', 'border-indigo-500', 'text-indigo-600'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active', 'border-indigo-500', 'text-indigo-600');
                
                // Show corresponding content
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Content tab switching functionality
        const contentTabButtons = document.querySelectorAll('.content-tab-button');
        const contentSections = document.querySelectorAll('.content-section');
        
        contentTabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                contentTabButtons.forEach(btn => btn.classList.remove('active', 'border-indigo-500', 'text-indigo-600'));
                contentSections.forEach(section => section.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add(' active', 'border-indigo-500', 'text-indigo-600');
                
                // Show corresponding content
                const sectionId = button.getAttribute('data-section');
                document.getElementById(sectionId).classList.add('active');
            });
        });

        // Course creation modal functionality
        document.getElementById('createCourseBtn').addEventListener('click', function() {
            document.getElementById('courseCreationModal').classList.remove('hidden');
        });

        document.getElementById('closeModalBtn').addEventListener('click', function() {
            document.getElementById('courseCreationModal').classList.add('hidden');
        });

        document.getElementById('courseForm').addEventListener('submit', function(event) {
            event.preventDefault();
            // Logic to create a new course
            document.getElementById('courseCreationModal').classList.add('hidden');
        });

        // Video upload modal functionality
        document.getElementById('uploadVideoBtn').addEventListener('click', function() {
            document.getElementById('videoUploadModal').classList.remove('hidden');
        });

        document.getElementById('closeVideoModalBtn').addEventListener('click', function() {
            document.getElementById('videoUploadModal').classList.add('hidden');
        });

        document.getElementById('videoUploadForm').addEventListener('submit', function(event) {
            event.preventDefault();
            // Logic to upload a video
            document.getElementById('videoUploadModal').classList.add('hidden');
        });

        // Assignment creation modal functionality
        document.getElementById('createAssignmentBtn').addEventListener('click', function() {
            document.getElementById('assignmentModal').classList.remove('hidden');
        });

        document.getElementById('closeAssignmentModalBtn').addEventListener('click', function() {
            document.getElementById('assignmentModal').classList.add('hidden');
        });

        document.getElementById('assignmentForm').addEventListener('submit', function(event) {
            event.preventDefault();
            // Logic to create a new assignment
            document.getElementById('assignmentModal').classList.add('hidden');
        });
    </script>
</body>
</html> --- End of CSV data --- --- End of CSV data --- --- End of CSV data ---