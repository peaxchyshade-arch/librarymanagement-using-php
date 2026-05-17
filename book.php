<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: catalog.php");
    exit;
}

// Fetch book details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: catalog.php");
    exit;
}

// Fetch reviews
$stmt_reviews = $pdo->prepare("SELECT * FROM reviews WHERE book_id = ? ORDER BY date DESC");
$stmt_reviews->execute([$id]);
$reviews = $stmt_reviews->fetchAll();

// Fetch recommendations (same category)
$stmt_rec = $pdo->prepare("
    SELECT b.* FROM books b 
    JOIN book_category_map bcm ON b.id = bcm.book_id 
    WHERE bcm.category_id IN (SELECT category_id FROM book_category_map WHERE book_id = ?) 
    AND b.id != ? 
    LIMIT 4
");
$stmt_rec->execute([$id, $id]);
$recommendations = $stmt_rec->fetchAll();
?>

<main class="min-h-screen pt-24 pb-16" x-data="{ activeTab: 'summary' }">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left: Book Cover -->
            <div class="w-full lg:w-1/3">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-primary to-indigo-500 rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                    <div class="relative bg-card rounded-2xl overflow-hidden shadow-2xl">
                        <img src="<?= htmlspecialchars($book['cover_image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="w-full aspect-[2/3] object-cover">
                    </div>
                </div>
            </div>

            <!-- Right: Book Info -->
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-4">
                    <span class="px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-lg uppercase tracking-wider">
                        <?= $book['is_free'] ? 'Free to Read' : 'Premium Title' ?>
                    </span>
                    <div class="flex items-center gap-1 ml-auto">
                        <svg class="h-4 w-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path></svg>
                        <span class="font-bold text-foreground"><?= number_format($book['rating_avg'], 1) ?></span>
                        <span class="text-sm text-muted-foreground">(<?= $book['borrow_count'] ?> borrows)</span>
                    </div>
                </div>

                <h1 class="font-display text-4xl md:text-5xl font-bold text-foreground mb-2"><?= htmlspecialchars($book['title']) ?></h1>
                <p class="text-xl text-muted-foreground font-body mb-8">by <span class="text-primary font-semibold"><?= htmlspecialchars($book['author']) ?></span></p>

                <!-- Key Specs -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="p-3 bg-card border border-border rounded-xl">
                        <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-widest mb-1">ISBN</p>
                        <p class="text-sm font-semibold text-foreground"><?= htmlspecialchars($book['isbn'] ?: 'N/A') ?></p>
                    </div>
                    <div class="p-3 bg-card border border-border rounded-xl">
                        <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-widest mb-1">Publisher</p>
                        <p class="text-sm font-semibold text-foreground"><?= htmlspecialchars($book['publisher'] ?: 'N/A') ?></p>
                    </div>
                    <div class="p-3 bg-card border border-border rounded-xl">
                        <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-widest mb-1">Language</p>
                        <p class="text-sm font-semibold text-foreground"><?= htmlspecialchars($book['language']) ?></p>
                    </div>
                    <div class="p-3 bg-card border border-border rounded-xl">
                        <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-widest mb-1">Status</p>
                        <p class="text-sm font-semibold <?= $book['available_copies'] > 0 ? 'text-green-500' : 'text-red-500' ?>">
                            <?= $book['available_copies'] > 0 ? 'Available' : 'Borrowed' ?>
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-wrap gap-4 mb-12">
                    <button class="px-8 py-4 bg-primary text-white rounded-xl font-bold shadow-lg hover:opacity-90 transition-all gold-glow-hover flex-1 md:flex-none">
                        <?= $book['is_free'] ? 'Read Online' : 'Borrow Book' ?>
                    </button>
                    <button class="p-4 border border-border text-foreground rounded-xl font-bold hover:bg-muted/50 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                    <button class="p-4 border border-border text-foreground rounded-xl font-bold hover:bg-muted/50 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                    </button>
                </div>

                <!-- Tabs -->
                <div class="border-b border-border mb-6">
                    <div class="flex gap-8">
                        <button @click="activeTab = 'summary'" :class="activeTab === 'summary' ? 'border-b-2 border-primary text-primary font-bold' : 'text-muted-foreground'" class="pb-3 text-sm transition-all">Summary</button>
                        <button @click="activeTab = 'reviews'" :class="activeTab === 'reviews' ? 'border-b-2 border-primary text-primary font-bold' : 'text-muted-foreground'" class="pb-3 text-sm transition-all">Reviews (<?= count($reviews) ?>)</button>
                        <button @click="activeTab = 'details'" :class="activeTab === 'details' ? 'border-b-2 border-primary text-primary font-bold' : 'text-muted-foreground'" class="pb-3 text-sm transition-all">Extra Details</button>
                    </div>
                </div>

                <!-- Tab Panels -->
                <div x-show="activeTab === 'summary'" class="animate-fade-up">
                    <p class="text-muted-foreground leading-relaxed font-body whitespace-pre-line"><?= htmlspecialchars($book['summary']) ?></p>
                </div>

                <div x-show="activeTab === 'reviews'" class="space-y-6 animate-fade-up" style="display: none;">
                    <?php if (count($reviews) > 0): ?>
                        <?php foreach ($reviews as $review): ?>
                        <div class="p-4 bg-muted/30 rounded-xl border border-border/50">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-bold text-foreground"><?= htmlspecialchars($review['user_name']) ?></h4>
                                <div class="flex items-center gap-1">
                                    <span class="text-xs font-bold text-primary"><?= $review['rating'] ?>/5</span>
                                </div>
                            </div>
                            <p class="text-sm text-muted-foreground mb-1"><?= htmlspecialchars($review['comment']) ?></p>
                            <p class="text-[10px] text-muted-foreground/60 uppercase font-bold"><?= $review['date'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted-foreground text-sm italic">No reviews yet for this title.</p>
                    <?php endif; ?>
                </div>

                <div x-show="activeTab === 'details'" class="animate-fade-up" style="display: none;">
                    <div class="space-y-2 text-sm">
                        <p><span class="text-muted-foreground font-bold uppercase text-[10px] w-32 inline-block">Format</span> <span class="text-foreground">Hardcover, E-book</span></p>
                        <p><span class="text-muted-foreground font-bold uppercase text-[10px] w-32 inline-block">Total Copies</span> <span class="text-foreground"><?= $book['total_copies'] ?></span></p>
                        <p><span class="text-muted-foreground font-bold uppercase text-[10px] w-32 inline-block">Added On</span> <span class="text-foreground"><?= date('F d, Y', strtotime($book['created_at'])) ?></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommendations -->
        <?php if (count($recommendations) > 0): ?>
        <section class="mt-24">
            <h2 class="font-display text-3xl font-bold text-foreground mb-8">You May Also Like</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($recommendations as $book): include 'includes/book_card.php'; endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
