<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Mock user data since auth is simplified
$user = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
    'member_since' => 'January 2024'
];

// Fetch borrowed books
$borrowed_books = $pdo->query("SELECT b.*, '2026-03-25' as due_date FROM books b LIMIT 2")->fetchAll();

// Notifications
$notifications = [
    ['type' => 'due', 'message' => '"The Great Gatsby" is due tomorrow. Please return or renew.', 'date' => '2 days ago'],
    ['type' => 'arrival', 'message' => 'New arrival in Fiction: "Tomorrow, and Tomorrow, and Tomorrow"', 'date' => '4 days ago']
];

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'overview';
?>

<main class="min-h-screen pt-24 pb-16" x-data="{ tab: '<?= $active_tab ?>' }">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <aside class="w-full lg:w-80">
                <div class="bg-card border border-border rounded-3xl p-6 sticky top-24">
                    <div class="text-center mb-8">
                        <div class="relative inline-block mb-4">
                            <img src="<?= $user['avatar'] ?>" alt="" class="w-24 h-24 rounded-full border-4 border-primary/20 p-1">
                            <div class="absolute bottom-1 right-1 w-6 h-6 bg-green-500 border-4 border-card rounded-full"></div>
                        </div>
                        <h2 class="font-display text-xl font-bold text-foreground"><?= $user['name'] ?></h2>
                        <p class="text-xs text-muted-foreground font-body">Member since <?= $user['member_since'] ?></p>
                    </div>

                    <div class="space-y-1">
                        <button @click="tab = 'overview'" :class="tab === 'overview' ? 'bg-primary text-white font-bold' : 'text-muted-foreground hover:bg-muted/50'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all text-left">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            Overview
                        </button>
                        <button @click="tab = 'borrowed'" :class="tab === 'borrowed' ? 'bg-primary text-white font-bold' : 'text-muted-foreground hover:bg-muted/50'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all text-left">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            Borrowed Books
                        </button>
                        <button @click="tab = 'wishlist'" :class="tab === 'wishlist' ? 'bg-primary text-white font-bold' : 'text-muted-foreground hover:bg-muted/50'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all text-left">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Wishlist
                        </button>
                        <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-red-500 hover:bg-red-500/10 transition-all text-left mt-8">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 space-y-8">
                <!-- Overview Header -->
                <div class="bg-primary/10 border border-primary/20 rounded-3xl p-8 flex flex-col md:flex-row items-center justify-between gap-6 animate-fade-up">
                    <div class="text-center md:text-left">
                        <h2 class="font-display text-2xl font-bold text-primary mb-1">Welcome back, <?= explode(' ', $user['name'])[0] ?>!</h2>
                        <p class="text-sm text-muted-foreground font-body">You have 2 books due this week and 5 new notifications.</p>
                    </div>
                    <a href="catalog.php" class="px-6 py-3 bg-primary text-white rounded-xl font-bold shadow-lg gold-glow-hover transition-all">Explore More</a>
                </div>

                <!-- Tab: Overview -->
                <div x-show="tab === 'overview'" class="space-y-8 animate-fade-up">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-card border border-border p-6 rounded-2xl">
                            <p class="text-[10px] uppercase tracking-widest font-bold text-muted-foreground mb-1">Currently Borrowed</p>
                            <p class="text-3xl font-display font-bold text-foreground">02</p>
                        </div>
                        <div class="bg-card border border-border p-6 rounded-2xl">
                            <p class="text-[10px] uppercase tracking-widest font-bold text-muted-foreground mb-1">Wishlist Titles</p>
                            <p class="text-3xl font-display font-bold text-foreground">14</p>
                        </div>
                        <div class="bg-card border border-border p-6 rounded-2xl">
                            <p class="text-[10px] uppercase tracking-widest font-bold text-muted-foreground mb-1">Fines Due</p>
                            <p class="text-3xl font-display font-bold text-primary">₹0.00</p>
                        </div>
                    </div>

                    <!-- Recent Notifications -->
                    <div class="bg-card border border-border rounded-3xl overflow-hidden">
                        <div class="p-6 border-b border-border flex items-center justify-between">
                            <h3 class="font-display font-bold">Recent Notifications</h3>
                            <button class="text-xs text-primary font-bold hover:underline">Mark all as read</button>
                        </div>
                        <div class="divide-y divide-border/50">
                            <?php foreach ($notifications as $n): ?>
                            <div class="p-4 hover:bg-muted/30 transition-colors flex gap-4">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm text-foreground/90 font-body"><?= $n['message'] ?></p>
                                    <p class="text-[10px] text-muted-foreground font-bold mt-1"><?= $n['date'] ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Tab: Borrowed -->
                <div x-show="tab === 'borrowed'" class="animate-fade-up" style="display: none;">
                    <div class="grid md:grid-cols-2 gap-6">
                        <?php foreach ($borrowed_books as $book): ?>
                        <div class="bg-card border border-border rounded-2xl p-4 flex gap-4 hover:border-primary/50 transition-colors group">
                            <div class="w-24 h-32 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="<?= $book['cover_image'] ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-display font-bold text-sm mb-1 group-hover:text-primary transition-colors"><?= $book['title'] ?></h4>
                                <p class="text-xs text-muted-foreground mb-4">Due on: <span class="text-red-500 font-bold"><?= $book['due_date'] ?></span></p>
                                <div class="flex gap-2">
                                    <button class="px-3 py-1.5 bg-primary text-white text-[10px] font-bold rounded-lg uppercase">Renew</button>
                                    <button class="px-3 py-1.5 border border-border text-foreground text-[10px] font-bold rounded-lg uppercase">Return</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tab: Wishlist -->
                <div x-show="tab === 'wishlist'" class="animate-fade-up" style="display: none;">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        <?php 
                        // Show some wishlist items
                        $wishlist_books = $pdo->query("SELECT * FROM books ORDER BY rating_avg DESC LIMIT 3")->fetchAll();
                        foreach ($wishlist_books as $book): include 'includes/book_card.php'; endforeach; 
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
