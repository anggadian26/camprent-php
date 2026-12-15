<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center min-vh-100" style="background: linear-gradient(135deg, #0f2922 0%, #1c3d32 100%);">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-tree-fill fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-1">CampRent</h4>
                        <p class="text-muted small mb-0">Masuk ke Dashboard Penyewaan Alat Camping</p>
                    </div>

                    <?php if ($flash = getFlash()): ?>
                        <div class="alert alert-<?= e($flash['type']) ?> py-2 small">
                            <?= e($flash['message']) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= url('login') ?>">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="admin" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Dashboard
                        </button>
                    </form>

                    <div class="mt-4 p-3 bg-light rounded-3 small text-muted">
                        <strong>Demo Akun:</strong><br>
                        Username: <code>admin</code> | Password: <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
