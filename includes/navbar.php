<?php
// Get categories and subcategories for navigation
require_once 'models/Category.php';
require_once 'models/Subcategory.php';

$category = new Category($db);
$subcategory = new Subcategory($db);
$categories = $category->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiverr Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-green-600">Fiverr Clone</a>
                </div>

                <!-- Categories Dropdown -->
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <button class="flex items-center text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">
                            Categories
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute left-0 mt-2 w-80 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-2">
                                <?php foreach ($categories as $cat): ?>
                                    <div class="px-4 py-2">
                                        <div class="font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($cat['name']); ?></div>
                                        <?php
                                        $subcategories = $subcategory->getByCategoryId($cat['id']);
                                        if (!empty($subcategories)):
                                        ?>
                                            <div class="ml-4 space-y-1">
                                                <?php foreach ($subcategories as $subcat): ?>
                                                    <a href="index.php?page=proposals&subcategory_id=<?php echo $subcat['id']; ?>"
                                                       class="block px-3 py-1 text-sm text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded">
                                                        <?php echo htmlspecialchars($subcat['name']); ?>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($cat !== end($categories)): ?>
                                        <hr class="my-2">
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <a href="index.php?page=proposals" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">
                        Browse All
                    </a>

                    <?php if ($is_logged_in): ?>
                        <?php if ($_SESSION['role'] === 'fiverr_administrator'): ?>
                            <a href="index.php?page=admin-dashboard" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium">
                                Admin Panel
                            </a>
                        <?php endif; ?>

                        <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                            <?php echo ucfirst(str_replace('_', ' ', $_SESSION['role'])); ?>
                        </span>
                        <a href="index.php?action=logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4">
        <?php if (isset($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <strong>Success:</strong> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
