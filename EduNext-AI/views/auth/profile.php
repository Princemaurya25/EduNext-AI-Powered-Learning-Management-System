<?php
ob_start();
$profilePic = $user['profile_pic'] ?? null;
$avatarUrl = $profilePic ? asset('uploads/' . $profilePic) : 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($user['email']))) . '?d=mp&s=150';
?>

<div class="max-w-4xl mx-auto space-y-6">
    <div class="glass-card p-6 rounded-2xl border border-slate-100 dark:border-slate-800">
        <h4 class="text-xl font-bold mb-4 text-slate-800 dark:text-slate-200">Account Profile Settings</h4>
        
        <form action="<?= APP_URL ?>/profile" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <!-- Avatar Upload Row -->
            <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-slate-100 dark:border-slate-800">
                <img src="<?= $avatarUrl ?>" alt="Current Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-indigo-500/20 shadow-md">
                <div class="space-y-2">
                    <label for="profile_pic" class="block text-sm font-bold text-slate-700 dark:text-slate-300">Upload Profile Picture</label>
                    <input type="file" name="profile_pic" id="profile_pic" class="form-control form-control-premium" accept="image/*">
                    <p class="text-2xs text-slate-400">Accepted formats: JPG, PNG, GIF. Max file size: 2MB.</p>
                </div>
            </div>

            <!-- Profile Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name</label>
                    <input type="text" name="name" id="name" class="w-full form-control-premium" value="<?= e($user['name']) ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                    <input type="email" class="w-full form-control-premium opacity-60 cursor-not-allowed" value="<?= e($user['email']) ?>" readonly disabled>
                    <p class="text-3xs text-slate-400 mt-1">Email address cannot be changed.</p>
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Professional Bio / Headline</label>
                <textarea name="bio" id="bio" rows="4" class="w-full form-control-premium" placeholder="Write a short description about yourself..."><?= e($user['bio'] ?? '') ?></textarea>
            </div>

            <!-- Password Change Segment -->
            <div class="p-4 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-800 space-y-4">
                <h5 class="text-sm font-bold text-slate-800 dark:text-slate-200 mb-0"><i class="fas fa-key text-indigo-500 mr-1.5"></i> Change Password</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">New Password</label>
                        <input type="password" name="password" id="password" class="w-full form-control-premium" placeholder="Leave blank to keep current">
                    </div>
                </div>
            </div>

            <!-- Action -->
            <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="submit" class="btn-primary-premium flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>

        </form>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
