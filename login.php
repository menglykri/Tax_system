<?php 
    include 'config/database.php'; // Include your database connection
    include 'function.php'; // Include your functions
    include 'header.php'; // Include your header
?>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <?php loginUser(); // Execute the logic ?>

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Welcome Back</h2>
        
        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>
            
            <button type="submit" name="btn_login" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition duration-200 shadow-md">
                Log In
            </button>
        </form>
        
        <p class="text-sm text-center text-gray-600 mt-4">
            Don't have an account? <a href="register.php" class="text-blue-600 hover:underline">Sign up</a>
        </p>
    </div>
</body>
</html>