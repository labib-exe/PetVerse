<?php
/**
 * PetVerse Fallback Comments Template (comments.php)
 *
 * @package PetVerse
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area glass-surface" style="padding: 40px; margin-top: 50px;">
    <?php if ( have_comments() ) : ?>
        <h3 class="comments-title" style="font-family: var(--font-tech); font-size: 13px; color: var(--mint-glow); margin-bottom: 24px; text-transform: uppercase;">
            [ COMMENTS REGISTERED // <?php echo get_comments_number(); ?> ]
        </h3>

        <ul class="comment-list" style="list-style: none; margin-bottom: 40px;">
            <?php
            wp_list_comments( array(
                'style'      => 'ul',
                'short_ping' => true,
                'avatar_size' => 48,
            ) );
            ?>
        </ul>

        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php
    // If comments are closed, render warning
    if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
        ?>
        <p class="no-comments" style="color: var(--text-gray); font-size: 12px; font-family: var(--font-tech);">
            [ COMMENTS CLOSED FOR THIS RECORD ]
        </p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'class_form'         => 'comment-form',
        'class_submit'       => 'btn-premium',
        'title_reply_to'     => __( 'Write a Response to %s', 'petverse' ),
        'label_submit'       => __( 'Post Comment', 'petverse' ),
        'title_reply'        => __( '[ ENGAGE IN DISCUSSION ]', 'petverse' ),
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title" style="font-family: var(--font-tech); font-size: 13px; color: var(--mint-glow); margin-bottom: 20px; text-transform: uppercase;">',
        'title_reply_after'  => '</h3>',
    ) );
    ?>
</div>
