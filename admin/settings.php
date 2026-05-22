<?php
// admin/settings.php
$adminPageTitle = 'Site Settings';
require_once 'includes/header.php';
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'site_name', 'site_tagline', 'footer_text',
        'contact_email', 'contact_phone', 'contact_address',
        'social_facebook', 'social_instagram', 'social_youtube', 'social_whatsapp',
        'hero_title', 'hero_subtitle', 'hero_btn_text',
        'map_embed', 'seo_title', 'seo_description'
    ];
    foreach ($fields as $field) {
        $val = trim($_POST[$field] ?? '');
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
        $stmt->execute([$field, $val, $val]);
    }

    // Logo upload
    if (!empty($_FILES['logo']['name'])) {
        $upload = uploadImage($_FILES['logo'], 'logo');
        if (isset($upload['error'])) {
            setFlash('error', $upload['error']);
        } else {
            // Delete old logo
            $oldLogo = getSetting('logo');
            if ($oldLogo) deleteImage($oldLogo);
            $stmt = $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('logo',?) ON DUPLICATE KEY UPDATE setting_value=?");
            $stmt->execute([$upload['filename'], $upload['filename']]);
        }
    }

    // Hero Image upload
    if (!empty($_FILES['hero_image']['name'])) {
        $upload = uploadImage($_FILES['hero_image'], 'settings');
        if (isset($upload['error'])) {
            setFlash('error', $upload['error']);
        } else {
            $oldImg = getSetting('hero_image');
            if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('hero_image',?) ON DUPLICATE KEY UPDATE setting_value=?");
            $stmt->execute([$upload['filename'], $upload['filename']]);
        }
    }

    // About Image upload
    if (!empty($_FILES['about_image']['name'])) {
        $upload = uploadImage($_FILES['about_image'], 'settings');
        if (isset($upload['error'])) {
            setFlash('error', $upload['error']);
        } else {
            $oldImg = getSetting('about_image');
            if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('about_image',?) ON DUPLICATE KEY UPDATE setting_value=?");
            $stmt->execute([$upload['filename'], $upload['filename']]);
        }
    }

    setFlash('success', 'Settings saved successfully!');
    header('Location: settings.php'); exit;
}

$settings = getSettings();
?>

