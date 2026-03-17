<div class="card section-card shadow-none mb-4" id="section-hero">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-primary"></i> Hero Section
                    </h6>
                    <button class="btn btn-primary btn-sm" onclick="saveHero(this)">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save Changes</span>
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Name</label>
                            <input type="text" class="form-control" id="hero-name"
                                value="<?= esc($hero['name'] ?? 'Karylle') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Role</label>
                            <input type="text" class="form-control" id="hero-title"
                                value="<?= esc($hero['title'] ?? 'Web Developer') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Short Bio</label>
                            <textarea class="form-control" id="hero-description"
                                rows="3"><?= esc($hero['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>