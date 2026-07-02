<?php
ob_start();
?>

<div class="space-y-6">
    <!-- Quick Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Students -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-indigo-500/10 text-indigo-500 dark:bg-indigo-500/20 dark:text-indigo-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Students</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['students']) ?></h3>
            </div>
        </div>

        <!-- Teachers -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-purple-500/10 text-purple-500 dark:bg-purple-500/20 dark:text-purple-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Instructors</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['teachers']) ?></h3>
            </div>
        </div>

        <!-- Courses -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-emerald-500/10 text-emerald-500 dark:bg-emerald-500/20 dark:text-emerald-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Courses</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['courses']) ?></h3>
            </div>
        </div>

        <!-- Enrollments -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-amber-500/10 text-amber-500 dark:bg-amber-500/20 dark:text-amber-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Enrollments</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['enrollments']) ?></h3>
            </div>
        </div>
    </div>

    <!-- Analytics Dashboard with Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Graphical distribution chart -->
        <div class="lg:col-span-2 glass-card p-6 border border-slate-100 dark:border-slate-800">
            <div class="flex justify-between items-center mb-4">
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0">LMS Platform Growth & Metrics</h5>
                <span class="text-2xs bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300 px-2.5 py-1 rounded-full font-bold">Category Distribution</span>
            </div>
            <div class="relative h-64">
                <canvas id="adminAnalyticsChart"></canvas>
            </div>
        </div>

        <!-- System Stats Quick List -->
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
            <div>
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-3">Platform Health Info</h5>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">EduNext AI platform checks database indexes, handles dynamic uploads, and tracks automatic student certificates continuously.</p>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400 font-semibold">Active Session Mode:</span>
                    <span class="text-emerald-500 font-bold"><i class="fas fa-shield-alt mr-1"></i> Secure PHP Session</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400 font-semibold">Database Schema Status:</span>
                    <span class="text-indigo-500 font-bold">Connected (PDO)</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400 font-semibold">AI Assistant Engine:</span>
                    <span class="text-violet-500 font-bold">Ready</span>
                </div>
            </div>
        </div>
    </div>

    <!-- User Management Table -->
    <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
        <div class="flex justify-between items-center mb-4">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0">LMS Registered Users Directory</h5>
            <span class="text-xs text-slate-400">Total: <?= count($users) ?> accounts</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle dark:table-dark table-borderless mb-0">
                <thead>
                    <tr class="text-slate-400 text-xs font-semibold border-b border-slate-100 dark:border-slate-800">
                        <th class="pb-3">ID</th>
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email Address</th>
                        <th class="pb-3">Role</th>
                        <th class="pb-3">Joined Date</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <tr class="border-b border-slate-50 dark:border-slate-900/60 last:border-0">
                                <td class="py-3 text-slate-400 font-semibold">#<?= e($u['id']) ?></td>
                                <td class="py-3 font-bold text-slate-800 dark:text-slate-200"><?= e($u['name']) ?></td>
                                <td class="py-3 text-slate-500 dark:text-slate-400"><?= e($u['email']) ?></td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        <?= $u['role'] === 'admin' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-400' : '' ?>
                                        <?= $u['role'] === 'teacher' ? 'bg-purple-100 text-purple-800 dark:bg-purple-950/30 dark:text-purple-400' : '' ?>
                                        <?= $u['role'] === 'student' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/30 dark:text-indigo-400' : '' ?>
                                    ">
                                        <?= e($u['role']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-slate-400 text-xs"><?= date('M d, Y H:i', strtotime($u['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-slate-400">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js Activation -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminAnalyticsChart').getContext('2d');
    
    // Custom gradient coloring
    const gradient1 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient1.addColorStop(0, 'rgba(79, 70, 229, 0.8)');
    gradient1.addColorStop(1, 'rgba(79, 70, 229, 0.1)');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Students Enrolled', 'Instructors', 'Active Courses', 'Overall Registrations'],
            datasets: [{
                label: 'System Metrics',
                data: [
                    <?= (int)$metrics['enrollments'] ?>, 
                    <?= (int)$metrics['teachers'] ?>, 
                    <?= (int)$metrics['courses'] ?>, 
                    <?= (int)($metrics['students'] + $metrics['teachers'] + 1) ?>
                ],
                backgroundColor: gradient1,
                borderColor: '#4f46e5',
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
});
</script>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
