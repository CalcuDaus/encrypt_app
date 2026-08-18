<?php ob_start(); ?>
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-md mt-10 p-8 border border-gray-100">
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Welcome Back</h2>
        <p class="text-sm text-slate-500 mt-2">Login to your SecureDoc account</p>
    </div>
    
    <form action="<?= url('/login') ?>" method="POST" class="space-y-6">
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
            <input type="email" name="email" id="email" required 
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2 border">
        </div>
        
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" id="password" required 
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2 border">
        </div>

        <button type="submit" 
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
            Login
        </button>
    </form>
    
    <div class="mt-6 text-center text-sm">
        <span class="text-slate-500">Don't have an account?</span>
        <a href="<?= url('/register') ?>" class="font-medium text-indigo-600 hover:text-indigo-500">Register here</a>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Login - SecureDoc';
require __DIR__ . '/../layouts/main.php';
