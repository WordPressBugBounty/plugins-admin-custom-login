<!-- Dashboard Settings panel content --->
<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="row">
	<div class="post-social-wrapper clearfix">
		<div class="col-md-12 post-social-item">
			<div class="panel panel-default">
				<div class="panel-heading padding-none">
					<div class="post-social post-social-xs" id="post-social-5">
						<div class="text-center padding-all text-center">
							<div class="textbox text-white   margin-bottom settings-title">
								<?php esc_html_e('Social Settings','admin-custom-login')?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="acl-social-grid">
		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Enable Social Icons', 'admin-custom-login'); ?></h3>
				<p class="acl-social-card-desc"><?php esc_html_e('Choose where social icons appear on the login page.', 'admin-custom-login'); ?></p>
				<div class="acl-social-field">
					<select id="enable_social_icon" class="standard-dropdown" name="enable_social_icon">
						<option value="no-icon" <?php selected($enable_social_icon, 'no-icon'); ?>><?php esc_html_e('No Icon', 'admin-custom-login'); ?></option>
						<option value="inner" <?php selected($enable_social_icon, 'inner'); ?>><?php esc_html_e('Inner', 'admin-custom-login'); ?></option>
						<option value="outer" <?php selected($enable_social_icon, 'outer'); ?>><?php esc_html_e('Outer', 'admin-custom-login'); ?></option>
						<option value="both" <?php selected($enable_social_icon, 'both'); ?>><?php esc_html_e('Both', 'admin-custom-login'); ?></option>
					</select>
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Icon Size', 'admin-custom-login'); ?></h3>
				<p class="acl-social-card-desc"><?php esc_html_e('Select the display size for your social icons.', 'admin-custom-login'); ?></p>
				<div class="acl-social-field radio-span acl-social-options">
					<span>
						<input type="radio" name="social_size" value="small" id="social_size1" <?php checked($social_icon_size, 'small'); ?> />
						<label for="social_size1"><?php esc_html_e('Small', 'admin-custom-login'); ?></label>
					</span>
					<span>
						<input type="radio" name="social_size" value="mediam" id="social_size2" <?php checked($social_icon_size, 'mediam'); ?> />
						<label for="social_size2"><?php esc_html_e('Medium', 'admin-custom-login'); ?></label>
					</span>
					<span>
						<input type="radio" name="social_size" value="large" id="social_size3" <?php checked($social_icon_size, 'large'); ?> />
						<label for="social_size3"><?php esc_html_e('Large', 'admin-custom-login'); ?></label>
					</span>
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Icon Layout', 'admin-custom-login'); ?></h3>
				<p class="acl-social-card-desc"><?php esc_html_e('Choose the shape of each social icon button.', 'admin-custom-login'); ?></p>
				<div class="acl-social-field radio-span acl-social-options">
					<span>
						<input type="radio" name="social_layout" value="rectangle" id="social_layout1" <?php checked($social_icon_layout, 'rectangle'); ?> />
						<label for="social_layout1"><?php esc_html_e('Rectangle', 'admin-custom-login'); ?></label>
					</span>
					<span>
						<input type="radio" name="social_layout" value="circle" id="social_layout2" <?php checked($social_icon_layout, 'circle'); ?> />
						<label for="social_layout2"><?php esc_html_e('Circle', 'admin-custom-login'); ?></label>
					</span>
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Icon Color', 'admin-custom-login'); ?></h3>
				<div class="acl-social-field acl-social-color-field">
					<input id="social-icon-color" name="social-icon-color" type="text" value="<?php echo esc_attr($social_icon_color); ?>" class="my-color-field" data-default-color="#ffffff" />
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Icon Color On Hover', 'admin-custom-login'); ?></h3>
				<div class="acl-social-field acl-social-color-field">
					<input id="social-icon-color-onhover" name="social-icon-color-onhover" type="text" value="<?php echo esc_attr($social_icon_color_onhover); ?>" class="my-color-field" data-default-color="#ffffff" />
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Icon Background Color', 'admin-custom-login'); ?></h3>
				<div class="acl-social-field acl-social-color-field">
					<input id="social-bg-color" name="social-bg-color" type="text" value="<?php echo esc_attr($social_icon_bg); ?>" class="my-color-field" data-default-color="#ffffff" />
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Social Media Background Color On Hover', 'admin-custom-login'); ?></h3>
				<div class="acl-social-field acl-social-color-field">
					<input id="social-bg-color-onhover" name="social-bg-color-onhover" type="text" value="<?php echo esc_attr($social_icon_bg_onhover); ?>" class="my-color-field" data-default-color="#ffffff" />
				</div>
			</div>
		</div>

		<div class="panel panel-primary panel-default content-panel acl-social-card">
			<div class="panel-body">
				<h3 class="acl-social-card-title"><?php esc_html_e('Enable To Open Social Link In New Window', 'admin-custom-login'); ?></h3>
				<p class="acl-social-card-desc"><?php esc_html_e('Open social profile links in a separate browser tab.', 'admin-custom-login'); ?></p>
				<?php
					$social_link_new_window = (isset($Social_page['social_link_new_window']) && !empty($Social_page['social_link_new_window'])) ? $Social_page['social_link_new_window'] : 'yes';
				?>
				<div class="acl-social-field radio-span acl-social-options">
					<span>
						<input type="radio" name="social_link_new_window" value="yes" id="social_link_new_window1" <?php checked($social_link_new_window, 'yes'); ?> />
						<label for="social_link_new_window1"><?php esc_html_e('Yes', 'admin-custom-login'); ?></label>
					</span>
					<span>
						<input type="radio" name="social_link_new_window" value="no" id="social_link_new_window2" <?php checked($social_link_new_window, 'no'); ?> />
						<label for="social_link_new_window2"><?php esc_html_e('No', 'admin-custom-login'); ?></label>
					</span>
				</div>
			</div>
		</div>
	</div>

	<div class="panel panel-primary panel-default content-panel col-md-12 acl-social-profiles-card">
		<div class="panel-body">
			<h3 class="acl-social-card-title"><?php esc_html_e('Social Profiles', 'admin-custom-login'); ?></h3>
			<p class="rcsp_p_admin"><?php esc_html_e('Enter your social profiles complete url here', 'admin-custom-login'); ?></p>
			<ul class="rcp_social_profile_admin">
				<li><i class="fab fa-facebook-f" aria-hidden="true"></i><input type="text" class="pro_text" id="facebook-link" name="facebook-link" placeholder="<?php esc_attr_e('Facebook', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_facebook_link); ?>" /></li>
				<li><i class="fab fa-twitter" aria-hidden="true"></i><input type="text" class="pro_text" id="twitter-link" name="twitter-link" placeholder="<?php esc_attr_e('Twitter', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_twitter_link); ?>" /></li>
				<li><i class="fab fa-linkedin-in" aria-hidden="true"></i><input type="text" class="pro_text" id="linkedin-link" name="linkedin-link" placeholder="<?php esc_attr_e('Linkedin', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_linkedin_link); ?>" /></li>
				<li><i class="fab fa-pinterest-p" aria-hidden="true"></i><input type="text" class="pro_text" id="pinterest-link" name="pinterest-link" placeholder="<?php esc_attr_e('Pinterest', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_pinterest_link); ?>" /></li>
				<li><i class="fab fa-digg" aria-hidden="true"></i><input type="text" class="pro_text" id="digg-link" name="digg-link" placeholder="<?php esc_attr_e('Digg', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_digg_link); ?>" /></li>
				<li><i class="fab fa-youtube-square" aria-hidden="true"></i><input type="text" class="pro_text" id="youtube-link" name="youtube-link" placeholder="<?php esc_attr_e('Youtube', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_youtube_link); ?>" /></li>
				<li><i class="fab fa-flickr" aria-hidden="true"></i><input type="text" class="pro_text" id="flickr-link" name="flickr-link" placeholder="<?php esc_attr_e('Flickr', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_flickr_link); ?>" /></li>
				<li><i class="fab fa-tumblr" aria-hidden="true"></i><input type="text" class="pro_text" id="tumblr-link" name="tumblr-link" placeholder="<?php esc_attr_e('Tumblr', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_tumblr_link); ?>" /></li>
				<li><i class="fab fa-skype" aria-hidden="true"></i><input type="text" class="pro_text" id="skype-link" name="skype-link" placeholder="<?php esc_attr_e('Skype', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_skype_link); ?>" /></li>
				<li><i class="fab fa-instagram" aria-hidden="true"></i><input type="text" class="pro_text" id="instagram-link" name="instagram-link" placeholder="<?php esc_attr_e('Instagram', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_instagram_link); ?>" /></li>
				<li><i class="fab fa-telegram-plane" aria-hidden="true"></i><input type="text" class="pro_text" id="telegram-link" name="telegram-link" placeholder="<?php esc_attr_e('Telegram', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_telegram_link); ?>" /></li>
				<li><i class="fab fa-whatsapp" aria-hidden="true"></i><input type="text" class="pro_text" id="whatsapp-link" name="whatsapp-link" placeholder="<?php esc_attr_e('Whatsapp', 'admin-custom-login'); ?>" value="<?php echo esc_attr($social_whatsapp_link); ?>" /></li>
			</ul>
		</div>
	</div>

	<div class="col-md-12 save-card-block save-card-block-custom">
		<div class="save-button-block save-button-block-custom">
			<button type="button" onclick="return Custom_login_social('socialSave', '');" class="btn btn-info btn-lg"><?php esc_html_e('Save Changes','admin-custom-login')?></button>
			<button type="button" onclick="return Custom_login_social('socialReset', '');" class="btn btn-primary btn-lg"><?php esc_html_e('Reset Default','admin-custom-login')?></button>
		</div>
	</div>
	<button data-dialog5="somedialog5" class="dialog-button5 d-none"><?php esc_html_e('Open Dialog', 'admin-custom-login')?></button>
	<div id="somedialog5" class="dialog dialog-fixed-z">
		<div class="dialog__overlay"></div>
		<div class="dialog__content">
			<div class="morph-shape" data-morph-open="M33,0h41c0,0,0,9.871,0,29.871C74,49.871,74,60,74,60H32.666h-0.125H6c0,0,0-10,0-30S6,0,6,0H33" data-morph-close="M33,0h41c0,0-5,9.871-5,29.871C69,49.871,74,60,74,60H32.666h-0.125H6c0,0-5-10-5-30S6,0,6,0H33">
				<svg xmlns="" width="100%" height="100%" viewBox="0 0 80 60" preserveAspectRatio="none">
					<path d="M33,0h41c0,0-5,9.871-5,29.871C69,49.871,74,60,74,60H32.666h-0.125H6c0,0-5-10-5-30S6,0,6,0H33"></path>
				</svg>
			</div>
			<div class="dialog-inner">
				<h2><strong><?php esc_html_e('Social', 'admin-custom-login')?></strong> <?php esc_html_e('Setting Save Successfully','admin-custom-login')?></h2><div><button class="action dialog-button-close" data-dialog-close id="dialog-close-button5"><?php esc_html_e('Close','admin-custom-login')?></button></div>
			</div>
		</div>
	</div>
	<button data-dialog6="somedialog6" class="dialog-button6 d-none"><?php esc_html_e('Open Dialog', 'admin-custom-login')?></button>
	<div id="somedialog6" class="dialog dialog-fixed-z">
		<div class="dialog__overlay"></div>
		<div class="dialog__content">
			<div class="morph-shape" data-morph-open="M33,0h41c0,0,0,9.871,0,29.871C74,49.871,74,60,74,60H32.666h-0.125H6c0,0,0-10,0-30S6,0,6,0H33" data-morph-close="M33,0h41c0,0-5,9.871-5,29.871C69,49.871,74,60,74,60H32.666h-0.125H6c0,0-5-10-5-30S6,0,6,0H33">
				<svg xmlns="" width="100%" height="100%" viewBox="0 0 80 60" preserveAspectRatio="none">
					<path d="M33,0h41c0,0-5,9.871-5,29.871C69,49.871,74,60,74,60H32.666h-0.125H6c0,0-5-10-5-30S6,0,6,0H33"></path>
				</svg>
			</div>
			<div class="dialog-inner">
				<h2><strong><?php esc_html_e('Social','admin-custom-login')?></strong> <?php esc_html_e('Setting Reset Successfully','admin-custom-login')?></h2><div><button class="action dialog-button-close" data-dialog-close id="dialog-close-button6"><?php esc_html_e('Close','admin-custom-login')?></button></div>
			</div>
		</div>
	</div>
