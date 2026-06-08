<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Learning Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .lesson-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .quiz-option:hover {
            background-color: #f0f7ff;
        }
        .assignment-textarea {
            min-height: 150px;
        }
        #upload-status {
            transition: opacity 0.3s;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="bg-blue-600 text-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">HTML5 Course</h1>
                    <p class="mt-2">Learn modern HTML5 with hands-on projects and assessments</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center">
                        <img src="https://placehold.co/48x48?text=Profile" alt="Student profile picture" class="rounded-full">
                    </div>
                    <div>
                        <p class="font-medium">Alex Smith</p>
                        <p class="text-sm text-blue-200">Student</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Course Navigation -->
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar -->
            <aside class="w-full md:w-1/4 bg-white rounded-lg shadow-md p-6 h-fit">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Course Content</h2>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <button onclick="showTab('lessons')" class="w-full text-left px-4 py-2 rounded-lg bg-blue-100 text-blue-700 font-medium">Lessons</button>
                        </li>
                        <li>
                            <button onclick="showTab('quizzes')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100">Quizzes</button>
                        </li>
                        <li>
                            <button onclick="showTab('assignments')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100">Assignments</button>
                        </li>
                        <li>
                            <button onclick="showTab('progress')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100">Progress</button>
                        </li>
                    </ul>
                </nav>

                <div class="mt-8">
                    <h3 class="font-medium mb-2">Course Completion</h3>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-blue-600 h-4 rounded-full" style="width: 35%"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">35% completed</p>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-medium mb-3">Upcoming Deadlines</h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <div class="w-3 h-3 rounded-full bg-red-500 mt-1"></div>
                            <div class="ml-2">
                                <p class="text-sm font-medium">HTML Basics Quiz</p>
                                <p class="text-xs text-gray-500">Due: Tomorrow</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-3 h-3 rounded-full bg-yellow-500 mt-1"></div>
                            <div class="ml-2">
                                <p class="text-sm font-medium">Semantic HTML Assignment</p>
                                <p class="text-xs text-gray-500">Due: 5 days</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="w-full md:w-3/4">
                <!-- Lessons Tab -->
                <div id="lessons" class="tab-content active">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-2xl font-bold text-gray-800">HTML Lessons</h2>
                            <div class="flex space-x-2">
                                <button class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg">All</button>
                                <button class="px-4 py-2 hover:bg-gray-100 rounded-lg">Completed</button>
                                <button class="px-4 py-2 hover:bg-gray-100 rounded-lg">Remaining</button>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Lesson Cards -->
                            <div class="lesson-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md transition-transform duration-200">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ead967a1-4547-4f51-b0c7-1f2beb12b379.png" alt="Introduction to HTML concepts showing browser structure and tags illustration" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-lg font-bold text-gray-800">HTML Basics</h3>
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Completed</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Learn the fundamental building blocks of HTML including tags, elements, and attributes.</p>
                                    <div class="flex justify-between items-center">
                                        <div class="flex space-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-xs text-gray-500">30 min</span>
                                        </div>
                                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Review</button>
                                    </div>
                                </div>
                            </div>

                            <div class="lesson-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md transition-transform duration-200">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/70dca0d8-3577-43f5-995b-20fe78fc7c75.png" alt="Semantic HTML elements diagram showing header, nav, main, footer structure" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-lg font-bold text-gray-800">Semantic HTML</h3>
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">In Progress</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Understand semantic elements and how they improve accessibility and SEO.</p>
                                    <div class="flex justify-between items-center">
                                        <div class="flex space-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-xs text-gray-500">45 min</span>
                                        </div>
                                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Continue</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Add more lesson cards as needed -->
                        </div>
                    </div>
                </div>

                <!-- Quizzes Tab -->
                <div id="quizzes" class="tab-content">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">HTML Quizzes</h2>
                        
                        <!-- Current Quiz -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-xl font-bold text-blue-800">HTML Basics Quiz</h3>
                                <div class="flex items-center">
                                    <div class="flex items-center space-x-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Time limit: 15 minutes</span>
                                        <div class="bg-blue-100 px-2 py-1 rounded text-blue-800 text-sm">
                                            Time remaining: <span id="quiz-timer">15:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="quiz-container">
                                <div class="quiz-question mb-8">
                                    <p class="font-medium mb-4">1. What does HTML stand for?</p>
                                    <div class="space-y-3">
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q1" id="q1a" class="mr-3">
                                            <label for="q1a">Hyper Text Markup Language</label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q1" id="q1b" class="mr-3">
                                            <label for="q1b">Hyperlink and Text Markup Language</label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q1" id="q1c" class="mr-3">
                                            <label for="q1c">Home Tool Markup Language</label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q1" id="q1d" class="mr-3">
                                            <label for="q1d">Hyper Transfer Markup Language</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="quiz-question mb-8">
                                    <p class="font-medium mb-4">2. Which HTML element is used for the largest heading?</p>
                                    <div class="space-y-3">
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q2" id="q2a" class="mr-3">
                                            <label for="q2a"><head></label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q2" id="q2b" class="mr-3">
                                            <label for="q2b"><h6></label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q2" id="q2c" class="mr-3">
                                            <label for="q2c"><heading></label>
                                        </div>
                                        <div class="quiz-option flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer">
                                            <input type="radio" name="q2" id="q2d" class="mr-3">
                                            <label for="q2d"><h1></label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Add more questions as needed -->
                                
                                <div class="flex justify-end">
                                    <button id="submit-quiz" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Submit Quiz</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quiz Results -->
                        <div id="quiz-results" class="hidden bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-xl font-bold text-green-800">Quiz Results</h3>
                                <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full font-medium">Score: 90%</span>
                            </div>
                            
                            <div class="mb-4">
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-medium text-green-700">Correct answers</span>
                                    <span class="text-sm font-medium text-green-700">9/10</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-green-600 h-2.5 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <p class="font-medium">Question 1: What does HTML stand for?</p>
                                    <div class="flex items-center mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Your answer: Hyper Text Markup Language (Correct)</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <p class="font-medium">Question 2: Which HTML element is used for the largest heading?</p>
                                    <div class="flex items-center mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Your answer: <head> (Incorrect)</span>
                                    </div>
                                    <div class="text-sm text-green-600 mt-1">Correct answer: <h1></div>
                                </div>
                                
                                <!-- Add more question results as needed -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div id="assignments" class="tab-content">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">HTML Assignments</h2>
                        
                        <!-- Current Assignment -->
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6 mb-8">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-purple-800">Semantic HTML Assignment</h3>
                                    <p class="text-sm text-gray-600 mt-1">Due: June 15, 2023</p>
                                </div>
                                <span class="px-3 py-1 bg-purple-200 text-purple-800 rounded-full font-medium">Pending Submission</span>
                            </div>
                            
                            <div class="mb-6">
                                <h4 class="font-medium mb-2">Assignment Description</h4>
                                <div class="prose max-w-none text-gray-700">
                                    <p>Create a responsive webpage using semantic HTML5 elements that includes:</p>
                                    <ul class="list-disc pl-5 mt-2 space-y-1">
                                        <li>A proper document structure with DOCTYPE declaration</li>
                                        <li>Header with navigation</li>
                                        <li>Main content with articles</li>
                                        <li>Aside section</li>
                                        <li>Footer with contact information</li>
                                    </ul>
                                    <p class="mt-2 font-medium">Accessibility requirements:</p>
                                    <ul class="list-disc pl-5 mt-1 space-y-1">
                                        <li>Use proper ARIA attributes</li>
                                        <li>Include alt text for images</li>
                                        <li>Ensure keyboard navigation works</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="mb-6">
                                <h4 class="font-medium mb-2">Requirements</h4>
                                <ul class="list-disc pl-5 space-y-1 text-gray-700">
                                    <li>Must include at least 5 different semantic elements</li>
                                    <li>Properly structured document with DOCTYPE declaration</li>
                                    <li>Include comments explaining your semantic choices</li>
                                    <li>Validate your HTML using W3C validator</li>
                                </ul>
                            </div>
                            
                            <div class="mb-6">
                                <h4 class="font-medium mb-2">Submission Instructions</h4>
                                <p class="text-gray-700">Submit your HTML file below. You may upload multiple files if needed. Include any CSS or JavaScript files if your solution requires them.</p>
                            </div>
                            
                            <!-- Assignment Submission Form -->
                            <div id="assignment-form">
                                <div class="mb-4">
                                    <label for="assignment-text" class="block font-medium mb-2">Your Code</label>
                                    <textarea id="assignment-text" class="w-full assignment-textarea border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Paste your HTML code here..."></textarea>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="assignment-files" class="block font-medium mb-2">File Upload</label>
                                    <div class="flex items-center space-x-4">
                                        <input type="file" id="assignment-files" class="hidden" multiple>
                                        <label for="assignment-files" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors cursor-pointer">Choose Files (max 5)</label>
                                        <span id="file-name" class="text-sm text-gray-500">No files chosen</span>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="assignment-notes" class="block font-medium mb-2">Notes to Instructor (optional)</label>
                                    <textarea id="assignment-notes" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" rows="3" placeholder="Any questions or comments you'd like to include with your submission..."></textarea>
                                </div>
                                
                                <div id="upload-status" class="hidden mb-4">
                                    <div class="flex items-center space-x-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500 animate-spin" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Uploading your assignment...</span>
                                    </div>
                                </div>
                                
                                <div class="flex justify-end">
                                    <button id="save-draft" class="px-6 py-2 border border-purple-600 text-purple-600 rounded-lg hover:bg-purple-50 transition-colors mr-3">Save Draft</button>
                                    <button id="submit-assignment" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">Submit Assignment</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Assignment Status -->
                        <div id="assignment-status" class="hidden bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-green-800">Semantic HTML Assignment</h3>
                                    <p class="text-sm text-gray-600 mt-1">Submitted: June 12, 2023</p>
                                </div>
                                <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full font-medium">Submitted</span>
                            </div>
                            
                            <div class="mb-6">
                                <h4 class="font-medium mb-2">Feedback</h4>
                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                    <p class="text-gray-700">Assignment is pending review by instructor.</p>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button id="edit-submission" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">Edit Submission</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Tab -->
                <div id="progress" class="tab-content">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Your Progress</h2>
                        
                        <div class="grid md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Completed</p>
                                        <p class="text-xl font-bold text-blue-800">8 Lessons</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Submitted</p>
                                        <p class="text-xl font-bold text-purple-800">2 Assignments</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Average Score</p>
                                        <p class="text-xl font-bold text-green-800">84%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-8">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Course Completion</h3>
                            <div class="relative pt-1">
                                <div class="flex mb-2 items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-blue-600 bg-blue-200">HTML Basics</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-semibold inline-block text-blue-600">80%</span>
                                    </div>
                                </div>
                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-blue-200">
                                    <div style="width: 80%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-blue-500"></div>
                                </div>
                                
                                <div class="flex mb-2 items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-green-600 bg-green-200">Semantic HTML</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-semibold inline-block text-green-600">45%</span>
                                    </div>
                                </div>
                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-green-200">
                                    <div style="width: 45%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-green-500"></div>
                                </div>
                                
                                <div class="flex mb-2 items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-purple-600 bg-purple-200">Forms & Inputs</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-semibold inline-block text-purple-600">20%</span>
                                    </div>
                                </div>
                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-purple-200">
                                    <div style="width: 20%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-purple-500"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">Completed "HTML Basics" quiz</p>
                                        <p class="text-sm text-gray-600">Scored 90% • June 10, 2023</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 2h8v12H6V6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">Submitted "Semantic HTML" assignment</p>
                                        <p class="text-sm text-gray-600">June 8, 2023</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">Completed "HTML Documents & Structure" lesson</p>
                                        <p class="text-sm text-gray-600">June 6, 2023</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- PHP Implementation (would need to be in separate files) -->
    <script>
        // Sample PHP code that would handle backend functionality
        const phpCodeSnippets = {
            "database_config": `<?php
// database.php - Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'username');
define('DB_PASS', 'password');
define('DB_NAME', 'course_portal');

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>`,
            
            "assignment_submission": `<?php
// submit_assignment.php - Handle assignment submissions
require_once 'database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['user_id'];
    $assignment_id = $_POST['assignment_id'];
    $code = $conn->real_escape_string($_POST['code']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // Handle file upload
    $upload_dir = 'uploads/assignments/';
    $files = [];
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    foreach ($_FILES['files']['name'] as $key => $name) {
        $temp_name = $_FILES['files']['tmp_name'][$key];
        $file_path = $upload_dir . basename($name);
        
        if (move_uploaded_file($temp_name, $file_path)) {
            $files[] = $file_path;
        }
    }
    
    $file_paths = implode(',', $files);
    $submission_date = date('Y-m-d H:i:s');
    
    // Check if submission exists
    $check_sql = "SELECT id FROM assignment_submissions 
                 WHERE student_id = $student_id AND assignment_id = $assignment_id";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        // Update existing submission
        $update_sql = "UPDATE assignment_submissions 
                      SET code = '$code', file_paths = '$file_paths', 
                          notes = '$notes', submission_date = '$submission_date',
                          status = 'submitted'
                      WHERE student_id = $student_id AND assignment_id = $assignment_id";
    } else {
        // Insert new submission
        $update_sql = "INSERT INTO assignment_submissions 
                      (student_id, assignment_id, code, file_paths, notes, submission_date, status)
                      VALUES ($student_id, $assignment_id, '$code', '$file_paths', 
                      '$notes', '$submission_date', 'submitted')";
    }
    
    if ($conn->query($update_sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Assignment submitted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
    
    $conn->close();
}
?>`,
            
            "save_draft": `<?php
// save_draft.php - Save assignment as draft
require_once 'database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['user_id'];
    $assignment_id = $_POST['assignment_id'];
    $code = $conn->real_escape_string($_POST['code']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    $check_sql = "SELECT id FROM assignment_submissions 
                 WHERE student_id = $student_id AND assignment_id = $assignment_id";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        // Update existing draft
        $update_sql = "UPDATE assignment_submissions 
                      SET code = '$code', notes = '$notes'
                      WHERE student_id = $student_id AND assignment_id = $assignment_id";
    } else {
        // Insert new draft
        $update_sql = "INSERT INTO assignment_submissions 
                      (student_id, assignment_id, code, notes, status)
                      VALUES ($student_id, $assignment_id, '$code', '$notes', 'draft')";
    }
    
    if ($conn->query($update_sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Draft saved successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
    
    $conn->close();
}
?>`
        };

        // SQL Schema for Database
        const sqlSchema = {
            "courses": `CREATE TABLE courses (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );`,
            
            "lessons": `CREATE TABLE lessons (
                id INT AUTO_INCREMENT PRIMARY KEY,
                course_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                content TEXT,
                duration INT,
                FOREIGN KEY (course_id) REFERENCES courses(id)
            );`,
            
            "assignments": `CREATE TABLE assignments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                lesson_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                requirements TEXT,
                due_date DATE,
                FOREIGN KEY (lesson_id) REFERENCES lessons(id)
            );`,
            
            "quizzes": `CREATE TABLE quizzes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                lesson_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                time_limit INT,
                FOREIGN KEY (lesson_id) REFERENCES lessons(id)
            );`,
            
            "quiz_questions": `CREATE TABLE quiz_questions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                quiz_id INT NOT NULL,
                question TEXT NOT NULL,
                options JSON,
                correct_answer INT,
                FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
            );`,
            
            "assignment_submissions": `CREATE TABLE assignment_submissions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                assignment_id INT NOT NULL,
                code TEXT,
                file_paths TEXT,
                notes TEXT,
                submission_date DATETIME,
                status ENUM('draft', 'submitted', 'graded'),
                grade DECIMAL(5,2),
                feedback TEXT,
                FOREIGN KEY (assignment_id) REFERENCES assignments(id),
                FOREIGN KEY (student_id) REFERENCES users(id)
            );`,
            
            "users": `CREATE TABLE users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('student', 'instructor', 'admin') DEFAULT 'student',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );`
        };

        // JavaScript functionality for the frontend
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching functionality
            function showTab(tabId) {
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.remove('active');
                });
                document.getElementById(tabId).classList.add('active');
                
                // Update active state for nav buttons
                const navButtons = document.querySelectorAll('aside nav button');
                navButtons.forEach(button => {
                    if (button.textContent.trim().toLowerCase() === tabId) {
                        button.classList.add('bg-blue-100', 'text-blue-700');
                        button.classList.remove('hover:bg-gray-100');
                    } else {
                        button.classList.remove('bg-blue-100', 'text-blue-700');
                        button.classList.add('hover:bg-gray-100');
                    }
                });
            }

            // File upload display
            document.getElementById('assignment-files').addEventListener('change', function(e) {
                const fileName = e.target.files[0] ? e.target.files[0].name : 'No file chosen';
                document.getElementById('file-name').textContent = fileName;
            });

            // Quiz submission
            document.getElementById('submit-quiz').addEventListener('click', function() {
                // Simulate quiz submission
                setTimeout(() => {
                    document.getElementById('quiz-container').classList.add('hidden');
                    document.getElementById('quiz-results').classList.remove('hidden');
                    
                    // In a real implementation, this would send data to PHP backend
                    // fetch('/submit_quiz.php', {
                    //     method: 'POST',
                    //     body: JSON.stringify(quizResponses)
                    // });
                }, 1000);
            });

            // Assignment submission
            document.getElementById('submit-assignment').addEventListener('click', function() {
                const uploadStatus = document.getElementById('upload-status');
                uploadStatus.classList.remove('hidden');
                
                // Simulate upload process
                setTimeout(() => {
                    uploadStatus.classList.add('hidden');
                    document.getElementById('assignment-form').classList.add('hidden');
                    document.getElementById('assignment-status').classList.remove('hidden');
                    
                    // In a real implementation, this would send data to PHP backend
                    // const formData = new FormData();
                    // formData.append('assignment_id', 1);
                    // formData.append('code', document.getElementById('assignment-text').value);
                    // formData.append('notes', document.getElementById('assignment-notes').value);
                    // formData.append('files', document.getElementById('assignment-files').files[0]);
                    
                    // fetch('/submit_assignment.php', {
                    //     method: 'POST',
                    //     body: formData
                    // });
                }, 2000);
            });

            // Save draft
            document.getElementById('save-draft').addEventListener('click', function() {
                alert('Draft saved successfully!');
                // In a real implementation, this would send data to PHP backend
                // fetch('/save_draft.php', {
                //     method: 'POST',
                //     body: JSON.stringify({
                //         assignment_id: 1,
                //         code: document.getElementById('assignment-text').value,
                //         notes: document.getElementById('assignment-notes').value
                //     })
                // });
            });

            // Edit submission
            document.getElementById('edit-submission').addEventListener('click', function() {
                document.getElementById('assignment-status').classList.add('hidden');
                document.getElementById('assignment-form').classList.remove('hidden');
            });
        });

        // Export the PHP and SQL for reference
        console.log('PHP Code Snippets:', phpCodeSnippets);
        console.log('SQL Schema:', sqlSchema);
    </script>
</body>
</html>