<form method="POST" enctype="multipart/form-data">
<div class="row g-4">

    <!-- General -->
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-globe me-2"></i>General Settings</h5></div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-admin">Website Name</label>
                        <input type="text" name="site_name" class="form-control-admin" value="<?= e($settings['site_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin">Tagline</label>
                        <input type="text" name="site_tagline" class="form-control-admin" value="<?= e($settings['site_tagline'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label-admin">Footer Text</label>
                        <input type="text" name="footer_text" class="form-control-admin" value="<?= e($settings['footer_text'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-image me-2"></i>Hero / Banner</h5></div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-admin">Hero Title</label>
                        <input type="text" name="hero_title" class="form-control-admin" value="<?= e($settings['hero_title'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label-admin">Hero Subtitle</label>
                        <textarea name="hero_subtitle" class="form-control-admin" rows="2"><?= e($settings['hero_subtitle'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin">CTA Button Text</label>
                        <input type="text" name="hero_btn_text" class="form-control-admin" value="<?= e($settings['hero_btn_text'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-telephone me-2"></i>Contact Information</h5></div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-admin">Email Address</label>
                        <input type="email" name="contact_email" class="form-control-admin" value="<?= e($settings['contact_email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin">Phone Number</label>
                        <input type="text" name="contact_phone" class="form-control-admin" value="<?= e($settings['contact_phone'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label-admin">Address</label>
                        <input type="text" name="contact_address" class="form-control-admin" value="<?= e($settings['contact_address'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label-admin">Google Map Embed Code</label>
                        <textarea name="map_embed" class="form-control-admin" rows="3" placeholder='<iframe src="https://maps.google.com/..." ...></iframe>'><?= e($settings['map_embed'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-share me-2"></i>Social Media</h5></div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-admin"><i class="bi bi-facebook me-1"></i>Facebook URL</label>
                        <input type="url" name="social_facebook" class="form-control-admin" value="<?= e($settings['social_facebook'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin"><i class="bi bi-instagram me-1"></i>Instagram URL</label>
                        <input type="url" name="social_instagram" class="form-control-admin" value="<?= e($settings['social_instagram'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin"><i class="bi bi-youtube me-1"></i>YouTube URL</label>
                        <input type="url" name="social_youtube" class="form-control-admin" value="<?= e($settings['social_youtube'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin"><i class="bi bi-whatsapp me-1"></i>WhatsApp URL</label>
                        <input type="url" name="social_whatsapp" class="form-control-admin" value="<?= e($settings['social_whatsapp'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO -->
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-search me-2"></i>SEO Settings</h5></div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-admin">Meta Title</label>
                        <input type="text" name="seo_title" class="form-control-admin" value="<?= e($settings['seo_title'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label-admin">Meta Description</label>
                        <textarea name="seo_description" class="form-control-admin" rows="3"><?= e($settings['seo_description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logo -->
    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-image me-2"></i>Logo</h5></div>
            <div class="admin-card-body text-center">
                <?php if (!empty($settings['logo'])): ?>
                <img src="../<?= e($settings['logo']) ?>" id="logoPreview" style="max-height:100px;max-width:100%;border-radius:8px;border:1px solid #e2e8f0;padding:8px;background:#f8f9fa;margin-bottom:1rem">
                <?php else: ?>
                <div id="logoPreview" style="height:80px;background:#f8f9fa;border-radius:8px;border:1px dashed #e2e8f0;display:flex;align-items:center;justify-content:center;color:#aaa;margin-bottom:1rem;font-size:.85rem">No logo uploaded</div>
                <?php endif; ?>
                <input type="file" name="logo" class="form-control-admin" accept="image/*" data-preview="logoPreview">
                <small class="text-muted d-block mt-2">Recommended: PNG with transparent background, max 500px wide</small>
            </div>
        </div>

        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-image me-2"></i>Hero Image</h5></div>
            <div class="admin-card-body text-center">
                <?php if (!empty($settings['hero_image'])): ?>
                <img src="../<?= e($settings['hero_image']) ?>" id="heroPreview" style="max-height:100px;max-width:100%;border-radius:8px;border:1px solid #e2e8f0;padding:8px;background:#f8f9fa;margin-bottom:1rem">
                <?php else: ?>
                <div id="heroPreview" style="height:80px;background:#f8f9fa;border-radius:8px;border:1px dashed #e2e8f0;display:flex;align-items:center;justify-content:center;color:#aaa;margin-bottom:1rem;font-size:.85rem">No image uploaded</div>
                <?php endif; ?>
                <input type="file" name="hero_image" class="form-control-admin" accept="image/*" data-preview="heroPreview">
            </div>
        </div>

        <div class="admin-card mb-4">
            <div class="admin-card-header"><h5><i class="bi bi-image me-2"></i>About Image</h5></div>
            <div class="admin-card-body text-center">
                <?php if (!empty($settings['about_image'])): ?>
                <img src="../<?= e($settings['about_image']) ?>" id="aboutPreview" style="max-height:100px;max-width:100%;border-radius:8px;border:1px solid #e2e8f0;padding:8px;background:#f8f9fa;margin-bottom:1rem">
                <?php else: ?>
                <div id="aboutPreview" style="height:80px;background:#f8f9fa;border-radius:8px;border:1px dashed #e2e8f0;display:flex;align-items:center;justify-content:center;color:#aaa;margin-bottom:1rem;font-size:.85rem">No image uploaded</div>
                <?php endif; ?>
                <input type="file" name="about_image" class="form-control-admin" accept="image/*" data-preview="aboutPreview">
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-info-circle me-2"></i>Quick Info</h5></div>
            <div class="admin-card-body">
                <ul class="list-unstyled" style="font-size:.88rem">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Changes apply site-wide</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Logo upload: PNG/JPG max 5MB</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Map: paste Google Maps iframe</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i>Social links open in new tab</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn-admin btn-admin-primary" style="padding:.75rem 2rem;font-size:1rem">
            <i class="bi bi-save me-2"></i>Save All Settings
        </button>
    </div>
</div>
</form>

<?php require_once 'includes/footer.php'; ?>
