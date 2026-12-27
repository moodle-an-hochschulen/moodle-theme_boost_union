<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_boost_union\util;

/**
 * Theme Boost Union - Settings utility class
 *
 * This class holds the helper functions which are needed to build the admin settings pages of Boost Union
 * and to process the changed settings.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settings {
    /**
     * Get the options array for Yes / No select settings.
     * Due to MDL-58376, we use binary select settings instead of checkbox settings throughout this theme.
     * MDL-58376 was closed in Moodle core without a fix, so this approach has to stay.
     *
     * @return array The options array for Yes / No select settings.
     */
    public static function get_yesno_options() {
        return [
            THEME_BOOST_UNION_SETTING_SELECT_YES => get_string('yes'),
            THEME_BOOST_UNION_SETTING_SELECT_NO => get_string('no'),
        ];
    }

    /**
     * Get all activity purposes which are supported by Boost Union.
     * This function is the single source of truth for the activity purposes which Boost Union offers in its settings and for which
     * it composes SCSS code.
     *
     * @param bool $includeother Whether to include MOD_PURPOSE_OTHER in the returned array.
     * @return array Array of activity purpose constants.
     */
    public static function get_activity_purposes($includeother = false) {
        $purposes = [MOD_PURPOSE_ADMINISTRATION,
                MOD_PURPOSE_ASSESSMENT,
                MOD_PURPOSE_COLLABORATION,
                MOD_PURPOSE_COMMUNICATION,
                MOD_PURPOSE_CONTENT,
                MOD_PURPOSE_INTERACTIVECONTENT];
        // Add MOD_PURPOSE_OTHER if requested.
        if ($includeother) {
            $purposes[] = MOD_PURPOSE_OTHER;
        }
        return $purposes;
    }

    /**
     * Return the files from the additionalresources file area as templatecontext structure.
     * It was designed to compose the files for the settings-additionalresources-filelist.mustache template.
     * This function always loads the files from the filearea which is not really performant.
     * Thus, you have to take care where and how often you use it (or add some caching).
     *
     * @return array|null
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_additionalresources_templatecontext() {
        global $OUTPUT;

        // Static variable to remember the files for subsequent calls of this function.
        static $filesforcontext = null;

        if ($filesforcontext == null) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            $files = $fs->get_area_files($systemcontext->id, 'theme_boost_union', 'additionalresources', false, 'itemid', false);

            // Iterate over the files and fill the templatecontext of the file list.
            $filesforcontext = [];
            foreach ($files as $af) {
                $urlpersistent = new \core\url('/pluginfile.php/' . $systemcontext->id .
                    '/theme_boost_union/additionalresources/0/' . $af->get_filename());
                    $urlrevisioned = new \core\url('/pluginfile.php/' . $systemcontext->id .
                    '/theme_boost_union/additionalresources/' . theme_get_revision() .
                    '/' . $af->get_filename());
                $filesforcontext[] = ['filename' => $af->get_filename(),
                                            'filetype' => $af->get_mimetype(),
                                            'filesize' => display_size($af->get_filesize()),
                                            'fileicon' => $OUTPUT->image_icon(file_file_icon($af), get_mimetype_description($af)),
                                            'fileurlpersistent' => $urlpersistent->out(),
                                            'fileurlrevisioned' => $urlrevisioned->out(), ];
            }
        }

        return $filesforcontext;
    }

    /**
     * Return the files from the customfonts file area as templatecontext structure.
     * It was designed to compose the files for the settings-customfonts-filelist.mustache template.
     * This function always loads the files from the filearea which is not really performant.
     * Thus, you have to take care where and how often you use it (or add some caching).
     *
     * @return array|null
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_customfonts_templatecontext() {
        global $OUTPUT;

        // Static variable to remember the files for subsequent calls of this function.
        static $filesforcontext = null;

        if ($filesforcontext == null) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            $files = $fs->get_area_files($systemcontext->id, 'theme_boost_union', 'customfonts', false, 'itemid', false);

            // Get the webfonts extensions list.
            $webfonts = self::get_webfonts_extensions();

            // Iterate over the files.
            $filesforcontext = [];
            foreach ($files as $af) {
                // Get the filename.
                $filename = $af->get_filename();

                // Check if the file is really a font file (as we can't really rely on the upload restriction in settings.php)
                // according to its file suffix (as the filetype might not have a known mimetype).
                // If it isn't a font file, skip it.
                $filenamesuffix = pathinfo($filename, PATHINFO_EXTENSION);
                if (!in_array('.' . $filenamesuffix, $webfonts)) {
                    continue;
                }

                // Otherwise, fill the templatecontext of the file list.
                $urlpersistent = new \core\url('/pluginfile.php/' . $systemcontext->id .
                    '/theme_boost_union/customfonts/0/' . $filename);
                $filesforcontext[] = ['filename' => $filename,
                        'fileurlpersistent' => $urlpersistent->out(), ];
            }
        }

        return $filesforcontext;
    }

    /**
     * Helper function which returns an array of accepted webfonts extensions (including the dots).
     *
     * @return array
     */
    public static function get_webfonts_extensions() {
        return ['.eot', '.otf', '.svg', '.ttf', '.woff', '.woff2'];
    }

    /**
     * Helper function which makes sure that all webfont file types are registered in the system.
     * The webfont file types need to be registered in the system, otherwise the admin settings filepicker wouldn't allow
     * restricting the uploadable file types to webfonts only.
     *
     * Please note: If custom filetypes are defined in config.php, registering additional filetypes is not possible
     * due to a restriction in the set_custom_types() function in Moodle core. In this case, this function does not
     * register anything and will return false.
     *
     * @return boolean true if the filetypes were registered, false if not.
     * @throws \coding_exception
     */
    public static function register_webfonts_filetypes() {
        global $CFG;

        // If customfiletypes are set in config.php or PHP tests are running, we can't do anything.
        if (array_key_exists('customfiletypes', $CFG->config_php_settings) || PHPUNIT_TEST) {
            return false;
        }

        // Our array of webfont file types to register.
        // As we want to keep things simple, we do not set a particular icon for these file types.
        // Likewise, we do not set any type groups or use descriptions from the language pack.
        $webfonts = [
                'eot' => [
                        'extension' => 'eot',
                        'mimetype' => 'application/vnd.ms-fontobject',
                        'coreicon' => 'unknown',
                ],
                'otf' => [
                        'extension' => 'otf',
                        'mimetype' => 'font/otf',
                        'coreicon' => 'unknown',
                ],
                'svg' => [
                        'extension' => 'svg',
                        'mimetype' => 'image/svg+xml',
                        'coreicon' => 'unknown',
                ],
                'ttf' => [
                        'extension' => 'ttf',
                        'mimetype' => 'font/ttf',
                        'coreicon' => 'unknown',
                ],
                'woff' => [
                        'extension' => 'woff',
                        'mimetype' => 'font/woff',
                        'coreicon' => 'unknown',
                ],
                'woff2' => [
                        'extension' => 'woff2',
                        'mimetype' => 'font/woff2',
                        'coreicon' => 'unknown',
                ],
        ];

        // First, get the list of currently registered file types.
        $currenttypes = \core_filetypes::get_types();

        // Iterate over the webfonts file types.
        foreach ($webfonts as $f) {
            // If the file type is already registered, skip it.
            if (array_key_exists($f['extension'], $currenttypes)) {
                continue;
            }

            // Otherwise, register the file type.
            \core_filetypes::add_type($f['extension'], $f['mimetype'], $f['coreicon']);
        }

        return true;
    }

    /**
     * Helper function to render a preview of a HTML email to be shown on the theme settings page.
     *
     * If E-Mails have been branded, an E-Mail preview will be returned as string.
     * Otherwise, null will be returned.
     *
     * @return string|null
     */
    public static function get_emailbrandinghtmlpreview() {
        global $OUTPUT;

        // Get branding snippets.
        $htmlprefix = get_string('templateemailhtmlprefix', 'theme_boost_union');
        $htmlsuffix = get_string('templateemailhtmlsuffix', 'theme_boost_union');

        // If no snippet was customized, return null.
        if (trim($htmlprefix) == '' && trim($htmlsuffix) == '') {
            return null;
        }

        // Otherwise, compose mail text.
        $mailtemplatecontext = ['body' => get_string('emailbrandinghtmldemobody', 'theme_boost_union')];
        $mail = $OUTPUT->render_from_template('core/email_html', $mailtemplatecontext);

        // And compose mail preview.
        $previewtemplatecontext = ['mail' => $mail, 'type' => 'Html', 'monospace' => false];
        $preview = $OUTPUT->render_from_template('theme_boost_union/emailpreview', $previewtemplatecontext);

        return $preview;
    }

    /**
     * Helper function to render a preview of a plaintext email to be shown on the theme settings page.
     *
     * If E-Mails have been branded, an E-Mail preview will be returned as string.
     * Otherwise, null will be returned.
     *
     * @return string|null
     */
    public static function get_emailbrandingtextpreview() {
        global $OUTPUT;

        // Get branding snippets.
        $textprefix = get_string('templateemailtextprefix', 'theme_boost_union');
        $textsuffix = get_string('templateemailtextsuffix', 'theme_boost_union');

        // If no snippet was customized, return null.
        if (trim($textprefix) == '' && trim($textsuffix) == '') {
            return null;
        }

        // Otherwise, compose mail text.
        $mailtemplatecontext = ['body' => get_string('emailbrandingtextdemobody', 'theme_boost_union')];
        $mail = nl2br($OUTPUT->render_from_template('core/email_text', $mailtemplatecontext));

        // And compose mail preview.
        $previewtemplatecontext = ['mail' => $mail, 'type' => 'Text', 'monospace' => true];
        $preview = $OUTPUT->render_from_template('theme_boost_union/emailpreview', $previewtemplatecontext);

        return $preview;
    }

    /**
     * Helper function to compose the title of an external admin page.
     * This is adopted from /admin/settings.php and done to make sure that the external admin pages look as similar as possible
     * to the standard admin pages.
     *
     * @param string $pagename The page's name.
     *
     * @return string
     */
    public static function get_externaladminpage_title($pagename) {
        global $SITE;

        $title = $SITE->shortname . ': ';
        $title .= get_string('administration', 'core') . ': ';
        $title .= get_string('appearance', 'core') . ': ';
        $title .= get_string('themes', 'core') . ': ';
        $title .= get_string('pluginname', 'theme_boost_union') . ': ';
        $title .= $pagename;

        return $title;
    }

    /**
     * Helper function to compose the heading of an external admin page.
     * This is adopted from /admin/settings.php and done to make sure that the external admin pages look as similar as possible
     * to the standard admin pages.
     *
     * @return string
     */
    public static function get_externaladminpage_heading() {
        global $SITE;

        return $SITE->fullname;
    }

    /**
     * Helper function which sets the URL to the CSS file as soon as the theme's mobilescss setting has any CSS code.
     * It's meant to be called as callback when changing the admin setting only.
     * *
     * @throws \coding_exception
     * @throws \dml_exception
     * @throws \moodle_exception
     */
    public static function set_mobilecss_url() {
        // Check if the admin has set any CSS code for the Mobile app.
        $csscode = get_config('theme_boost_union', 'mobilescss');
        if (!empty($csscode)) {
            // Build the Mobile app CSS file URL and especially add the current time as rev parameter.
            // This parameter isn't the theme revision as the theme cache is not cleared when this setting is stored.
            // It is just the time when the setting is saved.
            // This is the best we can do to make the Mobile app load the new styles when needed.
            $mobilescssurl = new \core\url('/theme/boost_union/mobile/styles.php', ['rev' => time()]);

            // Set the $CFG->mobilecssurl setting.
            set_config('mobilecssurl', $mobilescssurl->out());

            // Otherwise.
        } else {
            // Clear the $CFG->mobilecssurl setting.
            set_config('mobilecssurl', '');
        }
    }

    /**
     * Helper function to generate HTML for an alert when Boost Union is not the active theme,
     * but someone tries to access Boost Union's settings.
     *
     * @return string HTML for the alert.
     */
    public static function is_not_active_alert() {
        global $CFG, $OUTPUT;

        // Require library.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // Check if Boost Union or a child theme of it is active.
        if (theme_boost_union_is_active_theme()) {
            return '';
        }

        // Get the URL of the theme selector page for use in the alert.
        $notificationurl = new \core\url('/admin/themeselector.php');

        // Create the notification object.
        $notification = new \core\output\notification(
            get_string('warningboostunioninactive', 'theme_boost_union', [
                'url' => $notificationurl->out(),
            ]),
            \core\output\notification::NOTIFY_WARNING,
            false
        );

        // Return the HTML for the alert.
        return $OUTPUT->render($notification);
    }

    /**
     * Helper function to generate HTML for an alert when recommendations need attention.
     *
     * @return string HTML for the alert.
     */
    public static function recommendations_alert() {
        global $OUTPUT;

        // If Boost Union or a child theme of it is not active, return directly (as the alert would not be relevant then).
        if (theme_boost_union_is_active_theme() == false) {
            return '';
        }

        // Check if a recommendation needs attention. If not, return directly.
        if (!\theme_boost_union\recommendation\manager::has_recommendations_needing_attention()) {
            return '';
        }

        // Get the URL of the recommendations overview page for use in the alert.
        $notificationurl = new \core\url('/theme/boost_union/recommendations/overview.php');

        // Create the notification object.
        $notification = new \core\output\notification(
            get_string(
                'recommendationsattentionalert',
                'theme_boost_union',
                ['url' => $notificationurl->out()]
            ),
            \core\output\notification::NOTIFY_INFO,
            false
        );

        // Return the HTML for the alert.
        return $OUTPUT->render($notification);
    }

    /**
     * Helper function to build a notification about possible setting overrides.
     *
     * @param int $mwp If 0, the notification will make clear that the setting override is relevant for Moodle LMS only.
     *                 If 1, the notification will make clear that the setting override is relevant for MWP as well.
     *                 If 2, the notification will make clear that the setting override is relevant for MWP only.
     * @param bool $supplement If yes, the 'supplement' version of the string is used instead of the 'override' version.
     * @return string The HTML for the notification.
     */
    public static function render_setting_override_notification(int $mwp = 0, bool $supplement = false): string {
        global $OUTPUT, $PAGE;

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            $ismwpinstance = true;

            // Otherwise.
        } else {
            $ismwpinstance = false;
        }

        // Early return for mode 2 on Moodle LMS.
        if ($mwp == 2 && !$ismwpinstance) {
            return '';
        }

        // Determine language string and URL placeholders based on mwp mode.
        switch ($mwp) {
            case 2:
                // Pick the notification details for MWP.
                if ($supplement) {
                    $langstring = get_string('settingsupplementmwp', 'theme_boost_union');
                } else {
                    $langstring = get_string('settingoverridemwp', 'theme_boost_union');
                }

                // Pick the modal details for MWP.
                $modaltitle = get_string('settingoverridenotificationtitle', 'theme_boost_union');
                $modalbody = get_string('settingoverridemodalmwp', 'theme_boost_union');

                // Flag the possible actions.
                $flavoursaction = false;
                $mwpaction = true;

                break;
            case 1:
                // If we are on MWP.
                if ($ismwpinstance) {
                    // Pick the notification details for MWP.
                    if ($supplement) {
                        $langstring = get_string('settingsupplementlmsmwp', 'theme_boost_union');
                    } else {
                        $langstring = get_string('settingoverridelmsmwp', 'theme_boost_union');
                    }

                    // Pick the modal details for MWP.
                    $modaltitle = get_string('settingoverridenotificationtitle', 'theme_boost_union');
                    $modalbody = get_string('settingoverridemodallms', 'theme_boost_union');
                    $modalbody .= '<br /><br />' . get_string('settingoverridemodalmwp', 'theme_boost_union');
                    $modalbody .= '<br /><br />' . get_string('settingoverridemodallmsmwp', 'theme_boost_union');

                    // Flag the possible actions.
                    $flavoursaction = true;
                    $mwpaction = true;

                    break;
                }

                // If we are on Moodle LMS, fall through to the next case.
            case 0:
            default:
                // Pick the notification details for Moodle LMS.
                if ($supplement) {
                    $langstring = get_string('settingsupplementlms', 'theme_boost_union');
                } else {
                    $langstring = get_string('settingoverridelms', 'theme_boost_union');
                }

                // Pick the modal details for Moodle LMS.
                $modaltitle = get_string('settingoverridenotificationtitle', 'theme_boost_union');
                $modalbody = get_string('settingoverridemodallms', 'theme_boost_union');

                // Flag the possible actions.
                $flavoursaction = true;
                $mwpaction = false;

                break;
        }

        // Initialize actions.
        $actions = [];

        // Info.
        $actions[] = [
            'url' => '#',
            'icon' => new \core\output\pix_icon(
                'info',
                get_string('settingoverrideactioninfo', 'theme_boost_union'),
                'theme_boost_union'
            ),
            'attributes' => [
                'class' => 'action-info py-0 ps-0 ms-0 me-0',
                'data-action' => 'bumodal',
                'data-title' => $modaltitle,
                'data-body' => $modalbody,
            ],
        ];

        // Action for flavours.
        if ($flavoursaction == true) {
            $actions[] = [
                'url' => new \core\url('/theme/boost_union/flavours/overview.php'),
                'icon' => new \core\output\pix_icon(
                    'flavours',
                    get_string('settingoverrideactionflavours', 'theme_boost_union'),
                    'theme_boost_union'
                ),
                'attributes' => [
                    'class' => 'action-flavours py-0 ms-0 me-0 pe-0',
                    'title' => get_string('settingoverrideactionflavours', 'theme_boost_union'),
                    'aria-label' => get_string('settingoverrideactionflavours', 'theme_boost_union'),
                ],
            ];
        }

        // Action for MWP.
        if ($mwpaction == true) {
            $actions[] = [
                'url' => new \core\url('/admin/tool/tenant/index.php'),
                'icon' => new \core\output\pix_icon(
                    'tenants',
                    get_string('settingoverrideactionmwp', 'theme_boost_union'),
                    'theme_boost_union'
                ),
                'attributes' => [
                    'class' => 'action-mwp py-0 ms-0 me-0 pe-0 ps-2',
                    'title' => get_string('settingoverrideactionmwp', 'theme_boost_union'),
                    'aria-label' => get_string('settingoverrideactionmwp', 'theme_boost_union'),
                ],
            ];
        }

        // Compose action icons for all actions.
        $actionshtml = [];
        foreach ($actions as $action) {
            $action['attributes']['role'] = 'button';
            $actionshtml[] = $OUTPUT->action_icon(
                $action['url'],
                $action['icon'],
                null,
                $action['attributes']
            );
        }
        $actionshtml = \html_writer::span(join('', $actionshtml), 'settings-actions');

        // Render notification body with mustache template.
        $content = $OUTPUT->render_from_template('theme_boost_union/settingoverridenotification', [
            'message' => $langstring,
            'actionshtml' => $actionshtml,
        ]);

        // Ensure the modal JS is included.
        self::ensure_modal_js();

        // Render as info notification while preserving action link data-* attributes.
        // If we would use $OUTPUT->notification(), the action link data-* attributes would be stripped.
        return $OUTPUT->render_from_template('core/notification_info', [
            'message' => $content,
            'closebutton' => false,
        ]);
    }

    /**
     * Helper function to compose the body of the modal which explains the behaviour of a setting in dark mode.
     *
     * Many details of the dark mode behaviour apply to several settings. To avoid duplicated language strings, the body
     * is composed from small 'settingdarkmodenotificationmodal*' strings: an introduction which is followed by one or more
     * sections, each with a heading and a list of rules.
     *
     * @param string $identifier The group of settings which the setting belongs to (logo, logocompact, brandcolor, linkcolor,
     *                           buttonbrandcolor, bootstrapcolors or activityiconcolors).
     * @return string The HTML for the modal body.
     */
    private static function get_setting_darkmode_notification_modal_body(string $identifier): string {
        // The sections for each group of settings.
        // The key is the suffix of the heading string, the values are the suffixes of the rule strings.
        $sections = [
            'logo' => [
                'headinggeneral' => ['samelevel', 'flavourfallback'],
                'headingbehaviour' => ['logofallback', 'logodimensions'],
            ],
            'logocompact' => [
                'headinggeneral' => ['samelevel', 'flavourfallback'],
                'headingbehaviour' => ['logofallback', 'logodimensions', 'logocompactemail'],
            ],
            'backgroundimage' => [
                'headinggeneral' => ['samelevel', 'flavourfallback'],
                'headingbehaviour' => ['backgroundimagefallback', 'backgroundimageposition'],
            ],
            'brandcolor' => [
                'headinggeneral' => ['colorpurpose', 'samelevel', 'flavourfallback'],
                'headingtexts' => ['brandcolorusage', 'colorexact', 'brandcolorexceptions', 'colorlightened'],
                'headingareas' => ['colortinted', 'colorsolid', 'brandcolorbutton'],
            ],
            'linkcolor' => [
                'headinggeneral' => ['colorpurpose', 'samelevel', 'flavourfallback'],
                'headingtexts' => ['linkcolorusage', 'colorexact', 'linkcolorexceptions', 'colorlightened'],
            ],
            'buttonbrandcolor' => [
                'headinggeneral' => ['colorpurpose', 'samelevel', 'flavourfallback'],
                'headingareas' => ['buttonbrandcolorusage', 'colorexact', 'buttonbrandcolorfallback'],
            ],
            'bootstrapcolors' => [
                'headinggeneral' => ['colorpurpose', 'samelevel', 'flavourfallback'],
                'headingtexts' => ['bootstrapcolorsusage', 'colorexact', 'colorlightened'],
                'headingareas' => ['colortinted', 'colorsolid'],
            ],
            'activityiconcolors' => [
                'headinggeneral' => ['samelevel', 'flavourfallback'],
                'headingbehaviour' => ['activityiconexact', 'activityicontint', 'activityiconpurpose'],
            ],
        ];

        // If the identifier is unknown, this is a coding error.
        if (!array_key_exists($identifier, $sections)) {
            throw new \coding_exception('Unknown dark mode notification modal identifier: ' . $identifier);
        }

        // Start with the introduction.
        $prefix = 'settingdarkmodenotificationmodal';
        $body = \core\output\html_writer::tag('p', get_string($prefix . 'intro', 'theme_boost_union'));

        // Add the sections.
        foreach ($sections[$identifier] as $heading => $rules) {
            $body .= \core\output\html_writer::tag('h6', get_string($prefix . $heading, 'theme_boost_union'), ['class' => 'mt-3']);
            $items = '';
            foreach ($rules as $rule) {
                $items .= \core\output\html_writer::tag('li', get_string($prefix . $rule, 'theme_boost_union'));
            }
            $body .= \core\output\html_writer::tag('ul', $items);
        }

        return $body;
    }

    /**
     * Helper function to build a notification about the dark mode support of a setting.
     *
     * @param int $type The type of the dark mode support of the setting:
     *                  THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS:
     *                  The setting simply behaves differently in dark mode.
     *                  THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE:
     *                  The setting is a light mode setting which has a dark mode variant.
     *                  THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT:
     *                  The setting is the dark mode variant of a light mode setting.
     * @param string $identifier The identifier which picks the texts of the notification. Its meaning depends on the type:
     *                           For THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS, it is the identifier of the string
     *                           which explains how the setting behaves in dark mode (e.g. 'navbarcolorsetting_darkmode').
     *                           This string is shown if the colour modes are enabled in Moodle core.
     *                           For the other types, it is the group of settings which the setting belongs to (logo,
     *                           logocompact, brandcolor, linkcolor, buttonbrandcolor, bootstrapcolors or activityiconcolors).
     *                           This picks the text which explains all relevant details about the behaviour of the setting
     *                           in dark mode (see get_setting_darkmode_notification_modal_body()). This text is shown in a
     *                           modal which is opened with an info action icon if the colour modes are enabled in Moodle core.
     * @return string The HTML for the notification.
     */
    public static function render_setting_darkmode_notification(int $type, string $identifier): string {
        global $CFG, $OUTPUT;

        // Check if the colour modes are enabled in Moodle core.
        $darkmodeenabled = \theme_boost\colour_mode::is_enabled();

        // Pick the messages (for enabled and disabled colour modes) and the modal body which fit to the type.
        switch ($type) {
            case THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE:
                $enabledmessage = get_string('settingdarkmodenotificationdiversifiable', 'theme_boost_union');
                $disabledmessage = get_string('settingdarkmodenotificationdisableddiversifiable', 'theme_boost_union');
                $modalbody = self::get_setting_darkmode_notification_modal_body($identifier);
                break;
            case THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT:
                $enabledmessage = get_string('settingdarkmodenotificationdarkvariant', 'theme_boost_union');
                $disabledmessage = get_string('settingdarkmodenotificationdisableddarkvariant', 'theme_boost_union');
                $modalbody = self::get_setting_darkmode_notification_modal_body($identifier);
                break;
            case THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS:
            default:
                $enabledmessage = get_string($identifier, 'theme_boost_union');
                $disabledmessage = get_string('settingdarkmodenotificationdisabled', 'theme_boost_union');
                $modalbody = null;
                break;
        }

        // Pick the title and the message.
        if ($darkmodeenabled == true) {
            $title = get_string('settingdarkmodenotificationtitle', 'theme_boost_union');
            $message = $enabledmessage;
        } else {
            $title = get_string('settingdarkmodenotificationtitlepossible', 'theme_boost_union');
            $message = $disabledmessage;
        }

        // Initialize actions.
        $actionshtml = [];

        // Info.
        // The info action icon opens a modal which explains all relevant details about the behaviour of the setting
        // in dark mode. It is only shown if there is a modal body and if the colour modes are enabled.
        if ($darkmodeenabled == true && $modalbody !== null) {
            $actionshtml[] = $OUTPUT->action_icon(
                '#',
                new \core\output\pix_icon(
                    'info',
                    get_string('settingdarkmodenotificationactioninfo', 'theme_boost_union'),
                    'theme_boost_union'
                ),
                null,
                [
                    'class' => 'action-info py-0 ps-0 ms-0 me-0',
                    'data-action' => 'bumodal',
                    'data-title' => get_string('settingdarkmodenotificationtitle', 'theme_boost_union'),
                    'data-body' => $modalbody,
                    'role' => 'button',
                ]
            );

            // Ensure the modal JS is included.
            self::ensure_modal_js();
        }

        // Action for the dark mode settings.
        // The action link points to the admin search which searches for the 'theme-boost-union-darkmodestatus' CSS class
        // of the dark mode status indicator. This way, the dark mode heading from the "General settings" tab is shown
        // regardless of the tab which the admin visited last.
        // The 's' in the search term is deliberately URL-encoded as '%73': The admin search looks for the search term
        // in the HTML code of the setting descriptions. If the search term was written literally in this link,
        // every setting which shows this notification would be found by the search as well.
        // For the same reason, the action link is not composed with $OUTPUT->action_icon() like the info action icon:
        // \core\url would decode the URL-encoded character again. However, the CSS classes and the structure of the action
        // link are the same as the ones which $OUTPUT->action_icon() produces to make sure that all action icons look alike.
        $actionshtml[] = \core\output\html_writer::link(
            $CFG->wwwroot . '/admin/search.php?query=darkmode%73tatus',
            $OUTPUT->pix_icon('darkmode', '', 'theme_boost_union'),
            [
                'class' => 'action-darkmode py-0 ms-0 me-0 pe-0 mx-1 p-1 btn btn-link icon-no-margin',
                'title' => get_string('settingdarkmodenotificationactionsettings', 'theme_boost_union'),
                'aria-label' => get_string('settingdarkmodenotificationactionsettings', 'theme_boost_union'),
                'role' => 'button',
            ]
        );
        $actionshtml = \core\output\html_writer::span(join('', $actionshtml), 'settings-actions');

        // Render notification body with mustache template.
        $content = $OUTPUT->render_from_template('theme_boost_union/settingdarkmodenotification', [
            'title' => $title,
            'message' => $message,
            'actionshtml' => $actionshtml,
        ]);

        // Render as info notification, the same way as the setting override notification.
        return $OUTPUT->render_from_template('core/notification_info', [
            'message' => $content,
            'closebutton' => false,
        ]);
    }

    /**
     * Helper function to build the title of a dark mode setting.
     * A dark mode setting does not have a title string on its own, it re-uses the title of its light mode counterpart
     * and appends a dark mode suffix to it.
     *
     * @param string $identifier The string identifier of the title of the light mode setting.
     * @return string The title of the dark mode setting.
     */
    public static function get_setting_darkmode_title(string $identifier): string {
        return get_string('settingdarkmodetitlesuffix', 'theme_boost_union', get_string($identifier, 'theme_boost_union'));
    }

    /**
     * Helper function to render the button and the status indicator of a setting which Boost Union inherits from Boost.
     *
     * Boost Union does not re-implement some settings of Boost (like the dark mode or the theme presets), but shows
     * a button which leads the admin to the particular setting in Boost. Next to this button, a status indicator shows
     * the current value of the setting in Boost as badge. The button and the status indicator are shown as input group.
     *
     * @param \core\url $url The URL of the setting in Boost which the button leads to.
     * @param string $buttonlabel The label of the button.
     * @param string $statusidentifier The identifier of the string which holds the status text. The string gets the badge
     *                                 as its {$a} placeholder.
     * @param string $badgelabel The label of the badge, i.e. the current value of the setting in Boost.
     * @param string $badgeclass The CSS class which colors the badge (e.g. 'text-bg-success').
     * @param string $statusclass The CSS class which identifies the status indicator.
     * @return string The HTML for the button and the status indicator.
     */
    public static function render_setting_inherited_status(
        \core\url $url,
        string $buttonlabel,
        string $statusidentifier,
        string $badgelabel,
        string $badgeclass,
        string $statusclass
    ): string {
        // Compose the badge and the status indicator.
        $badge = \core\output\html_writer::span(s($badgelabel), 'badge ' . $badgeclass . ' ms-1');
        $status = \core\output\html_writer::span(
            get_string($statusidentifier, 'theme_boost_union', $badge),
            $statusclass . ' input-group-text border-secondary'
        );

        // Compose the button.
        // We would love to use $OUTPUT->single_button($url, ...) here, but this results in the fact
        // that the settings page redirects to the Boost Core settings after saving for an unknown reason.
        $button = \core\output\html_writer::link($url, $buttonlabel, ['class' => 'btn btn-secondary']);

        // Show the button and the status indicator as input group.
        // The input group is built with a span element as it is rendered within a paragraph (the setting description).
        return \core\output\html_writer::span($button . $status, 'input-group d-inline-flex w-auto my-3');
    }

    /**
     * Ensure the modal JS is added to the page, but only once per request.
     */
    public static function ensure_modal_js(): void {
        global $PAGE;

        // Initialize static variable to track if the JS has already been included.
        static $initialized = false;

        // If the JS is already included or if $PAGE is not available, do nothing.
        if ($initialized || empty($PAGE)) {
            return;
        }

        // Include the JS module for the modal.
        $PAGE->requires->js_call_amd('theme_boost_union/modal', 'init');

        // And remember that fact.
        $initialized = true;
    }

    /**
     * Helper function to compare either infobanner or tiles or slides orders.
     *
     * @param int $a The first value
     * @param int $b The second value
     *
     * @return boolean.
     */
    public static function compare_order($a, $b) {
        // If the same 'order' attribute is given to both items.
        if ($a->order == $b->order) {
            // We have to compare the 'no' attribute.
            // This way, we make sure that the item which is presented first in the admin settings is still placed first in the
            // ordered list even if the same order is configured.
            return ($a->no < $b->no) ? -1 : 1;
        }

        // Otherwise, compare both items based on their 'order' attribute.
        return ($a->order < $b->order) ? -1 : 1;
    }

    /**
     * Helper function which extracts and returns the pluginname for the given callback name.
     * This function simply differentiates between real plugins and core components.
     * The result is especially used in the footersuppressstandardfooter_* feature.
     *
     * @param array $callback The callback.
     * @return string
     */
    public static function get_pluginname_from_callbackname($callback) {
        // If the component is 'core', things are somehow different.
        if ($callback['component'] == 'core') {
            $hookexplode = explode('::', $callback['callback']);
            $pluginname = array_shift($hookexplode);
        } else {
            $pluginname = $callback['component'];
        }

        return $pluginname;
    }

    /**
     * Helper function to check if a hook callback is disabled via $CFG->hooks_callback_overrides.
     *
     * @param string $callbackstring The callback string to check (e.g. 'tool_dataprivacy\\hook_callbacks::standard_footer_html')
     * @return bool True if the callback is disabled in config.php, false otherwise.
     */
    public static function is_callback_disabled_in_config($callbackstring) {
        global $CFG;

        // Check if the callback is disabled via $CFG->hooks_callback_overrides.
        if (
            isset($CFG->hooks_callback_overrides[\core\hook\output\before_standard_footer_html_generation::class]) &&
            // phpcs:disable moodle.Files.LineLength.TooLong
            isset($CFG->hooks_callback_overrides[\core\hook\output\before_standard_footer_html_generation::class][$callbackstring]) &&
            isset($CFG->hooks_callback_overrides[\core\hook\output\before_standard_footer_html_generation::class][$callbackstring]['disabled']) &&
            // phpcs:disable moodle.Files.LineLength.TooLong
            $CFG->hooks_callback_overrides[\core\hook\output\before_standard_footer_html_generation::class][$callbackstring]['disabled'] === true
        ) {
            return true;
        }

        return false;
    }

    /**
     * Helper function which is called from settings.php as callback if a footersuppressstandardfooter_ setting has changed.
     * It checks all Boost Union settings to determine if any hook suppression settings are active and caches the result.
     *
     * @return bool True if there are hook suppression settings active, false otherwise.
     */
    public static function reset_hooksuppress_cache() {
        // Get the cache.
        $cache = \cache::make('theme_boost_union', 'hooksuppress');

        // Check all Boost Union settings to determine if any hook suppression settings are active.
        $boostunionconfig = get_config('theme_boost_union');
        $hashooksuppresssettings = false;
        foreach ($boostunionconfig as $key => $value) {
            if (str_starts_with($key, 'footersuppressstandardfooter_') && $value == THEME_BOOST_UNION_SETTING_SELECT_YES) {
                $hashooksuppresssettings = true;
                break;
            }
        }

        // Cache the result (as integer: 1 = true, 0 = false, because cache returns false for empty values).
        $cache->set('hashooksuppresssettings', $hashooksuppresssettings ? 1 : 0);

        // Return the result.
        return $hashooksuppresssettings;
    }
}
