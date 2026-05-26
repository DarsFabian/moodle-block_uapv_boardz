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

/**
 * Block definition class for the plugin.
 *
 * @package    block_uapv_boardz
 * @copyright  21.05.2026 - Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Main class for the UAPV Boardz block.
 * @package     block_uapv_boardz
 * @author      Fabian
 */
class block_uapv_boardz extends block_base {
    /**
     * Initialises the block
     * @return void
     */
    public function init(): void {
        $this->title = get_string('pluginname', 'block_uapv_boardz');
    }

    /**
     * Handles the display of the block according to the user's role.
     * @return stdClass
     */
    #[Override]
    public function get_content(): stdClass {
        global $COURSE, $OUTPUT;

        $isteacher = has_capability('moodle/course:update', $this->context);

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $isteacher = has_capability('moodle/course:update', $this->context);

        $teacherurl = 'https://boardz.univ-avignon.fr/teacher/course/';
        if (!empty($this->config->teacher_url)) {
            $teacherurl = $this->config->teacher_url;
        }

        $studenturl = 'https://boardz.univ-avignon.fr/student/course/';
        if (!empty($this->config->student_url)) {
            $studenturl = $this->config->student_url;
        }

        if ($isteacher) {
            $url = $teacherurl . $this->page->course->idnumber;
        } else {
            $url = $studenturl . $this->page->course->idnumber;
        }

        $logo = $OUTPUT->image_url('logo-boardz-horizontal', 'block_uapv_boardz');
        $image = html_writer::empty_tag('img', [
            'src' => $logo,
            'alt' => 'Boardz',
            'class' => 'img-fluid',
            'style' => 'max-width: 100%; max-height: 150px; width: auto; height: auto; display: block; margin: 0 auto;',
        ]);

        $this->content->text = html_writer::link($url, $image, ['target' => '_blank']);
        $this->content->footer = '';

        return $this->content;
    }

    /**
     * Disallows multiple Boardz blocks per course.
     * @return bool
     */
    #[Override]
    public function instance_allow_multiple(): bool {
        return false;
    }
}
