=== iConvert Email Marketer ===
Contributors: ExtendThemes, iconvertpro
Tags: email, gmail, sendgrid, newsletter, smtp
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.2
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.en.html

🚀 The complete email marketing toolkit built into WordPress, with a familiar block builder, ready-made templates and powerful automations.

== Description ==

🎯 **Design Newsletters and Automate Transactional Emails with iConvert Email Marketer** 🎯

iConvert Email Marketer is a comprehensive email marketing and automation plugin designed to help you create beautiful, mobile-friendly emails directly inside your WordPress dashboard. Using the familiar WordPress block editor, you can craft high-converting layouts or customize predefined templates for newsletters and event-based transactional emails—all without writing a single line of code.

✨ **Key Features:**
- **Built on Gutenberg**: Design emails using the native WordPress editor you already use every day. No new software to learn.
- **Predefined Templates**: Access designer-made layouts across newsletters and transactional configurations.
- **Mobile-Friendly Designs**: Every template scales cleanly and automatically for desktop, tablet, and mobile displays.
- **Two Email Types, One Plugin**: Easily manage both marketing broadcasts (newsletters) and automatic event-triggered emails.
- **Live Browser Previews**: See exactly what your subscribers will receive directly inside your WordPress dashboard.
- **Test Before Sending**: Send quick test emails to single or multiple addresses to verify your formatting, images, and links in a real inbox.
- **Pixel-Perfect Customization**: Complete design control over background colors, custom spacing, text colors, typography, page width, and layout alignment.

📦 **Email Categories Covered:**
- Announcements & Newsletters
- Deals & Offers
- Feedback & Events
- Holidays & Seasonals
- Transactionals (Welcome, Confirmations, Follow-ups)

== Main Features ==

iConvert Email Marketer provides essential, intuitive features to launch professional marketing campaigns with zero onboarding hassle:

- **Familiar Drag-and-Drop Editor**: Build visual layouts easily using your existing WordPress block workflow.
- **30+ Free Templates**: Choose from a rich selection of production-ready templates to launch campaigns in under 2 minutes.
- **Reliable Sending Channels**: Route your emails safely via multiple core built-in options:
  - Built-in PHP Mail (with zero external setup)
  - Custom SMTP
  - SendGrid Integration
  - Mailjet Integration
  - Campaign Monitor Integration
- **Copy & Paste HTML**: Design your newsletter layout inside iConvert, then easily copy and paste the finished HTML code straight into any external sender or provider.
- **Unlimited Templates**: Create, store, and duplicate as many newsletters or transactionals as your business model needs.
- **Promoter Synergy**: Seamlessly pair with *iConvert Promoter* to turn new lead capture sign-ups into engaged email subscribers automatically from the very first touchpoint.

== Advanced Features ==

Supercharge your conversions and workflows with the **PRO version**, offering advanced integrations, complete template flexibility, and priority assistance:

- **80+ Premium Templates**: Gain full access to our expansive, growing library of high-converting professional layouts.
- **Enterprise-Grade Integrations**: Route your transactional and newsletter flows through extra leading infrastructure providers:
  - Brevo (formerly Sendinblue)
  - GetResponse
- **Priority Technical Support**: Skip the queue and receive fast, specialized guidance from our dedicated engineering support team.

== External Services ==

iConvert Email Marketer uses a remote website to retrieve predefined email templates: [https://mail-templates.iconvert.pro/wp-json/email-builder/v1](https://mail-templates.iconvert.pro/wp-json/email-builder/v1).

== Installation ==

⚙️ **How to Install:**
1. Upload the `iconvert-email-marketer` folder to your site's `/wp-content/plugins/` directory.
2. Activate the plugin via the 'Plugins' menu inside WordPress.
3. Navigate to the new iConvert Email Marketer dashboard in your sidebar to select a template and launch your first email campaign!

== Frequently Asked Questions ==

= Do I need an external third-party email account to get started? =
No. You can go live in minutes using your WordPress server's built-in PHP mail or your own Custom SMTP settings. Premium integrations are optional if you want higher volume or delivery analytics.

= Is any technical or coding knowledge required? =
Not at all. The interface relies completely on WordPress blocks, letting you visually modify design aspects, backgrounds, layouts, and typography down to the pixel.

= Can I test emails before sending them to my entire subscriber list? =
Yes! The plugin features a built-in "Send Test Email" tool, allowing you to review your subject lines, links, and design inside an actual mobile or desktop inbox prior to deployment.

= Are the template layouts fully responsive? =
Absolutely. Over half of modern email traffic happens on mobile platforms. Every layout is responsive right out of the box so that your emails maintain a clean, readable display across all screen sizes.

== Source Files ==

📁 [GitHub Repository](https://github.com/extendthemes/iconvert-email-marketer-public)

== Changelog ==
= 1.2.2 =
- Added support for WordPress 7.2
- Added support for PHP 8.5
- Security: sending settings are no longer readable by visitors through the REST API
- Security: the GetResponse API key is now stored encrypted
- Fixed: Contact Form 7 forms with checkboxes no longer stop the transactional email from being sent
- Security: removed the remote notifications system. The plugin no longer fetches or shows notifications from a remote service; the scheduled fetch and the cached notifications are cleared once.

= 1.2.1.1 =
- Security fix: messages from the remote notification service are now filtered before they are displayed in the dashboard.

= 1.2.0 =
- Added support for WordPress 7.1
- Minor bug fixes

= 1.1.0 =
- Added support for WordPress 7.0
- General bug fixes

= 1.0.0 =
- Initial release with drag-and-drop editor, predefined templates
