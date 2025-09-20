<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header('Location: index.php');
    exit();
}

// Handle category creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_category'])) {
    $category->name = $_POST['category_name'];
    $category->description = $_POST['category_description'];

    if ($category->create()) {
        $success_message = "Category created successfully!";
    } else {
        $error_message = "Failed to create category.";
    }
}

// Handle subcategory creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_subcategory'])) {
    $subcategory->category_id = $_POST['subcategory_category_id'];
    $subcategory->name = $_POST['subcategory_name'];
    $subcategory->description = $_POST['subcategory_description'];

    if ($subcategory->create()) {
        $success_message = "Subcategory created successfully!";
    } else {
        $error_message = "Failed to create subcategory.";
    }
}

// Handle category deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete_category' && isset($_GET['id'])) {
    $category->id = $_GET['id'];
    if ($category->delete()) {
        $success_message = "Category deleted successfully!";
    } else {
        $error_message = "Failed to delete category.";
    }
}

// Handle subcategory deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete_subcategory' && isset($_GET['id'])) {
    $subcategory->id = $_GET['id'];
    if ($subcategory->delete()) {
        $success_message = "Subcategory deleted successfully!";
    } else {
        $error_message = "Failed to delete subcategory.";
    }
}

// Get all categories and subcategories
$categories = $category->getAll();
$subcategories = $subcategory->getAll();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
    <p class="text-gray-600">Manage categories and subcategories for the platform</p>
</div>

<div class="grid lg:grid-cols-2 gap-8">
    <!-- Categories Management -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Categories Management</h2>

        <!-- Create Category Form -->
        <form method="POST" class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Create New Category</h3>
            <div class="mb-3">
                <label for="category_name" class="block text-gray-700 text-sm font-bold mb-1">Category Name</label>
                <input type="text" id="category_name" name="category_name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="e.g., Technology">
            </div>
            <div class="mb-3">
                <label for="category_description" class="block text-gray-700 text-sm font-bold mb-1">Description</label>
                <textarea id="category_description" name="category_description" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                          placeholder="Brief description of the category"></textarea>
            </div>
            <button type="submit" name="create_category"
                    class="bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">
                Create Category
            </button>
        </form>

        <!-- Categories List -->
        <div class="space-y-3">
            <h3 class="text-lg font-semibold text-gray-700">Existing Categories</h3>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800"><?php echo htmlspecialchars($cat['name']); ?></h4>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($cat['description']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo $cat['subcategory_count']; ?> subcategories</p>
                        </div>
                        <a href="index.php?page=admin-dashboard&action=delete_category&id=<?php echo $cat['id']; ?>"
                           class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                           onclick="return confirm('Are you sure you want to delete this category? This will also delete all its subcategories.')">
                            Delete
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500">No categories found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Subcategories Management -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Subcategories Management</h2>

        <!-- Create Subcategory Form -->
        <form method="POST" class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Create New Subcategory</h3>
            <div class="mb-3">
                <label for="subcategory_category_id" class="block text-gray-700 text-sm font-bold mb-1">Parent Category</label>
                <select id="subcategory_category_id" name="subcategory_category_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="subcategory_name" class="block text-gray-700 text-sm font-bold mb-1">Subcategory Name</label>
                <input type="text" id="subcategory_name" name="subcategory_name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="e.g., Web Development">
            </div>
            <div class="mb-3">
                <label for="subcategory_description" class="block text-gray-700 text-sm font-bold mb-1">Description</label>
                <textarea id="subcategory_description" name="subcategory_description" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                          placeholder="Brief description of the subcategory"></textarea>
            </div>
            <button type="submit" name="create_subcategory"
                    class="bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">
                Create Subcategory
            </button>
        </form>

        <!-- Subcategories List -->
        <div class="space-y-3">
            <h3 class="text-lg font-semibold text-gray-700">Existing Subcategories</h3>
            <?php if (!empty($subcategories)): ?>
                <?php foreach ($subcategories as $subcat): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800"><?php echo htmlspecialchars($subcat['name']); ?></h4>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($subcat['description']); ?></p>
                            <p class="text-xs text-gray-500">Under: <?php echo htmlspecialchars($subcat['category_name']); ?></p>
                        </div>
                        <a href="index.php?page=admin-dashboard&action=delete_subcategory&id=<?php echo $subcat['id']; ?>"
                           class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                           onclick="return confirm('Are you sure you want to delete this subcategory?')">
                            Delete
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500">No subcategories found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>
    <div class="flex space-x-4">
        <a href="index.php?page=proposals"
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            View All Proposals
        </a>
        <a href="index.php?page=client-dashboard"
           class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
            Switch to Client View
        </a>
        <a href="index.php?page=freelancer-dashboard"
           class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
            Switch to Freelancer View
        </a>
    </div>
</div>
