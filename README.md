# Floating Call Widget

A WordPress plugin that displays floating call buttons (Phone and WhatsApp) on your website with customizable colors, positioning, and animations.

## Features

### Admin Features
- **Enable/Disable Toggle**: Control whether the widget appears on the front-end
- **Position Selection**: Choose between Bottom Left or Bottom Right positioning
- **Custom Positioning**: Optional custom values for bottom, left, and right positions (overrides default)
- **Multiple Call Items**: Add unlimited phone and WhatsApp contact buttons
- **Per-Item Customization**:
  - Type selection (Phone or WhatsApp)
  - Phone/WhatsApp number
  - Display text (optional)
  - Custom call link (optional, auto-generated if empty)
  - WhatsApp custom message (WYSIWYG editor for formatted messages)
  - Icon color picker for each item

### Front-End Features
- **VueJS Powered**: Modern, reactive widget built with Vue.js
- **Smooth Animations**:
  - Slide-in animation when page loads (from left or right based on position)
  - Pulse animation for each button
- **Fixed Positioning**: Stays in place while scrolling
- **Responsive Design**: Optimized for mobile, tablet, and desktop
- **New Tab Links**: All call links open in a new tab
- **Customizable Colors**: Each button can have its own color

## Installation

1. Upload the `floating-call-widget` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings → Floating Call Widget to configure

## Configuration

### Basic Settings

1. **Enable Widget**: Check this box to display the widget on the front-end
2. **Widget Position**: 
   - Select "Bottom Right" (default) or "Bottom Left"
   - The widget will be fixed at the selected position
3. **Custom Positioning** (Optional):
   - Bottom: Custom bottom position (e.g., "20px", "2rem")
   - Left: Custom left position (only used when position is "Bottom Left")
   - Right: Custom right position (only used when position is "Bottom Right")
   - Leave empty to use default positioning

### Adding Call Items

1. Click "Add New Item" button
2. Configure each item:
   - **Type**: Select "Phone" or "WhatsApp"
   - **Phone/WhatsApp Number**: Enter the contact number
   - **Display Text**: Optional text to display (currently hidden, reserved for future use)
   - **Call Link**: Optional custom link (leave empty to auto-generate)
   - **WhatsApp Message**: (WhatsApp only) Use the WYSIWYG editor to create a custom message
   - **Icon Color**: Use the color picker to set the button color
3. Click "Remove" to delete an item
4. Save changes

### Phone Links
- Auto-generated as `tel:` links if no custom link is provided
- Example: `tel:+1234567890`

### WhatsApp Links
- Auto-generated as `https://wa.me/` links if no custom link is provided
- Phone number is cleaned (numbers only)
- Custom message is automatically appended as URL parameter
- Example: `https://wa.me/1234567890?text=Hello%20World`

## File Structure

```
floating-call-widget/
├── floating-call-widget.php    # Main plugin file
├── includes/
│   ├── admin-settings.php      # Admin settings page
│   └── frontend-display.php    # Front-end widget display
├── assets/
│   ├── css/
│   │   ├── admin.css          # Admin styles
│   │   └── frontend.css        # Front-end styles and animations
│   └── js/
│       ├── admin.js            # Admin JavaScript (dynamic fields)
│       └── frontend.js         # Front-end VueJS component
└── README.md
```

## Technical Details

### Dependencies
- **Vue.js 2.6.14**: Loaded from CDN for the front-end widget
- **WordPress**: Requires WordPress 5.0 or higher
- **jQuery**: Used in admin area for dynamic fields

### Hooks Used
- `admin_menu`: Adds settings page to WordPress admin
- `admin_init`: Registers settings
- `wp_enqueue_scripts`: Enqueues front-end scripts and styles
- `wp_footer`: Outputs widget container
- `wp_body_open`: Fallback for themes that don't use wp_footer

### CSS Classes
- `#fcw-widget-container`: Main container (fixed positioned)
- `.fcw-widget`: Widget wrapper (flex container)
- `.fcw-item`: Individual call button
- `.fcw-position-left`: Position class for left alignment
- `.fcw-position-right`: Position class for right alignment
- `.pulse`: Animation class for pulse effect
- `.slide-in-left`: Animation class for left slide
- `.slide-in-right`: Animation class for right slide

### JavaScript Variables
- `fcwData`: Localized script data containing:
  - `items`: Array of call items with type, phone_number, text, call_link, icon_color
  - `position`: Widget position ('left' or 'right')
  - `customBottom`: Custom bottom position
  - `customLeft`: Custom left position
  - `customRight`: Custom right position

## Styling Customization

### Default Styles
- Button size: 60px × 60px (desktop), 50px × 50px (mobile)
- Icon size: 30px × 30px (desktop), 25px × 25px (mobile)
- Default spacing: 20px from edges
- Gap between buttons: 15px

### Customization
You can override styles by targeting the CSS classes in your theme's stylesheet or using the custom positioning fields in the admin.

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Changelog

### Version 1.0.0
- Initial release
- Admin settings page with repeater fields
- VueJS front-end component
- Slide-in and pulse animations
- Phone and WhatsApp support
- Custom positioning options
- Color picker for each item
- WhatsApp message support with WYSIWYG editor

## Support

For issues, questions, or feature requests, please contact the plugin developer.

## License

GPL v2 or later
