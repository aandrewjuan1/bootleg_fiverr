<?php
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'freelancer' && $_SESSION['role'] !== 'fiverr_administrator')) {
    header('Location: index.php');
    exit();
}

// Handle proposal creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_proposal'])) {
    $proposal->freelancer_id = $_SESSION['user_id'];
    $proposal->category_id = $_POST['category_id'];
    $proposal->subcategory_id = $_POST['subcategory_id'];
    $proposal->title = $_POST['title'];
    $proposal->description = $_POST['description'];
    $proposal->price = $_POST['price'];
    $proposal->delivery_time = $_POST['delivery_time'];
    $proposal->status = 'active';

    if ($proposal->create()) {
        $success_message = "Proposal created successfully!";
        // Reset form
        $_POST = array();
    } else {
        $error_message = "Failed to create proposal. Please try again.";
    }
}

// Get categories and subcategories for the form
$categories = $category->getAll();
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create New Proposal</h1>
        <p class="text-gray-600">Create a new service proposal for clients to discover</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="">
            <input type="hidden" name="create_proposal" value="1">

            <div class="mb-4">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Proposal Title</label>
                <input type="text" id="title" name="title" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="e.g., Professional Logo Design"
                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                          placeholder="Describe your service in detail..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="category_id" class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            onchange="loadSubcategories(this.value)">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"
                                    <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="subcategory_id" class="block text-gray-700 text-sm font-bold mb-2">Subcategory</label>
                    <select id="subcategory_id" name="subcategory_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select a subcategory</option>
                        <?php if (isset($_POST['category_id'])): ?>
                            <?php
                            $subcategories = $subcategory->getByCategoryId($_POST['category_id']);
                            foreach ($subcategories as $subcat):
                            ?>
                                <option value="<?php echo $subcat['id']; ?>"
                                        <?php echo (isset($_POST['subcategory_id']) && $_POST['subcategory_id'] == $subcat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subcat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Enter your price"
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                </div>

                <div>
                    <label for="delivery_time" class="block text-gray-700 text-sm font-bold mb-2">Delivery Time (days)</label>
                    <input type="number" id="delivery_time" name="delivery_time" min="1" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Enter delivery time"
                           value="<?php echo isset($_POST['delivery_time']) ? htmlspecialchars($_POST['delivery_time']) : ''; ?>">
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit"
                        class="bg-green-500 text-white py-2 px-6 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Create Proposal
                </button>
                <a href="index.php?page=freelancer-dashboard"
                   class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function loadSubcategories(categoryId) {
    const subcategorySelect = document.getElementById('subcategory_id');
    subcategorySelect.innerHTML = '<option value="">Select a subcategory</option>';

    if (categoryId) {
        // Make AJAX request to get subcategories
        fetch('index.php?action=get_subcategories&category_id=' + categoryId)
            .then(response => response.json())
            .then(data => {
                data.forEach(subcat => {
                    const option = document.createElement('option');
                    option.value = subcat.id;
                    option.textContent = subcat.name;
                    subcategorySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    }
}
</script>
