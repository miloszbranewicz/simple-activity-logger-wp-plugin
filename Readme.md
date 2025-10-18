
## Simple Activity Logger
A simple WordPress plugin to log user activity.

### Description

Simple Activity Logger is a lightweight and easy-to-use plugin that logs user activity on your WordPress website. It provides a clear and concise overview of what users are doing on your site, helping you to monitor activity and troubleshoot issues.

The plugin logs the following activities:

*   Post and page updates
*   Product updates (if WooCommerce is installed)

The activity log is displayed in a new menu page in the WordPress admin area called "Simple Activity Logger."
___

### Installation

1.  Upload the `simple-activity-logger` folder to the `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  That's it! The plugin will now start logging user activity.
---

### Usage
To view the activity log, go to the "Simple Activity Logger" menu page in the WordPress admin area.

The log displays the following information for each activity:

*   **ID:** The unique ID of the log entry.
*   **Activity:** A description of the activity that was performed.
*   **User:** The user who performed the activity.
*   **Date:** The date and time when the activity was performed.
---

### Features
*   Logs post, page, and product updates.
*   Displays the activity log in a clear and concise table.
*   Lightweight and efficient.
*   Developer-friendly, with the ability to extend the list of logged post types.
---

### Frequently Asked Questions
**Q: How can I extend the list of logged post types?**

A: You can use the `activity_logger_allowed_post_types` filter to add or remove post types from the list of logged post types. For example, to add the `book` post type, you would add the following code to your theme's `functions.php` file:

```php
add_filter( 'activity_logger_allowed_post_types', function ( $post_types ) {
    $post_types[] = 'book';
    return $post_types;
} );
```
