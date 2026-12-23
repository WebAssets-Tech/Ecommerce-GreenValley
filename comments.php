<?php
    /**
     * The template for displaying Comments.
     *
     * This file displays both the current comments and the comment form.
     *
     * @package WebAssets
     */

    if (post_password_required()) {
        return;
    }
?>

<div class="tj-comments-wrap">

    <?php if (have_comments()): ?>
    <div class="tj-latest-comment">
        <?php
            wp_list_comments([
                'style'    => 'div',
                'callback' => 'webassets_custom_comment',
            ]);
        ?>
    </div>
    <?php endif; ?>

    <?php if (comments_open()): ?>
    <div class="tj-comment-respond">
        <div class="comment-header">
            <!-- Optionally remove these lines if comment_form() will provide them -->
            <h4 class="title"><?php esc_html_e('Leave a Reply', 'webassets'); ?></h4>
            <p><?php esc_html_e('Your email address will not be published. Required fields are marked', 'webassets'); ?>
            </p>
        </div>
        <?php
            $args = [
                'title_reply'          => '',               // Remove the default title
                'comment_notes_before' => '',               // Remove the default note before the form
                'class_submit'         => 'tj-primary-btn', // Custom class for the submit button
                                                            // You can add more arguments to adjust the form fields as needed.

            ];
            comment_form($args);
        ?>
    </div>
    <?php endif; ?>
</div>
<!-- .tj-comments-wrap -->

<?php
    /**
     * Custom callback for listing comments.
     *
     * @param WP_Comment $comment Comment data.
     * @param array      $args    Arguments.
     * @param int        $depth   Depth of comment.
     */
    function webassets_custom_comment($comment, $args, $depth)
    {
    $GLOBALS['comment'] = $comment; ?>
<div
 <?php comment_class('comment-content-area'); ?> id="comment-<?php comment_ID(); ?>">
    <div class="comment-auother">
        <div class="comment-avatar">
            <?php echo get_avatar($comment, 60); // Adjust size as needed ?>
        </div>
        <div class="comment-text">
            <div class="auother-header">
                <h6 class="title-link">
                    <a href="<?php echo esc_url(get_comment_link($comment->comment_ID)); ?>">
                        <?php comment_author(); ?>
                    </a>
                </h6>
                <span class="date"><?php echo get_comment_date(); ?></span>
            </div>
            <p><?php comment_text(); ?></p>
        </div>
    </div>
    <div class="comment-reply">
        <?php
            comment_reply_link(array_merge($args, [
                    'reply_text' => esc_html__('Reply', 'webassets'),
                    'depth'      => $depth,
                    'max_depth'  => $args['max_depth'],
                ]));
            ?>
    </div>
</div>
<?php
}
?>