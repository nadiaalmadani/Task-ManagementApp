<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        :root {
            --bg: #f0f8ff;
            --card: #ffffff;
            --primary: #0d6efd;
        }

        body {
            background-color: var(--bg);
        }

        /* توسيط المحتوى في الوسط مع مساحة كافية على الأجهزة الكبيرة */
        .auth-wrap {
            min-height: 100vh;
        }

        .auth-container {
            background: var(--card);
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        .auth-header {
            color: var(--primary);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1rem;
        }

        /* تبسيط ألوان الواجهة على الشاشة الصغيرة */
        @media (max-width: 576px) {
            .auth-container {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="container auth-wrap d-flex align-items-center justify-content-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-5">
            <div class="card auth-container border-0">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4 auth-header fw-bold">Login</h2>

                    <!-- إشعارات النجاح -->
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- عرض الأخطاء -->
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('user.check')); ?>" method="POST" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" placeholder="name@example.com" />
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

                        <!-- Sign up link -->
                        <div class="auth-footer">
                            <span class="text-muted me-1">Don’t have an account?</span>
                            <a href="<?php echo e(route('user.register')); ?>" class="text-decoration-none fw-semibold" style="color: #0d6efd;">
                                Sign up
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (لإغلاق الإشعارات القابلة للإغلاق إذا حبيت) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\acer\Desktop\management-app\management-app\resources\views/user/login.blade.php ENDPATH**/ ?>