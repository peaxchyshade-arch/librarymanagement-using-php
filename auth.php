<?php
require_once 'db.php';
include 'includes/header.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'login';
?>

<main class="min-h-screen flex items-center justify-center p-4 bg-background relative overflow-hidden" x-data="{ type: '<?= $type ?>' }">
    <!-- Background Decoration -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/20 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-500/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="w-full max-w-md relative z-10 animate-fade-up">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="index.php" class="inline-flex items-center gap-2 group">
                <svg class="h-10 w-10 text-primary transition-transform group-hover:rotate-[-10deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-display text-3xl font-bold text-foreground">LibraVault</span>
            </a>
        </div>

        <div class="bg-card border border-border rounded-3xl p-8 shadow-2xl backdrop-blur-sm bg-card/80">
            <h2 class="font-display text-2xl font-bold text-center mb-2" x-text="type === 'login' ? 'Welcome Back' : 'Create Account'"></h2>
            <p class="text-sm text-muted-foreground text-center mb-8" x-text="type === 'login' ? 'Enter your credentials to access your library' : 'Join our community of book lovers today'"></p>

            <form action="#" method="POST" class="space-y-4">
                <template x-if="type === 'signup'">
                    <div class="space-y-1.5 animate-fade-up">
                        <label class="text-xs font-bold uppercase tracking-widest text-muted-foreground ml-1">Full Name</label>
                        <input type="text" placeholder="John Doe" required 
                               class="w-full px-4 py-3 bg-muted/50 border border-border rounded-xl text-foreground focus:outline-none focus:border-primary transition-colors">
                    </div>
                </template>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-widest text-muted-foreground ml-1">Email Address</label>
                    <input type="email" placeholder="name@example.com" required 
                           class="w-full px-4 py-3 bg-muted/50 border border-border rounded-xl text-foreground focus:outline-none focus:border-primary transition-colors">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-widest text-muted-foreground ml-1">Password</label>
                    <input type="password" placeholder="••••••••" required 
                           class="w-full px-4 py-3 bg-muted/50 border border-border rounded-xl text-foreground focus:outline-none focus:border-primary transition-colors">
                </div>

                <button type="submit" class="w-full py-4 bg-primary text-white rounded-xl font-bold shadow-lg hover:opacity-90 transition-all gold-glow-hover mt-4">
                    <span x-text="type === 'login' ? 'Sign In' : 'Create Account'"></span>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-border text-center">
                <p class="text-sm text-muted-foreground">
                    <span x-text="type === 'login' ? 'Don\'t have an account?' : 'Already have an account?'"></span>
                    <button @click="type = (type === 'login' ? 'signup' : 'login')" class="text-primary font-bold hover:underline ml-1">
                        <span x-text="type === 'login' ? 'Sign up' : 'Sign in'"></span>
                    </button>
                </p>
                <div class="mt-4">
                    <a href="index.php" class="text-xs text-muted-foreground hover:text-primary transition-colors flex items-center justify-center gap-1">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
