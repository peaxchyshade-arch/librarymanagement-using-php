<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Filtering logic
$cat_filter = isset($_GET['cat']) ? $_GET['cat'] : null;
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT b.* FROM books b";
$params = [];

if ($cat_filter) {
    $sql .= " JOIN book_category_map bcm ON b.id = bcm.book_id 
              JOIN categories c ON bcm.category_id = c.id 
              WHERE c.name = ?";
    $params[] = $cat_filter;
} else {
    $sql .= " WHERE 1=1";
}

if ($search_query) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<main class="min-h-screen pt-24 pb-16">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar / Filters -->
            <aside class="w-full md:w-64 space-y-8">
                <div>
                    <h3 class="font-display font-bold text-lg mb-4 text-foreground">Categories</h3>
                    <div class="space-y-2">
                        <a href="catalog.php" class="block px-3 py-2 rounded-lg text-sm <?= !$cat_filter ? 'bg-primary text-white font-semibold' : 'text-muted-foreground hover:bg-muted/50' ?> transition-colors">
                            All Categories
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="catalog.php?cat=<?= urlencode($cat['name']) ?>" 
                           class="block px-3 py-2 rounded-lg text-sm <?= $cat_filter == $cat['name'] ? 'bg-primary text-white font-semibold' : 'text-muted-foreground hover:bg-muted/50' ?> transition-colors">
                            <?= $cat['name'] ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <h3 class="font-display font-bold text-lg mb-4 text-foreground">Status</h3>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm text-muted-foreground cursor-pointer">
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary">
                            Available Now
                        </label>
                        <label class="flex items-center gap-2 text-sm text-muted-foreground cursor-pointer">
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary">
                            Free Books
                        </label>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <h2 class="font-display text-3xl font-bold text-foreground">
                            <?= $cat_filter ? htmlspecialchars($cat_filter) : 'Library Catalog' ?>
                        </h2>
                        <p class="text-muted-foreground text-sm font-body">Showing <?= count($books) ?> titles found</p>
                    </div>

                    <form action="catalog.php" method="GET" class="flex items-center bg-card border border-border rounded-xl overflow-hidden min-w-[300px]">
                        <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search catalog..." 
                               class="flex-1 px-4 py-2.5 bg-transparent text-sm text-foreground focus:outline-none">
                        <button type="submit" class="px-4 py-2.5 text-primary hover:bg-primary/10 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </div>

                <?php if (count($books) > 0): ?>
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <?php foreach ($books as $book): include 'includes/book_card.php'; endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-20 bg-card/50 rounded-2xl border border-dashed border-border">
                        <svg class="h-12 w-12 mx-auto text-muted-foreground mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="font-display text-xl font-bold text-foreground">No books found</h3>
                        <p class="text-muted-foreground">Try adjusting your filters or search query.</p>
                        <a href="catalog.php" class="mt-4 inline-block text-primary font-semibold hover:underline">Clear all filters</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
