<?php
/**
 * Admin Asked Questions Moderation Page
 * 
 * @var array $questions
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $filters
 * @var int $pendingCount
 */
use App\Core\View;
use App\Core\Session;

$currentStatus = $filters['status'] ?? '';
$search = $filters['search'] ?? '';
?>

<div style="max-width: 1200px; margin: 0 auto; padding-bottom: 60px;">

    <!-- 1. Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.025em; margin: 0;">
                    Asked Questions
                </h1>
                <span style="background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                    <?= number_format($total) ?> Total
                </span>
                <?php if ($pendingCount > 0): ?>
                    <span style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                        <?= number_format($pendingCount) ?> Pending
                    </span>
                <?php endif; ?>
            </div>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                Customer inquiries asked on product details pages. Provide verified official answers visible to all shoppers.
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/questions" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                <span>Refresh</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <span>✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <span>⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- 2. Filter & Search Bar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <a href="/admin/questions?search=<?= urlencode($search) ?>" 
               style="padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; <?= empty($currentStatus) ? 'background: #2563EB; color: #FFFFFF;' : 'background: #F1F5F9; color: #475569;' ?>">
                All Questions
            </a>
            <a href="/admin/questions?status=pending&search=<?= urlencode($search) ?>" 
               style="padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; <?= $currentStatus === 'pending' ? 'background: #EA580C; color: #FFFFFF;' : 'background: #F1F5F9; color: #475569;' ?>">
                Pending Answers (<?= $pendingCount ?>)
            </a>
            <a href="/admin/questions?status=answered&search=<?= urlencode($search) ?>" 
               style="padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; <?= $currentStatus === 'answered' ? 'background: #16A34A; color: #FFFFFF;' : 'background: #F1F5F9; color: #475569;' ?>">
                Answered
            </a>
        </div>

        <form method="GET" action="/admin/questions" style="display: flex; gap: 8px; align-items: center;">
            <?php if (!empty($currentStatus)): ?>
                <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">
            <?php endif; ?>
            <input 
                type="text" 
                name="search" 
                value="<?= View::e($search) ?>" 
                placeholder="Search question, customer, product..." 
                style="padding: 7px 12px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13px; width: 260px;"
            >
            <button type="submit" style="background: #0F172A; color: #FFFFFF; border: none; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                Search
            </button>
            <?php if (!empty($search) || !empty($currentStatus)): ?>
                <a href="/admin/questions" style="font-size: 12.5px; color: #64748B; text-decoration: underline; margin-left: 4px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- 3. Question Cards Feed -->
    <?php if (empty($questions)): ?>
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 60px 24px; text-align: center;">
            <div style="font-size: 42px; margin-bottom: 12px;">💬</div>
            <h3 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 6px 0;">No Questions Found</h3>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                <?= !empty($search) || !empty($currentStatus) ? 'Try adjusting your search query or status filter.' : 'Customer product questions will appear here once submitted on product details pages.' ?>
            </p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php foreach ($questions as $q): ?>
                <?php 
                    $isAnswered = $q->isAnswered();
                    $cardBorderColor = $isAnswered ? '#E2E8F0' : '#FDBA74';
                ?>
                <div class="question-admin-card" id="q-card-<?= $q->id ?>" style="background: #FFFFFF; border: 1.5px solid <?= $cardBorderColor ?>; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: border-color 0.2s;">
                    
                    <!-- Top Row: Product Info & Question Status -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #F1F5F9; flex-wrap: wrap;">
                        
                        <!-- Product Details -->
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <?php $thumb = $q->product_thumbnail ?: '/assets/images/placeholder.svg'; ?>
                            <img src="<?= View::e($thumb) ?>" alt="<?= View::e($q->product_name) ?>" style="width: 54px; height: 54px; object-fit: contain; border-radius: 8px; border: 1px solid #E2E8F0; background: #F8FAFC; padding: 3px; flex-shrink: 0;">
                            <div>
                                <a href="/product/<?= View::e($q->product_slug) ?>" target="_blank" style="font-size: 15px; font-weight: 700; color: #0F172A; text-decoration: none;" onmouseover="this.style.color='#EA580C'" onmouseout="this.style.color='#0F172A'">
                                    <?= View::e($q->product_name) ?> ↗
                                </a>
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 3px; font-size: 12px; color: #64748B;">
                                    <?php if (!empty($q->product_sku)): ?>
                                        <span style="font-family: monospace;">SKU: <?= View::e($q->product_sku) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($q->category_name)): ?>
                                        <span>•</span>
                                        <span>Category: <?= View::e($q->category_name) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge & Date -->
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <?php if ($isAnswered): ?>
                                <span class="q-status-badge" style="background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">
                                    ✓ Answered
                                </span>
                            <?php else: ?>
                                <span class="q-status-badge" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">
                                    ⏳ Pending Answer
                                </span>
                            <?php endif; ?>

                            <span style="font-size: 12px; color: #94A3B8;">
                                Asked <?= date('d M Y, h:i A', strtotime($q->created_at)) ?>
                            </span>

                            <form method="POST" action="/admin/questions/<?= $q->id ?>/delete" onsubmit="return confirm('Delete this question permanently?');" style="margin: 0;">
                                <?= View::csrf() ?>
                                <button type="submit" title="Delete Question" style="background: transparent; border: none; color: #94A3B8; cursor: pointer; padding: 4px; border-radius: 6px; font-size: 14px;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='#94A3B8'">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: #475569;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: #EFF6FF; color: #2563EB; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px;">
                            <?= strtoupper(substr($q->author_name, 0, 1)) ?>
                        </span>
                        <strong style="color: #1E293B;"><?= View::e($q->author_name) ?></strong>
                        <?php if (!empty($q->author_email)): ?>
                            <span style="color: #64748B;">(<?= View::e($q->author_email) ?>)</span>
                        <?php endif; ?>
                    </div>

                    <!-- Question Content -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px 18px; margin-bottom: 16px;">
                        <div style="display: flex; gap: 10px; align-items: flex-start;">
                            <span style="font-weight: 800; color: #2563EB; font-size: 15px; line-height: 1.4;">Q:</span>
                            <div style="font-size: 14px; font-weight: 600; color: #0F172A; line-height: 1.5;">
                                <?= nl2br(View::e($q->question)) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Answer Display (If already answered) -->
                    <?php if ($isAnswered): ?>
                        <div id="q-answer-display-<?= $q->id ?>" style="background: #FFF7ED; border: 1px solid #FFEDD5; border-left: 4px solid #EA580C; border-radius: 10px; padding: 14px 18px; margin-bottom: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #EA580C;">
                                    <span>🏪 Store Verified Answer</span>
                                    <span style="color: #94A3B8; font-weight: 400;">
                                        by <?= View::e($q->admin_name ?: 'Store Admin') ?> • <?= !empty($q->answered_at) ? date('d M Y, h:i A', strtotime($q->answered_at)) : '' ?>
                                    </span>
                                </div>
                                <button type="button" onclick="toggleEditAnswer(<?= $q->id ?>)" style="background: transparent; border: none; color: #EA580C; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: underline;">
                                    Edit Answer
                                </button>
                            </div>
                            <div style="font-size: 13.5px; color: #1E293B; line-height: 1.5;" id="q-answer-text-<?= $q->id ?>">
                                <?= nl2br(View::e($q->answer)) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Answer Form -->
                    <div id="q-answer-form-wrap-<?= $q->id ?>" style="<?= $isAnswered ? 'display: none;' : 'display: block;' ?> margin-top: 10px;">
                        <form method="POST" action="/admin/questions/<?= $q->id ?>/answer" class="ajax-answer-form" data-qid="<?= $q->id ?>">
                            <?= View::csrf() ?>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                                <?= $isAnswered ? 'Edit Store Answer:' : 'Answer the question:' ?>
                            </label>
                            <textarea 
                                name="answer" 
                                rows="3" 
                                required 
                                placeholder="Type the official answer for this product inquiry..." 
                                style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; font-family: inherit; line-height: 1.5; outline: none; transition: border-color 0.2s;"
                                onfocus="this.style.borderColor='#EA580C';"
                                onblur="this.style.borderColor='#CBD5E1';"
                            ><?= View::e($q->answer ?? '') ?></textarea>

                            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 8px;">
                                <?php if ($isAnswered): ?>
                                    <button type="button" onclick="toggleEditAnswer(<?= $q->id ?>)" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                                <button type="submit" style="background: #EA580C; color: #FFFFFF; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);" onmouseover="this.style.background='#C2410C';" onmouseout="this.style.background='#EA580C';">
                                    <span><?= $isAnswered ? 'Update Answer' : 'Publish Answer' ?></span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

        <!-- 4. Pagination -->
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: center; gap: 6px; margin-top: 36px;">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="/admin/questions?page=<?= $p ?>&status=<?= urlencode($currentStatus) ?>&search=<?= urlencode($search) ?>" 
                       style="padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: <?= $p === $currentPage ? '800' : '600' ?>; text-decoration: none; <?= $p === $currentPage ? 'background: #0F172A; color: #FFFFFF;' : 'background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</div>

<script>
function toggleEditAnswer(qid) {
    var display = document.getElementById('q-answer-display-' + qid);
    var formWrap = document.getElementById('q-answer-form-wrap-' + qid);
    if (!formWrap) return;
    if (formWrap.style.display === 'none' || formWrap.style.display === '') {
        formWrap.style.display = 'block';
        if (display) display.style.display = 'none';
    } else {
        formWrap.style.display = 'none';
        if (display) display.style.display = 'block';
    }
}

// Handle AJAX answer submission for smooth interactive experience
document.querySelectorAll('.ajax-answer-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var qid = this.getAttribute('data-qid');
        var formData = new FormData(this);
        var submitBtn = this.querySelector('button[type="submit"]');
        var originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Publishing...';

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Failed to submit answer.');
            }
        })
        .catch(function(err) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            window.location.reload();
        });
    });
});
</script>
