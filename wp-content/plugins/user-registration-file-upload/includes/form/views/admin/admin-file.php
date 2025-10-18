<?php
/**
 * Form View: Textarea
 *
 * @package  UserRegistrationFileUpload/Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="ur-input-type-file ur-admin-template">

	<div class="ur-label">
		<label><?php echo esc_html( $this->get_general_setting_data( 'label' ) ); ?></label>
	</div>

	<div class="ur-field ur-fiel-upload" data-field-key="file">
		<div class="dropzone dz-clickable">
			<div class="dz-message">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32px" height="32px" fill="#868e96"><path class="cls-1" d="M18.12,17.52,17,16.4V25a1,1,0,0,1-2,0V16.4l-1.12,1.12a1,1,0,0,1-1.42,0,1,1,0,0,1,0-1.41l2.83-2.83a1,1,0,0,1,1.42,0l2.83,2.83a1,1,0,0,1-.71,1.7A1,1,0,0,1,18.12,17.52ZM22,22H20a1,1,0,0,1,0-2h2a4,4,0,0,0,.27-8,1,1,0,0,1-.84-.57,6,6,0,0,0-11.36,1.69,1,1,0,0,1-1,.86H9A3,3,0,0,0,9,20h3a1,1,0,0,1,0,2H9a5,5,0,0,1-.75-9.94A8,8,0,0,1,23,10.1,6,6,0,0,1,22,22Z"></path></svg>
				<span class="user-registration-file-upload-title">
				<?php esc_html_e('Drop your file here or click here to upload', 'user-registration-file-upload'); ?>
				</span>
				<span class="user-registration-file-upload-hint">
				<?php esc_html_e('You can upload up to 1 files.', 'user-registration-file-upload'); ?>
				</span>
			</div>
		</div>
	</div>

	<?php
		UR_File::get_instance()->get_setting();
	?>
</div>
