<?php
/**
 * Laravel Course Environment Health Check
 * MIT License - Ready for Chapter Template
 */

$required_php_version = '8.2.0';
$required_extensions = ['bcmath', 'ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'pdo', 'session', 'tokenizer', 'xml', 'json', 'pdo_mysql'];

$current_php_version = phpversion();
$php_version_ok = version_compare($current_php_version, $required_php_version, '>=');

$db_status = "Waiting for connection...";
try {
    $db_host = 'db';
    $db_name = getenv('DB_DATABASE');
    $db_user = getenv('DB_USERNAME');
    $db_pass = getenv('DB_PASSWORD');
    
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db_status = "✅ Connected to MariaDB";
} catch(PDOException $e) {
    $db_status = "❌ Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Course Setup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 py-10 px-4">
    <div class="max-w-4xl mx-auto bg-white shadow-2xl rounded-2xl overflow-hidden border border-slate-200">
        <div class="bg-red-600 p-8 text-white">
            <h1 class="text-4xl font-extrabold tracking-tight">Laravel Environment Check</h1>
            <p class="mt-2 text-red-100 opacity-90">Ready for Piotr Jura's Laravel Fundamentals Course</p>
        </div>

        <div class="p-8 grid md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <section>
                    <h2 class="text-lg font-bold text-slate-700 uppercase tracking-wider mb-3">PHP Status</h2>
                    <div class="flex items-center gap-3 bg-slate-100 p-4 rounded-xl">
                        <span class="text-2xl font-mono"><?php echo $current_php_version; ?></span>
                        <?php echo $php_version_ok ? '<span class="text-green-600 font-bold">● OK</span>' : '<span class="text-red-600 font-bold">● FAIL</span>'; ?>
                    </div>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-slate-700 uppercase tracking-wider mb-3">DB & Tools</h2>
                    <div class="space-y-3 text-sm">
                        <div class="p-3 border rounded-lg <?php echo strpos($db_status, '✅') !== false ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'; ?>">
                            <strong>MariaDB:</strong> <span class="block mt-1"><?php echo $db_status; ?></span>
                        </div>
                        <a href="http://localhost:50000" target="_blank" class="block p-3 bg-blue-600 text-white rounded-lg text-center font-bold hover:bg-blue-700 transition">📂 Open Adminer (DB Manager)</a>
                        <a href="http://localhost:58025" target="_blank" class="block p-3 bg-slate-800 text-white rounded-lg text-center font-bold hover:bg-slate-900 transition">📧 Open Mailpit (Email Test)</a>
                    </div>
                </section>
            </div>

            <section>
                <h2 class="text-lg font-bold text-slate-700 uppercase tracking-wider mb-3">PHP Extensions</h2>
                <div class="grid grid-cols-2 gap-2">
                    <?php foreach ($required_extensions as $ext): ?>
                        <div class="flex justify-between p-2 bg-slate-50 border rounded text-xs">
                            <span class="font-medium"><?php echo $ext; ?></span>
                            <?php echo extension_loaded($ext) ? '<span class="text-green-600">✔</span>' : '<span class="text-red-600">✘</span>'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <div class="bg-slate-100 p-4 text-center text-xs text-slate-500 border-t">
            MIT License - Public Template for Laravel Learners
        </div>
    </div>
</body>
</html>