<?php
declare(strict_types=1);

require_once '../functions.php';

include '../header.php';
include 'forum_nav.php'; 
?>



<div class="container my-4" style="max-width: 860px;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Ask a Question</h3>
        <small class="text-muted">
            Fields marked <span class="text-danger">*</span> are required
        </small>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post"
                  action="submit_post.php"
                  enctype="multipart/form-data"
                  novalidate>

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Question Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           class="form-control"
                           name="title"
                           maxlength="150"
                           required
                           placeholder="Short, specific question title">

                    <div class="form-text">
                        Be concise. Example: “How to fix C++ segmentation fault?”
                    </div>
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Description <span class="text-danger">*</span>
                    </label>

                    <textarea class="form-control"
                              name="content"
                              rows="7"
                              required
                              placeholder="Explain your problem clearly. Include error messages, expected behavior, and what you've tried."></textarea>
                </div>

                <!-- Identity -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Your Name
                        </label>

                        <input type="text"
                               class="form-control"
                               name="author_name"
                               maxlength="60"
                               placeholder="Optional display name">
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="anonymous"
                                   value="1"
                                   id="anonymousCheck">

                            <label class="form-check-label" for="anonymousCheck">
                                Post as Anonymous
                            </label>

                            <div class="form-text">
                                Your identity will not be shown publicly.
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Avatar Upload -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Avatar (optional)
                    </label>

                    <input type="file"
                           class="form-control"
                           name="avatar"
                           accept="image/png,image/jpeg,image/webp">

                    <div class="form-text">
                        JPG, PNG, WEBP only. Max size: 2MB.
                    </div>
                </div>

                <!-- Post Image -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Image / Screenshot (optional)
                    </label>

                    <input type="file"
                           class="form-control"
                           name="image"
                           accept="image/png,image/jpeg,image/webp">

                    <div class="form-text">
                        Useful for error messages or UI issues. Max size: 4MB.
                    </div>
                </div>

                <!-- Guidelines -->
                <div class="alert alert-light border small">
                    <strong>Posting Guidelines:</strong>
                    <ul class="mb-0 ps-3">
                        <li>Be respectful and clear</li>
                        <li>No spam or promotional content</li>
                        <li>Use screenshots only when necessary</li>
                    </ul>
                </div>

                <!-- Submit -->
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Submit Question
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php include '../footer.php'; ?>

