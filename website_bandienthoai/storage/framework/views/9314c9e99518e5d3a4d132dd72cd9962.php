

<?php $__env->startSection('title', 'Sửa Tin Tức: ' . $news->title); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Sửa Tin Tức</h1>
    <form action="<?php echo e(route('backend.admin.news.update', $news)); ?>" method="POST" enctype="multipart/form-data" id="news-form">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tiêu Đề <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="<?php echo e(old('title', $news->title)); ?>" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                <?php $__errorArgs = ['title'];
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
                <label class="block text-sm font-medium text-gray-300 mb-2">Tóm Tắt</label>
                <textarea name="excerpt" rows="3" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white"><?php echo e(old('excerpt', $news->excerpt)); ?></textarea>
                <?php $__errorArgs = ['excerpt'];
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
                <label class="block text-sm font-medium text-gray-300 mb-2">Nội Dung <span class="text-red-500">*</span></label>
                <div class="bg-gray-700 border border-gray-600 rounded-md p-2">
                    <textarea id="editor" name="content" class="w-full text-white" rows="10" required placeholder="Nhập nội dung... (CKEditor sẽ load toolbar ở đây)"><?php echo e(old('content', $news->content)); ?></textarea>
                </div>
                <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <small class="text-gray-400 block mt-1">Nếu CKEditor không load, dùng textarea thường. Refresh trang nếu toolbar không hiện.</small>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Hình Ảnh</label>
                <input type="file" name="image" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                <?php if($news->image): ?>
                <img src="<?php echo e(asset('storage/' . $news->image)); ?>" alt="Current Image" class="mt-2 w-32 h-32 object-cover rounded">
                <p class="text-gray-400 text-sm mt-1">Hình ảnh hiện tại (sẽ bị thay thế nếu upload mới)</p>
                <?php endif; ?>
                <?php $__errorArgs = ['image'];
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
                <label class="block text-sm font-medium text-gray-300 mb-2">Trạng Thái <span class="text-red-500">*</span></label>
                <select name="status" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="draft" <?php echo e(old('status', $news->status) == 'draft' ? 'selected' : ''); ?>>Nháp</option>
                    <option value="published" <?php echo e(old('status', $news->status) == 'published' ? 'selected' : ''); ?>>Xuất Bản</option>
                    <option value="archived" <?php echo e(old('status', $news->status) == 'archived' ? 'selected' : ''); ?>>Lưu Trữ</option>
                </select>
                <?php $__errorArgs = ['status'];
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
        <div class="flex justify-end space-x-4 mt-6">
            <a href="<?php echo e(route('backend.admin.news.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cập Nhật</button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Chờ full load (DOM + CK JS) trước init
    window.addEventListener('load', function() {
        const editorElement = document.querySelector('#editor');
        if (typeof ClassicEditor === 'undefined') {
            console.error('CKEditor CDN not loaded! Check network.');
            // Fallback: Làm textarea visible + style dark
            editorElement.style.background = '#374151';
            editorElement.style.color = 'white';
            editorElement.style.border = '1px solid #4b5563';
            editorElement.style.minHeight = '200px';
            return;
        }

        ClassicEditor
            .create(editorElement, {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'link', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'imageUpload', 'blockQuote', 'insertTable', '|',
                        'undo', 'redo'
                    ]
                },
                simpleUpload: {
                    uploadUrl: '<?php echo e(route("backend.admin.news.upload")); ?>',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }
            })
            .then(editor => {
                window.editor = editor; // Global cho validation
                console.log('CKEditor loaded & ready! Toolbar should appear.');
                // Hide original textarea sau replace
                editorElement.style.display = 'none';
            })
            .catch(error => {
                console.error('CKEditor init error:', error);
                // Fallback style
                editorElement.style.background = '#374151';
                editorElement.style.color = 'white';
                editorElement.style.border = '1px solid #4b5563';
                editorElement.style.minHeight = '200px';
                editorElement.style.display = 'block';
            });
    });

    // jQuery validation (chạy parallel)
    $(document).ready(function() {
        $("#news-form").validate({
            rules: {
                title: {
                    required: true,
                    minlength: 5,
                    maxlength: 255
                },
                content: {
                    required: true,
                    minlength: function() {
                        const data = window.editor ? window.editor.getData() : $('#editor').val();
                        return data.trim().length >= 10;
                    }
                },
                image: {
                    extension: "jpg|jpeg|png",
                    filesize: 2048000
                },
                status: {
                    required: true
                }
            },
            messages: {
                title: {
                    required: "Vui lòng nhập tiêu đề",
                    minlength: "Ít nhất 5 ký tự",
                    maxlength: "Không quá 255 ký tự"
                },
                content: {
                    required: "Vui lòng nhập nội dung",
                    minlength: "Ít nhất 10 ký tự"
                },
                image: {
                    extension: "Chỉ JPG/JPEG/PNG",
                    filesize: "Không quá 2MB"
                },
                status: {
                    required: "Chọn trạng thái"
                }
            },
            submitHandler: function(form) {
                const data = window.editor ? window.editor.getData() : $('#editor').val();
                $('#editor').val(data); // Set data vào hidden textarea nếu CK fail
                form.submit();
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/news/edit.blade.php ENDPATH**/ ?>