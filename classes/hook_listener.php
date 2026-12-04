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

namespace theme_nextgen;

/**
 * Hook listeners for the NextGen LMS theme.
 *
 * @package   theme_nextgen
 * @copyright 2026 NextGen LMS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_listener {
    /**
     * Serve public pages and apply request routing after Moodle configuration.
     *
     * @param \core\hook\after_config $hook
     */
    public static function after_config(\core\hook\after_config $hook): void {
        global $CFG;

        if (during_initial_install() || !empty($CFG->upgraderunning)) {
            return;
        }
        if (($CFG->theme ?? '') === 'nextgen') {
            require_once(__DIR__ . '/../lib.php');
            theme_nextgen_allow_public_entry();
            theme_nextgen_open_public_blog();
            theme_nextgen_allow_public_blog_read();
            theme_nextgen_guard_blog_actions();
            theme_nextgen_serve_unrewritten_module();
            theme_nextgen_publish_public_paths();
            theme_nextgen_redirect_site_support();
            \theme_nextgen\local\module_page::redirect_plain_section();
        }
        \theme_nextgen\local\course_page::serve_public_course();
    }

    /**
     * Send guests and signed-out visitors from the empty dashboard to the landing page.
     *
     * @param \core\hook\output\before_http_headers $hook
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;
        if ($PAGE->theme->name !== 'nextgen') {
            return;
        }
        if (isloggedin() && !isguestuser()) {
            return;
        }
        if ((string) $PAGE->pagetype !== 'my-index') {
            return;
        }
        redirect(new \moodle_url('/', ['redirect' => 0]));
    }

    /**
     * Add administrator-defined links to the primary navigation.
     *
     * Core items such as Home, Dashboard, and My courses are left in place.
     *
     * @param \core\hook\navigation\primary_extend $hook
     */
    public static function extend_primary_navigation(\core\hook\navigation\primary_extend $hook): void {
        global $PAGE;
        if ($PAGE->theme->name !== 'nextgen') {
            return;
        }
        if (str_starts_with((string) $PAGE->pagetype, 'course-index')) {
            $browse = optional_param('browse', '', PARAM_ALPHA);
            $categoryid = optional_param('categoryid', 0, PARAM_INT);
            $categories = ($browse === 'categories' || $categoryid > 0);
            $PAGE->set_primary_active_tab($categories ? 'nextgen-categories' : 'nextgen-courses');
        }
        $primary = $hook->get_primaryview();
        if (!isloggedin() || isguestuser()) {
            $home = $primary->find('home', \navigation_node::TYPE_SYSTEM);
            if ($home) {
                $home->action = new \moodle_url('/', ['redirect' => 0]);
            }
        }
        foreach (theme_nextgen_custom_nav_items() as $item) {
            $node = $primary->add(
                $item['label'],
                new \moodle_url($item['url']),
                \navigation_node::TYPE_CUSTOM,
                null,
                $item['key']
            );
            // Adding a node whose URL matches the current page marks it active immediately.
            // Clear that so only the chosen tab stays highlighted.
            if ($node) {
                $node->isactive = false;
            }
        }
        if (!during_initial_install()) {
            self::extend_blog($primary);
            \theme_nextgen\local\public_page::extend_primary($primary);
            theme_nextgen_add_category_menu($primary);
            self::extend_transactions($primary);
        }
    }

    /**
     * Add the signed-in user's Campay transactions to the primary navigation.
     *
     * @param \navigation_node $primary
     */
    private static function extend_transactions(\navigation_node $primary): void {
        global $PAGE;

        if (!isloggedin() || isguestuser()) {
            return;
        }

        $url = new \moodle_url('/payment/gateway/campay/history.php');
        $node = null;
        foreach ($primary->children as $child) {
            if ($child->action instanceof \moodle_url && $child->action->compare($url, URL_MATCH_BASE)) {
                $node = $child;
                break;
            }
        }
        if ($node === null) {
            $node = $primary->add(
                get_string('mytransactions', 'theme_nextgen'),
                $url,
                \navigation_node::TYPE_CUSTOM,
                null,
                'nextgen-mytransactions'
            );
        } else {
            $node->remove();
            $primary->add_node($node);
        }
        if ($node && $node->action instanceof \moodle_url) {
            $node->isactive = $node->action->compare($PAGE->url, URL_MATCH_BASE);
        }
    }

    /**
     * Blog in the header, before the About menu, whenever blogs are on.
     *
     * @param \navigation_node $primary
     */
    private static function extend_blog(\navigation_node $primary): void {
        global $CFG, $PAGE;

        if (empty($CFG->enableblogs)) {
            return;
        }
        $url = new \moodle_url('/blog/index.php');
        $node = null;
        foreach ($primary->children as $child) {
            if ($child->action instanceof \moodle_url && $child->action->compare($url, URL_MATCH_BASE)) {
                $node = $child;
                break;
            }
        }
        if ($node === null) {
            $node = $primary->add(
                get_string('blognav', 'theme_nextgen'),
                $url,
                \navigation_node::TYPE_CUSTOM,
                null,
                'nextgen-blog'
            );
        }
        if ($node) {
            $node->isactive = false;
        }
        if (str_starts_with((string) $PAGE->pagetype, 'blog-')) {
            $PAGE->set_primary_active_tab('nextgen-blog');
        }
    }
}
