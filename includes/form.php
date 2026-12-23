<?php

    $tg_settings = get_option( 'tg_user_profile_options', array() );

?>

<div class="wrap tg-admin-wrap">
    <!-- Header Area -->
    <div class="tg-header">
        <div>
            <h1><?php esc_html_e( 'TG User Profile', 'tg-admin-panel' ); ?></h1>
            <p><?php esc_html_e( 'Manage your personal details, password, and notification preferences.', 'tg-admin-panel' ); ?></p>
        </div>
        <?php if ( ! empty( $saved ) ) : ?>
            <div class="tg-toast">✓ <?php esc_html_e( 'Profile updated successfully!', 'tg-admin-panel' ); ?></div>
        <?php endif; ?>
    </div>

    <!-- Single Unified Form Card -->
    <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>" class="tg-form-card">
        <?php wp_nonce_field( 'tg_user_profile_action', 'tg_user_profile_nonce' ); ?>

        <div class="tg-form-body">
            
            <!-- SECTION 1: PERSONAL INFO -->
            <div class="tg-section-title"><?php esc_html_e( 'Personal Information', 'tg-admin-panel' ); ?></div>

            <div class="tg-field-group">
                <label for="tg_full_name" class="tg-label"><?php esc_html_e( 'Full Name', 'tg-admin-panel' ); ?></label>
                <span class="tg-desc"><?php esc_html_e( 'Your display name shown across the site.', 'tg-admin-panel' ); ?></span>
                <input type="text" id="tg_full_name" name="tg_full_name" value="<?php echo esc_attr( $tg_settings['tg_full_name'] ?? '' ); ?>" placeholder="John Doe" class="tg-input">
            </div>

            <div class="tg-field-group">
                <label for="tg_email" class="tg-label"><?php esc_html_e( 'Email Address', 'tg-admin-panel' ); ?></label>
                <span class="tg-desc"><?php esc_html_e( 'Used for account notifications and password recovery.', 'tg-admin-panel' ); ?></span>
                <input type="email" id="tg_email" name="tg_email" value="<?php echo esc_attr( $tg_settings['tg_email'] ?? '' ); ?>" placeholder="john@example.com" class="tg-input">
            </div>

            <div class="tg-field-group">
                <label for="tg_password" class="tg-label"><?php esc_html_e( 'New Password', 'tg-admin-panel' ); ?></label>
                <span class="tg-desc"><?php esc_html_e( 'Leave blank to keep your current password.', 'tg-admin-panel' ); ?></span>
                <div class="tg-input-icon-wrap">
                    <input type="password" id="tg_password" name="tg_password" value="" placeholder="••••••••" class="tg-input">
                    <button type="button" id="toggle-api-visibility" class="tg-icon-btn"><?php esc_html_e( 'Show', 'tg-admin-panel' ); ?></button>
                </div>
            </div>

            <!-- SECTION 2: PREFERENCES -->
            <div class="tg-section-title"><?php esc_html_e( 'Account Preferences', 'tg-admin-panel' ); ?></div>

            <div class="tg-field-group tg-flex-between">
                <div>
                    <label for="tg_email_notifications" class="tg-label"><?php esc_html_e( 'Email Notifications', 'tg-admin-panel' ); ?></label>
                    <span class="tg-desc"><?php esc_html_e( 'Receive updates about account activity and announcements.', 'tg-admin-panel' ); ?></span>
                </div>
                <label class="tg-switch">
                    <input type="checkbox" id="tg_email_notifications" name="tg_email_notifications" value="1" <?php checked( $options['email_notifications'] ?? 1, 1 ); ?>>
                    <span class="tg-slider"></span>
                </label>
            </div>

            <div class="tg-field-group">
                <span class="tg-label"><?php esc_html_e( 'Account Role', 'tg-admin-panel' ); ?></span>
                <span class="tg-desc"><?php esc_html_e( 'Select the primary role for this user account.', 'tg-admin-panel' ); ?></span>
                <div class="tg-radio-cards">
                    <label class="tg-radio-card">
                        <input type="radio" name="tg_user_role" value="subscriber" <?php checked( $options['user_role'] ?? 'subscriber', 'subscriber' ); ?>>
                        <div class="tg-card-box">
                            <strong><?php esc_html_e( 'Subscriber', 'tg-admin-panel' ); ?></strong>
                            <span><?php esc_html_e( 'Read &amp; profile access', 'tg-admin-panel' ); ?></span>
                        </div>
                    </label>
                    <label class="tg-radio-card">
                        <input type="radio" name="tg_user_role" value="editor" <?php checked( $options['user_role'] ?? 'subscriber', 'editor' ); ?>>
                        <div class="tg-card-box">
                            <strong><?php esc_html_e( 'Editor', 'tg-admin-panel' ); ?></strong>
                            <span><?php esc_html_e( 'Manage &amp; publish content', 'tg-admin-panel' ); ?></span>
                        </div>
                    </label>
                    <label class="tg-radio-card">
                        <input type="radio" name="tg_user_role" value="administrator" <?php checked( $options['user_role'] ?? 'subscriber', 'administrator' ); ?>>
                        <div class="tg-card-box">
                            <strong><?php esc_html_e( 'Admin', 'tg-admin-panel' ); ?></strong>
                            <span><?php esc_html_e( 'Full site access', 'tg-admin-panel' ); ?></span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="tg-field-group">
                <label for="tg_bio" class="tg-label"><?php esc_html_e( 'Biographical Info', 'tg-admin-panel' ); ?></label>
                <span class="tg-desc"><?php esc_html_e( 'Share a short description about yourself to display on your profile.', 'tg-admin-panel' ); ?></span>
                <textarea id="tg_bio" name="tg_bio" rows="4" class="tg-textarea" placeholder="<?php esc_attr_e( 'Write a short bio...', 'tg-admin-panel' ); ?>"><?php echo esc_textarea( $options['bio'] ?? '' ); ?></textarea>
            </div>

        </div>

        <!-- pass nonce -->
        <input type="hidden" name="action" value="tg_user_profile_update">
        <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'tg_user_profile_nonce' ) ); ?>">

        <!-- Sticky Footer Action Bar -->
        <div class="tg-footer">
            <span class="tg-unsaved-indicator" id="unsaved-msg">● <?php esc_html_e( 'Unsaved changes', 'tg-admin-panel' ); ?></span>
            <button type="submit" name="tg_save_user_profile" class="tg-btn-primary"><?php esc_html_e( 'Save Profile', 'tg-admin-panel' ); ?></button>
        </div>
    </form>
</div>
