<?php
require_once 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$stmt = $pdo->query("SELECT * FROM newspapers ORDER BY name ASC");
$newspapers = $stmt->fetchAll();

$languages = array_unique(array_column($newspapers, 'language'));
?>

<main class="min-h-screen pt-24 pb-16" x-data="{ activeLang: 'All' }">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mb-12 animate-fade-up">
            <h1 class="font-display text-4xl font-bold text-foreground mb-3">Newspapers & Journals</h1>
            <p class="text-muted-foreground font-body leading-relaxed">
                Access a curated collection of national and regional newspapers. Updated daily for your convenience.
            </p>
        </div>

        <!-- Filter -->
        <div class="flex flex-wrap gap-2 mb-8 animate-fade-up">
            <button @click="activeLang = 'All'" 
                    :class="activeLang === 'All' ? 'bg-primary text-white' : 'bg-card border border-border text-muted-foreground hover:bg-muted/50'"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">
                All Languages
            </button>
            <?php foreach ($languages as $lang): ?>
            <button @click="activeLang = '<?= $lang ?>'" 
                    :class="activeLang === '<?= $lang ?>' ? 'bg-primary text-white' : 'bg-card border border-border text-muted-foreground hover:bg-muted/50'"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">
                <?= $lang ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            <?php foreach ($newspapers as $paper): ?>
            <div x-show="activeLang === 'All' || activeLang === '<?= $paper['language'] ?>'" 
                 class="group bg-card border border-border rounded-2xl p-6 transition-all hover:border-primary/50 hover:shadow-xl text-center animate-fade-up">
                <div class="w-16 h-16 mx-auto mb-4 bg-primary/10 rounded-2xl flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                    <?= $paper['logo'] ?>
                </div>
                <h3 class="font-display font-bold text-foreground text-sm mb-1"><?= htmlspecialchars($paper['name']) ?></h3>
                <p class="text-[10px] uppercase tracking-widest font-bold text-primary mb-3"><?= $paper['language'] ?></p>
                <div class="pt-3 border-t border-border/50">
                    <button class="w-full py-2 bg-muted/50 text-[10px] font-bold uppercase tracking-wider rounded-lg hover:bg-primary hover:text-white transition-colors">
                        Read Issue
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
