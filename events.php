<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$stmt = $pdo->query("SELECT * FROM events ORDER BY date ASC");
$events = $stmt->fetchAll();
?>

<main class="min-h-screen pt-24 pb-16">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mb-12 animate-fade-up">
            <h1 class="font-display text-4xl font-bold text-foreground mb-3">Library Events</h1>
            <p class="text-muted-foreground font-body leading-relaxed">
                Join our vibrant community for workshops, author sessions, and reading circles. Reserve your spot today.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($events as $event): ?>
            <div class="group bg-card border border-border rounded-3xl overflow-hidden hover:border-primary/50 transition-all duration-300 animate-fade-up">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1540575861501-7ce0e224209a?w=800&h=400&fit=crop" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-primary text-white text-[10px] font-bold rounded-lg uppercase tracking-wider">
                            <?= $event['type'] ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h2 class="font-display text-xl font-bold text-foreground mb-2"><?= htmlspecialchars($event['title']) ?></h2>
                    <p class="text-sm text-muted-foreground font-body line-clamp-3 mb-6"><?= htmlspecialchars($event['description']) ?></p>
                    
                    <div class="space-y-3 mb-8">
                        <div class="flex items-center gap-3 text-sm text-muted-foreground">
                            <div class="p-2 bg-muted/50 rounded-lg text-primary">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="font-medium"><?= date('F d, Y', strtotime($event['date'])) ?></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-muted-foreground">
                            <div class="p-2 bg-muted/50 rounded-lg text-primary">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-medium"><?= $event['time'] ?></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-muted-foreground">
                            <div class="p-2 bg-muted/50 rounded-lg text-primary">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="font-medium"><?= htmlspecialchars($event['location']) ?></span>
                        </div>
                    </div>
                    
                    <button class="w-full py-3.5 bg-primary text-white rounded-xl font-bold shadow-lg hover:opacity-90 transition-all gold-glow-hover">
                        Register Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
