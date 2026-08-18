<?php ob_start(); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Decrypt Document</h1>
        <p class="mt-2 text-sm text-slate-500">Restore your original file from a .enc package.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-8">
        <form action="<?= url('/decrypt') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <!-- File Input -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Select .enc File</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-green-500 transition bg-slate-50">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                        <div class="flex text-sm text-gray-600 justify-center mt-2">
                            <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-green-600 hover:text-green-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-green-500 px-1">
                                <span>Upload .enc file</span>
                                <input id="file" name="file" type="file" accept=".enc" class="sr-only" required onchange="updateFileName(this)">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-2" id="file-name-display">Must be a valid SecureDoc .enc file</p>
                    </div>
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" id="password" required 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm px-4 py-2 border">
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    Decrypt Document
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function updateFileName(input) {
    const display = document.getElementById('file-name-display');
    if (input.files && input.files[0]) {
        display.innerHTML = `<span class="font-semibold text-green-600">${input.files[0].name}</span>`;
    }
}
</script>
<?php
$content = ob_get_clean();
$title = 'Decrypt Document - SecureDoc';
require __DIR__ . '/layouts/main.php';
