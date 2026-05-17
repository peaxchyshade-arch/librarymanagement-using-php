<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch data for sections
$featured_books = $pdo->query("SELECT * FROM books WHERE is_featured = 1 LIMIT 6")->fetchAll();
$free_books = $pdo->query("SELECT * FROM books WHERE is_free = 1 LIMIT 4")->fetchAll();
$new_arrivals = $pdo->query("SELECT * FROM books WHERE is_new = 1 OR is_featured = 1 ORDER BY id DESC LIMIT 8")->fetchAll();
$popular_books = $pdo->query("SELECT * FROM books WHERE is_bestseller = 1 LIMIT 8")->fetchAll();
$events = $pdo->query("SELECT * FROM events LIMIT 3")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Mock stats
$stats = [
    ['icon' => 'BookOpen', 'value' => 12450, 'label' => 'Total Books', 'suffix' => '+'],
    ['icon' => 'Users', 'value' => 3200, 'label' => 'Active Members', 'suffix' => '+'],
    ['icon' => 'Layers', 'value' => 42, 'label' => 'Categories', 'suffix' => ''],
    ['icon' => 'TrendingUp', 'value' => 187, 'label' => 'Borrowed Today', 'suffix' => ''],
];
?>

<main class="min-h-screen" x-data="{ searchQuery: '', showIntro: false }">
    <!-- Hero Section -->
    <section class="gradient-mesh relative min-h-[90vh] flex items-center overflow-hidden">
        <!-- Floating Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 right-[15%] w-24 h-36 bg-primary/10 rounded-lg animate-float border border-primary/20"></div>
            <div class="absolute top-40 right-[30%] w-20 h-28 bg-primary/5 rounded-lg animate-float-delayed border border-primary/10"></div>
            <div class="absolute bottom-32 left-[10%] w-16 h-24 bg-primary/10 rounded-lg animate-float border border-primary/15"></div>
        </div>

        <div class="container mx-auto px-4 pt-20 relative z-10">
            <div class="max-w-3xl animate-fade-up">
                <h1 class="font-display text-5xl md:text-7xl font-bold leading-tight mb-6">
                    Discover.<br />
                    <span class="text-primary">Borrow.</span><br />
                    Read.
                </h1>
                <p class="text-lg md:text-xl text-muted-foreground max-w-xl mb-8 font-body">
                    Unlock a world of knowledge with LibraVault — your premium digital library with thousands of titles across every genre.
                </p>

                <!-- Search -->
                <div class="relative max-w-xl mb-8" x-data="{ suggestions: [] }">
                    <div class="flex items-center bg-card/80 backdrop-blur-sm border border-border rounded-xl overflow-hidden shadow-lg">
                        <span class="ml-4 text-muted-foreground">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" placeholder="Search books, authors, genres..." 
                               class="flex-1 px-4 py-4 bg-transparent text-foreground placeholder:text-muted-foreground focus:outline-none font-body"
                               x-model="searchQuery">
                        <button class="px-6 py-4 bg-primary text-white font-semibold hover:opacity-90 transition-colors">Search</button>
                    </div>
                </div>

                <!-- CTAs -->
                <div class="flex gap-4 flex-wrap">
                    <a href="catalog.php" class="px-6 py-3 bg-primary text-white rounded-xl font-semibold hover:shadow-lg gold-glow-hover flex items-center gap-2 transition-all">
                        Explore Books 
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="auth.php?type=signup" class="px-6 py-3 border border-border text-foreground rounded-xl font-semibold hover:bg-muted/50 transition-colors">
                        Become a Member
                    </a>
                    <button @click="showIntro = true" class="px-6 py-3 border border-primary/30 text-primary rounded-xl font-semibold hover:bg-primary/10 transition-colors flex items-center gap-2">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                        Watch Intro
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 border-b border-border">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <?php foreach ($stats as $stat): ?>
                <div class="text-center animate-fade-up">
                    <div class="font-display text-3xl md:text-4xl font-bold text-foreground"><?= number_format($stat['value']) . $stat['suffix'] ?></div>
                    <p class="text-sm text-muted-foreground mt-1 font-body"><?= $stat['label'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Free Books Section -->
    <section class="py-16 bg-green-500/5 border-b border-border">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-green-600 font-body">Free to Read</span>
                    <h2 class="font-display text-3xl font-bold">Read Online for Free</h2>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($free_books as $book): include 'includes/book_card.php'; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Popular Section -->
    <section class="py-16 bg-card/50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="font-display text-3xl font-bold">Most Borrowed</h2>
                    <p class="text-muted-foreground mt-1 font-body">Our community's favorite reads</p>
                </div>
                <a href="catalog.php" class="text-primary text-sm font-semibold hover:underline flex items-center gap-1">
                    View All <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($popular_books as $book): include 'includes/book_card.php'; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="font-display text-3xl font-bold text-center mb-10">Browse by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($categories as $cat): ?>
                <a href="catalog.php?cat=<?= urlencode($cat['name']) ?>" class="block p-6 bg-card border border-border rounded-xl hover:border-primary/50 hover:shadow-lg transition-all text-center group">
                    <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">📚</div>
                    <h3 class="font-display font-semibold text-sm"><?= $cat['name'] ?></h3>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section class="py-16 bg-card/30">
        <div class="container mx-auto px-4">
            <h2 class="font-display text-3xl font-bold text-center mb-10">Upcoming Events</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <?php foreach ($events as $event): ?>
                <div class="bg-card border border-border rounded-xl p-6 hover:border-primary/30 transition-colors">
                    <span class="px-2.5 py-1 bg-primary/10 text-primary text-xs font-semibold rounded-md capitalize"><?= $event['type'] ?></span>
                    <h3 class="font-display text-lg font-semibold mt-3 text-foreground"><?= $event['title'] ?></h3>
                    <p class="text-sm text-muted-foreground mt-2 font-body line-clamp-2"><?= $event['description'] ?></p>
                    <div class="mt-4 space-y-1.5 text-sm text-muted-foreground font-body">
                        <p class="flex items-center gap-2"><svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg><?= $event['date'] ?></p>
                        <p class="flex items-center gap-2"><svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><?= $event['time'] ?></p>
                        <p class="flex items-center gap-2"><svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><?= $event['location'] ?></p>
                    </div>
                    <button class="mt-4 w-full py-2.5 border border-primary text-primary rounded-lg text-sm font-semibold hover:bg-primary hover:text-white transition-colors">RSVP</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Intro Video Modal -->
    <div x-show="showIntro" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" style="display: none;">
        <div @click.away="showIntro = false" class="relative w-full max-w-4xl aspect-video bg-card rounded-2xl overflow-hidden shadow-2xl">
            <button @click="showIntro = false" class="absolute top-4 right-4 z-10 p-2 bg-black/50 text-white rounded-full hover:bg-primary transition-colors">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <iframe class="w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
