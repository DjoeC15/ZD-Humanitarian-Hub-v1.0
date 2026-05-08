/**
 * ZD Humanitarian Hub - Admin JavaScript
 */

jQuery(document).ready(function($) {
    // Gallery media uploader
    let mediaFrame;
    let selectedImages = [];

    $('#zd_humanitarian_gallery_btn').on('click', function(e) {
        e.preventDefault();

        // Create media frame
        mediaFrame = wp.media({
            title: 'Sélectionner les photos du projet',
            button: {
                text: 'Ajouter les photos'
            },
            multiple: true,
            library: {
                type: 'image'
            }
        });

        // Handle selection
        mediaFrame.on('select', function() {
            const selection = mediaFrame.state().get('selection');
            const imageIds = [];

            selection.each(function(attachment) {
                imageIds.push(attachment.id);
            });

            // Save to input
            const existingIds = $('#zd_humanitarian_gallery').val().split(',').filter(id => id);
            const allIds = [...existingIds, ...imageIds];
            $('#zd_humanitarian_gallery').val(allIds.join(','));

            // Update preview
            updateGalleryPreview();
        });

        mediaFrame.open();
    });

    // Remove image from gallery
    $(document).on('click', '.remove-gallery-item', function(e) {
        e.preventDefault();
        const imageId = $(this).data('id');
        const currentIds = $('#zd_humanitarian_gallery').val().split(',').filter(id => id && id != imageId);
        $('#zd_humanitarian_gallery').val(currentIds.join(','));
        updateGalleryPreview();
    });

    function updateGalleryPreview() {
        const imageIds = $('#zd_humanitarian_gallery').val().split(',').filter(id => id);
        const preview = $('#zd_humanitarian_gallery_preview');
        preview.empty();

        imageIds.forEach(function(imageId) {
            if (imageId) {
                $.post(ajaxurl, {
                    action: 'zd_humanitarian_get_image_thumb',
                    image_id: imageId
                }, function(response) {
                    if (response.success) {
                        const html = '<div style="position: relative; width: 100px; height: 100px;"><img src="' + response.thumb + '" style="max-width: 100%; height: auto;" /><span class="remove-gallery-item dashicons dashicons-trash" data-id="' + imageId + '" style="cursor: pointer; position: absolute; top: 0; right: 0; background: #f00; color: #fff; border-radius: 2px;"></span></div>';
                        preview.append(html);
                    }
                });
            }
        });
    }

    // Initialize on page load
    if ($('#zd_humanitarian_gallery').val()) {
        updateGalleryPreview();
    }
});
