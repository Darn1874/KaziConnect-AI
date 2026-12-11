
<div class="community-page">
    <section class="community-create">
    <h2>Share something with the community</h2>

    <form method="POST" action="<?=e(url('community/post'))?>">
        <!-- CSRF field will be added using your project's existing helper -->

        <textarea
            name="content"
            rows="4"
            maxlength="5000"
            placeholder="What's on your mind? Share an update, opportunity or idea..."
            required
        ></textarea>

        <button type="submit" class="community-post-button">
            Publish Post
        </button>
    </form>
</section>

    <h1>Community</h1>
    <p>Connect, share ideas and interact with other KaziConnect members.</p>

    <section class="card">
        <h2>Community Feed</h2>

        <?php if (empty($posts)): ?>
            <p>No posts yet. Be the first to share something!</p>
        <?php else: ?>

            <?php foreach ($posts as $post): ?>
                <article class="card">
                    <h3><?= e($post['author_name']) ?></h3>

                    <p><?= nl2br(e($post['content'])) ?></p>

                    <small>
                        <?= e($post['created_at']) ?>
                    </small>

                    <p>
                        <?= (int)$post['likes_count'] ?> Likes |
                        <?= (int)$post['comments_count'] ?> Comments
                    </p>

                    <?php foreach ($comments as $comment): ?>
                        <?php if ((int)$comment['post_id'] === (int)$post['id']): ?>
                            <p>
                                <strong><?= e($comment['author_name']) ?>:</strong>
                                <?= e($comment['content']) ?>
                            </p>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </article>
            <?php endforeach; ?>

        <?php endif; ?>
    </section>

</div>
