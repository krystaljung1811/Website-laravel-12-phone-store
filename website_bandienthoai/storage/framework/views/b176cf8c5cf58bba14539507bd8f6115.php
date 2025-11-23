

<?php $__env->startSection('title', 'Sửa Role: ' . $role->name); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Sửa Role: <?php echo e($role->name); ?></h1>
    <form action="<?php echo e(route('backend.admin.roles.update', $role)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Role <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="<?php echo e(old('name', $role->name)); ?>" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Guard Name <span class="text-red-500">*</span></label>
                <input type="text" name="guard_name" value="<?php echo e(old('guard_name', $role->guard_name)); ?>" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                <?php $__errorArgs = ['guard_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <!-- Checkbox Groups: Tương tự create, nhưng check nếu role có permission -->
        <div class="md:col-span-2 space-y-4 max-h-96 overflow-y-auto">
            <label class="block text-sm font-medium text-gray-300 mb-2">Permissions <span class="text-red-500">*</span></label>

            <!-- Special Full Access -->
            <?php $hasFull = $role->hasPermissionTo('all-permissions'); ?>
            <fieldset class="border border-gray-600 rounded-md p-3 bg-gray-700">
                <label class="flex items-center">
                    <input type="checkbox" name="permissions[]" value="all-permissions" class="mr-2 rounded" <?php echo e($hasFull || old('permissions.0') == 'all-permissions' ? 'checked' : ''); ?>>
                    <span class="text-green-400 font-semibold">Full Access (Tất cả quyền)</span>
                </label>
                <p class="text-xs text-gray-400 ml-6 mt-1">Chọn để cấp toàn bộ quyền (dành cho Admin).</p>
            </fieldset>

            <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupName => $groupPerms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <fieldset class="border border-gray-600 rounded-md p-3 bg-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <legend class="text-sm font-medium text-white capitalize"><?php echo e(ucfirst($groupName)); ?> Permissions</legend>
                    <label class="flex items-center text-xs">
                        <input type="checkbox" class="group-select-all mr-1 rounded" data-group="<?php echo e($groupName); ?>" <?php echo e($groupPerms->every(fn($p) => $role->hasPermissionTo($p->name)) ? 'checked' : ''); ?>>
                        <span class="text-gray-300 cursor-pointer">Select All</span>
                    </label>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    <?php $__currentLoopData = $groupPerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="permissions[]" value="<?php echo e($permission->id); ?>" class="mr-2 rounded group-checkbox-<?php echo e($groupName); ?>" <?php echo e($role->hasPermissionTo($permission->name) || in_array($permission->id, old('permissions', [])) ? 'checked' : ''); ?>>
                        <span class="text-xs text-gray-300"><?php echo e($permission->name); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </fieldset>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="flex justify-end space-x-4 mt-6">
            <a href="<?php echo e(route('backend.admin.roles.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cập Nhật</button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // JS tương tự create
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.group-select-all').forEach(selectAll => {
            selectAll.addEventListener('change', function() {
                const group = this.dataset.group;
                const checkboxes = document.querySelectorAll(`.group-checkbox-${group}`);
                checkboxes.forEach(cb => cb.checked = this.checked);
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/roles/edit.blade.php ENDPATH**/ ?>