</div>
<!-- /row -->
<?php
if(isset($_POST['Action'])) {
	$Action = (isset($_POST["Action"]) ? sanitize_text_field($_POST["Action"]) : "");
	if( ! wp_verify_nonce( $_POST['nonce_ajax'], 'weblizar_admin_nonce' ) ) {
		die('Not authorized');
	}
	else {
		//Save
		if($Action == "socialSave") {

			$enable_social_icon 	   = (isset($_POST["enable_social_icon"]) ? sanitize_text_field($_POST["enable_social_icon"]) : "");
			$social_icon_size 		   = (isset($_POST["social_icon_size"]) ? sanitize_text_field($_POST["social_icon_size"]) : "");
			$social_icon_layout        = (isset($_POST["social_icon_layout"]) ? sanitize_text_field($_POST["social_icon_layout"]) : "");
			$social_link_new_window    = (isset($_POST["social_link_new_window"]) ? sanitize_text_field($_POST["social_link_new_window"]) : "");
			$social_icon_color 		   = (isset($_POST["social_icon_color"]) ? sanitize_hex_color($_POST["social_icon_color"]) : "");
			$social_icon_color_onhover = (isset($_POST["social_icon_color_onhover"]) ? sanitize_hex_color($_POST["social_icon_color_onhover"]) : "");
			$social_icon_bg 		   = (isset($_POST["social_icon_bg"]) ? sanitize_hex_color($_POST["social_icon_bg"]) : "");
			$social_icon_bg_onhover    = (isset($_POST["social_icon_bg_onhover"]) ? sanitize_hex_color($_POST["social_icon_bg_onhover"]) : "");

			
			
			$social_facebook_link 	 = (isset($_POST["social_facebook_link"]) ? sanitize_url($_POST["social_facebook_link"]) : "");
			$social_twitter_link 	 = (isset($_POST["social_twitter_link"]) ? sanitize_url($_POST["social_twitter_link"]) : "");
			$social_linkedin_link    = (isset($_POST["social_linkedin_link"]) ? sanitize_url($_POST["social_linkedin_link"]) : "");
			$social_pinterest_link   = (isset($_POST["social_pinterest_link"]) ? sanitize_url($_POST["social_pinterest_link"]) : "");
			$social_digg_link 		 = (isset($_POST["social_digg_link"]) ? sanitize_url($_POST["social_digg_link"]) : "");
			$social_youtube_link 	 = (isset($_POST["social_youtube_link"]) ? sanitize_url($_POST["social_youtube_link"]) : "");
			$social_flickr_link 	 = (isset($_POST["social_flickr_link"]) ? sanitize_url($_POST["social_flickr_link"]) : "");
			$social_tumblr_link 	 = (isset($_POST["social_tumblr_link"]) ? sanitize_url($_POST["social_tumblr_link"]) : "");
			$social_skype_link       = (isset($_POST["social_skype_link"]) ? sanitize_url($_POST["social_skype_link"]) : "");
			$social_instagram_link   = (isset($_POST["social_instagram_link"]) ? sanitize_url($_POST["social_instagram_link"]) : "");
			$social_telegram_link    = (isset($_POST["social_telegram_link"]) ? sanitize_url($_POST["social_telegram_link"]) : "");
			$social_whatsapp_link    = (isset($_POST["social_whatsapp_link"]) ? sanitize_url($_POST["social_whatsapp_link"]) : "");
			
			$Social_page= serialize(array(
				'enable_social_icon'        => $enable_social_icon,
				'social_icon_size'          => $social_icon_size,
				'social_icon_layout'        => $social_icon_layout,
				'social_link_new_window'    => $social_link_new_window,
				'social_icon_color'         => $social_icon_color,
				'social_icon_color_onhover' => $social_icon_color_onhover,
				'social_icon_bg'            => $social_icon_bg,
				'social_icon_bg_onhover'    => $social_icon_bg_onhover,
				'social_facebook_link'      => $social_facebook_link,
				'social_twitter_link'       => $social_twitter_link,
				'social_linkedin_link'      => $social_linkedin_link,
				'social_pinterest_link'     => $social_pinterest_link,
				'social_digg_link'          => $social_digg_link,
				'social_youtube_link'       => $social_youtube_link,
				'social_flickr_link'        => $social_flickr_link,
				'social_tumblr_link'        => $social_tumblr_link,
				'social_skype_link'         => $social_skype_link,
				'social_instagram_link'     => $social_instagram_link,
				'social_telegram_link'      => $social_telegram_link,
				'social_whatsapp_link'      => $social_whatsapp_link,
			));
			update_option('Admin_custome_login_Social', $Social_page);
		}		
		
		if($Action == "socialReset") {
			$Social_page= serialize(array(
				'enable_social_icon'=> 'outer' ,
				'social_icon_size'=> 'mediam' ,
				'social_icon_layout'=> 'rectangle' ,
				'social_link_new_window'=> 'yes' ,
				'social_icon_color'=> '#ffffff' ,
				'social_icon_color_onhover'=> '#1e73be' ,
				'social_icon_bg'=> '#1e73be',
				'social_icon_bg_onhover'=> '#ffffff' ,
				'social_facebook_link'=> 'http://facebook.com' ,
				'social_twitter_link'=> 'https://twitter.com/',
				'social_linkedin_link'=> '' ,
				'social_pinterest_link'=> '',
				'social_digg_link'=> '',
				'social_youtube_link'=> 'https://youtube.com/',
				'social_flickr_link'=> 'https://flickr.com/',
				'social_tumblr_link'=> '',
				'social_skype_link'=> '',
				'social_instagram_link'=> 'https://instagram.com/',
				'social_telegram_link'=> 'https://telegram.org/',
				'social_whatsapp_link'=> 'https://whatsapp.com/',
			));
			update_option('Admin_custome_login_Social', $Social_page);
		}
	}		
}