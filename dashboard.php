<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tailwind PHP Site</title>
    <link href="./src/output.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        
        <?php include 'sidebar.php'; ?>

        <main class="flex-1 p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Welcome to My Website</h1>
            <p class="text-gray-600">This is the main content area of the homepage, styled beautifully with Tailwind.</p>
        </main>
        
    </div>
</body>
</html>