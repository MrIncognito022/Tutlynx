# Tutlynx

Tutlynx is a classic custom WordPress theme for an international tutoring website. It uses native menus, the Customizer, Gutenberg content, responsive images, and vanilla JavaScript.

## Production setup

1. Install and activate `tutlynx-content.zip` under Plugins > Add New > Upload Plugin.
2. Install and activate `tutlynx-theme.zip` under Appearance > Themes > Add New > Upload Theme.
3. Create and assign the Primary, Footer, and Legal menus.
4. Configure contact, hero, tutor, WhatsApp, social, footer, and typography details under Appearance > Customize.
5. Create pages and select the supplied templates for About, Subjects, How It Works, Pricing, Registration, Contact, and Student Login.
6. Set a static homepage and posts page under Settings > Reading.
7. Visit Settings > Permalinks and click Save Changes once after activating the content plugin.
8. Configure authenticated SMTP delivery and send a test registration before launch. Registration notifications are addressed to `support@tutlynx.com`.

Review all pricing, policies, tutor claims, and legal content before publishing.

## Packaging

The installable theme ZIP contains `tutorconnect/` directly. The content plugin is packaged separately because subject content should remain available after a theme switch.
