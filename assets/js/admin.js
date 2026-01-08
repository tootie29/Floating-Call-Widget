(function($) {
    'use strict';
    
    var itemIndex = 0;
    
    // Initialize color pickers
    function initColorPickers() {
        $('.fcw-color-picker').each(function() {
            if (!$(this).data('wp-color-picker-initialized')) {
                $(this).wpColorPicker();
                $(this).data('wp-color-picker-initialized', true);
            }
        });
    }
    
    // Initialize WYSIWYG editors
    function initWysiwyg(index) {
        var placeholder = $('.fcw-wysiwyg-placeholder[data-index="' + index + '"]');
        if (placeholder.length && !placeholder.data('initialized')) {
            var editorId = 'fcw_whatsapp_message_' + index;
            var textareaName = 'fcw_settings[call_items][' + index + '][whatsapp_message]';
            
            // Create textarea
            var textarea = $('<textarea>', {
                id: editorId,
                name: textareaName,
                rows: 5,
                class: 'wp-editor-area'
            });
            
            placeholder.replaceWith(textarea);
            
            // Initialize TinyMCE if available
            if (typeof tinyMCE !== 'undefined' && typeof QTags !== 'undefined') {
                // Use WordPress's quicktags first
                if (typeof quicktags !== 'undefined') {
                    quicktags({
                        id: editorId,
                        buttons: 'strong,em,link,ul,ol,li'
                    });
                }
                
                // Then initialize TinyMCE
                setTimeout(function() {
                    if (typeof tinyMCE !== 'undefined') {
                        tinyMCE.init({
                            selector: '#' + editorId,
                            height: 200,
                            menubar: false,
                            plugins: 'lists, link, paste, textcolor',
                            toolbar: 'bold italic underline | bullist numlist | link',
                            setup: function(editor) {
                                editor.on('change', function() {
                                    editor.save();
                                });
                            }
                        });
                    }
                }, 100);
            }
            
            placeholder.data('initialized', true);
        }
    }
    
    // Update item indices
    function updateIndices() {
        $('.fcw-call-item').each(function(index) {
            var $item = $(this);
            var oldIndex = $item.data('index');
            var newIndex = index;
            
            $item.attr('data-index', newIndex);
            $item.find('h3').text('Item #' + (newIndex + 1));
            
            // Update all input names
            $item.find('input, select, textarea').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    name = name.replace(/\[call_items\]\[\d+\]/, '[call_items][' + newIndex + ']');
                    $(this).attr('name', name);
                }
            });
            
            // Update editor IDs and names
            $item.find('.fcw-item-type').off('change').on('change', function() {
                var type = $(this).val();
                var $messageRow = $item.find('.fcw-whatsapp-message-row');
                
                if (type === 'whatsapp') {
                    $messageRow.show();
                    initWysiwyg(newIndex);
                } else {
                    $messageRow.hide();
                }
            });
        });
    }
    
    // Add new item
    $('#fcw-add-item').on('click', function() {
        var template = $('#fcw-item-template').html();
        var currentCount = $('.fcw-call-item').length;
        var newIndex = currentCount;
        
        template = template.replace(/\{\{INDEX\}\}/g, newIndex);
        template = template.replace(/\{\{INDEX_PLUS\}\}/g, newIndex + 1);
        
        var $newItem = $(template);
        $('#fcw-call-items-container').append($newItem);
        
        // Initialize color picker for new item
        $newItem.find('.fcw-color-picker').wpColorPicker();
        
        // Initialize type change handler
        $newItem.find('.fcw-item-type').on('change', function() {
            var type = $(this).val();
            var $messageRow = $newItem.find('.fcw-whatsapp-message-row');
            
            if (type === 'whatsapp') {
                $messageRow.show();
                initWysiwyg(newIndex);
            } else {
                $messageRow.hide();
            }
        });
        
        updateIndices();
    });
    
    // Remove item
    $(document).on('click', '.fcw-remove-item', function() {
        if (confirm('Are you sure you want to remove this item?')) {
            $(this).closest('.fcw-call-item').remove();
            updateIndices();
        }
    });
    
    // Handle type changes for existing items
    $(document).on('change', '.fcw-item-type', function() {
        var $item = $(this).closest('.fcw-call-item');
        var type = $(this).val();
        var index = $item.data('index');
        var $messageRow = $item.find('.fcw-whatsapp-message-row');
        
        if (type === 'whatsapp') {
            $messageRow.show();
            initWysiwyg(index);
        } else {
            $messageRow.hide();
        }
    });
    
    // Initialize on page load
    $(document).ready(function() {
        initColorPickers();
        updateIndices();
        
        // Initialize existing type handlers
        $('.fcw-item-type').each(function() {
            var $item = $(this).closest('.fcw-call-item');
            var type = $(this).val();
            var index = $item.data('index');
            var $messageRow = $item.find('.fcw-whatsapp-message-row');
            
            if (type === 'whatsapp') {
                $messageRow.show();
                // WYSIWYG should already be initialized for existing items
            }
        });
    });
    
})(jQuery);

